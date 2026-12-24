<?php

namespace App\Support;

/**
 * Sample data for the clickable prototype.
 *
 * Every figure for order CT-0001 comes from documents D1–D12 (Kandy → Manchester,
 * $108 paid on 7 Sep 2027). Makers, customers, staff and the other orders are
 * illustrative. The prototype "today" is Tuesday 12 October 2027, the day of the
 * weekly batch that pays the maker for CT-0001.
 */
class Demo
{
    public const TODAY = 'Tue 12 Oct 2027';

    public const RATE_MID = 333.00;      // CBSL indicative, end-Nov 2026 (D1)

    public const RATE_BUY = 328.62;      // bank TT buying rate (D1, D4)

    private static ?array $data = null;

    public static function all(): array
    {
        return self::$data ??= self::build();
    }

    public static function product(string $slug): array
    {
        $p = self::all()['products'][$slug] ?? abort(404);

        return $p + ['slug' => $slug, 'maker_data' => self::all()['makers'][$p['maker']]];
    }

    public static function order(string $no): array
    {
        foreach (self::all()['orders'] as $o) {
            if ($o['no'] === $no) {
                return $o;
            }
        }
        abort(404);
    }

    public static function tone(?string $status): string
    {
        $s = strtolower((string) $status);

        return match (true) {
            str_contains($s, 'held'), str_contains($s, 'dispute'), str_contains($s, 'reject'),
            str_contains($s, 'blocked'), str_contains($s, 'critical'), str_contains($s, 'lost'),
            str_contains($s, 'damaged'), str_contains($s, 'chargeback'), str_contains($s, 'excluded'),
            str_contains($s, 'failed') => 'red',
            str_contains($s, 'pending'), str_contains($s, 'awaiting'), str_contains($s, 'delayed'),
            str_contains($s, 'requires'), str_contains($s, 'high'), str_contains($s, 'to verify'),
            str_contains($s, 'draft'), str_contains($s, 'review'), str_contains($s, 'expiring'),
            str_contains($s, 'not registered'), str_contains($s, 'below') => 'amber',
            str_contains($s, 'paid'), str_contains($s, 'complete'), str_contains($s, 'verified'),
            str_contains($s, 'live'), str_contains($s, 'available'), str_contains($s, 'good'),
            str_contains($s, 'delivered'), str_contains($s, 'allowed'), str_contains($s, 'approved'),
            str_contains($s, 'active'), str_contains($s, 'eligible'), str_contains($s, 'reconciled'),
            str_contains($s, 'confirmed'), str_contains($s, 'low') => 'green',
            str_contains($s, 'transit'), str_contains($s, 'dispatched'), str_contains($s, 'scheduled'),
            str_contains($s, 'received'), str_contains($s, 'booked'), str_contains($s, 'collected'),
            str_contains($s, 'designed'), str_contains($s, 'medium'), str_contains($s, 'phase'), str_contains($s, 'soon') => 'blue',
            default => 'gray',
        };
    }

    /** Sidebar navigation per portal: [label, route path, icon]. */
    public static function nav(string $portal): array
    {
        return [
            'account' => [
                'Overview' => [['Dashboard', '/account', 'home']],
                'Retail' => [['Shopping cart', '/shop/cart', 'cart'], ['My orders', '/account/orders', 'box'], ['Track CT-0001', '/account/orders/CT-0001', 'map'], ['Refund requests', '/account/refunds', 'undo'], ['My reviews', '/account/reviews', 'star']],
                'Wholesale' => [['Bulk cart', '/wholesale/cart', 'cart'], ['Wholesale orders', '/account/wholesale', 'building'], ['Quotations', '/account/rfqs', 'quote'], ['Business profile', '/account/business', 'shield']],
                'Account' => [['Payments', '/account/payments', 'wallet'], ['Profile & addresses', '/account/profile', 'user'], ['Notifications & help', '/account/support', 'bell']],
            ],
            'maker' => [
                'Overview' => [['Dashboard', '/maker', 'home']],
                'Retail' => [['Retail orders', '/maker/orders', 'box'], ['Transport booking', '/maker/transport', 'truck'], ['Handover evidence', '/maker/handover', 'camera']],
                'Wholesale' => [['Wholesale orders', '/maker/wholesale', 'building'], ['Quotation requests', '/maker/rfqs', 'quote']],
                'Catalogue' => [['Products & stock', '/maker/products', 'tag'], ['Retail & wholesale settings', '/maker/selling', 'cog'], ['Add product', '/maker/products/create', 'plus'], ['Where it can ship', '/maker/eligibility', 'globe']],
                'Money' => [['Sales report', '/maker/reports', 'chart'], ['Earnings & commission', '/maker/earnings', 'wallet'], ['Payout history', '/maker/payouts', 'receipt'], ['Disputes & refunds', '/maker/disputes', 'alert']],
                'Account' => [['Verification', '/maker/verification', 'shield'], ['Business profile', '/maker/profile', 'user'], ['Bank account', '/maker/bank', 'bank']],
            ],
            'agent' => [
                'Overview' => [['Dashboard', '/agent', 'home']],
                'Warehouse' => [['Incoming shipments', '/agent/incoming', 'inbox'], ['Warehouse receipt', '/agent/receipt', 'scale'], ['Export documents', '/agent/documents', 'file'], ['Dispatch & tracking', '/agent/dispatch', 'plane']],
                'Pricing' => [['Rate cards', '/agent/rates', 'table'], ['Quotation queue', '/agent/quotes', 'quote'], ['Services & destinations', '/agent/services', 'globe']],
                'Account' => [['Financials', '/agent/financials', 'wallet'], ['Company & warehouses', '/agent/company', 'building'], ['Verification', '/agent/verification', 'shield']],
            ],
            'driver' => [
                'Work' => [['Jobs', '/driver', 'truck'], ['Collection', '/driver/collect', 'camera'], ['Warehouse delivery', '/driver/deliver', 'check']],
                'Account' => [['Earnings', '/driver/earnings', 'wallet'], ['Service areas', '/driver/areas', 'map'], ['Bank details', '/driver/bank', 'bank'], ['Verification', '/driver/verification', 'shield']],
            ],
            'admin' => [
                'Overview' => [['Dashboard', '/admin', 'home'], ['Retail vs wholesale', '/admin/business-model', 'scale'], ['Retail orders', '/admin/orders', 'box'], ['CT-0001 detail', '/admin/orders/CT-0001', 'map']],
                'Wholesale' => [['Wholesale orders', '/admin/wholesale', 'building'], ['Quotation requests', '/admin/rfqs', 'quote'], ['Business buyers', '/admin/buyers', 'user']],
                'Operations' => [['Verification queues', '/admin/verification', 'shield'], ['Shipping & freight', '/admin/shipments', 'plane'], ['Refunds, disputes, chargebacks', '/admin/cases', 'alert']],
                'Compliance' => [['Product approval', '/admin/products', 'tag'], ['Categories', '/admin/categories', 'list'], ['Countries & eligibility', '/admin/eligibility', 'globe'], ['Fraud monitoring', '/admin/fraud', 'eye']],
                'Finance' => [['Payments & ledger', '/admin/ledger', 'book'], ['Settlements', '/admin/settlements', 'wallet'], ['Commission & fees', '/admin/commission', 'percent'], ['Tax', '/admin/tax', 'receipt'], ['Reports', '/admin/reports', 'chart']],
                'Governance' => [['Audit log', '/admin/audit', 'list'], ['Risk register', '/admin/risks', 'flag'], ['Launch roadmap', '/admin/roadmap', 'route'], ['Configuration & support', '/admin/config', 'cog']],
            ],
        ][$portal] ?? [];
    }

