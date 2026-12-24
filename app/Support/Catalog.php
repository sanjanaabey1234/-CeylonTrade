<?php

namespace App\Support;

/**
 * Storefront catalogue: a full marketplace department tree (electronics,
 * fashion, home, groceries, beauty, sports and more), with every artisan
 * product grouped under its own "Handmade & crafts" department.
 * Merged into Demo::all() by Demo::build().
 *
 * A few subcategories can't be exported yet (D6 permits, dangerous goods by
 * air, perishables, biosecurity). They are still shown, marked "Coming soon"
 * with the reason, and can't be added to the cart.
 */
class Catalog
{
    /** Why a category can't be sold yet. Keys are referenced from departments(). */
    public const REASONS = [
        'timber' => 'Wooden items made from Sri Lankan timber need a Forest Department export permit, so they are excluded at launch (D6).',
        'gems' => 'Loose gemstones need a National Gem & Jewellery Authority export certificate. Not sold at launch.',
        'ayurveda' => 'Herbal and Ayurvedic products need Ayurveda Department and Forest Department permits. Excluded at launch (D6).',
        'dg' => 'Classed as dangerous goods for air freight (lithium batteries, alcohol-based fragrances, lead-acid batteries). Not sold until a DG-certified courier is contracted.',
        'perishable' => 'Fresh produce can’t survive international courier times and needs phytosanitary certificates. Not sold.',
        'biosecurity' => 'Live plants and seeds need a phytosanitary certificate and an import permit (Australia is strict). Not sold at launch.',
    ];

    /** Mega-menu groups: name => department slugs, in display order. */
    public const GROUPS = [
        'Handmade in Sri Lanka' => ['handmade'],
        'Fashion' => ['womens-fashion', 'mens-fashion', 'kids-fashion', 'shoes', 'bags-travel', 'watches-jewellery'],
        'Home & garden' => ['home-living', 'furniture', 'kitchen', 'tools', 'garden'],
        'Everyday essentials' => ['grocery', 'beauty', 'health', 'baby', 'pets'],
        'Hobbies, sports & auto' => ['toys', 'sports', 'books', 'music', 'automotive'],
        'Electronics & tech' => ['mobiles', 'computers', 'electronics', 'appliances', 'gaming'],
    ];

    /**
     * slug => name, group, pattern, blurb, restrict (default reason for every sub),
     * subs (name => reason key, null = inherit, false = always allowed).
     */
    public static function departments(): array
    {
        $d = fn ($name, $pattern, $blurb, array $subs, $restrict = null) => compact('name', 'pattern', 'blurb', 'restrict', 'subs');
        $open = fn (array $names, array $restricted = []) => array_merge(array_fill_keys($names, null), $restricted);

        $all = [
            'handmade' => $d('Handmade & crafts', 'batik', 'Batik, handloom, brass, lace, pottery and weaving from verified village workshops.', $open(['Batik & handloom', 'Beeralu lace', 'Brass & metalwork', 'Pottery & clay', 'Baskets & weaving', 'Coconut & coir crafts', 'Handmade jewellery', 'Leather crafts', 'Handmade bags & hats', 'Handmade clothing', 'Eco paper & cards', 'Art & paintings', 'Festive crafts', 'Handmade toys & baby', 'Handmade gift sets'], ['Woodcraft & masks' => 'timber'])),

            'womens-fashion' => $d('Women’s fashion', 'dress', 'Dresses, tops, sarees, denim, nightwear and activewear.', $open(['Dresses', 'Tops & blouses', 'Sarees & ethnic wear', 'Jeans & trousers', 'Nightwear & lingerie', 'Activewear'])),
            'mens-fashion' => $d('Men’s fashion', 'shirt', 'T-shirts, office shirts, trousers, national wear and jackets.', $open(['T-shirts & polos', 'Shirts', 'Trousers & jeans', 'Sarongs & national wear', 'Innerwear & socks', 'Jackets & blazers'])),
            'kids-fashion' => $d('Kids’ fashion', 'kids', 'Clothes for girls, boys and babies, plus school uniforms.', $open(['Girls’ clothing', 'Boys’ clothing', 'Baby clothing', 'School uniforms'])),
            'shoes' => $d('Shoes & footwear', 'shoe', 'Formal, casual and sports shoes, sandals and school shoes.', $open(['Women’s shoes', 'Men’s shoes', 'Sports shoes', 'Sandals & slippers', 'Kids’ & school shoes'])),
            'bags-travel' => $d('Bags, luggage & travel', 'suitcase', 'Handbags, backpacks, suitcases, wallets and travel accessories.', $open(['Handbags', 'Backpacks', 'Luggage & suitcases', 'Wallets & cardholders', 'Travel accessories'])),
            'watches-jewellery' => $d('Watches, jewellery & eyewear', 'watch', 'Watches, gold and fashion jewellery, Ceylon gems and sunglasses.', $open(['Men’s watches', 'Women’s watches', 'Gold & fine jewellery', 'Fashion jewellery', 'Sunglasses & eyewear'], ['Gemstones' => 'gems'])),

            'home-living' => $d('Home & living', 'lamp', 'Bedding, bath, lighting, décor, storage, curtains and rugs.', $open(['Bedding & bath', 'Home décor', 'Lighting', 'Storage & organisation', 'Curtains & rugs', 'Cleaning & laundry'])),
            'furniture' => $d('Furniture', 'sofa', 'Sofas, beds, desks, office chairs, dining sets and rattan.', $open(['Living room', 'Bedroom', 'Office furniture', 'Dining', 'Outdoor & rattan'], ['Solid timber furniture' => 'timber'])),
            'kitchen' => $d('Kitchen & dining', 'pot', 'Cookware, dinner sets, gadgets, flasks, storage and bakeware.', $open(['Cookware', 'Dinnerware', 'Kitchen tools & gadgets', 'Drinkware & flasks', 'Food storage', 'Bakeware'])),
            'tools' => $d('Tools & home improvement', 'wrench', 'Power and hand tools, electrical, solar, plumbing and security.', $open(['Power tools', 'Hand tools', 'Electrical & lighting', 'Solar & power backup', 'Plumbing & bathroom', 'Safety & security'])),
            'garden' => $d('Garden & outdoor', 'plant', 'Pots, garden tools, watering, outdoor lights and BBQs.', $open(['Pots & planters', 'Garden tools', 'Watering & irrigation', 'Outdoor lighting & décor', 'BBQ & outdoor cooking'], ['Plants & seeds' => 'biosecurity'])),

            'grocery' => $d('Groceries', 'grocery', 'Ceylon tea and coffee, rice, spices, snacks, drinks and household basics.', $open(['Tea & coffee', 'Rice & grains', 'Spices & condiments', 'Snacks & sweets', 'Beverages', 'Cooking essentials', 'Household cleaning'], ['Fresh fruit & vegetables' => 'perishable'])),
            'beauty' => $d('Beauty & personal care', 'lipstick', 'Skin care, make-up, hair care, bath and body, and men’s grooming.', $open(['Skin care', 'Make-up', 'Hair care', 'Bath & body', 'Men’s grooming', 'Beauty tools'], ['Fragrances' => 'dg'])),
            'health' => $d('Health & wellness', 'pill', 'Vitamins, health monitors, sports nutrition, first aid and hygiene.', $open(['Vitamins & supplements', 'Medical devices', 'Sports nutrition', 'Personal hygiene', 'First aid'], ['Ayurveda & herbal' => 'ayurveda'])),
            'baby' => $d('Mother & baby', 'babybottle', 'Diapers, feeding, strollers, nursery, baby care and maternity.', $open(['Diapers & wipes', 'Feeding', 'Strollers & car seats', 'Nursery', 'Baby care', 'Maternity'])),
            'pets' => $d('Pet supplies', 'paw', 'Food, beds, toys and grooming for dogs, cats, fish and birds.', $open(['Dog supplies', 'Cat supplies', 'Fish & aquarium', 'Birds', 'Grooming & health'])),

            'toys' => $d('Toys & games', 'blocks', 'Building sets, dolls, STEM kits, board games, RC cars and outdoor play.', $open(['Building blocks', 'Dolls & action figures', 'Educational & STEM', 'Board games & puzzles', 'Remote control toys', 'Outdoor play'])),
            'sports' => $d('Sports & outdoors', 'ball', 'Cricket, football, badminton, fitness, cycling, camping and swimming.', $open(['Cricket', 'Football & rugby', 'Badminton & racket sports', 'Fitness equipment', 'Cycling', 'Camping & hiking', 'Swimming', 'Yoga'])),
            'books' => $d('Books & stationery', 'book', 'Fiction, non-fiction, children’s books, school, office and art supplies.', $open(['Fiction', 'Non-fiction', 'Children’s books', 'School supplies', 'Office supplies', 'Art supplies'])),
            'music' => $d('Musical instruments', 'guitar', 'Guitars, keyboards, drums, microphones and accessories.', $open(['Guitars', 'Keyboards & pianos', 'Drums & percussion', 'Studio & recording', 'Instrument accessories'])),
            'automotive' => $d('Automotive & motorbike', 'car', 'Car accessories and electronics, car care, helmets and parts.', $open(['Car accessories', 'Car electronics', 'Car care', 'Motorbike & helmets', 'Tyres & parts'], ['Car batteries' => 'dg'])),

            'mobiles' => $d('Mobiles & tablets', 'phone', 'Smartphones, tablets and every accessory to keep them charged and protected.', $open(['Smartphones', 'Tablets', 'Feature phones', 'Cases & covers', 'Chargers & cables', 'Screen protectors'], ['Power banks' => 'dg'])),
            'computers' => $d('Computers & laptops', 'laptop', 'Laptops, desktops, monitors, storage, networking and printers.', $open(['Laptops', 'Desktops & all-in-ones', 'Monitors', 'Keyboards & mice', 'Storage & memory', 'Networking', 'Printers & ink'])),
            'electronics' => $d('TV, audio & cameras', 'tv', 'Smart TVs, headphones, speakers, cameras, wearables and smart home.', $open(['Televisions', 'Headphones & earbuds', 'Speakers & soundbars', 'Cameras', 'Wearables', 'Smart home'])),
            'appliances' => $d('Home appliances', 'fridge', 'Fridges, washers, air conditioners, fans and small kitchen appliances.', $open(['Refrigerators', 'Washing machines', 'Air conditioners & fans', 'Kitchen appliances', 'Vacuum cleaners', 'Irons & garment care', 'Water purifiers'])),
            'gaming' => $d('Gaming', 'gamepad', 'Consoles, games, controllers, headsets and gaming chairs.', $open(['Consoles', 'Video games', 'Controllers & accessories', 'Gaming chairs', 'PC gaming gear'])),
        ];

        foreach (self::GROUPS as $group => $slugs) {
            foreach ($slugs as $slug) {
                $all[$slug]['group'] = $group;
                $all[$slug]['photo'] = ProductPhotos::cover($slug);
            }
        }

        return $all;
    }

    public static function restriction(string $dept, string $sub): ?string
    {
        $d = self::departments()[$dept];
        $key = $d['subs'][$sub] ?? null;
        if ($key === false) {
            return null;
        }
        $key ??= $d['restrict'];

        return $key ? self::REASONS[$key] : null;
    }

