<?php

namespace App\Support;

/**
 * Sample wholesale data and the retail/wholesale comparison.
 * Businesses, orders and prices here are illustrative.
 */
class TradeDemo
{
    public const BUYER = 'Perera & Co Homeware Ltd';

    public const STAGES = [
        ['Quotation accepted', 'Price, quantity, lead time and delivery terms are fixed.'],
        ['Deposit paid', '30% by bank transfer against a proforma invoice.'],
        ['In production', 'The supplier makes the order and posts progress photos.'],
        ['Inspection and balance', 'We check the goods in Colombo. The buyer pays the other 70%.'],
        ['Export clearance', 'Commercial invoice, packing list, permits and customs declaration.'],
        ['Freight in transit', 'Air or sea freight with a waybill or bill of lading.'],
        ['Delivered', 'The buyer clears import, pays duty and import VAT, then checks the goods.'],
        ['Closed', 'The 14-day claim window ends and the last 10% goes to the supplier.'],
    ];

    public static function rfqs(): array
    {
        return [
            ['no' => 'RFQ-0009', 'buyer' => 'Southbank Gifts Pty Ltd', 'country' => 'AU', 'product' => 'batik-tote', 'qty' => 200, 'target' => 11.00, 'sent' => '11 Oct 2027', 'status' => 'Awaiting supplier', 'note' => 'Navy and natural only. Our own swing tag on each bag.', 'freight' => 'Air', 'quote' => null],
            ['no' => 'RFQ-0008', 'buyer' => self::BUYER, 'country' => 'GB', 'product' => 'ceylon-cinnamon-quills', 'qty' => 400, 'target' => 8.50, 'sent' => '10 Oct 2027', 'status' => 'Awaiting supplier', 'note' => 'UK label in English with batch number and best-before date.', 'freight' => 'Sea', 'quote' => null],
            ['no' => 'RFQ-0006', 'buyer' => self::BUYER, 'country' => 'GB', 'product' => 'batik-cushion-covers', 'qty' => 150, 'target' => 15.00, 'sent' => '6 Oct 2027', 'status' => 'Awaiting buyer', 'note' => 'Three colourways, 50 of each.', 'freight' => 'Air',
                'quote' => ['unit' => 15.50, 'freight' => 260.00, 'transport' => 24.00, 'lead' => 45, 'until' => '26 Oct 2027', 'message' => 'We can do 50 of each colour. $15.50 is our best price at this quantity.']],
            ['no' => 'RFQ-0003', 'buyer' => self::BUYER, 'country' => 'GB', 'product' => 'handloom-table-runner', 'qty' => 300, 'target' => 11.00, 'sent' => '14 Sep 2027', 'status' => 'Order confirmed', 'note' => 'Indigo stripe only.', 'freight' => 'Air',
                'quote' => ['unit' => 11.40, 'freight' => 480.00, 'transport' => 60.00, 'lead' => 60, 'until' => '1 Oct 2027', 'message' => 'Agreed at $11.40 after two rounds.']],
        ];
    }

    public static function rfq(string $no): array
    {
        return collect(self::rfqs())->firstWhere('no', $no) ?? abort(404);
    }

    public static function orders(): array
    {
        return array_map(fn ($o) => $o + ['split' => Trade::wholesaleSplit(round($o['qty'] * $o['unit'], 2), $o['freight'], $o['transport'])], [
            ['no' => 'WS-0003', 'rfq' => null, 'buyer' => self::BUYER, 'country' => 'GB', 'city' => 'Manchester', 'maker' => 'highland-tea', 'product' => 'uva-black-tea', 'qty' => 500, 'unit' => 7.80, 'freight' => 390.00, 'transport' => 45.00, 'mode' => 'Sea, shared container', 'tracking' => 'Bill of lading CMB-UK-20931 (sample)', 'placed' => '2 Sep 2027', 'eta' => '8 Nov 2027', 'stage' => 5],
            ['no' => 'WS-0002', 'rfq' => null, 'buyer' => 'Southbank Gifts Pty Ltd', 'country' => 'AU', 'city' => 'Brisbane', 'maker' => 'weligama-lace', 'product' => 'beeralu-lace-mats', 'qty' => 50, 'unit' => 20.80, 'freight' => 140.00, 'transport' => 30.00, 'mode' => 'Air freight', 'tracking' => 'Given at dispatch', 'placed' => '4 Sep 2027', 'eta' => '29 Oct 2027', 'stage' => 3],
            ['no' => 'WS-0001', 'rfq' => 'RFQ-0003', 'buyer' => self::BUYER, 'country' => 'GB', 'city' => 'Manchester', 'maker' => 'kandy-batik', 'product' => 'handloom-table-runner', 'qty' => 300, 'unit' => 11.40, 'freight' => 480.00, 'transport' => 60.00, 'mode' => 'Air freight', 'tracking' => 'Given at dispatch', 'placed' => '24 Sep 2027', 'eta' => '6 Dec 2027', 'stage' => 2],
        ]);
    }