    private static function build(): array
    {
        $makers = [
            'kandy-batik' => ['name' => 'Kandy Batik Studio', 'district' => 'Kandy', 'craft' => 'Batik & handloom', 'artisans' => 2, 'since' => 2014, 'rating' => 4.9, 'reviews' => 18, 'status' => 'Verified', 'pattern' => 'batik',
                'story' => 'Two artisans hand-wax and dye cotton in a home workshop in the hills above Kandy. Each piece is drawn freehand, waxed in layers and dyed up to five times.'],
            'weligama-lace' => ['name' => 'Weligama Beeralu Lace Collective', 'district' => 'Matara', 'craft' => 'Beeralu lace', 'artisans' => 9, 'since' => 2009, 'rating' => 4.8, 'reviews' => 11, 'status' => 'Verified', 'pattern' => 'lace',
                'story' => 'Nine women on the southern coast make bobbin lace using beeralu bobbins and patterns handed down for four generations.'],
            'pilimathalawa-brass' => ['name' => 'Pilimathalawa Brassworks', 'district' => 'Kandy', 'craft' => 'Brass & metalware', 'artisans' => 4, 'since' => 1998, 'rating' => 4.7, 'reviews' => 9, 'status' => 'Verified', 'pattern' => 'brass',
                'story' => 'A family foundry casting traditional lamps and figures by the lost-wax method in the brass village of Pilimathalawa.'],
            'molagoda-clay' => ['name' => 'Molagoda Clay House', 'district' => 'Kegalle', 'craft' => 'Pottery', 'artisans' => 3, 'since' => 2011, 'rating' => 4.6, 'reviews' => 6, 'status' => 'Verified', 'pattern' => 'clay',
                'story' => 'Wheel-thrown terracotta from the roadside pottery village of Molagoda, fired in a wood kiln.'],
            'dumbara-weavers' => ['name' => 'Dumbara Weavers Co-op', 'district' => 'Kandy', 'craft' => 'Fibre mats', 'artisans' => 6, 'since' => 2016, 'rating' => 4.8, 'reviews' => 7, 'status' => 'Verified', 'pattern' => 'fibre',
                'story' => 'Dumbara mats woven from hana fibre in geometric motifs, made by a co-operative of weavers in the Dumbara valley.'],
            'jaffna-palmyrah' => ['name' => 'Jaffna Palmyrah Crafts', 'district' => 'Jaffna', 'craft' => 'Palmyrah fibre', 'artisans' => 5, 'since' => 2018, 'rating' => 4.7, 'reviews' => 4, 'status' => 'Verified', 'pattern' => 'palm',
                'story' => 'Baskets and boxes plaited from palmyrah leaf and dyed with natural colours in the Jaffna peninsula.'],
            'galle-handloom' => ['name' => 'Galle Handloom House', 'district' => 'Galle', 'craft' => 'Handloom textiles', 'artisans' => 4, 'since' => 2012, 'rating' => 4.8, 'reviews' => 8, 'status' => 'Verified', 'pattern' => 'stripes',
                'story' => 'Cotton handloom woven on wooden pit looms in a small studio outside Galle Fort.'],
        ];
        $makers += Catalog::makers();
        $makers = array_map(fn ($m) => $m + ['type' => 'Maker'], $makers);

        $products = [
            'batik-wall-hanging' => ['name' => 'Hand-waxed cotton batik wall hanging', 'maker' => 'kandy-batik', 'category' => 'Batik', 'price' => 42.00, 'weight' => 520, 'dims' => '90 × 60 cm', 'materials' => ['Cotton', 'Wax-resist dyes'], 'stock' => 3, 'status' => 'Live', 'pattern' => 'batik', 'ships' => ['GB' => true, 'AU' => true], 'ct' => true,
                'desc' => 'A peacock-and-lotus wall hanging drawn freehand, waxed in layers and dyed five times. Unframed, with a sleeve for a hanging rod.'],
            'handloom-table-runner' => ['name' => 'Handloom cotton table runner', 'maker' => 'kandy-batik', 'category' => 'Handloom', 'price' => 18.00, 'weight' => 260, 'dims' => '180 × 35 cm', 'materials' => ['Cotton'], 'stock' => 7, 'status' => 'Live', 'pattern' => 'stripes', 'ships' => ['GB' => true, 'AU' => true], 'ct' => true,
                'desc' => 'A striped runner woven on a pit loom in indigo, madder and natural cotton. Machine-washable at 30 °C.'],
            'beeralu-lace-mats' => ['name' => 'Beeralu lace table mats (set of 4)', 'maker' => 'weligama-lace', 'category' => 'Beeralu lace', 'price' => 26.00, 'weight' => 180, 'dims' => '30 cm diameter', 'materials' => ['Cotton thread'], 'stock' => 5, 'status' => 'Live', 'pattern' => 'lace', 'ships' => ['GB' => true, 'AU' => true],
                'desc' => 'Four round mats in a traditional pinwheel pattern, worked on a pillow with up to 40 wooden bobbins.'],
            'brass-oil-lamp' => ['name' => 'Brass pahana oil lamp', 'maker' => 'pilimathalawa-brass', 'category' => 'Brass & metalware', 'price' => 38.00, 'weight' => 780, 'dims' => '24 cm tall', 'materials' => ['Brass'], 'stock' => 4, 'status' => 'Live', 'pattern' => 'brass', 'ships' => ['GB' => true, 'AU' => true],
                'desc' => 'A five-wick standing lamp cast by the lost-wax method and hand-polished. Lit at Vesak, weddings and New Year.'],
            'brass-elephant' => ['name' => 'Brass elephant figurine', 'maker' => 'pilimathalawa-brass', 'category' => 'Brass & metalware', 'price' => 45.00, 'weight' => 900, 'dims' => '15 cm long', 'materials' => ['Brass'], 'stock' => 2, 'status' => 'Live', 'pattern' => 'brass', 'ships' => ['GB' => true, 'AU' => true],
                'desc' => 'A ceremonial perahera elephant with an engraved caparison.'],
            'terracotta-vase' => ['name' => 'Wheel-thrown terracotta vase', 'maker' => 'molagoda-clay', 'category' => 'Pottery', 'price' => 29.00, 'weight' => 640, 'dims' => '28 cm tall', 'materials' => ['Terracotta clay'], 'stock' => 6, 'status' => 'Live', 'pattern' => 'clay', 'ships' => ['GB' => true, 'AU' => true],
                'desc' => 'Burnished red clay with an incised band. Double-boxed for posting.'],
            'dumbara-mat' => ['name' => 'Dumbara hana-fibre mat', 'maker' => 'dumbara-weavers', 'category' => 'Fibre crafts', 'price' => 34.00, 'weight' => 700, 'dims' => '120 × 60 cm', 'materials' => ['Hana (sisal) fibre', 'Natural dyes'], 'stock' => 4, 'status' => 'Live', 'pattern' => 'fibre', 'ships' => ['GB' => true, 'AU' => true],
                'desc' => 'A Dumbara mat in red, black and natural with a lion-and-swan border.'],
            'palmyrah-basket' => ['name' => 'Palmyrah leaf storage basket', 'maker' => 'jaffna-palmyrah', 'category' => 'Fibre crafts', 'price' => 19.00, 'weight' => 300, 'dims' => '25 cm diameter', 'materials' => ['Palmyrah leaf', 'Natural dyes'], 'stock' => 9, 'status' => 'Live', 'pattern' => 'palm', 'ships' => ['GB' => true, 'AU' => true],
                'desc' => 'A lidded basket plaited from sun-dried palmyrah leaf.'],
            'batik-silk-scarf' => ['name' => 'Batik cotton-silk scarf', 'maker' => 'kandy-batik', 'category' => 'Batik', 'price' => 32.00, 'weight' => 120, 'dims' => '180 × 50 cm', 'materials' => ['Cotton', 'Silk', 'Wax-resist dyes'], 'stock' => 5, 'status' => 'Live', 'pattern' => 'batik2', 'ships' => ['GB' => true, 'AU' => true],
                'desc' => 'A lightweight scarf with a frangipani motif.'],
            'handloom-sarong' => ['name' => 'Handloom cotton sarong', 'maker' => 'galle-handloom', 'category' => 'Handloom', 'price' => 24.00, 'weight' => 350, 'dims' => '200 × 115 cm', 'materials' => ['Cotton'], 'stock' => 8, 'status' => 'Live', 'pattern' => 'stripes2', 'ships' => ['GB' => true, 'AU' => true],
                'desc' => 'A checked sarong woven in Galle.'],
            'handmade-paper-journal' => ['name' => 'Handmade paper journal', 'maker' => 'jaffna-palmyrah', 'category' => 'Paper crafts', 'price' => 12.00, 'weight' => 220, 'dims' => 'A5, 120 pages', 'materials' => ['Recycled cotton paper', 'Palmyrah cover'], 'stock' => 12, 'status' => 'Pending approval', 'pattern' => 'paper', 'ships' => ['GB' => true, 'AU' => true],
                'desc' => 'Deckle-edged pages bound in a woven palmyrah cover.'],
            'kolam-mask' => ['name' => 'Carved kolam mask', 'maker' => 'pilimathalawa-brass', 'category' => 'Wood carving', 'price' => 55.00, 'weight' => 400, 'dims' => '30 cm', 'materials' => ['Kaduru wood'], 'stock' => 1, 'status' => 'Blocked', 'pattern' => 'wood', 'ships' => ['GB' => false, 'AU' => false],
                'desc' => 'Blocked at listing: timber items need a Forest Department export permit and are excluded at launch (D1, D6).'],
        ];
        $products = Catalog::withPhotos(Catalog::products($products));
        foreach ($makers as $slug => $m) {
            $makers[$slug]['photos'] = array_slice(array_values(array_filter(array_column(array_filter($products, fn ($p) => $p['maker'] === $slug), 'photo'))), 0, 4);
            $makers[$slug]['photo'] = $makers[$slug]['photos'][0] ?? null;
        }

        // Order CT-0001, the reference order (D1–D12)
        $ct0001 = [
            'no' => 'CT-0001', 'customer' => 'A. Perera', 'city' => 'Manchester', 'country' => 'GB', 'maker' => 'Kandy Batik Studio',
            'items' => [['batik-wall-hanging', 1, 42.00], ['handloom-table-runner', 1, 18.00]],
            'product' => 60.00, 'shipping' => 30.00, 'tax' => 18.00, 'total' => 108.00, 'fee' => 4.64,
            'status' => 'Completed', 'placed' => '7 Sep 2027', 'next' => 'Maker paid in today’s batch', 'flag' => null,
            'weight' => '0.95 kg declared · 0.96 kg measured', 'carton' => '35 × 25 × 6 cm',
        ];

        $orders = [
            $ct0001,
            ['no' => 'CT-0014', 'customer' => 'S. Rajan', 'city' => 'Melbourne', 'country' => 'AU', 'maker' => 'Weligama Beeralu Lace Collective', 'product' => 52.00, 'shipping' => 20.00, 'tax' => 0, 'total' => 72.00, 'status' => 'Delivered', 'placed' => '21 Sep 2027', 'next' => 'Dispute window closes 20 Oct', 'flag' => null],
            ['no' => 'CT-0019', 'customer' => 'K. Fernando', 'city' => 'London', 'country' => 'GB', 'maker' => 'Pilimathalawa Brassworks', 'product' => 76.00, 'shipping' => 30.00, 'tax' => 21.20, 'total' => 127.20, 'status' => 'Disputed', 'placed' => '24 Sep 2027', 'next' => 'Evidence review', 'flag' => 'Dispute opened 9 Oct: dented lamp base'],
            ['no' => 'CT-0027', 'customer' => 'M. Silva', 'city' => 'Birmingham', 'country' => 'GB', 'maker' => 'Dumbara Weavers Co-op', 'product' => 68.00, 'shipping' => 34.50, 'tax' => 20.50, 'total' => 123.00, 'status' => 'Delayed', 'placed' => '29 Sep 2027', 'next' => 'Chase carrier', 'flag' => 'No tracking event for 7 days'],
            ['no' => 'CT-0031', 'customer' => 'J. Thomas', 'city' => 'Leeds', 'country' => 'GB', 'maker' => 'Galle Handloom House', 'product' => 48.00, 'shipping' => 30.00, 'tax' => 15.60, 'total' => 93.60, 'status' => 'Awaiting customer', 'placed' => '4 Oct 2027', 'next' => 'Customer to approve extra postage', 'flag' => 'Weighed 1.60 kg: next 500 g step'],
            ['no' => 'CT-0033', 'customer' => 'P. Nadarajah', 'city' => 'Brisbane', 'country' => 'AU', 'maker' => 'Kandy Batik Studio', 'product' => 84.00, 'shipping' => 20.00, 'tax' => 0, 'total' => 104.00, 'status' => 'Internationally dispatched', 'placed' => '5 Oct 2027', 'next' => 'Delivery', 'flag' => null],
            ['no' => 'CT-0036', 'customer' => 'R. Kumar', 'city' => 'Glasgow', 'country' => 'GB', 'maker' => 'Jaffna Palmyrah Crafts', 'product' => 38.00, 'shipping' => 25.50, 'tax' => 12.70, 'total' => 76.20, 'status' => 'Warehouse received', 'placed' => '6 Oct 2027', 'next' => 'Export documents', 'flag' => null],
            ['no' => 'CT-0038', 'customer' => 'H. Wijesinghe', 'city' => 'Manchester', 'country' => 'GB', 'maker' => 'Molagoda Clay House', 'product' => 29.00, 'shipping' => 25.50, 'tax' => 10.90, 'total' => 65.40, 'status' => 'Transport booked', 'placed' => '9 Oct 2027', 'next' => 'Pickup Wed 13 Oct', 'flag' => null],
            ['no' => 'CT-0040', 'customer' => 'D. Mendis', 'city' => 'Sydney', 'country' => 'AU', 'maker' => 'Pilimathalawa Brassworks', 'product' => 38.00, 'shipping' => 20.00, 'tax' => 0, 'total' => 58.00, 'status' => 'Payment confirmed', 'placed' => '11 Oct 2027', 'next' => 'Maker to accept (48 h)', 'flag' => null],
            ['no' => 'CT-0041', 'customer' => 'L. Gunawardena', 'city' => 'Bristol', 'country' => 'GB', 'maker' => 'Kandy Batik Studio', 'product' => 32.00, 'shipping' => 25.50, 'tax' => 11.50, 'total' => 69.00, 'status' => 'Pending payment', 'placed' => '12 Oct 2027', 'next' => 'Awaiting PayHere webhook', 'flag' => null],
        ];

        // The 39-step workflow as CT-0001 lived it (D2, D8)
        $timeline = [
            ['date' => 'Tue 7 Sep, 21:14', 'status' => 'Payment confirmed', 'by' => 'PayHere webhook', 'note' => '$108.00 captured; fee $4.64; allocations recorded (must total $108.00)', 'money' => 'Deposit $90 · VAT payable $18 · fee $4.64', 'steps' => '15–17'],
            ['date' => 'Tue 7 Sep', 'status' => 'Shipping quote confirmed', 'by' => 'System', 'note' => 'Sri Lanka Post air parcel to GB, 1 kg step, quote locked 48 h', 'money' => null, 'steps' => '11–12'],
            ['date' => 'Wed 8 Sep, 09:30', 'status' => 'Supplier confirmed', 'by' => 'Maker', 'note' => 'Both items in stock; packing guide opened', 'money' => null, 'steps' => '18'],
            ['date' => 'Wed 8 Sep, 09:40', 'status' => 'Transport booked', 'by' => 'Maker', 'note' => 'Kandy Hill Couriers, LKR 800 (about $2.40) approved; earnings preview $46.80', 'money' => 'Transport payable LKR 800 pending', 'steps' => '19–21'],
            ['date' => 'Thu 9 Sep, 10:05', 'status' => 'Goods collected', 'by' => 'Transporter', 'note' => '1 carton, 0.95 kg, 4 photos, maker signature', 'money' => null, 'steps' => '22'],
            ['date' => 'Fri 10 Sep, 14:20', 'status' => 'Warehouse received', 'by' => 'Shipping agent', 'note' => 'Weighed 0.96 kg (within tolerance), good condition, 2 photos. Title passes to the company (Option B)', 'money' => 'Maker payable $46.80 pending · transport available', 'steps' => '23–25'],
            ['date' => 'Fri 10 – Mon 13 Sep', 'status' => 'Customs cleared (export)', 'by' => 'Agent / CHA', 'note' => 'Commercial invoice, CN23 postal customs form, export declaration lodged for the company', 'money' => null, 'steps' => '27–28'],
            ['date' => 'Mon 13 Sep', 'status' => 'Internationally dispatched', 'by' => 'Shipping agent', 'note' => 'Lodged with Sri Lanka Post, tracking RR 482 113 905 LK', 'money' => 'Agent payable $27.60 available', 'steps' => '29'],
            ['date' => 'Tue 14 Sep', 'status' => 'Weekly batch paid', 'by' => 'Finance + Finance lead', 'note' => 'Transporter LKR 800 and agent LKR 9,070 (at Rs. 328.62)', 'money' => '$30.03 paid out', 'steps' => '35–36'],
            ['date' => '14–21 Sep', 'status' => 'In transit', 'by' => 'Carrier feed', 'note' => 'Departed Colombo → arrived UK → out for delivery', 'money' => null, 'steps' => '30'],
            ['date' => 'Wed 22 Sep', 'status' => 'Delivered', 'by' => 'Royal Mail scan', 'note' => 'Proof of delivery recorded; 14-day dispute window starts', 'money' => null, 'steps' => '31–32'],
            ['date' => 'Thu 23 Sep', 'status' => 'Customer confirmation pending', 'by' => 'Customer', 'note' => 'Customer tapped “All good” and left a review. Window still runs.', 'money' => null, 'steps' => '33'],
            ['date' => 'Wed 6 Oct', 'status' => 'Completed', 'by' => 'System', 'note' => 'Window closed with no dispute. Revenue recognised.', 'money' => 'Maker $46.80 → available', 'steps' => '34, 38'],
            ['date' => 'Tue 12 Oct', 'status' => 'Maker payout scheduled', 'by' => 'Finance', 'note' => '$46.80 × Rs. 328.62 = LKR 15,379 in today’s batch', 'money' => 'Company margin $8.53 after FX', 'steps' => '37, 39'],
        ];

        // Double-entry ledger for CT-0001 (D4)
        $ledger = [
            ['7 Sep', 'Customer pays', 'Gateway receivable', 'Customer deposits', 90.00, ''],
            ['7 Sep', 'UK VAT collected', 'Gateway receivable', 'UK VAT payable', 18.00, ''],
            ['7 Sep', 'Gateway fee', 'Payment fees', 'Gateway receivable', 4.64, ''],
            ['9 Sep', 'PayHere settles', 'Bank – USD', 'Gateway receivable', 103.36, ''],
            ['10 Sep', 'Warehouse receipt: item bought from maker', 'Goods in transit', 'Maker payable – pending', 46.80, ''],
            ['10 Sep', 'Warehouse receipt: local transport earned', 'Goods in transit', 'Transport payable – available', 2.40, 'LKR 800 at Rs. 333'],
            ['13 Sep', 'Dispatch: postage and handling bought', 'Shipping cost', 'Agent payable – available', 27.60, ''],
            ['14 Sep', 'Batch: transport paid', 'Transport payable', 'Bank – USD', 2.40, 'LKR 800 cost $2.43 at Rs. 328.62'],
            ['14 Sep', 'Exchange difference', 'FX loss', 'Bank – USD', 0.03, ''],
            ['14 Sep', 'Batch: agent paid', 'Agent payable', 'Bank – USD', 27.60, 'LKR 9,070 at Rs. 328.62'],
            ['6 Oct', 'Order completes', 'Customer deposits', 'Product revenue / Shipping revenue', 90.00, '60.00 / 30.00'],
            ['6 Oct', 'Cost of item recognised', 'Cost of goods sold', 'Goods in transit', 49.20, ''],
            ['6 Oct', 'Maker released', 'Maker payable – pending', 'Maker payable – available', 46.80, ''],
            ['12 Oct', 'Batch: maker paid', 'Maker payable – available', 'Bank – USD', 46.80, 'LKR 15,379 at Rs. 328.62'],
            ['VAT quarter', 'VAT paid to HMRC', 'UK VAT payable', 'Bank', 18.00, 'Paid in GBP'],
        ];

        $allocations = [
            ['product', 'Supplier (Kandy Batik Studio)', 6000],
            ['shipping', 'Shipping agent', 3000],
            ['tax', 'HMRC (UK VAT)', 1800],
            ['fee', 'PayHere', 464],
            ['commission', 'Platform', 1080],
            ['referral', 'Platform', 240],
            ['transport', 'Transport provider', 240],
        ];

        // 12 Oct payout batch (D4 rules: available only, $10 minimum, builder ≠ approver)
        $batch = [
            ['payee' => 'Kandy Batik Studio', 'type' => 'Maker', 'orders' => 'CT-0001', 'usd' => 46.80, 'lkr' => 15379, 'state' => 'Available'],
            ['payee' => 'Lanka Parcel Agents', 'type' => 'Shipping agent', 'orders' => 'CT-0033, CT-0029, CT-0030', 'usd' => 64.40, 'lkr' => 21163, 'state' => 'Available'],
            ['payee' => 'Southern Express Transport', 'type' => 'Transporter', 'orders' => 'CT-0036', 'usd' => 7.30, 'lkr' => 2400, 'state' => 'Available'],
            ['payee' => 'Kandy Hill Couriers', 'type' => 'Transporter', 'orders' => 'CT-0033, CT-0034', 'usd' => 4.87, 'lkr' => 1600, 'state' => 'Available'],
            ['payee' => 'Weligama Beeralu Lace Collective', 'type' => 'Maker', 'orders' => 'CT-0006', 'usd' => 38.14, 'lkr' => 12534, 'state' => 'Available'],
            ['payee' => 'Pilimathalawa Brassworks', 'type' => 'Maker', 'orders' => 'CT-0019', 'usd' => 59.92, 'lkr' => 19691, 'state' => 'Held — Dispute open'],
            ['payee' => 'Molagoda Clay House', 'type' => 'Maker', 'orders' => 'CT-0011', 'usd' => 21.38, 'lkr' => 7026, 'state' => 'Held — Bank details changed 11 Oct (until 14 Oct)'],
        ];

        $makerEarnings = [
            ['CT-0001', '7 Sep', 60.00, 10.80, 2.40, 46.80, 'Scheduled · today’s batch'],
            ['CT-0009', '15 Sep', 42.00, 7.56, 2.40, 32.04, 'Paid 5 Oct'],
            ['CT-0033', '5 Oct', 84.00, 15.12, 2.40, 66.48, 'Pending · in transit'],
            ['CT-0041', '12 Oct', 32.00, 5.76, null, null, 'Awaiting payment'],
        ];

        $rates = [
            ['GB', 'Air parcel', '0–500 g', 6650, 25.50],
            ['GB', 'Air parcel', '501–1,000 g', 8160, 30.00],
            ['GB', 'Air parcel', '1,001–1,500 g', 9670, 34.50],
            ['GB', 'Air parcel', '1,501–2,000 g', 11180, 39.00],
            ['AU', 'Air parcel', '501–1,000 g', 5810, 20.00],
            ['AU', 'Air parcel', 'other steps', null, null],
        ];

        $risks = [
            [1, 'PayHere refuses or restricts the account', 'M', 'H/H/M', 'Critical', 'Apply early with Option B; start on PLUS; keep PayPal as a second route', 'Founder', 'Requires payment-provider confirmation'],
            [2, 'Collecting into the company account and redistributing is unlawful (Option A)', 'H', 'H/M/H', 'Critical', 'Launch on Option B; use A only with an opinion', 'Lawyer', 'Requires legal advice'],
            [3, 'Money-transfer (MVTS) registration applies to the platform', 'M', 'H/M/H', 'Critical', 'No third-party funds held under Option B', 'Lawyer', 'Requires legal advice'],
            [4, 'USD settlement and conversion rules', 'M', 'M/M/M', 'High', 'Seylan USD account; monthly conversion by the 10th', 'Finance', 'Requires bank confirmation'],
            [5, 'Refunds and chargebacks above 1%', 'M', 'M/M/L', 'High', '3-D Secure; evidence packs; 1% reserve', 'Finance', 'Requires payment-provider confirmation'],
            [6, 'Maker payouts late', 'M', 'L/M/L', 'Medium', 'Weekly batches; payout status visible', 'Finance', 'Designed but not implemented'],
            [7, 'Paying transport before final delivery not allowed', 'M', 'L/M/M', 'Medium', 'Option B makes it a vendor payment', 'Lawyer', 'Requires legal advice'],
            [8, 'Shipping agent settlement disputes', 'L', 'M/M/L', 'Medium', 'Dispatch milestone with tracking; signed rate cards', 'Operations', 'Designed but not implemented'],
            [9, 'Exporter-of-record duties unclear for postal parcels', 'M', 'M/H/H', 'High', 'Company is exporter; CHA or agent declares', 'Operations', 'Requires customs or export advice'],
            [10, 'Declarant not properly authorised', 'M', 'L/H/M', 'High', 'Registered exporter’s proxy', 'Operations', 'Requires customs or export advice'],
            [11, 'Product banned or permit-only', 'M', 'M/M/H', 'High', 'Eligibility rules; no timber or wildlife items at launch', 'Compliance', 'Requires customs or export advice'],
            [12, 'Damage and loss liability disputes', 'M', 'M/M/M', 'High', 'Custody photos; liability caps; insurance', 'Operations', 'Requires legal advice'],
            [13, 'Insurance missing or too costly', 'M', 'H/L/M', 'High', 'Cargo, goods-in-transit and liability quotes before launch', 'Founder', 'Designed but not implemented'],
            [14, 'Disputes overwhelm support', 'M', 'M/M/L', 'Medium', 'Clear policy; evidence-first decisions', 'Operations', 'Designed but not implemented'],
            [15, 'Maker fraud (fake goods or accounts)', 'M', 'M/M/M', 'High', 'NIC checks; bank-name match; first-order holds', 'Compliance', 'Designed but not implemented'],
            [16, 'Logistics partner insolvency', 'L', 'M/H/L', 'Medium', 'Two providers per route; pay on milestones', 'Operations', 'Designed but not implemented'],
            [17, 'UK VAT or Australian GST obligations missed', 'H', 'M/L/H', 'High', 'Register for UK VAT before first UK sale; track A$75,000', 'Finance', 'Requires tax advice'],
            [18, 'Data protection breach or non-compliance', 'M', 'M/L/H', 'High', 'PDPA programme before 1 Jan 2027 duties; DPO; impact assessment', 'Tech lead', 'Requires legal advice'],
            [19, 'Cyber-attack or account takeover', 'M', 'H/H/M', 'High', 'Two-factor; penetration test; backups', 'Tech lead', 'Designed but not implemented'],
            [20, 'Too few buyers or sellers', 'H', 'H/M/L', 'Critical', 'Two craft clusters; demand test first', 'Founder', 'Requires market testing'],
            [21, 'Postal or courier price rises', 'M', 'M/L/L', 'Medium', 'Rate cards with validity dates; locked quotes', 'Operations', 'Designed but not implemented'],
            [22, 'Weight and size discrepancies', 'M', 'L/M/L', 'Low', 'Weigh at pickup; tolerance; customer approval', 'Operations', 'Designed but not implemented'],
            [23, 'Delivery delays', 'M', 'L/M/L', 'Medium', 'Transit ranges; delay alerts', 'Operations', 'Designed but not implemented'],
            [24, 'Customer acquisition cost too high', 'H', 'H/L/L', 'Critical', 'Diaspora channels; referrals; larger baskets', 'Founder', 'Requires market testing'],
            [25, 'Working capital runs out', 'M', 'H/M/L', 'High', 'Two tranches; restricted customer float', 'Founder', 'Designed but not implemented'],
            // Wholesale phase
            [26, 'Wholesale buyer cancels after production starts', 'M', 'H/M/M', 'High', '30% deposit before production; verified buyers only; cancellation terms in the contract', 'Operations', 'Requires legal advice'],
            [27, 'Bulk order fails quality inspection or is late', 'M', 'H/H/M', 'High', 'Capacity check, approved sample, progress photos, inspection before the balance is paid', 'Operations', 'Designed but not implemented'],
            [28, 'Large orders exceed the card payment limit', 'H', 'M/M/L', 'High', 'Bank transfer for wholesale; confirm charges and limits with the bank', 'Finance', 'Requires bank confirmation'],
            [29, 'Freight cost rises after a quotation', 'M', 'M/L/L', 'Medium', 'Quotation expiry date; freight re-quoted if production runs late', 'Operations', 'Designed but not implemented'],
            [30, 'Branded goods exported without permission', 'M', 'H/M/H', 'High', 'Branded electronics by quotation only, with proof of permission', 'Compliance', 'Requires legal advice'],
            [31, 'Wholesale work delays the retail launch', 'M', 'H/M/L', 'High', 'Wholesale stays switched off until Gate 3', 'Founder', 'Designed but not implemented'],
        ];

        $kpis = [
            ['Orders a month', 'Completed orders', '80 by the third month after launch', '41 in September', 'amber'],
            ['Product value per order', 'Product total ÷ orders', '≥ $60', '$57.40', 'amber'],
            ['Net take rate', 'Net revenue ÷ GMV', '≥ 14%', '14.6%', 'green'],
            ['Cost per new customer', 'Marketing ÷ new paying customers', '≤ $22', '$24.10', 'red'],
            ['Repeat share', 'Orders from returning customers', '≥ 20%', '7%', 'amber'],
            ['On-time delivery', 'Delivered within the promised range', '≥ 90%', '92%', 'green'],
            ['Damage and loss rate', 'Claims ÷ orders', '≤ 2%', '2.4%', 'red'],
            ['Dispute / chargeback rate', 'Cases ÷ orders', '≤ 3% / ≤ 0.5%', '2.4% / 0%', 'green'],
            ['Maker activation', 'Verified makers with a sale within 60 days', '≥ 50%', '47%', 'amber'],
            ['Payout accuracy', 'Payout lines without correction', '100%', '100%', 'green'],
        ];

        $destinations = [
            ['GB', 'United Kingdom', 'Active', 'UK VAT 20%', 'Seller/marketplace collects VAT on consignments ≤ £135 (HMRC). Duty relief ends by Oct 2028.', 'Registered'],
            ['AU', 'Australia', 'Active', 'GST 10%', 'Collected at sale for goods ≤ A$1,000; register at A$75,000 of sales (ATO).', 'Not registered (below threshold)'],
            ['DE', 'Germany / EU', 'Phase 4', 'Import VAT via IOSS + €3 per item category', '€150 exemption ended 1 Jul 2026; €2 handling fee proposed.', '—'],
            ['US', 'United States', 'Phase 4', 'All parcels dutiable', 'De minimis suspended; duty-paid partner needed.', '—'],
        ];

        $materials = [
            ['Cotton batik, handloom, lace', 'No specific export permit found', 'Allowed', 'To verify with CHA'],
            ['Brass and metalware', 'No permit found for finished goods', 'Allowed', 'To verify with CHA'],
            ['Pottery, paper and fibre crafts', 'No permit found', 'Allowed', 'To verify with CHA'],
            ['Timber, forest-tree seeds, forest produce', 'Export only under permit (Regulations No. 01 of 2023)', 'Excluded', 'Verified'],
            ['Wooden toys, masks, carvings, furniture', 'Forest Department export permit', 'Excluded', 'Verified (2020 guide)'],
            ['Ebony articles', 'Licence via National Crafts Council and Forest Department', 'Excluded', 'To verify'],
            ['Herbal and Ayurvedic items', 'Forest and Ayurveda Department permits', 'Excluded', 'Verified (2020 guide)'],
            ['Shells, coral, feathers, bone, protected-species leather', 'Likely prohibited or permit-only (wildlife, CITES)', 'Excluded', 'To verify'],
            ['Packaged food and groceries', 'Exporter registration; UK/AU food labelling and AU biosecurity', 'Allowed (sealed, labelled)', 'To verify'],
            ['Silver and gem-set jewellery', 'Gem-set pieces exported with a stone report; check NGJA rules', 'Allowed', 'To verify with NGJA'],
            ['Loose gemstones', 'National Gem & Jewellery Authority export certificate', 'Excluded', 'To verify'],
            ['Packaged tea and coffee', 'Sri Lanka Tea Board export registration; UK/AU food labelling', 'Allowed (registered)', 'To verify'],
            ['Cattle leather goods', 'No permit found; protected-species leather excluded', 'Allowed', 'To verify with CHA'],
            ['Coconut shell and coir', 'No permit found; AU biosecurity checks untreated fibre', 'Allowed', 'To verify for AU'],
            ['Children’s toys', 'UK and AU toy-safety marking before listing', 'Allowed', 'To verify'],
            ['Cosmetics, soaps, skin and hair care', 'Ingredient labelling; UK and AU cosmetic-safety rules', 'Allowed (labelled)', 'To verify'],
            ['Consumer electronics and appliances', 'UKCA / RCM marking, correct plug and voltage', 'Allowed', 'To verify'],
            ['Power banks, car batteries, alcohol-based perfumes', 'Dangerous goods by air (IATA DGR)', 'Excluded until DG courier', 'Verified'],
            ['Fresh fruit and vegetables', 'Perishable; phytosanitary certificate', 'Excluded', 'Verified'],
            ['Live plants and seeds', 'Phytosanitary certificate; AU import permit', 'Excluded', 'Verified'],
        ];

        $audit = [
            ['12 Oct 09:12', 'Dilini R. (Finance)', 'Built settlement batch 2027-10-12', 'settlements #6', '—', 'status: draft, 7 lines'],
            ['11 Oct 18:40', 'Molagoda Clay House', 'Changed bank account', 'bank_accounts #4', 'BOC ••••2210', 'HNB ••••8841 · hold until 14 Oct'],
            ['11 Oct 18:40', 'System', 'Sent bank-change alert to old phone and email', 'notifications #912', '—', 'sms + email'],
            ['9 Oct 15:02', 'K. Fernando (customer)', 'Opened dispute', 'disputes #3 · CT-0019', '—', 'reason: damaged item'],
            ['6 Oct 00:00', 'System', 'Order completed, revenue recognised', 'orders · CT-0001', 'customer confirmation pending', 'completed'],
            ['5 Oct 11:30', 'Nuwan P. (Compliance)', 'Rejected product listing', 'products · Carved kolam mask', 'pending approval', 'blocked: timber permit'],
            ['14 Sep 10:05', 'Asanka W. (Finance lead)', 'Approved settlement batch 2027-09-14', 'settlements #2', 'draft', 'approved'],
            ['14 Sep 10:20', 'Asanka W. (Finance lead)', 'Viewed full bank number', 'bank_accounts #1', '—', 'logged view'],
            ['10 Sep 14:20', 'Lanka Parcel Agents', 'Recorded warehouse receipt', 'warehouse_receipts · CT-0001', '—', '0.96 kg, Good, 2 photos'],
        ];

        $roadmap = [
            ['Phase 1', 'Validation and legal', 'Jan–Mar 2027', 'about $20k', ['Legal opinion on payment structure; UK VAT and customs advice', 'PayHere and Seylan approval; company, TIN and Customs registration', 'Interviews: 20 makers, 3 agents, 3 drivers; 6-week demand test'], 'Gate 1: written legal opinion, PayHere approval, test at ≤ $22 per customer and ≥ $60 per order', 'Complete'],
            ['Phase 2', 'MVP build', 'Apr–Aug 2027', 'about $28k', ['Catalogue, checkout with UK VAT line, ledger, maker and driver portals', 'Manual payouts and refunds; PDPA programme; penetration test', 'Onboard 30–50 makers; sign agent, Sri Lanka Post route, 3 drivers'], 'Launch 1 Sep 2027. Gate 2: 80 orders a month by November, damage ≤ 2%, payouts 100% accurate', 'Complete'],
            ['Phase 3', 'Live trading', 'Sep–Dec 2027', 'tranche 2', ['First orders, CT-0001 in week 1; weekly batches every Tuesday', 'Milestone engine, disputes, chargebacks, daily reconciliation', 'Sinhala and Tamil portals; courier tracking; second agent per route'], 'Gate 3: positive contribution per order for three months in a row', 'In progress'],
            ['Phase 4', 'Expansion', '2028 onward', '—', ['Add one country at a time; duty-paid partner before US or EU', 'Open wholesale: buyer checks, minimum quantities, bulk prices, quotations, bank transfer, freight', 'Pilot with 5 suppliers and 5 known buyers before opening to everyone', 'Consider an offshore platform entity (Option C) at scale'], null, 'Not started'],
        ];

        return compact('makers', 'products', 'orders', 'timeline', 'ledger', 'allocations', 'batch', 'makerEarnings', 'rates', 'risks', 'kpis', 'destinations', 'materials', 'audit', 'roadmap') + ['ct' => $ct0001, 'departments' => Catalog::departments(), 'rfqs' => TradeDemo::rfqs(), 'wholesale' => TradeDemo::orders()];
    }
}
