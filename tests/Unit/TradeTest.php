<?php

namespace Tests\Unit;

use App\Support\Demo;
use App\Support\Trade;
use App\Support\TradeDemo;
use PHPUnit\Framework\TestCase;

class TradeTest extends TestCase
{
    public function test_retail_rules_reproduce_the_agreed_ct_0001_figures(): void
    {
        $s = Trade::retailSplit(60, 30, 0.20, 2.40);

        $this->assertSame([108.00, 18.00, 4.64, 46.80, 27.60, 8.56], [$s['total'], $s['tax'], $s['fee'], $s['supplier'], $s['agent'], $s['company']]);
    }

    public function test_every_wholesale_dollar_is_accounted_for(): void
    {
        foreach (TradeDemo::orders() as $o) {
            $s = $o['split'];
            $this->assertEqualsWithDelta($s['total'], $s['supplier'] + $s['agent'] + $s['transport'] + $s['fee'] + $s['company'], 0.001, $o['no']);
            $this->assertEqualsWithDelta($s['total'], $s['deposit'] + $s['balance'], 0.001, $o['no']);
            $this->assertGreaterThanOrEqual(Trade::WHOLESALE_MIN_ORDER, $s['product'], $o['no']);
        }
        $this->assertSame(237.60, TradeDemo::order('WS-0001')['split']['company']);
    }

    public function test_commission_steps_change_at_the_right_order_value(): void
    {
        $this->assertSame([0.10, 0.08, 0.08, 0.06], array_map(Trade::wholesaleRate(...), [1999.99, 2000.0, 9999.99, 10000.0]));
    }

    public function test_every_live_product_has_a_usable_wholesale_offer(): void
    {
        foreach (Demo::all()['products'] as $slug => $p) {
            $offer = Trade::offer($p);
            $this->assertSame($p['status'] === 'Live', $offer !== null, $slug);
            if (($offer['mode'] ?? null) !== 'open') {
                continue;
            }
            $this->assertNull(Trade::unitPrice($offer, $offer['moq'] - 1), $slug);
            $last = $p['price'];
            foreach ($offer['tiers'] as [$qty, $unit]) {
                $this->assertLessThan($last, $unit, $slug);
                $this->assertSame($unit, Trade::unitPrice($offer, $qty), $slug);
                $last = $unit;
            }
        }
    }

    public function test_sample_records_point_at_real_products_and_suppliers(): void
    {
        $demo = Demo::all();
        foreach ($demo['wholesale'] as $o) {
            $this->assertSame($o['maker'], $demo['products'][$o['product']]['maker'], $o['no']);
        }
        foreach ($demo['rfqs'] as $r) {
            $this->assertGreaterThanOrEqual(Trade::offer($demo['products'][$r['product']])['moq'], $r['qty'], $r['no']);
        }
    }
}