    public static function order(string $no): array
    {
        return collect(self::orders())->firstWhere('no', $no) ?? abort(404);
    }

    /** What the buyer has paid so far: the deposit, then the balance after inspection. */
    public static function paid(array $order): float
    {
        return $order['stage'] > 3 ? $order['split']['total'] : $order['split']['deposit'];
    }

    public static function buyers(): array
    {
        return [
            ['Southbank Gifts Pty Ltd', 'Brisbane, AU', 'Gift retailer', 'Company number ✓ · ABN ✓ · Address ✓ · Sanctions check ✓', 'Verified'],
            [self::BUYER, 'Manchester, GB', 'Homeware shop', 'Company number ✓ · VAT number ✓ · Address ✓ · Sanctions check ✓', 'Verified'],
            ['Northway Hospitality Supplies', 'Leeds, GB', 'Hotel supplier', 'Company number ✓ · VAT number does not match the company name', 'Pending review'],
            ['Blue Reef Trading', 'Dubai, AE', 'Importer', 'Trade licence uploaded · country not open yet', 'Pending review'],
        ];
    }

    /** [topic, retail, wholesale, shared part]. */
    public static function comparison(): array
    {
        return [
            ['Customers', 'People buying for themselves or as gifts', 'Verified shops, importers, distributors, hotels and corporate buyers', 'One account; a business profile is added to it'],
            ['Supplier requirements', 'Verified identity, bank account, sample products', 'The same, plus proof of capacity, lead time and any export permits', 'Verification, bank checks, Supply Agreement'],
            ['Product listings', 'Unit price, stock, photos, packed weight', 'The same listing, plus bulk prices, minimum quantity, lead time and carton size', 'One product record, one approval'],
            ['Pricing', 'Fixed price per item', 'Price drops with quantity, or is negotiated by quotation', 'USD prices, supplier paid in LKR'],
            ['Minimum quantity', '1 item', 'Set by the supplier; order total of at least $'.number_format(Trade::WHOLESALE_MIN_ORDER).' (assumption)', 'None'],
            ['Ordering', 'Cart, then checkout', 'Bulk order or request for quotation, then a proforma invoice', 'Order numbers, status history, messages'],
            ['Payment', 'Card through PayHere, paid in full', 'Bank transfer: 30% deposit, 70% after inspection', 'One ledger'],
            ['Shipping', 'Sri Lanka Post air parcel or courier', 'Air or sea freight, quoted for each order', 'Local collection and the Colombo warehouse'],
            ['Fulfilment', 'From stock; the supplier confirms within 48 hours', 'Often made to order; photos, inspection, then export', 'Handover photos, warehouse receipt, export documents'],
            ['Import tax and duty', 'UK VAT charged at checkout up to £135', 'The buyer is the importer and pays import VAT and duty', 'Destination rules table'],
            ['Customer support', 'Help centre, 14-day dispute window', 'Named contact, inspection report, 14-day claim window', 'One case system with evidence'],
            ['Commission', '18% of the product price', '10% under $2,000, 8% from $2,000, 6% from $10,000 (assumption)', 'One commission engine with a rate per channel'],
            ['Other revenue', '8% shipping referral, featured listings', '5% freight referral (assumption), paid inspection, supplier plans', 'Advertising and supplier plans'],
            ['Main costs', 'Card fees, finding customers, small-parcel support', 'Buyer checks, inspection, account management, bank charges', 'Hosting, compliance, finance'],
            ['Main risks', 'Chargebacks, high cost to win a customer, parcel damage', 'Large single losses, late production, quality claims, permits, exchange rate', 'Payment provider approval, export compliance'],
        ];
    }

    /** [feature, how it is handled]. */
    public static function shared(): array
    {
        return [
            'shared' => ['Accounts, sign-in and security', 'Supplier verification and bank checks', 'Product record, photos and compliance approval', 'Categories and export restrictions', 'Order record and status history', 'Payments ledger and weekly supplier payouts', 'Local transport and the Colombo warehouse', 'Cases, evidence, audit log and reports'],
            'separate' => ['Business buyer verification', 'Minimum quantities and quantity prices', 'Requests for quotation and negotiation', 'Proforma invoice, deposit and balance', 'Production updates and inspection', 'Freight quotes and freight documents', 'Commission rates and supplier release rules'],
        ];
    }
}