    public static function makers(): array
    {
        $m = fn ($name, $district, $craft, $artisans, $since, $rating, $reviews, $pattern, $story) => compact('name', 'district', 'craft', 'artisans', 'since', 'rating', 'reviews', 'pattern', 'story') + ['status' => 'Verified', 'type' => 'Maker'];
        $s = fn ($name, $district, $craft, $artisans, $since, $rating, $reviews, $pattern, $story) => compact('name', 'district', 'craft', 'artisans', 'since', 'rating', 'reviews', 'pattern', 'story') + ['status' => 'Verified', 'type' => 'Store'];

        return [
            // Artisan makers
            'galle-silver' => $m('Galle Fort Silversmiths', 'Galle', 'Silver jewellery', 3, 2006, 4.8, 14, 'silver', 'Three silversmiths inside the ramparts of Galle Fort draw fine silver wire by hand for filigree, a craft brought to the south coast centuries ago.'),
            'ratnapura-gems' => $m('Ratnapura Gem & Jewellery Works', 'Ratnapura', 'Gem-set jewellery', 5, 2001, 4.7, 10, 'gem', 'A family workshop in the “city of gems” that cuts its own moonstone and sapphire and sets them in sterling silver. Every gem-set piece comes with a stone report.'),
            'ambalangoda-arts' => $m('Ambalangoda Mask & Art House', 'Galle', 'Masks & paintings', 4, 1995, 4.8, 12, 'canvas', 'Painters and carvers from Ambalangoda, the home of Sri Lankan mask dance. Their paintings and prints ship worldwide; carved masks wait for a timber permit.'),
            'kurunegala-coconut' => $m('Wayamba Coconut Crafts', 'Kurunegala', 'Coconut shell & coir', 6, 2015, 4.6, 9, 'coconut', 'A coconut-triangle workshop turning discarded shells and husk fibre into polished bowls, chimes and coir mats.'),
            'colombo-leather' => $m('Pettah Leather Workshop', 'Colombo', 'Leather goods', 3, 2010, 4.5, 8, 'leather', 'Hand-stitched wallets and bags in vegetable-tanned cattle leather, cut and saddle-stitched in a small Pettah workshop.'),
            'batticaloa-reed' => $m('Batticaloa Reed Weavers', 'Batticaloa', 'Reed & rush weaving', 12, 2013, 4.7, 6, 'reed', 'Twelve women from lagoon villages weave totes and floor mats from dyed rush and reed, a skill passed down through generations on the east coast.'),
            'kegalle-paper' => $m('Kegalle Eco Paper Mill', 'Kegalle', 'Recycled & eco paper', 7, 2008, 4.6, 11, 'paper', 'A small mill near the elephant sanctuaries making paper from recycled cotton and fibre collected from elephant dung, washed and boiled clean.'),
            'matara-toys' => $m('Ruhuna Soft Toys', 'Matara', 'Cotton toys & baby goods', 5, 2019, 4.9, 7, 'toy', 'A women-led cooperative sewing patchwork toys and muslin baby goods from handloom offcuts.'),
            'kelaniya-lanterns' => $m('Kelaniya Lantern Makers', 'Gampaha', 'Festive décor', 4, 2012, 4.7, 5, 'lantern', 'Makers of Vesak lanterns and festive decorations near the Kelaniya temple, famous for its Duruthu and Vesak celebrations.'),
            'highland-tea' => $m('Uva Highland Tea Garden', 'Badulla', 'Smallholder tea', 8, 1987, 4.9, 21, 'tea', 'A smallholder tea garden at 1,500 m in the Uva hills, plucking by hand and processing in a shared village factory.'),
            'matale-spice' => $m('Matale Spice Garden', 'Matale', 'Spices', 6, 2003, 4.8, 16, 'spice', 'A spice garden in Matale growing cinnamon, cardamom, pepper and clove, peeling true Ceylon cinnamon by hand.'),
            'ruhunu-herbal' => $m('Ruhunu Herbal Care', 'Matara', 'Ayurvedic & herbal', 4, 2011, 4.6, 9, 'herbal', 'Traditional herbal oils and balms made to family recipes by a registered Ayurvedic practitioner.'),
            'kelani-soap' => $m('Kelani Natural Soap Co.', 'Gampaha', 'Natural soaps & skin care', 3, 2017, 4.7, 8, 'soap', 'Cold-process soaps and body butters from virgin coconut oil, cinnamon leaf and local botanicals.'),
            'negombo-ceramics' => $m('Negombo Ceramic Studio', 'Gampaha', 'Glazed ceramics', 2, 2016, 4.8, 6, 'ceramic', 'Two potters glazing stoneware in ocean blues and greens inspired by the Negombo lagoon.'),

            // Retail sellers (verified stores)
            'colombo-mobile' => $s('Colombo Mobile Hub', 'Colombo', 'Mobiles & accessories', 12, 2012, 4.6, 214, 'phone', 'An authorised mobile retailer in Colombo selling sealed, warranty-backed phones, tablets and accessories, each checked and IMEI-logged before dispatch.'),
            'digital-den' => $s('Digital Den Computers', 'Colombo', 'Computers & IT', 18, 2008, 4.7, 186, 'laptop', 'Laptops, desktops and networking gear, with every machine powered on and tested by an in-house technician before it is packed.'),
            'hill-capital-electronics' => $s('Hill Capital Electronics', 'Kandy', 'TV, audio & cameras', 9, 2005, 4.5, 132, 'tv', 'A Kandy electronics showroom known for TVs, sound systems and cameras, with export-grade double-boxing for screens.'),
            'coolhome' => $s('CoolHome Appliances', 'Gampaha', 'Home appliances', 22, 2001, 4.4, 158, 'fridge', 'Large and small home appliances with manufacturer warranties and voltage-matched models for the UK and Australia.'),
            'level-up' => $s('Level Up Gaming', 'Colombo', 'Gaming', 6, 2018, 4.8, 97, 'gamepad', 'Consoles, games and accessories, run by gamers who answer questions the same day.'),
            'style-street' => $s('Style Street Apparel', 'Colombo', 'Women’s & men’s fashion', 40, 2010, 4.5, 241, 'dress', 'An apparel brand drawing on Sri Lanka’s garment industry: export-quality fabrics and fits at local prices.'),
            'little-lanka' => $s('Little Lanka Kidswear', 'Gampaha', 'Kids’ fashion & school wear', 15, 2014, 4.7, 88, 'kids', 'Soft cotton clothes for babies and children, plus school uniforms made to the standard pattern.'),
            'stride-footwear' => $s('Stride Footwear', 'Kurunegala', 'Footwear', 25, 2007, 4.5, 120, 'shoe', 'A footwear maker and retailer with its own factory line for leather and school shoes.'),
            'carry-co' => $s('Carry & Co.', 'Colombo', 'Bags & luggage', 8, 2016, 4.6, 64, 'suitcase', 'Backpacks, handbags and luggage built for monsoon commutes and long-haul trips.'),
            'gem-time' => $s('Gem & Time Gallery', 'Colombo', 'Watches, jewellery & eyewear', 10, 1999, 4.7, 103, 'watch', 'A jeweller and watch dealer with a resident gemmologist; gold is hallmarked and gems come with reports.'),
            'glow-beauty' => $s('Glow Beauty Lanka', 'Colombo', 'Beauty & personal care', 14, 2015, 4.6, 176, 'lipstick', 'Skin care, make-up and hair care, stored away from heat and checked for expiry dates before dispatch.'),
            'wellcare' => $s('WellCare Health Store', 'Kandy', 'Health & wellness', 11, 2009, 4.7, 92, 'pill', 'A health store with a registered pharmacist on staff for supplements, monitors and first-aid supplies.'),
            'moratuwa-furniture' => $s('Moratuwa Furniture Gallery', 'Colombo', 'Furniture', 30, 1994, 4.6, 81, 'sofa', 'From Moratuwa, Sri Lanka’s furniture town: sofas, beds and office furniture, flat-packed for export where possible.'),
            'kitchen-pro' => $s('KitchenPro Lanka', 'Colombo', 'Kitchen & dining', 9, 2013, 4.5, 77, 'pot', 'Cookware, dinner sets and kitchen gadgets, including the Sri Lankan kitchen essentials you can’t find abroad.'),
            'home-nest' => $s('HomeNest Living', 'Gampaha', 'Home & living', 12, 2011, 4.6, 110, 'lamp', 'Bedding, towels, lighting and storage for every room, in breathable fabrics made for the tropics.'),
            'lanka-pantry' => $s('Lanka Pantry Grocers', 'Colombo', 'Groceries', 20, 2006, 4.7, 305, 'grocery', 'A grocer that packs Sri Lankan pantry staples for families abroad: rice, tea, sambols and Avurudu sweets.'),
            'baby-bloom' => $s('BabyBloom', 'Kandy', 'Mother & baby', 7, 2017, 4.8, 92, 'babybottle', 'Everything for new parents, from diapers and bottles to strollers, chosen by two mothers who run the shop.'),
            'playtime' => $s('Playtime Toy World', 'Colombo', 'Toys & games', 8, 2012, 4.6, 71, 'blocks', 'Safety-marked toys, board games and STEM kits for every age.'),
            'sports-arena' => $s('Sports Arena Lanka', 'Colombo', 'Sports & outdoors', 16, 2004, 4.7, 140, 'ball', 'Cricket gear, football, badminton, fitness and camping equipment, trusted by school and club teams.'),
            'book-nook' => $s('Book Nook & Stationers', 'Kandy', 'Books & stationery', 10, 1990, 4.8, 120, 'book', 'A Kandy bookshop for Sri Lankan writers, cookbooks, children’s books and school stationery.'),
            'melody-house' => $s('Melody Music House', 'Colombo', 'Musical instruments', 7, 1996, 4.7, 63, 'guitar', 'Guitars, keyboards, drums and recording gear, set up and tuned before shipping.'),
            'automart' => $s('AutoMart Lanka', 'Kurunegala', 'Automotive', 14, 2009, 4.4, 66, 'car', 'Car and motorbike accessories, electronics and care products, with fitment checked against your vehicle.'),
            'buildpro' => $s('BuildPro Hardware', 'Gampaha', 'Tools & hardware', 18, 2003, 4.5, 85, 'wrench', 'Power tools, hand tools, electrical, solar and plumbing supplies for trade and DIY.'),
            'green-thumb' => $s('GreenThumb Garden Centre', 'Nuwara Eliya', 'Garden & outdoor', 6, 2015, 4.7, 48, 'plant', 'A hill-country garden centre selling planters, tools and outdoor living gear.'),
            'paws-claws' => $s('Paws & Claws Pet Store', 'Colombo', 'Pet supplies', 5, 2019, 4.8, 57, 'paw', 'Food, beds, toys and grooming kits for dogs, cats, fish and birds.'),
        ];
    }

    /** Where the original 12 prototype products sit in the tree. */
    private const EXISTING = [
        'batik-wall-hanging' => ['handmade', 'Batik & handloom'],
        'handloom-table-runner' => ['handmade', 'Batik & handloom'],
        'beeralu-lace-mats' => ['handmade', 'Beeralu lace'],
        'brass-oil-lamp' => ['handmade', 'Brass & metalwork'],
        'brass-elephant' => ['handmade', 'Brass & metalwork'],
        'terracotta-vase' => ['handmade', 'Pottery & clay'],
        'dumbara-mat' => ['handmade', 'Baskets & weaving'],
        'palmyrah-basket' => ['handmade', 'Baskets & weaving'],
        'batik-silk-scarf' => ['handmade', 'Handmade clothing'],
        'handloom-sarong' => ['handmade', 'Handmade clothing'],
        'handmade-paper-journal' => ['handmade', 'Eco paper & cards'],
        'kolam-mask' => ['handmade', 'Woodcraft & masks'],
    ];

