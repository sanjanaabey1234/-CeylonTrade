<?php

namespace App\Support;

/**
 * Pricing and settlement rules for the two sales channels.
 *
 * Retail (B2C) launches first and uses the rates already agreed in D1, D4 and D5.
 * Wholesale (B2B) is the next phase. Every WHOLESALE_* figure is a planning
 * assumption, not a confirmed market rate, and must be tested before launch.
 *
 * Both channels keep legal Option B: the company buys from the supplier and
 * sells to the customer as seller and exporter of record.
 */
class Trade
{
    // Retail: agreed rates (D4, D5)
    public const RETAIL_COMMISSION = 0.18;

    public const SHIPPING_REFERRAL = 0.08;

    public const CARD_FEE = 0.043;

    // Wholesale: assumptions
    /** [order value from, commission]. The rate applies to the whole order. */
    public const WHOLESALE_COMMISSION = [[0, 0.10], [2000, 0.08], [10000, 0.06]];

    public const WHOLESALE_MIN_ORDER = 1000;

    public const FREIGHT_REFERRAL = 0.05;

    /** Bank charge per incoming transfer; a normal order has two (deposit and balance). */
    public const WIRE_FEE = 30.00;

    public const DEPOSIT = 0.30;

    /** Share paid to the supplier once goods pass inspection and the balance is in. */
    public const SUPPLIER_RELEASE = 0.90;

    /** [minimum retail price, minimum order quantity], highest first. */
    private const MOQ = [[100, 5], [50, 20], [10, 50], [0, 100]];

    /** [multiple of the MOQ, discount on the retail price]. */
    private const TIERS = [[1, 0.20], [3, 0.28], [6, 0.35]];

    /** Above this retail price every bulk deal is negotiated. */
    private const QUOTE_ABOVE = 150;

    /**
     * Default wholesale offer for a product, or null if it can't be sold.
     * mode "open" has published bulk prices; mode "quote" goes through an RFQ.
     */
    public static function offer(array $product): ?array
    {
        if ($product['status'] !== 'Live') {
            return null;
        }

        $price = $product['price'];
        $moq = collect(self::MOQ)->first(fn ($row) => $price >= $row[0])[1];
        $reason = match (true) {
            in_array($product['dept'], Catalog::GROUPS['Electronics & tech'], true) => 'Branded goods: we check the brand owner’s export permission before we quote.',
            $price >= self::QUOTE_ABOVE => 'High-value item: the price depends on quantity and freight.',
            default => null,
        };

        return [
            'mode' => $reason ? 'quote' : 'open',
            'reason' => $reason,
            'moq' => $moq,
            'lead' => $product['dept'] === 'handmade' ? 45 : 21,
            'tiers' => $reason ? [] : array_map(fn ($t) => [$moq * $t[0], round($price * (1 - $t[1]), 2)], self::TIERS),
        ];
    }

    /** Published bulk price for a quantity, or null below the MOQ or when a quotation is needed. */
    public static function unitPrice(array $offer, int $qty): ?float
    {
        $price = null;
        foreach ($offer['tiers'] as [$from, $unit]) {
            if ($qty >= $from) {
                $price = $unit;
            }
        }

        return $price;
    }

    public static function wholesaleRate(float $value): float
    {
        $rate = 0.0;
        foreach (self::WHOLESALE_COMMISSION as [$from, $r]) {
            if ($value >= $from) {
                $rate = $r;
            }
        }

        return $rate;
    }

    /** Who receives what from one retail order. */
    public static function retailSplit(float $product, float $shipping, float $taxRate, float $transport): array
    {
        $tax = round(($product + $shipping) * $taxRate, 2);

        return self::split($product, $shipping, $tax, $transport, self::RETAIL_COMMISSION, self::SHIPPING_REFERRAL,
            round(($product + $shipping + $tax) * self::CARD_FEE, 2));
    }

    /** Who receives what from one wholesale order. The buyer pays import tax and duty separately. */
    public static function wholesaleSplit(float $product, float $freight, float $transport): array
    {
        $s = self::split($product, $freight, 0.0, $transport, self::wholesaleRate($product), self::FREIGHT_REFERRAL, 2 * self::WIRE_FEE);
        $deposit = round($s['total'] * self::DEPOSIT, 2);

        return $s + ['deposit' => $deposit, 'balance' => round($s['total'] - $deposit, 2)];
    }

    private static function split(float $product, float $shipping, float $tax, float $transport, float $rate, float $referralRate, float $fee): array
    {
        $commission = round($product * $rate, 2);
        $referral = round($shipping * $referralRate, 2);

        return [
            'product' => $product, 'shipping' => $shipping, 'tax' => $tax,
            'total' => round($product + $shipping + $tax, 2),
            'rate' => $rate, 'commission' => $commission, 'referral' => $referral, 'fee' => $fee, 'transport' => $transport,
            'supplier' => round($product - $commission - $transport, 2),
            'agent' => round($shipping - $referral, 2),
            'company' => round($commission + $referral - $fee, 2),
        ];
    }
}