    public static function products(array $existing): array
    {
        foreach ($existing as $slug => $p) {
            [$dept, $sub] = self::EXISTING[$slug];
            $existing[$slug] = ['dept' => $dept, 'category' => $sub, 'restrict' => self::restriction($dept, $sub)] + $p;
        }

        $p = function (string $name, string $maker, string $dept, string $sub, float $price, int $weight, string $dims, array $materials, string $pattern, string $desc, int $stock = 6) {
            $restrict = self::restriction($dept, $sub);

            return ['name' => $name, 'maker' => $maker, 'dept' => $dept, 'category' => $sub, 'price' => $price, 'weight' => $weight, 'dims' => $dims,
                'materials' => $materials, 'stock' => $stock, 'status' => $restrict ? 'Coming soon' : 'Live', 'pattern' => $pattern,
                'ships' => ['GB' => ! $restrict, 'AU' => ! $restrict], 'restrict' => $restrict, 'desc' => $desc];
        };
        $h = 'handmade';

        return $existing + [
            // ───────────── Handmade & crafts ─────────────
            'batik-elephant-panel' => $p('Batik perahera elephant wall hanging', 'kandy-batik', $h, 'Batik & handloom', 36.00, 380, '70 × 50 cm', ['Cotton', 'Wax-resist dyes'], 'batik2', 'A line of perahera elephants in saffron and indigo, unframed with a rod sleeve.'),
            'batik-cushion-covers' => $p('Batik cushion covers (pair)', 'kandy-batik', $h, 'Batik & handloom', 22.00, 300, '45 × 45 cm', ['Cotton', 'Wax-resist dyes'], 'batik', 'Two covers in a lotus-pond batik with hidden zips. Inserts not included.', 8),
            'handloom-throw' => $p('Handloom cotton throw', 'galle-handloom', $h, 'Batik & handloom', 46.00, 950, '180 × 130 cm', ['Cotton'], 'stripes2', 'A heavy pit-loom throw in sea-green and sand with knotted fringes.', 4),
            'handloom-napkins' => $p('Handloom napkins (set of 6)', 'galle-handloom', $h, 'Batik & handloom', 16.00, 240, '40 × 40 cm', ['Cotton'], 'stripes', 'Six napkins in mixed indigo checks, hemmed by hand.', 9),
            'batik-bedspread' => $p('Batik double bedspread', 'kandy-batik', $h, 'Batik & handloom', 64.00, 1100, '230 × 200 cm', ['Cotton', 'Wax-resist dyes'], 'batik', 'A Kandyan-motif bedspread with matching border, washed and colour-fast.', 3),
            'lace-table-centre' => $p('Beeralu lace table centre', 'weligama-lace', $h, 'Beeralu lace', 21.00, 90, '45 cm diameter', ['Cotton thread'], 'lace', 'A large star-pattern doily worked with 60 bobbins over three days.', 4),
            'brass-lotus-plaque' => $p('Brass lotus wall plaque', 'pilimathalawa-brass', $h, 'Brass & metalwork', 28.00, 600, '25 cm diameter', ['Brass'], 'brass', 'A repoussé lotus beaten from a single brass sheet, with a hook on the back.'),
            'brass-hanging-lamp' => $p('Brass hanging temple lamp', 'pilimathalawa-brass', $h, 'Brass & metalwork', 52.00, 950, '40 cm drop with chain', ['Brass'], 'brass', 'An oil lamp on a hand-forged chain, as hung in Kandyan shrine rooms. For oil or a tea light; no electrics.', 3),
            'brass-serving-bowl' => $p('Brass serving bowl', 'pilimathalawa-brass', $h, 'Brass & metalwork', 33.00, 650, '20 cm diameter', ['Brass', 'Food-safe lacquer'], 'brass', 'A hammered bowl with a lacquered interior for dry snacks and fruit.', 5),
            'brass-bell-chime' => $p('Brass temple-bell wind chime', 'pilimathalawa-brass', $h, 'Brass & metalwork', 29.00, 450, '50 cm drop', ['Brass'], 'brass', 'Five small cast bells with a long, clear ring.', 6),
            'brass-tea-strainer' => $p('Brass tea strainer and stand', 'pilimathalawa-brass', $h, 'Brass & metalwork', 13.00, 150, '7 cm', ['Brass', 'Stainless steel mesh'], 'brass', 'A hand-finished strainer with a drip stand.', 10),
            'clay-curry-pot' => $p('Clay curry pot (chatty) with lid', 'molagoda-clay', $h, 'Pottery & clay', 27.00, 1400, '2 litres', ['Terracotta clay'], 'clay', 'Unglazed cookware for slow curries. Season before first use; double-boxed.', 5),
            'terracotta-water-jug' => $p('Terracotta water jug (kalaya)', 'molagoda-clay', $h, 'Pottery & clay', 26.00, 900, '1.2 litres', ['Terracotta clay'], 'clay', 'A traditional water pot that keeps water naturally cool.', 4),
            'glazed-mug-set' => $p('Hand-glazed stoneware mugs (pair)', 'negombo-ceramics', $h, 'Pottery & clay', 30.00, 800, '350 ml', ['Stoneware', 'Lead-free glaze'], 'ceramic', 'Two mugs in a lagoon-blue glaze. Dishwasher safe.', 6),
            'ocean-glaze-platter' => $p('Ocean-glaze serving platter', 'negombo-ceramics', $h, 'Pottery & clay', 42.00, 1200, '32 cm', ['Stoneware', 'Lead-free glaze'], 'ceramic', 'A wide platter with a pooled turquoise centre.', 3),
            'clay-tea-set' => $p('Clay tea set: pot and 4 cups', 'molagoda-clay', $h, 'Pottery & clay', 39.00, 1500, '800 ml pot', ['Terracotta clay'], 'clay', 'A burnished terracotta teapot and cups, double-boxed for posting.', 4),
            'terracotta-hanging-planter' => $p('Terracotta hanging planter', 'molagoda-clay', $h, 'Pottery & clay', 21.00, 700, '18 cm with jute rope', ['Terracotta clay', 'Jute'], 'clay', 'A drainage-hole planter on a knotted jute hanger.', 8),
            'rush-floor-mat' => $p('Rush (pan) floor mat', 'batticaloa-reed', $h, 'Baskets & weaving', 30.00, 800, '150 × 90 cm', ['Rush reed', 'Natural dyes'], 'reed', 'A traditional sleeping and sitting mat, rolls up for storage.', 5),
            'palmyrah-nesting-boxes' => $p('Palmyrah nesting boxes (set of 3)', 'jaffna-palmyrah', $h, 'Baskets & weaving', 22.00, 260, '10 / 14 / 18 cm', ['Palmyrah leaf', 'Natural dyes'], 'palm', 'Three lidded boxes that nest inside each other.', 9),
            'reed-laundry-basket' => $p('Reed laundry basket with lid', 'batticaloa-reed', $h, 'Baskets & weaving', 39.00, 1000, '45 cm tall', ['Rush reed'], 'reed', 'A tall lidded basket with rope handles.', 3),
            'dumbara-coasters' => $p('Dumbara coasters (set of 6)', 'dumbara-weavers', $h, 'Baskets & weaving', 14.00, 120, '10 × 10 cm', ['Hana (sisal) fibre', 'Natural dyes'], 'fibre', 'Six coasters in the classic red-and-black Dumbara swan motif.', 12),
            'palmyrah-placemats' => $p('Palmyrah placemats (set of 4)', 'jaffna-palmyrah', $h, 'Baskets & weaving', 20.00, 380, '40 × 30 cm', ['Palmyrah leaf', 'Natural dyes'], 'palm', 'Tightly plaited mats in natural and maroon.', 7),
            'coconut-bowls' => $p('Coconut-shell bowls with spoons (set of 4)', 'kurunegala-coconut', $h, 'Coconut & coir crafts', 24.00, 500, '13 cm bowls', ['Coconut shell', 'Coconut wood spoons', 'Coconut oil finish'], 'coconut', 'Polished half-shells sealed with virgin coconut oil. Hand-wash only.', 11),
            'coconut-tealight-holder' => $p('Carved coconut-shell tea-light holder', 'kurunegala-coconut', $h, 'Coconut & coir crafts', 14.00, 220, '12 cm diameter', ['Coconut shell'], 'coconut', 'Pierced in a lotus pattern so the candle throws petals of light on the wall. Glass insert included.', 10),
            'coir-doormat' => $p('Coir door mat', 'kurunegala-coconut', $h, 'Coconut & coir crafts', 25.00, 1300, '60 × 40 cm', ['Coconut coir', 'Natural latex backing'], 'coir', 'A hard-wearing mat woven from coconut husk fibre.', 6),
            'coconut-wind-chime' => $p('Coconut-shell wind chime', 'kurunegala-coconut', $h, 'Coconut & coir crafts', 16.00, 300, '60 cm drop', ['Coconut shell', 'Glass beads', 'Cotton cord'], 'coconut', 'A soft, hollow-sounding chime of polished shell discs.', 10),
            'coir-macrame-hanger' => $p('Coir macramé plant hanger', 'kurunegala-coconut', $h, 'Coconut & coir crafts', 12.00, 200, '90 cm', ['Coconut coir rope'], 'coir', 'A knotted hanger for pots up to 20 cm.', 12),
            'silver-filigree-earrings' => $p('Silver filigree drop earrings', 'galle-silver', $h, 'Handmade jewellery', 39.00, 60, '4 cm drop', ['Sterling silver 925'], 'silver', 'Coiled filigree drops on sterling hooks, in a gift box.', 8),
            'silver-elephant-pendant' => $p('Sterling silver elephant pendant', 'galle-silver', $h, 'Handmade jewellery', 44.00, 70, '2.5 cm on 45 cm chain', ['Sterling silver 925'], 'silver', 'A tiny tusker with filigree caparison, on a sterling chain.', 6),
            'moonstone-ring' => $p('Meetiyagoda moonstone silver ring', 'ratnapura-gems', $h, 'Handmade jewellery', 58.00, 60, 'Sizes J–T', ['Sterling silver 925', 'Moonstone'], 'moon', 'A blue-sheen moonstone from Meetiyagoda in a simple bezel. Stone report included.', 5),
            'blue-sapphire-pendant' => $p('Ceylon blue sapphire pendant (0.5 ct)', 'ratnapura-gems', $h, 'Handmade jewellery', 145.00, 70, '0.5 ct on 45 cm chain', ['Sterling silver 925', 'Natural sapphire'], 'gem', 'A natural, unheated Ceylon sapphire in a four-claw silver setting, with a gem report.', 2),
            'coconut-bead-necklace' => $p('Coconut-shell bead necklace', 'kurunegala-coconut', $h, 'Handmade jewellery', 18.00, 80, '50 cm', ['Coconut shell', 'Glass beads', 'Cotton cord'], 'coconut', 'Polished shell discs strung with turquoise glass beads.', 12),
            'leather-wallet' => $p('Hand-stitched leather wallet', 'colombo-leather', $h, 'Leather crafts', 32.00, 150, '11 × 9 cm', ['Vegetable-tanned cattle leather'], 'leather', 'A bifold with six card slots, saddle-stitched in waxed thread.', 9),
            'leather-satchel' => $p('Leather messenger satchel', 'colombo-leather', $h, 'Leather crafts', 89.00, 1100, '38 × 28 × 9 cm', ['Vegetable-tanned cattle leather', 'Brass buckles'], 'leather', 'Fits a 14-inch laptop. Ages to a deep honey colour.', 3),
            'leather-travel-journal' => $p('Leather-bound travel journal', 'colombo-leather', $h, 'Leather crafts', 26.00, 380, 'A5, refillable', ['Cattle leather', 'Recycled paper'], 'leather', 'A wrap-tie journal with a refillable eco-paper insert.', 7),
            'reed-tote' => $p('Hand-woven reed tote bag', 'batticaloa-reed', $h, 'Handmade bags & hats', 28.00, 350, '40 × 32 cm', ['Rush reed', 'Natural dyes', 'Cotton lining'], 'reed', 'A sturdy lagoon-reed tote with leather handles and a lined inner pocket.', 7),
            'batik-tote' => $p('Batik canvas tote', 'kandy-batik', $h, 'Handmade bags & hats', 19.00, 200, '42 × 38 cm', ['Cotton canvas', 'Wax-resist dyes'], 'batik', 'An everyday tote with a peacock batik panel.', 14),
            'palmyrah-sun-hat' => $p('Palmyrah sun hat', 'jaffna-palmyrah', $h, 'Handmade bags & hats', 17.00, 180, 'One size, 38 cm brim', ['Palmyrah leaf'], 'palm', 'A wide-brimmed hat plaited from palmyrah leaf, light enough to pack flat.', 8),
            'batik-zip-pouch' => $p('Batik zip pouch (set of 3)', 'kandy-batik', $h, 'Handmade bags & hats', 15.00, 100, 'S / M / L', ['Cotton', 'Wax-resist dyes'], 'batik2', 'Three nesting pouches for make-up, cables or travel documents.', 15),
            'batik-shirt-men' => $p('Men’s batik short-sleeve shirt', 'kandy-batik', $h, 'Handmade clothing', 34.00, 250, 'S–XXL', ['Cotton', 'Wax-resist dyes'], 'batik', 'A relaxed-fit shirt in breathable cotton, the classic Sri Lankan office-and-wedding batik.', 12),
            'batik-kaftan' => $p('Women’s batik kaftan dress', 'kandy-batik', $h, 'Handmade clothing', 48.00, 320, 'One size (UK 8–18)', ['Rayon', 'Wax-resist dyes'], 'batik2', 'A floor-length kaftan in a frangipani print, with a drawstring waist.', 7),
            'handloom-saree' => $p('Handloom cotton saree', 'galle-handloom', $h, 'Handmade clothing', 68.00, 700, '5.5 m + blouse piece', ['Cotton'], 'stripes2', 'A pit-loom saree with a contrast pallu, soft enough for everyday wear.', 3),
            'handloom-shawl' => $p('Handloom cotton shawl', 'galle-handloom', $h, 'Handmade clothing', 26.00, 220, '200 × 70 cm', ['Cotton'], 'stripes', 'A lightweight shawl in earthy stripes with twisted tassels.', 8),
            'kids-batik-dress' => $p('Girls’ batik sundress', 'kandy-batik', $h, 'Handmade clothing', 22.00, 160, 'Ages 2–10', ['Cotton', 'Wax-resist dyes'], 'batik2', 'A cotton sundress with butterfly batik and shoulder ties.', 10),
            'linen-sarong-men' => $p('Men’s cotton-linen sarong', 'galle-handloom', $h, 'Handmade clothing', 28.00, 380, '200 × 115 cm', ['Cotton', 'Linen'], 'stripes', 'A breathable checked sarong, sewn into a tube as worn in Sri Lanka.', 6),
            'eco-paper-notebook' => $p('Elephant-dung paper notebook', 'kegalle-paper', $h, 'Eco paper & cards', 9.00, 180, 'A5, 80 pages', ['Elephant dung fibre', 'Recycled paper'], 'paper', 'Textured, odour-free pages made from fibre collected at elephant sanctuaries.', 20),
            'batik-greeting-cards' => $p('Batik greeting cards (set of 6)', 'kandy-batik', $h, 'Eco paper & cards', 12.00, 120, '15 × 15 cm with envelopes', ['Cotton batik', 'Card'], 'batik', 'Small batik panels mounted on card. Blank inside.', 18),
            'eco-gift-wrap' => $p('Handmade paper gift wrap (5 sheets)', 'kegalle-paper', $h, 'Eco paper & cards', 10.00, 200, '70 × 50 cm', ['Recycled cotton paper', 'Pressed petals'], 'paper', 'Sheets with pressed flowers, rolled in a tube.', 15),
            'sigiriya-painting' => $p('Original painting: Sigiriya at dawn', 'ambalangoda-arts', $h, 'Art & paintings', 85.00, 400, '60 × 45 cm, rolled', ['Acrylic on canvas'], 'canvas', 'An original acrylic, signed. Ships rolled in a tube, unframed.', 1),
            'batik-art-panel' => $p('Batik art panel: village well', 'kandy-batik', $h, 'Art & paintings', 55.00, 450, '60 × 45 cm', ['Cotton', 'Wax-resist dyes'], 'batik2', 'A one-off batik painting, signed and ready to stretch or frame.', 1),
            'stilt-fishermen-print' => $p('Giclée print: stilt fishermen', 'ambalangoda-arts', $h, 'Art & paintings', 24.00, 250, 'A3, rolled', ['Archival cotton paper', 'Pigment ink'], 'canvas', 'A numbered print from an original painting of Koggala’s stilt fishermen.', 20),
            'vesak-lantern-kit' => $p('Vesak lantern (kuduwa) kit', 'kelaniya-lanterns', $h, 'Festive crafts', 16.00, 300, '45 cm assembled', ['Card frame', 'Tissue paper'], 'lantern', 'Everything to build an eight-pointed Vesak lantern, with illustrated steps.', 15),
            'terracotta-diyas' => $p('Terracotta diya lamps (set of 12)', 'molagoda-clay', $h, 'Festive crafts', 15.00, 600, '7 cm each', ['Terracotta clay'], 'clay', 'Hand-pinched oil lamps for Deepavali, packed in rice straw.', 10),
            'batik-christmas-ornaments' => $p('Batik Christmas ornaments (set of 6)', 'kandy-batik', $h, 'Festive crafts', 14.00, 90, '10 cm', ['Cotton batik', 'Cotton filling'], 'batik', 'Stuffed stars and elephants in batik offcuts, with hanging loops.', 16),
            'brass-betel-tray' => $p('Brass betel tray (bulath heppuwa)', 'pilimathalawa-brass', $h, 'Festive crafts', 36.00, 700, '24 cm diameter', ['Brass'], 'brass', 'The footed tray used to offer betel to elders at the Sinhala and Tamil New Year.', 4),
            'patchwork-elephant-toy' => $p('Patchwork cotton elephant toy', 'matara-toys', $h, 'Handmade toys & baby', 18.00, 200, '25 cm', ['Cotton', 'Polyester filling'], 'toy', 'Sewn from handloom offcuts with embroidered eyes, for ages 3 and up.', 14),
            'muslin-baby-wraps' => $p('Handloom muslin baby wraps (pair)', 'matara-toys', $h, 'Handmade toys & baby', 26.00, 300, '110 × 110 cm', ['Cotton muslin'], 'toy', 'Soft double-gauze wraps for swaddling or as a nursing cover.', 8),
            'batik-baby-quilt' => $p('Batik baby quilt', 'matara-toys', $h, 'Handmade toys & baby', 38.00, 600, '100 × 80 cm', ['Cotton', 'Cotton wadding'], 'batik2', 'A hand-quilted cot quilt with a soft batik top.', 4),
            'raksha-mask' => $p('Hand-painted naga raksha mask', 'ambalangoda-arts', $h, 'Woodcraft & masks', 48.00, 450, '32 cm', ['Kaduru wood', 'Natural paints'], 'wood', 'A cobra-crowned raksha dance mask, carved and painted in Ambalangoda.', 2),
            'wooden-pull-elephant' => $p('Wooden elephant pull-along toy', 'matara-toys', $h, 'Woodcraft & masks', 22.00, 400, '20 cm', ['Rubberwood', 'Non-toxic paint'], 'wood', 'A pull-along tusker on wooden wheels.', 6),
            'batik-gift-set' => $p('Batik gift set: scarf, cards and pouch', 'kandy-batik', $h, 'Handmade gift sets', 49.00, 350, 'Gift-boxed', ['Cotton', 'Silk', 'Card'], 'gift', 'A boxed set from one maker, so it ships as one parcel with one postage charge.', 6),
            'lace-table-gift-set' => $p('Beeralu lace table gift set', 'weligama-lace', $h, 'Handmade gift sets', 44.00, 300, 'Gift-boxed', ['Cotton thread'], 'gift', 'A table centre and four mats, boxed with a card about the lace makers.', 4),
            'corporate-elephant-set' => $p('Corporate gift: brass elephant and card', 'pilimathalawa-brass', $h, 'Handmade gift sets', 52.00, 950, 'Gift-boxed, minimum 10', ['Brass', 'Card'], 'gift', 'A small brass tusker with a printed story card. Bulk pricing on request.', 40),

            // ───────────── Mobiles & tablets ─────────────
            'nova-a55-smartphone' => $p('Nova A55 smartphone, 6.6" AMOLED, 128 GB', 'colombo-mobile', 'mobiles', 'Smartphones', 229.00, 420, '163 × 76 × 8 mm', ['Aluminium frame', 'Toughened glass', '5,000 mAh battery'], 'phone', 'A 50 MP triple camera, 120 Hz display and two-day battery. Dual SIM, unlocked, works on UK and Australian networks.', 15),
            'nova-x9-pro' => $p('Nova X9 Pro 5G smartphone, 256 GB', 'colombo-mobile', 'mobiles', 'Smartphones', 549.00, 450, '161 × 74 × 8 mm', ['Titanium-finish frame', 'Ceramic glass back'], 'phone', 'A flagship with a periscope zoom camera, 65 W charging and IP68 water resistance.', 6),
            'kairo-tab-10' => $p('Kairo Tab 10 tablet, 10.4", 64 GB, Wi-Fi', 'colombo-mobile', 'mobiles', 'Tablets', 179.00, 780, '248 × 157 × 7 mm', ['Aluminium body'], 'tablet', 'A slim tablet for streaming, reading and video calls, with quad speakers and a microSD slot.', 9),
            'dual-sim-feature-phone' => $p('Dual-SIM feature phone with torch', 'colombo-mobile', 'mobiles', 'Feature phones', 24.00, 250, '2.4" screen', ['Polycarbonate'], 'phone', 'Big buttons, FM radio and a week of standby. A favourite for parents and grandparents.', 20),
            'clear-shockproof-case' => $p('Clear shockproof phone case', 'colombo-mobile', 'mobiles', 'Cases & covers', 9.00, 60, 'Fits Nova A55 / X9', ['TPU', 'Polycarbonate'], 'phone', 'Air-cushion corners and raised lips protect the screen and camera.', 40),
            'gan-65w-charger' => $p('65 W GaN fast charger with USB-C cable', 'colombo-mobile', 'mobiles', 'Chargers & cables', 29.00, 180, 'UK or AU plug', ['GaN charger', '1 m braided cable'], 'plug', 'Charges a phone, tablet and laptop. Choose a UK or Australian plug at checkout.', 25),
            'power-bank-20000' => $p('20,000 mAh power bank, 22.5 W', 'colombo-mobile', 'mobiles', 'Power banks', 32.00, 400, '150 × 70 × 25 mm', ['Lithium-polymer cells'], 'battery', 'Charges a phone four times over, with USB-C in and out.', 18),
            'tempered-glass-2pack' => $p('Tempered-glass screen protector (2-pack)', 'colombo-mobile', 'mobiles', 'Screen protectors', 7.00, 50, 'Fits Nova A55', ['9H tempered glass'], 'phone', 'Bubble-free fitting with an alignment frame.', 50),

            // ───────────── Computers & laptops ─────────────
            'aero-14-laptop' => $p('Aero 14 laptop, 16 GB RAM, 512 GB SSD', 'digital-den', 'computers', 'Laptops', 699.00, 1900, '14" FHD IPS', ['Aluminium chassis', 'Backlit keyboard'], 'laptop', 'A light everyday laptop with an 8-core processor, all-day battery and a UK or AU keyboard layout.', 7),
            'aero-16-creator' => $p('Aero 16 creator laptop, 32 GB, 1 TB SSD', 'digital-den', 'computers', 'Laptops', 1299.00, 2400, '16" 2.5K, 120 Hz', ['Aluminium chassis', 'Dedicated graphics'], 'laptop', 'Colour-accurate screen and dedicated graphics for photo and video editing.', 3),
            'aio-24-desktop' => $p('24" all-in-one desktop PC', 'digital-den', 'computers', 'Desktops & all-in-ones', 589.00, 7500, '24" FHD touch', ['Aluminium stand'], 'monitor', 'A space-saving desktop with webcam, speakers, keyboard and mouse in the box.', 4),
            'qhd-27-monitor' => $p('27" QHD IPS monitor, 75 Hz', 'digital-den', 'computers', 'Monitors', 219.00, 5200, '2560 × 1440', ['IPS panel', 'Height-adjustable stand'], 'monitor', 'Sharp, colour-rich and height adjustable, with HDMI, DisplayPort and USB-C.', 6),
            'wireless-keyboard-mouse' => $p('Wireless keyboard and mouse combo', 'digital-den', 'computers', 'Keyboards & mice', 29.00, 700, 'Full size', ['ABS plastic'], 'mouse', 'Quiet keys, a long-life battery and one USB receiver for both.', 22),
            'portable-ssd-1tb' => $p('1 TB portable SSD, USB-C', 'digital-den', 'computers', 'Storage & memory', 89.00, 60, '85 × 55 × 9 mm', ['Aluminium shell'], 'laptop', 'Reads at up to 1,050 MB/s and survives a 2 m drop.', 14),
            'wifi6-router' => $p('Dual-band Wi-Fi 6 router', 'digital-den', 'computers', 'Networking', 59.00, 500, 'AX1800', ['4 external antennas'], 'wifi', 'Faster, steadier Wi-Fi for busy homes, set up from a phone app.', 10),
            'ink-tank-printer' => $p('Ink-tank colour printer, Wi-Fi', 'digital-den', 'computers', 'Printers & ink', 169.00, 5000, 'Print, scan, copy', ['Refillable ink tanks'], 'printer', 'Prints thousands of pages from the bottles in the box, at a fraction of cartridge cost.', 5),

            // ───────────── TV, audio & cameras ─────────────
            'smart-tv-43-4k' => $p('43" 4K smart LED TV', 'hill-capital-electronics', 'electronics', 'Televisions', 349.00, 9000, '43", 3840 × 2160', ['HDR10', 'Built-in streaming apps'], 'tv', 'Streaming apps, three HDMI ports and a voice remote. Double-boxed with corner guards.', 5),
            'qled-tv-55' => $p('55" 4K QLED smart TV', 'hill-capital-electronics', 'electronics', 'Televisions', 649.00, 15000, '55", 120 Hz', ['QLED panel', 'Dolby-class audio'], 'tv', 'Brighter colour and a 120 Hz panel for sport and gaming.', 3),
            'anc-headphones' => $p('Noise-cancelling wireless headphones', 'hill-capital-electronics', 'electronics', 'Headphones & earbuds', 119.00, 300, 'Over-ear, 40 h battery', ['Memory-foam cushions'], 'headphones', 'Hybrid ANC quietens traffic and flights. Folds into a hard case.', 12),
            'tws-earbuds' => $p('True wireless earbuds with charging case', 'hill-capital-electronics', 'electronics', 'Headphones & earbuds', 39.00, 90, '28 h with case', ['IPX5 sweat resistance'], 'headphones', 'Clear calls with four mics and a pocket-size case.', 30),
            'bt-speaker' => $p('Portable waterproof Bluetooth speaker', 'hill-capital-electronics', 'electronics', 'Speakers & soundbars', 49.00, 550, 'IP67, 20 W', ['Fabric grille', 'Rubber housing'], 'speaker', 'Loud, rugged and pool-proof, with 15 hours of play.', 16),
            'soundbar-21' => $p('2.1 soundbar with wireless subwoofer', 'hill-capital-electronics', 'electronics', 'Speakers & soundbars', 159.00, 6500, '240 W', ['HDMI ARC', 'Bluetooth'], 'speaker', 'Room-filling sound for films, with a separate bass unit you can hide away.', 6),
            'mirrorless-camera-kit' => $p('Mirrorless camera kit, 24 MP, 15–45 mm lens', 'hill-capital-electronics', 'electronics', 'Cameras', 799.00, 900, 'APS-C sensor, 4K video', ['Magnesium-alloy body'], 'camera', 'Interchangeable lenses, eye-tracking autofocus and 4K video in a travel-size body.', 3),
            'action-camera-4k' => $p('4K action camera with waterproof case', 'hill-capital-electronics', 'electronics', 'Cameras', 129.00, 250, '4K 60 fps', ['Waterproof to 40 m with case'], 'camera', 'For surfing in Arugam Bay or cycling to work, with stabilised video and mounts.', 8),
            'fitness-smartwatch' => $p('Fitness smartwatch with GPS and heart rate', 'hill-capital-electronics', 'electronics', 'Wearables', 89.00, 60, '1.4" AMOLED', ['Silicone strap', '5 ATM water resistance'], 'watch', 'Tracks runs, sleep and heart rate, with 10-day battery and phone notifications.', 14),
            'smart-plug-4pack' => $p('Wi-Fi smart plugs (4-pack)', 'hill-capital-electronics', 'electronics', 'Smart home', 35.00, 400, 'UK or AU plug', ['Energy monitoring'], 'plug', 'Switch lamps and fans by app, voice or schedule.', 20),

            // ───────────── Home appliances ─────────────
            'inverter-fridge-340' => $p('Double-door inverter refrigerator, 340 L', 'coolhome', 'appliances', 'Refrigerators', 529.00, 62000, '170 × 60 × 65 cm', ['Inverter compressor', 'Frost-free'], 'fridge', 'Quiet and energy-saving, with a big vegetable crisper. Shipped by sea freight.', 2),
            'front-load-washer-8kg' => $p('8 kg front-load washing machine', 'coolhome', 'appliances', 'Washing machines', 459.00, 65000, '85 × 60 × 56 cm', ['Inverter motor', '15 programmes'], 'washer', 'Gentle on clothes and water, with steam hygiene and quick-wash cycles.', 2),
            'inverter-ac-12000' => $p('Inverter split air conditioner, 12,000 BTU', 'coolhome', 'appliances', 'Air conditioners & fans', 489.00, 38000, 'Indoor + outdoor unit', ['R32 refrigerant', 'Inverter compressor'], 'fan', 'Cools a 20 m² room. Installation must be booked with a licensed local engineer.', 3),
            'pedestal-fan-16' => $p('16" pedestal fan with remote', 'coolhome', 'appliances', 'Air conditioners & fans', 45.00, 5500, '16" blades, 3 speeds', ['Steel stand'], 'fan', 'Oscillating fan with a timer and quiet night mode.', 12),
            'mixer-grinder-750' => $p('Mixer grinder, 750 W, 3 jars', 'coolhome', 'appliances', 'Kitchen appliances', 59.00, 4200, '1.5 L / 1 L / 0.4 L jars', ['Stainless steel jars'], 'blender', 'Grinds coconut, chillies and spices for Sri Lankan cooking, and blends smoothies too.', 9),
            'air-fryer-55' => $p('Digital air fryer, 5.5 L', 'coolhome', 'appliances', 'Kitchen appliances', 89.00, 5000, '5.5 L basket', ['Non-stick basket'], 'pot', 'Crisp food with a spoon of oil and eight one-touch presets.', 10),
            'rice-cooker-18' => $p('Rice cooker, 1.8 L', 'coolhome', 'appliances', 'Kitchen appliances', 39.00, 2800, '10 cups', ['Non-stick inner pot', 'Steamer tray'], 'pot', 'Perfect rice every time, then keeps it warm for hours.', 15),
            'stick-vacuum' => $p('Cordless stick vacuum cleaner', 'coolhome', 'appliances', 'Vacuum cleaners', 159.00, 3500, '45 min runtime', ['HEPA filter'], 'vacuum', 'Converts to a handheld for sofas, car seats and stairs.', 6),
            'steam-iron-2400' => $p('Steam iron, 2,400 W', 'coolhome', 'appliances', 'Irons & garment care', 29.00, 1400, '300 ml tank', ['Ceramic soleplate'], 'iron', 'Powerful steam shot and anti-drip for crisp office shirts.', 18),
            'ro-water-purifier' => $p('RO water purifier, 7-stage', 'coolhome', 'appliances', 'Water purifiers', 149.00, 8000, '10 L tank', ['RO membrane', 'UV lamp'], 'bottle', 'Removes salts, metals and bacteria. Wall-mounted, with a filter-change alert.', 5),

            // ───────────── Gaming ─────────────
            'handheld-console' => $p('Handheld game console, 7" screen', 'level-up', 'gaming', 'Consoles', 299.00, 600, '7" OLED, 64 GB', ['Detachable controllers'], 'gamepad', 'Play on the go or dock to a TV. Region-free.', 5),
            'wireless-controller' => $p('Wireless game controller', 'level-up', 'gaming', 'Controllers & accessories', 49.00, 280, 'Bluetooth + USB-C', ['Hall-effect sticks'], 'gamepad', 'No stick drift, with rumble and a 30-hour battery. Works with PC and phone.', 20),
            'hill-country-rally' => $p('Hill Country Rally (racing game)', 'level-up', 'gaming', 'Video games', 39.00, 100, 'Disc + download code', ['Age 7+'], 'gamepad', 'An open-world rally across tea estates and mountain passes, split-screen for two players.', 25),
            'gaming-chair' => $p('Ergonomic gaming chair with lumbar pillow', 'level-up', 'gaming', 'Gaming chairs', 189.00, 19000, '4D armrests, 155° recline', ['PU leather', 'Steel frame'], 'chair', 'High-back support for long sessions, flat-packed with tools.', 4),
            'mechanical-keyboard' => $p('RGB mechanical gaming keyboard', 'level-up', 'gaming', 'PC gaming gear', 69.00, 950, 'Tenkeyless, hot-swap', ['Aluminium top plate'], 'keys', 'Tactile switches, per-key lighting and a detachable USB-C cable.', 12),
            'gaming-headset' => $p('Gaming headset with detachable mic', 'level-up', 'gaming', 'PC gaming gear', 59.00, 330, '7.1 surround', ['Memory-foam cushions'], 'headphones', 'Hear footsteps clearly; the noise-cancelling mic keeps chat clean.', 15),

            // ───────────── Women’s fashion ─────────────
            'floral-wrap-dress' => $p('Floral wrap midi dress', 'style-street', 'womens-fashion', 'Dresses', 34.00, 280, 'UK 6–20', ['Viscose'], 'dress', 'A flowing tropical print that works from office to dinner.', 18),
            'linen-blouse' => $p('Linen button-down blouse', 'style-street', 'womens-fashion', 'Tops & blouses', 26.00, 200, 'UK 6–20', ['Linen', 'Cotton'], 'shirt', 'Breathable linen in white, sage and sand.', 20),
            'osariya-saree-set' => $p('Kandyan osariya saree with blouse', 'style-street', 'womens-fashion', 'Sarees & ethnic wear', 89.00, 650, '6 m + stitched blouse', ['Silk-blend', 'Zari border'], 'dress', 'The Kandyan-style saree worn at weddings and ceremonies, with a ready-stitched blouse in your size.', 6),
            'high-rise-jeans' => $p('High-rise stretch skinny jeans', 'style-street', 'womens-fashion', 'Jeans & trousers', 32.00, 450, 'UK 6–20, 3 lengths', ['Cotton', 'Elastane'], 'dress', 'Soft-stretch denim made in Sri Lanka for international labels, sold under the store’s own name.', 22),
            'cotton-pyjama-set' => $p('Cotton pyjama set', 'style-street', 'womens-fashion', 'Nightwear & lingerie', 22.00, 300, 'XS–XXL', ['Cotton jersey'], 'dress', 'A soft tee and drawstring trousers.', 16),
            'yoga-leggings' => $p('High-waist seamless yoga leggings', 'style-street', 'womens-fashion', 'Activewear', 24.00, 200, 'XS–XL', ['Nylon', 'Elastane'], 'dress', 'Squat-proof and sweat-wicking, with a hidden waistband pocket.', 24),

            // ───────────── Men’s fashion ─────────────
            'pique-polo' => $p('Piqué cotton polo shirt', 'style-street', 'mens-fashion', 'T-shirts & polos', 19.00, 220, 'S–XXXL', ['Cotton piqué'], 'shirt', 'A classic polo in 12 colours that holds its shape wash after wash.', 30),
            'oxford-shirt' => $p('Slim-fit Oxford office shirt', 'style-street', 'mens-fashion', 'Shirts', 27.00, 260, 'Collar 14.5–17.5"', ['Cotton Oxford'], 'shirt', 'Non-iron finish and a button-down collar.', 20),
            'stretch-chinos' => $p('Stretch chino trousers', 'style-street', 'mens-fashion', 'Trousers & jeans', 29.00, 420, 'W28–W40', ['Cotton', 'Elastane'], 'shirt', 'Tapered chinos with a little stretch for comfort.', 18),
            'national-dress-set' => $p('National dress set: white kurta and sarong', 'style-street', 'mens-fashion', 'Sarongs & national wear', 45.00, 500, 'S–XXL', ['Cotton'], 'shirt', 'The white long-sleeve shirt and sarong worn for Avurudu and ceremonies.', 10),
            'boxer-briefs-3' => $p('Cotton boxer briefs (3-pack)', 'style-street', 'mens-fashion', 'Innerwear & socks', 15.00, 200, 'S–XXL', ['Cotton', 'Elastane'], 'shirt', 'Soft waistband and no-ride legs.', 40),
            'bomber-jacket' => $p('Lightweight water-resistant bomber jacket', 'style-street', 'mens-fashion', 'Jackets & blazers', 49.00, 650, 'S–XXL', ['Recycled polyester'], 'shirt', 'Packs into its own pocket for travel.', 9),

            // ───────────── Kids’ fashion ─────────────
            'girls-party-dress' => $p('Girls’ tiered cotton party dress', 'little-lanka', 'kids-fashion', 'Girls’ clothing', 22.00, 220, 'Ages 2–12', ['Cotton', 'Tulle'], 'kids', 'Twirly tiers and a satin sash for birthdays and weddings.', 14),
            'boys-tee-shorts-set' => $p('Boys’ T-shirt and shorts set', 'little-lanka', 'kids-fashion', 'Boys’ clothing', 16.00, 200, 'Ages 2–12', ['Cotton jersey'], 'kids', 'A dinosaur-print tee with pull-on shorts.', 20),
            'baby-rompers-3' => $p('Baby cotton rompers (3-pack)', 'little-lanka', 'kids-fashion', 'Baby clothing', 18.00, 180, '0–24 months', ['Organic cotton'], 'kids', 'Snap-button rompers that make nappy changes easy.', 25),
            'school-shirt-2pack' => $p('White school uniform shirts (2-pack)', 'little-lanka', 'kids-fashion', 'School uniforms', 12.00, 300, 'Ages 5–16', ['Polyester-cotton'], 'kids', 'Easy-iron white shirts that stay bright.', 30),
            'school-frock' => $p('White school uniform frock', 'little-lanka', 'kids-fashion', 'School uniforms', 14.00, 220, 'Ages 5–14', ['Polyester-cotton'], 'kids', 'The standard Sri Lankan school frock, with a matching belt.', 30),

            // ───────────── Shoes & footwear ─────────────
            'mens-oxford-shoes' => $p('Men’s leather Oxford shoes', 'stride-footwear', 'shoes', 'Men’s shoes', 59.00, 1100, 'UK 6–12', ['Cow leather upper', 'Rubber sole'], 'shoe', 'Polished leather lace-ups for office and occasions.', 10),
            'womens-block-heels' => $p('Women’s block-heel sandals', 'stride-footwear', 'shoes', 'Women’s shoes', 35.00, 600, 'UK 3–8', ['Faux suede', 'Padded insole'], 'shoe', 'A stable 6 cm heel you can wear all day.', 12),
            'running-shoes' => $p('Lightweight running shoes', 'stride-footwear', 'shoes', 'Sports shoes', 49.00, 650, 'UK 4–12', ['Knit upper', 'EVA midsole'], 'shoe', 'Breathable knit and springy cushioning for daily runs.', 15),
            'rubber-flip-flops' => $p('Rubber flip-flops', 'stride-footwear', 'shoes', 'Sandals & slippers', 6.00, 250, 'UK 3–12', ['Natural rubber'], 'shoe', 'Sri Lankan natural-rubber slippers that last for years.', 50),
            'kids-light-sneakers' => $p('Kids’ light-up sneakers', 'stride-footwear', 'shoes', 'Kids’ & school shoes', 25.00, 450, 'Kids 5–UK 2', ['Mesh upper', 'Velcro straps'], 'shoe', 'LED soles flash with every step; USB rechargeable.', 18),
            'black-school-shoes' => $p('Black school shoes', 'stride-footwear', 'shoes', 'Kids’ & school shoes', 22.00, 600, 'Kids 10–UK 7', ['Synthetic leather', 'Non-marking sole'], 'shoe', 'Scuff-resistant school shoes with a strong stitched sole.', 25),

            // ───────────── Bags, luggage & travel ─────────────
            'faux-leather-tote' => $p('Structured faux-leather tote', 'carry-co', 'bags-travel', 'Handbags', 39.00, 700, '38 × 28 × 14 cm', ['PU leather', 'Cotton lining'], 'handbag', 'Fits a laptop, with a zip pocket and detachable pouch.', 12),
            'anti-theft-backpack' => $p('Anti-theft laptop backpack, 15.6"', 'carry-co', 'bags-travel', 'Backpacks', 45.00, 900, '45 × 30 × 15 cm', ['Water-resistant polyester'], 'suitcase', 'Hidden zips, a USB charging port and a padded laptop sleeve.', 16),
            'cabin-suitcase-55' => $p('Hard-shell cabin suitcase, 55 cm', 'carry-co', 'bags-travel', 'Luggage & suitcases', 79.00, 2800, '55 × 40 × 20 cm', ['Polycarbonate shell', 'Spinner wheels'], 'suitcase', 'Airline cabin size with a TSA lock and expandable zip.', 9),
            'checkin-suitcase-75' => $p('Large check-in suitcase, 75 cm', 'carry-co', 'bags-travel', 'Luggage & suitcases', 119.00, 4500, '75 × 50 × 30 cm', ['Polycarbonate shell', 'Spinner wheels'], 'suitcase', 'Room for a month away, with compression straps.', 6),
            'rfid-cardholder' => $p('RFID-blocking slim cardholder', 'carry-co', 'bags-travel', 'Wallets & cardholders', 15.00, 60, '10 × 7 cm', ['Aluminium', 'Leather-look trim'], 'handbag', 'Holds 8 cards and fans them out with one push.', 30),
            'travel-pillow-set' => $p('Travel neck pillow and eye mask set', 'carry-co', 'bags-travel', 'Travel accessories', 14.00, 300, 'One size', ['Memory foam', 'Silk-touch mask'], 'suitcase', 'For long flights home, with earplugs and a carry pouch.', 20),

            // ───────────── Watches, jewellery & eyewear ─────────────
            'mens-chronograph' => $p('Men’s stainless steel chronograph watch', 'gem-time', 'watches-jewellery', 'Men’s watches', 129.00, 180, '42 mm, 10 ATM', ['Stainless steel', 'Sapphire crystal'], 'watch', 'Quartz chronograph with a scratch-resistant crystal and 2-year warranty.', 7),
            'womens-mesh-watch' => $p('Women’s rose-gold mesh watch', 'gem-time', 'watches-jewellery', 'Women’s watches', 89.00, 120, '32 mm, 3 ATM', ['Stainless steel mesh', 'Rose-gold plating'], 'watch', 'A minimalist dial on an adjustable magnetic mesh strap.', 9),
            'gold-chain-22kt' => $p('22 kt gold chain, 8 g', 'gem-time', 'watches-jewellery', 'Gold & fine jewellery', 690.00, 60, '50 cm', ['22 kt gold, hallmarked'], 'ring', 'A hallmarked 22 kt chain, priced on the day’s gold rate. Insured shipping.', 3),
            'gold-plated-hoops' => $p('Gold-plated hoop earrings', 'gem-time', 'watches-jewellery', 'Fashion jewellery', 19.00, 40, '3 cm', ['Brass', '18 kt gold plating'], 'ring', 'Lightweight, nickel-free hoops for every day.', 25),
            'polarised-aviators' => $p('Polarised aviator sunglasses', 'gem-time', 'watches-jewellery', 'Sunglasses & eyewear', 29.00, 80, 'UV400', ['Metal frame', 'Polarised lenses'], 'glasses', 'Cut glare at the beach or on the road. Hard case included.', 18),
            'loose-blue-sapphire' => $p('Loose Ceylon blue sapphire (1.0 ct)', 'ratnapura-gems', 'watches-jewellery', 'Gemstones', 320.00, 50, '1.0 ct oval', ['Natural sapphire'], 'gem', 'A cornflower-blue oval sapphire from Ratnapura, cut in the family workshop.', 1),
            'loose-yellow-sapphire' => $p('Loose Ceylon yellow sapphire (1.5 ct)', 'gem-time', 'watches-jewellery', 'Gemstones', 260.00, 50, '1.5 ct cushion', ['Natural sapphire'], 'gem', 'A bright canary-yellow sapphire with a lab report.', 1),

            // ───────────── Home & living ─────────────
            'bedsheet-set-queen' => $p('Cotton bedsheet set, queen, 300 TC', 'home-nest', 'home-living', 'Bedding & bath', 39.00, 1500, 'Flat + fitted + 2 pillowcases', ['Cotton percale'], 'bed', 'Cool, crisp percale that suits warm nights.', 14),
            'bath-towel-set' => $p('Bath towel set (4 pieces)', 'home-nest', 'home-living', 'Bedding & bath', 25.00, 1600, '2 bath + 2 hand', ['Cotton terry, 550 gsm'], 'bed', 'Thick, absorbent and quick-drying.', 16),
            'framed-botanical-prints' => $p('Framed botanical prints (set of 3)', 'home-nest', 'home-living', 'Home décor', 29.00, 1800, '30 × 40 cm each', ['Paper print', 'Metal frame'], 'lamp', 'Tropical leaves in slim black frames.', 10),
            'led-floor-lamp' => $p('LED floor lamp with shelves', 'home-nest', 'home-living', 'Lighting', 49.00, 4500, '160 cm', ['Metal', 'Engineered board'], 'lamp', 'A reading lamp with three display shelves, dimmable.', 7),
            'fabric-storage-boxes' => $p('Fabric storage boxes (set of 3)', 'home-nest', 'home-living', 'Storage & organisation', 19.00, 900, '33 × 33 × 33 cm', ['Non-woven fabric'], 'lamp', 'Foldable cubes with handles for shelves and wardrobes.', 20),
            'blackout-curtains' => $p('Blackout curtains (pair)', 'home-nest', 'home-living', 'Curtains & rugs', 35.00, 1800, '2 × 140 × 230 cm', ['Triple-weave polyester'], 'lamp', 'Blocks light and heat; eyelet top.', 12),
            'shaggy-rug' => $p('Shaggy area rug, 160 × 230 cm', 'home-nest', 'home-living', 'Curtains & rugs', 69.00, 4500, '160 × 230 cm', ['Polypropylene pile'], 'lamp', 'Thick and soft underfoot, in grey, cream or blush.', 6),
            'spin-mop-bucket' => $p('Spin mop and bucket set', 'home-nest', 'home-living', 'Cleaning & laundry', 25.00, 2500, 'With 2 refill heads', ['Microfibre', 'Stainless spinner'], 'spray', 'Wring the mop with a foot pedal, hands-free.', 15),

            // ───────────── Furniture ─────────────
            'fabric-sofa-3' => $p('3-seater fabric sofa', 'moratuwa-furniture', 'furniture', 'Living room', 499.00, 45000, '210 × 85 × 85 cm', ['Steel frame', 'High-density foam', 'Polyester linen'], 'sofa', 'A deep-seated sofa with removable covers, shipped by sea freight.', 3),
            'metal-bed-frame' => $p('Queen metal bed frame with headboard', 'moratuwa-furniture', 'furniture', 'Bedroom', 229.00, 30000, '160 × 200 cm', ['Powder-coated steel'], 'bed', 'Sturdy, squeak-free and flat-packed; no box spring needed.', 4),
            'mesh-office-chair' => $p('Ergonomic mesh office chair', 'moratuwa-furniture', 'furniture', 'Office furniture', 129.00, 15000, 'Adjustable lumbar and arms', ['Mesh back', 'Nylon base'], 'chair', 'Breathable mesh keeps you cool on long working days.', 8),
            'computer-desk-120' => $p('Computer desk with drawers, 120 cm', 'moratuwa-furniture', 'furniture', 'Office furniture', 99.00, 25000, '120 × 60 × 75 cm', ['Steel legs', 'Engineered board'], 'chair', 'A home-office desk with cable tray and two drawers.', 6),
            'glass-dining-set' => $p('4-seater glass dining set', 'moratuwa-furniture', 'furniture', 'Dining', 349.00, 48000, '120 × 75 cm table', ['Tempered glass', 'Steel', 'PU seats'], 'sofa', 'A tempered-glass table with four padded chairs.', 2),
            'rattan-lounge-chair' => $p('Rattan lounge chair with cushion', 'moratuwa-furniture', 'furniture', 'Outdoor & rattan', 119.00, 9000, '75 × 80 × 85 cm', ['Natural rattan cane', 'Cotton cushion'], 'chair', 'Hand-woven cane, airy and cool on a verandah.', 5),
            'teak-dining-table' => $p('Teak dining table, 6-seater', 'moratuwa-furniture', 'furniture', 'Solid timber furniture', 899.00, 70000, '180 × 90 cm', ['Solid teak'], 'wood', 'A solid teak table from Moratuwa craftsmen.', 1),

            // ───────────── Kitchen & dining ─────────────
            'nonstick-cookware-set' => $p('Non-stick cookware set (5 pieces)', 'kitchen-pro', 'kitchen', 'Cookware', 79.00, 4500, 'Fry pan, wok, 2 saucepans, lid', ['Aluminium', 'PFOA-free coating'], 'pot', 'Works on gas, electric and induction hobs.', 9),
            'pressure-cooker-5l' => $p('Pressure cooker, 5 L', 'kitchen-pro', 'kitchen', 'Cookware', 45.00, 2600, '5 L', ['Stainless steel'], 'pot', 'Cooks dhal, chickpeas and meat curries in a third of the time.', 11),
            'porcelain-dinner-set' => $p('Porcelain dinner set, 18 pieces', 'kitchen-pro', 'kitchen', 'Dinnerware', 69.00, 7500, 'Service for 6', ['Porcelain'], 'cup', 'Classic white with a fine gold rim. Made in Sri Lanka’s porcelain belt.', 6),
            'coconut-scraper' => $p('Coconut scraper (hiramane) with suction base', 'kitchen-pro', 'kitchen', 'Kitchen tools & gadgets', 15.00, 600, 'Table-top', ['Stainless steel blade', 'ABS base'], 'pot', 'The Sri Lankan kitchen essential for fresh grated coconut, made for worktops abroad.', 20),
            'vacuum-flask-1l' => $p('Vacuum-insulated flask, 1 L', 'kitchen-pro', 'kitchen', 'Drinkware & flasks', 22.00, 500, '1 litre', ['Stainless steel 304'], 'bottle', 'Keeps tea hot for 24 hours or water cold for 36.', 25),
            'glass-food-containers' => $p('Glass food containers (set of 5)', 'kitchen-pro', 'kitchen', 'Food storage', 29.00, 3000, '0.4–1.5 L', ['Borosilicate glass', 'Locking lids'], 'cup', 'Oven, microwave and freezer safe, with leak-proof lids.', 14),
            'bakeware-set' => $p('Bakeware set (6 pieces)', 'kitchen-pro', 'kitchen', 'Bakeware', 35.00, 2600, 'Cake, loaf, muffin and sheet pans', ['Carbon steel', 'Non-stick'], 'pot', 'For love cake, butter cake and Christmas baking.', 8),

            // ───────────── Tools & home improvement ─────────────
            'cordless-drill-18v' => $p('Cordless drill driver, 18 V, 2 batteries', 'buildpro', 'tools', 'Power tools', 79.00, 2200, '2 × 2.0 Ah', ['Brushless motor'], 'wrench', 'Drills wood, metal and masonry, with a case and 30-piece bit set.', 8),
            'hand-tool-kit' => $p('Hand tool kit, 108 pieces', 'buildpro', 'tools', 'Hand tools', 45.00, 4500, 'Blow-moulded case', ['Chrome-vanadium steel'], 'wrench', 'Sockets, spanners, screwdrivers, pliers and a hammer.', 10),
            'led-bulbs-10' => $p('LED bulbs, 9 W (10-pack)', 'buildpro', 'tools', 'Electrical & lighting', 15.00, 600, 'B22 or E27', ['Cool daylight 6500 K'], 'bulb', 'Uses 85% less power than old bulbs.', 40),
            'solar-panel-kit' => $p('Solar panel kit, 200 W', 'buildpro', 'tools', 'Solar & power backup', 189.00, 14000, '2 × 100 W panels', ['Monocrystalline cells', 'MPPT controller'], 'bulb', 'Panels, controller and cables for a cabin, boat or backup system.', 4),
            'inverter-ups-1kva' => $p('Home inverter UPS, 1 kVA', 'buildpro', 'tools', 'Solar & power backup', 159.00, 12000, 'Pure sine wave', ['Steel case'], 'plug', 'Keeps lights, fans and Wi-Fi on through power cuts. Battery sold separately.', 5),
            'rain-shower-set' => $p('Rain shower head set', 'buildpro', 'tools', 'Plumbing & bathroom', 39.00, 2500, '25 cm head + handheld', ['Stainless steel', 'Chrome finish'], 'wrench', 'Wall-mounted riser with a large rain head and handheld wand.', 9),
            'wifi-security-camera' => $p('Wi-Fi security camera, 2K', 'buildpro', 'tools', 'Safety & security', 39.00, 400, 'Indoor/outdoor, IP66', ['Night vision', 'Two-way audio'], 'camera', 'Motion alerts on your phone and local or cloud recording.', 15),

            // ───────────── Garden & outdoor ─────────────
            'dendrobium-orchid' => $p('Dendrobium orchid in pot', 'green-thumb', 'garden', 'Plants & seeds', 25.00, 1200, '40 cm tall', ['Live plant'], 'plant', 'A flowering orchid from the hill country.', 6),
            'vegetable-seed-pack' => $p('Vegetable seed pack (10 varieties)', 'green-thumb', 'garden', 'Plants & seeds', 9.00, 100, '10 packets', ['Seeds'], 'plant', 'Brinjal, okra, long beans, chillies and more.', 20),
            'self-watering-planters' => $p('Self-watering planters (set of 3)', 'green-thumb', 'garden', 'Pots & planters', 19.00, 900, '15 / 20 / 25 cm', ['Recycled plastic'], 'plant', 'A water reservoir keeps herbs happy for a week.', 18),
            'garden-tool-set' => $p('Garden tool set (5 pieces)', 'green-thumb', 'garden', 'Garden tools', 29.00, 1800, 'With carry bag', ['Stainless steel', 'Wooden-look handles'], 'wrench', 'Trowel, fork, pruner, weeder and rake.', 12),
            'expandable-hose' => $p('Expandable garden hose, 30 m', 'green-thumb', 'garden', 'Watering & irrigation', 25.00, 1100, '30 m with spray gun', ['Latex core', 'Fabric sleeve'], 'plant', 'Shrinks back to a third of its length after use.', 14),
            'solar-garden-lights' => $p('Solar garden path lights (8-pack)', 'green-thumb', 'garden', 'Outdoor lighting & décor', 29.00, 1500, '35 cm stakes', ['Stainless steel', 'Solar cells'], 'bulb', 'Charge by day and glow for 8 hours at night.', 16),
            'charcoal-bbq-grill' => $p('Portable charcoal BBQ grill', 'green-thumb', 'garden', 'BBQ & outdoor cooking', 49.00, 5500, '45 cm grill', ['Enamelled steel'], 'pot', 'A kettle grill with a lid and ash catcher.', 7),

            // ───────────── Groceries ─────────────
            'ceylon-tea-bopf-400' => $p('Ceylon black tea, BOPF, 400 g', 'lanka-pantry', 'grocery', 'Tea & coffee', 9.00, 450, '400 g pack', ['Black tea'], 'cup', 'A strong everyday tea for milk tea and plain tea alike.', 40),
            'uva-black-tea' => $p('Uva high-grown black tea (100 g tin)', 'highland-tea', 'grocery', 'Tea & coffee', 12.00, 180, '100 g', ['Black tea'], 'tea', 'A bright, brisk BOP from 1,500 m, picked in the Uva season.', 20),
            'silver-tips-white-tea' => $p('Silver tips white tea (50 g)', 'highland-tea', 'grocery', 'Tea & coffee', 28.00, 120, '50 g', ['White tea buds'], 'tea', 'Hand-rolled buds dried in the sun.', 8),
            'ceylon-green-tea' => $p('Ceylon green tea (100 g)', 'highland-tea', 'grocery', 'Tea & coffee', 11.00, 160, '100 g', ['Green tea'], 'tea', 'A gentle, grassy green tea from the same garden.', 15),
            'regional-tea-chest' => $p('Tea chest: six regional teas', 'highland-tea', 'grocery', 'Tea & coffee', 34.00, 700, '6 × 50 g', ['Black tea'], 'tea', 'Nuwara Eliya, Uva, Dimbula, Kandy, Ruhuna and Sabaragamuwa side by side.', 6),
            'ceylon-arabica-coffee' => $p('Ceylon arabica coffee, ground, 250 g', 'lanka-pantry', 'grocery', 'Tea & coffee', 12.00, 280, '250 g', ['Arabica coffee'], 'cup', 'Medium-roast highland coffee with notes of cocoa and spice.', 18),
            'red-kekulu-rice' => $p('Red kekulu rice, 5 kg', 'lanka-pantry', 'grocery', 'Rice & grains', 14.00, 5100, '5 kg', ['Red raw rice'], 'rice', 'Nutty, wholesome red rice for everyday rice and curry.', 25),
            'samba-rice' => $p('Samba rice, 5 kg', 'lanka-pantry', 'grocery', 'Rice & grains', 13.00, 5100, '5 kg', ['White samba rice'], 'rice', 'The small-grain rice for kiribath and lunch packets.', 25),
            'ceylon-cinnamon-quills' => $p('True Ceylon cinnamon quills, Alba grade (100 g)', 'matale-spice', 'grocery', 'Spices & condiments', 14.00, 150, '100 g', ['Cinnamomum verum bark'], 'spice', 'The finest, thinnest quills, peeled by hand.', 20),
            'roasted-curry-powder' => $p('Roasted curry powder (200 g)', 'matale-spice', 'grocery', 'Spices & condiments', 8.00, 250, '200 g', ['Coriander', 'Cumin', 'Fennel', 'Curry leaf', 'Cinnamon'], 'spice', 'A dark-roasted Sri Lankan blend for meat and fish curries.', 25),
            'spice-box' => $p('Spice box: eight whole spices', 'matale-spice', 'grocery', 'Spices & condiments', 29.00, 600, '8 × 40 g', ['Cinnamon', 'Cardamom', 'Clove', 'Pepper', 'Nutmeg', 'Mace', 'Fenugreek', 'Mustard seed'], 'spice', 'A gift box of the garden’s whole spices with a recipe card.', 8),
            'seeni-sambol-jar' => $p('Seeni sambol (300 g jar)', 'lanka-pantry', 'grocery', 'Spices & condiments', 6.00, 450, '300 g', ['Onion', 'Chilli', 'Maldive fish', 'Spices'], 'grocery', 'Sweet-and-spicy caramelised onion relish for bread, hoppers and buns.', 30),
            'kithul-treacle' => $p('Kithul treacle (350 ml)', 'matale-spice', 'grocery', 'Snacks & sweets', 12.00, 650, '350 ml bottle', ['Kithul palm sap'], 'spice', 'The syrup poured over curd in every Sri Lankan home.', 10),
            'avurudu-sweets-box' => $p('Avurudu sweets box', 'lanka-pantry', 'grocery', 'Snacks & sweets', 18.00, 900, 'Kokis, kavum, aluwa, mung kavum', ['Rice flour', 'Coconut', 'Treacle'], 'grocery', 'A New Year table in a box, packed in sealed tins.', 15),
            'roasted-cashews' => $p('Roasted cashew nuts, 500 g', 'lanka-pantry', 'grocery', 'Snacks & sweets', 16.00, 550, '500 g', ['Cashew nuts', 'Sea salt'], 'grocery', 'Large whole Sri Lankan cashews, lightly salted.', 20),
            'king-coconut-water' => $p('King coconut water (6 × 330 ml)', 'lanka-pantry', 'grocery', 'Beverages', 12.00, 2200, '6 cans', ['King coconut water'], 'bottle', 'Naturally sweet thambili water, nothing added.', 24),
            'coconut-milk-powder' => $p('Coconut milk powder, 300 g', 'lanka-pantry', 'grocery', 'Cooking essentials', 5.00, 330, '300 g', ['Coconut milk', 'Maltodextrin'], 'grocery', 'Mix with warm water for instant kiri hodi and curries.', 40),
            'virgin-coconut-oil-1l' => $p('Virgin coconut oil, 1 L', 'lanka-pantry', 'grocery', 'Cooking essentials', 15.00, 1100, '1 litre', ['Cold-pressed coconut oil'], 'bottle', 'Cold-pressed for cooking, baking and hair care.', 20),
            'karthakolomban-mangoes' => $p('Karthakolomban mango box, 2 kg', 'lanka-pantry', 'grocery', 'Fresh fruit & vegetables', 15.00, 2200, 'About 6 mangoes', ['Fresh mango'], 'produce', 'Sri Lanka’s favourite mango, sweet and fibre-free.', 10),
            'laundry-powder-3kg' => $p('Laundry detergent powder, 3 kg', 'lanka-pantry', 'grocery', 'Household cleaning', 9.00, 3100, '3 kg', ['Detergent'], 'spray', 'Removes curry and tea stains in a cold wash.', 30),

            // ───────────── Beauty & personal care ─────────────
            'vitamin-c-serum' => $p('Vitamin C brightening serum, 30 ml', 'glow-beauty', 'beauty', 'Skin care', 18.00, 120, '30 ml', ['15% vitamin C', 'Hyaluronic acid'], 'bottle', 'Evens skin tone and fades dark spots. Fragrance-free.', 20),
            'spf50-sunscreen' => $p('SPF 50 sunscreen gel, 50 ml', 'glow-beauty', 'beauty', 'Skin care', 14.00, 90, '50 ml', ['Broad-spectrum UVA/UVB filters'], 'bottle', 'Light, non-greasy and no white cast, made for humid days.', 25),
            'matte-lipstick-set' => $p('Matte liquid lipstick set (4 shades)', 'glow-beauty', 'beauty', 'Make-up', 22.00, 120, '4 × 3 ml', ['Vitamin E'], 'lipstick', 'Long-wear nudes and berries for South Asian skin tones.', 18),
            'argan-shampoo-duo' => $p('Argan repair shampoo and conditioner', 'glow-beauty', 'beauty', 'Hair care', 19.00, 900, '2 × 400 ml', ['Argan oil', 'Sulphate-free'], 'bottle', 'Softens dry, frizzy hair after sun and sea.', 15),
            'oud-rose-parfum' => $p('Eau de parfum, oud and rose, 100 ml', 'glow-beauty', 'beauty', 'Fragrances', 65.00, 400, '100 ml', ['Alcohol-based fragrance'], 'perfume', 'A warm oud and Damask rose scent.', 6),
            'beard-grooming-kit' => $p('Men’s beard grooming kit', 'glow-beauty', 'beauty', 'Men’s grooming', 29.00, 450, 'Oil, balm, comb, scissors', ['Argan oil', 'Shea butter'], 'bottle', 'Everything to keep a beard soft and shaped.', 12),
            'ionic-hair-dryer' => $p('Ionic hair dryer, 1,800 W', 'glow-beauty', 'beauty', 'Beauty tools', 35.00, 700, 'UK or AU plug', ['Ionic technology', '3 heat settings'], 'lipstick', 'Fast drying with less frizz; foldable handle.', 10),
            'coconut-milk-soap' => $p('Coconut milk soap (3 bars)', 'kelani-soap', 'beauty', 'Bath & body', 15.00, 360, '3 × 100 g', ['Virgin coconut oil', 'Coconut milk'], 'soap', 'Gentle cold-process bars, cured for six weeks.', 14),
            'cinnamon-body-butter' => $p('Cinnamon and coconut body butter', 'kelani-soap', 'beauty', 'Bath & body', 19.00, 250, '150 g jar', ['Virgin coconut oil', 'Cocoa butter', 'Cinnamon leaf oil'], 'soap', 'A rich whipped butter with a warm spice scent.', 9),
            'virgin-coconut-hair-oil' => $p('Virgin coconut hair oil (200 ml)', 'kelani-soap', 'beauty', 'Hair care', 11.00, 300, '200 ml', ['Virgin coconut oil', 'Curry leaf'], 'soap', 'Cold-pressed oil infused with curry leaf, as used by generations of Sri Lankan grandmothers.', 12),

            // ───────────── Health & wellness ─────────────
            'multivitamin-60' => $p('Daily multivitamin tablets (60)', 'wellcare', 'health', 'Vitamins & supplements', 15.00, 150, '2-month supply', ['Vitamins A–K', 'Zinc', 'Iron'], 'pill', '23 vitamins and minerals in one tablet a day.', 30),
            'bp-monitor' => $p('Digital blood pressure monitor', 'wellcare', 'health', 'Medical devices', 39.00, 500, 'Upper arm, 22–42 cm cuff', ['Irregular heartbeat detection'], 'heart', 'Clinically validated, stores readings for two users.', 12),
            'infrared-thermometer' => $p('Infrared forehead thermometer', 'wellcare', 'health', 'Medical devices', 19.00, 150, '1-second reading', ['Fever alarm'], 'heart', 'No-touch readings for babies and adults.', 20),
            'whey-protein-1kg' => $p('Whey protein, chocolate, 1 kg', 'wellcare', 'health', 'Sports nutrition', 39.00, 1100, '33 servings', ['Whey concentrate', 'Cocoa'], 'pill', '24 g of protein per scoop, mixes smooth in water or milk.', 14),
            'hand-sanitiser-500' => $p('Hand sanitiser gel and soap refill pack', 'wellcare', 'health', 'Personal hygiene', 12.00, 1200, '500 ml gel + 1 L soap', ['Aloe vera'], 'spray', 'Gentle, moisturising and refill-friendly.', 25),
            'first-aid-kit' => $p('First-aid kit, 60 pieces', 'wellcare', 'health', 'First aid', 18.00, 500, 'Zip case', ['Plasters', 'Bandages', 'Antiseptic wipes'], 'heart', 'For home, car or travel, with a printed first-aid guide.', 20),
            'moringa-capsules' => $p('Moringa leaf capsules (90)', 'wellcare', 'health', 'Ayurveda & herbal', 12.00, 120, '90 capsules', ['Moringa oleifera leaf'], 'herbal', 'A traditional green superfood in easy capsules.', 15),
            'herbal-massage-oil' => $p('Herbal massage oil (100 ml)', 'ruhunu-herbal', 'health', 'Ayurveda & herbal', 15.00, 200, '100 ml', ['Sesame oil', 'Herbal extracts'], 'herbal', 'A warming oil for muscles and joints, made to a family recipe.', 10),
            'coriander-herbal-drink' => $p('Coriander and ginger herbal drink (20 sachets)', 'ruhunu-herbal', 'health', 'Ayurveda & herbal', 9.00, 150, '20 sachets', ['Coriander seed', 'Ginger', 'Pepper'], 'herbal', 'The classic home remedy for colds, ready to brew.', 15),
            'herbal-balm' => $p('Herbal balm (25 g)', 'ruhunu-herbal', 'health', 'Ayurveda & herbal', 7.00, 60, '25 g tin', ['Beeswax', 'Herbal oils'], 'herbal', 'A soothing balm for aches and insect bites.', 20),

            // ───────────── Mother & baby ─────────────
            'baby-diapers-m60' => $p('Baby diapers, size M (60)', 'baby-bloom', 'baby', 'Diapers & wipes', 19.00, 2000, '6–11 kg', ['Breathable cover', 'Wetness indicator'], 'babybottle', 'Up to 12 hours dry with a soft, stretchy waistband.', 30),
            'baby-wipes-6' => $p('Fragrance-free baby wipes (6 × 72)', 'baby-bloom', 'baby', 'Diapers & wipes', 12.00, 2400, '432 wipes', ['99% water'], 'babybottle', 'Gentle on newborn skin, plastic-free fibres.', 30),
            'anti-colic-bottles' => $p('Anti-colic feeding bottles (3-pack)', 'baby-bloom', 'baby', 'Feeding', 18.00, 400, '3 × 260 ml', ['BPA-free PP', 'Silicone teats'], 'babybottle', 'A venting system that reduces wind and fussing.', 20),
            'travel-stroller' => $p('Lightweight travel stroller', 'baby-bloom', 'baby', 'Strollers & car seats', 129.00, 7000, 'Folds to cabin size', ['Aluminium frame', 'UPF 50 hood'], 'stroller', 'One-hand fold and full recline, from birth to 22 kg.', 6),
            'folding-baby-cot' => $p('Folding metal baby cot with net', 'baby-bloom', 'baby', 'Nursery', 89.00, 11000, '120 × 60 cm', ['Steel frame', 'Mosquito net', 'Mattress'], 'bed', 'A cot with a fitted mosquito net and mattress, folds flat for travel.', 5),
            'baby-bath-set' => $p('Baby bath and care set', 'baby-bloom', 'baby', 'Baby care', 25.00, 1500, 'Tub, towel, brush and comb', ['BPA-free plastic', 'Cotton'], 'babybottle', 'A non-slip tub with a temperature-sensing plug.', 10),
            'maternity-pillow' => $p('Maternity support pillow', 'baby-bloom', 'baby', 'Maternity', 35.00, 2000, 'C-shaped, 140 cm', ['Cotton cover', 'Hollowfibre filling'], 'babybottle', 'Supports back and bump, then becomes a nursing pillow.', 8),

            // ───────────── Pet supplies ─────────────
            'dog-food-chicken-3kg' => $p('Adult dog dry food, chicken and rice, 3 kg', 'paws-claws', 'pets', 'Dog supplies', 25.00, 3100, '3 kg', ['Chicken', 'Rice', 'Vitamins'], 'paw', 'Complete nutrition for medium and large breeds.', 20),
            'dog-harness' => $p('Adjustable reflective dog harness', 'paws-claws', 'pets', 'Dog supplies', 15.00, 200, 'S / M / L', ['Nylon mesh'], 'paw', 'No-pull front clip and reflective strips for night walks.', 25),
            'cat-scratching-post' => $p('Cat scratching post with bed', 'paws-claws', 'pets', 'Cat supplies', 35.00, 4500, '80 cm tall', ['Sisal rope', 'Plush'], 'paw', 'Two levels, a hammock and dangling toys.', 8),
            'aquarium-starter-40l' => $p('Aquarium starter kit, 40 L', 'paws-claws', 'pets', 'Fish & aquarium', 69.00, 9000, '50 × 30 × 30 cm', ['Glass tank', 'Filter', 'LED light'], 'fish', 'A complete tank for tropical fish, with heater and filter.', 4),
            'bird-cage-stand' => $p('Bird cage with stand', 'paws-claws', 'pets', 'Birds', 59.00, 8000, '46 × 36 × 150 cm', ['Powder-coated steel'], 'paw', 'A roomy flight cage for budgies and lovebirds, on wheels.', 4),
            'pet-grooming-set' => $p('Pet grooming brush and nail clipper set', 'paws-claws', 'pets', 'Grooming & health', 14.00, 250, '3 pieces', ['Stainless steel pins'], 'paw', 'A self-cleaning slicker brush, comb and safety clipper.', 20),

            // ───────────── Toys & games ─────────────
            'building-bricks-500' => $p('Building bricks set, 500 pieces', 'playtime', 'toys', 'Building blocks', 29.00, 1200, 'Ages 4+', ['ABS plastic'], 'blocks', 'Compatible with major brick brands, with idea booklets.', 15),
            'fashion-doll-wardrobe' => $p('Fashion doll with wardrobe', 'playtime', 'toys', 'Dolls & action figures', 22.00, 700, 'Ages 3+', ['Vinyl', 'Fabric clothes'], 'blocks', 'A doll with three outfits, shoes and a fold-out wardrobe.', 12),
            'stem-robot-kit' => $p('STEM robotics kit, ages 8+', 'playtime', 'toys', 'Educational & STEM', 45.00, 900, '12-in-1 builds', ['ABS plastic', 'Solar module'], 'blocks', 'Build 12 solar-powered robots and learn how motors and gears work.', 10),
            'sri-lanka-jigsaw' => $p('Sri Lanka map jigsaw, 1,000 pieces', 'playtime', 'toys', 'Board games & puzzles', 15.00, 700, '68 × 49 cm', ['Recycled board'], 'blocks', 'An illustrated map with landmarks, wildlife and festivals.', 14),
            'island-traders-game' => $p('Board game: Island Traders', 'playtime', 'toys', 'Board games & puzzles', 25.00, 1000, '2–5 players, ages 8+', ['Card', 'Wooden-look tokens'], 'blocks', 'Trade spices, tea and gems along the old sea routes.', 10),
            'rc-offroad-car' => $p('RC off-road car, 1:16', 'playtime', 'toys', 'Remote control toys', 35.00, 900, '30 km/h, 2.4 GHz', ['Shockproof body'], 'car', 'Rechargeable, with all-terrain tyres and two batteries.', 9),
            'kids-scooter' => $p('Kids’ 3-wheel scooter with light-up wheels', 'playtime', 'toys', 'Outdoor play', 39.00, 2600, 'Ages 3–8', ['Aluminium deck'], 'blocks', 'Lean-to-steer with an adjustable handlebar.', 10),

            // ───────────── Sports & outdoors ─────────────
            'leather-cricket-balls' => $p('Leather cricket balls (6)', 'sports-arena', 'sports', 'Cricket', 39.00, 1000, '156 g, red', ['Alum-tanned leather', 'Cork core'], 'ball', 'Four-piece, hand-stitched match balls.', 15),
            'cricket-pads-gloves' => $p('Cricket batting pads and gloves set', 'sports-arena', 'sports', 'Cricket', 49.00, 1800, 'Youth / Men', ['PU', 'High-density foam'], 'ball', 'Lightweight protection for club and school cricketers.', 10),
            'match-football' => $p('Size 5 match football', 'sports-arena', 'sports', 'Football & rugby', 19.00, 450, 'Size 5', ['Thermo-bonded PU'], 'ball', 'Consistent flight in wet or dry weather.', 20),
            'badminton-racket-pair' => $p('Carbon badminton rackets (pair) with shuttles', 'sports-arena', 'sports', 'Badminton & racket sports', 35.00, 600, '2 rackets + 6 shuttles', ['Carbon fibre'], 'ball', 'Light and stiff, with a carry bag.', 14),
            'adjustable-dumbbells' => $p('Adjustable dumbbells, 2 × 10 kg', 'sports-arena', 'sports', 'Fitness equipment', 79.00, 21000, '2–10 kg each', ['Cast iron', 'Rubber grip'], 'dumbbell', 'Spin-lock plates for a full home workout.', 6),
            'mountain-bike-275' => $p('21-speed mountain bike, 27.5"', 'sports-arena', 'sports', 'Cycling', 289.00, 16000, 'Frame M / L', ['Aluminium frame', 'Disc brakes'], 'bike', 'Front suspension and disc brakes for trails and town. 85% assembled.', 3),
            'dome-tent-4' => $p('4-person dome tent', 'sports-arena', 'sports', 'Camping & hiking', 69.00, 4200, '240 × 210 × 130 cm', ['Polyester 3000 mm', 'Fibreglass poles'], 'tent', 'Pitches in 10 minutes, with a rain fly and porch.', 7),
            'swim-goggles' => $p('Anti-fog swimming goggles', 'sports-arena', 'sports', 'Swimming', 12.00, 80, 'Adult', ['Silicone', 'UV lenses'], 'ball', 'Leak-free seal and wide vision.', 30),
            'yoga-mat-6mm' => $p('Non-slip yoga mat, 6 mm', 'sports-arena', 'sports', 'Yoga', 22.00, 1100, '183 × 61 cm', ['TPE'], 'dumbbell', 'Grippy on both sides, with a carry strap.', 18),

            // ───────────── Books & stationery ─────────────
            'monsoon-letters-novel' => $p('The Monsoon Letters (novel, paperback)', 'book-nook', 'books', 'Fiction', 12.00, 350, '312 pages', ['Paperback'], 'book', 'A family saga set between Galle and London, by a Sri Lankan debut author.', 25),
            'rice-curry-cookbook' => $p('Rice & Curry at Home (cookbook)', 'book-nook', 'books', 'Non-fiction', 24.00, 900, '240 pages, hardback', ['Hardback'], 'book', '120 Sri Lankan recipes with ingredients you can find abroad.', 15),
            'pinnawala-picture-book' => $p('The Little Elephant of Pinnawala (picture book)', 'book-nook', 'books', 'Children’s books', 9.00, 300, '32 pages', ['Paperback'], 'book', 'A bedtime story in English and Sinhala, illustrated by a Colombo artist.', 30),
            'exercise-books-10' => $p('School exercise books, 120 pages (10-pack)', 'book-nook', 'books', 'School supplies', 8.00, 1500, 'Single-ruled', ['Paper'], 'pen', 'Sturdy covers and bright white pages.', 40),
            'scientific-calculator' => $p('Scientific calculator, 240 functions', 'book-nook', 'books', 'Office supplies', 15.00, 150, 'Solar + battery', ['ABS'], 'pen', 'Exam-approved for O/L, A/L and GCSE.', 20),
            'acrylic-paint-set' => $p('Artist acrylic paint set, 24 colours', 'book-nook', 'books', 'Art supplies', 19.00, 900, '24 × 22 ml', ['Acrylic paint'], 'pen', 'Rich, fast-drying colours with three brushes.', 15),

            // ───────────── Musical instruments ─────────────
            'acoustic-guitar-41' => $p('Acoustic guitar, 41", with gig bag', 'melody-house', 'music', 'Guitars', 119.00, 3500, '41" dreadnought', ['Spruce top', 'Steel strings'], 'guitar', 'Set up and tuned before shipping, with a tuner, strap and picks.', 6),
            'portable-keyboard-61' => $p('61-key portable keyboard', 'melody-house', 'music', 'Keyboards & pianos', 129.00, 4500, '61 touch-sensitive keys', ['Built-in speakers'], 'keys', '400 sounds, a learning mode and a stand.', 5),
            'electronic-drum-kit' => $p('Electronic drum kit, 8-piece', 'melody-house', 'music', 'Drums & percussion', 349.00, 18000, 'Mesh heads', ['Steel rack'], 'drum', 'Quiet mesh pads, so you can practise at night with headphones.', 2),
            'usb-condenser-mic' => $p('USB condenser microphone kit', 'melody-house', 'music', 'Studio & recording', 69.00, 900, 'Cardioid, 24-bit', ['Metal body', 'Shock mount', 'Pop filter'], 'mic', 'For podcasts, singing and video calls. Plug and play.', 12),
            'guitar-strings-capo' => $p('Guitar strings and capo pack', 'melody-house', 'music', 'Instrument accessories', 12.00, 150, 'Light gauge', ['Phosphor bronze'], 'guitar', 'Two sets of strings, a capo and six picks.', 30),

            // ───────────── Automotive & motorbike ─────────────
            'dash-cam-1080p' => $p('Dash cam, 1080p with night vision', 'automart', 'automotive', 'Car electronics', 49.00, 250, '170° wide angle', ['G-sensor', 'Loop recording'], 'camera', 'Records every drive and saves clips automatically after a bump.', 14),
            'car-seat-covers' => $p('Universal car seat covers (full set)', 'automart', 'automotive', 'Car accessories', 39.00, 2500, 'Fits most 5-seaters', ['Breathable mesh', 'Foam'], 'car', 'Protects seats from heat and spills; airbag-compatible.', 10),
            'car-wash-wax-kit' => $p('Car wash and wax kit', 'automart', 'automotive', 'Car care', 19.00, 2200, '5 pieces', ['Shampoo', 'Wax', 'Microfibre cloths'], 'spray', 'A showroom shine in an afternoon.', 15),
            'full-face-helmet' => $p('Full-face motorbike helmet', 'automart', 'automotive', 'Motorbike & helmets', 59.00, 1500, 'S–XL', ['ABS shell', 'Anti-scratch visor'], 'helmet', 'Safety-certified, with a removable, washable lining.', 9),
            'wiper-blades-pair' => $p('Frameless wiper blades (pair)', 'automart', 'automotive', 'Tyres & parts', 15.00, 400, '22" + 16"', ['Rubber', 'Steel spine'], 'car', 'Streak-free wiping in monsoon downpours.', 20),
            'car-battery-45ah' => $p('12 V maintenance-free car battery, 45 Ah', 'automart', 'automotive', 'Car batteries', 89.00, 12000, '45 Ah', ['Lead-acid, sealed'], 'battery', 'A sealed battery for small and mid-size cars.', 4),
            'tyre-inflator' => $p('Cordless tyre inflator', 'automart', 'automotive', 'Car accessories', 39.00, 700, '150 PSI', ['Digital gauge'], 'car', 'Set the pressure and it stops on its own. Also pumps bikes and balls.', 12),
        ];
    }

    /**
     * Adds the real photo to each product, plus one product for every photo not used yet.
     * Products with a photo come first; the rest keep their drawn artwork.
     */
    public static function withPhotos(array $products): array
    {
        foreach (ProductPhotos::MATCHES as $slug => $n) {
            $products[$slug]['photo'] = ProductPhotos::path($products[$slug]['dept'], $products[$slug]['category'], $n);
        }
        foreach (ProductPhotos::products() as $slug => $p) {
            $restrict = self::restriction($p['dept'], $p['category']);
            $products[$slug] = $p + [
                'status' => $restrict ? 'Coming soon' : 'Live', 'restrict' => $restrict, 'ships' => ['GB' => ! $restrict, 'AU' => ! $restrict],
                'pattern' => self::departments()[$p['dept']]['pattern'],
            ];
        }
        $products = array_map(fn ($p) => $p + ['photo' => null], $products);

        return array_filter($products, fn ($p) => $p['photo']) + $products;
    }
}
