<?php

namespace App\Support;

/**
 * What the "Add a product" form asks for, by department and product type.
 *
 * FIELDS holds each question once. DEPARTMENTS says which questions apply:
 * 'fields' for the whole department, then 'subs' for one product type.
 * A trailing * means the seller must answer it.
 */
class ProductForm
{
    private const YES_NO = ['Yes', 'No'];

    private const ADULT_SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', 'Free size'];

    private const COLOURS = ['Black', 'White', 'Grey', 'Blue', 'Red', 'Green', 'Yellow', 'Pink', 'Brown', 'Multicolour'];

    /** Materials that stop a listing => Catalog::REASONS key, or the reason itself. */
    private const BLOCKED = [
        'Sri Lankan timber' => 'timber',
        'Ebony' => 'Ebony articles need a licence from the National Crafts Council and the Forest Department. Excluded at launch (D6).',
        'Shell or coral' => 'Shells and coral are prohibited or permit-only under wildlife rules. Excluded at launch (D6).',
        'Feather or bone' => 'Feathers and bone are prohibited or permit-only under wildlife rules. Excluded at launch (D6).',
        'Protected-species leather' => 'Leather from protected species is prohibited or permit-only (CITES). Cattle leather is allowed.',
        'Loose gemstones' => 'gems',
        'Loose lithium battery' => 'dg',
        'Alcohol-based liquid' => 'dg',
        'Herbal or Ayurvedic ingredient' => 'ayurveda',
        'Fresh produce' => 'perishable',
        'Live plants or seeds' => 'biosecurity',
    ];

    /** key => [label, type (text|number|date|select|chips), options or example, hint] */
    private const FIELDS = [
        // General
        'brand' => ['Brand', 'text', 'e.g. your brand, or “Unbranded”'],
        'model' => ['Model name or number', 'text', 'e.g. A55 / SM-A556E'],
        'colours' => ['Colours available', 'chips', self::COLOURS],
        'condition' => ['Condition', 'select', ['New', 'Refurbished', 'Used']],
        'warranty' => ['Warranty', 'select', ['No warranty', '6 months', '1 year', '2 years', '3 years or more']],
        'dispatch' => ['Dispatch time', 'select', ['Ready to ship', '1–2 days', '3–5 days', '1–2 weeks']],
        'making' => ['Making time', 'select', ['Ready to ship', '3–5 days', '1–2 weeks', '3–4 weeks', 'Made to order']],
        'pack' => ['Pieces in the pack', 'number', '1'],
        'care' => ['Care instructions', 'select', ['Machine wash', 'Hand wash', 'Dry clean only', 'Wipe clean', 'Do not wash']],
        'age' => ['Suitable age', 'select', ['0–12 months', '1–3 years', '3–5 years', '6–8 years', '9–12 years', '13 years and over']],
        'power' => ['Power (watts)', 'number', 'e.g. 1200'],
        'voltage' => ['Voltage and plug', 'select', ['230 V, UK plug', '230 V, Australian plug', '230 V, other plug', 'Battery or USB powered', 'Not electrical']],
        'energy' => ['Energy rating', 'select', ['5 star', '4 star', '3 star', '2 star', '1 star', 'Not rated']],
        'connect' => ['Connections', 'chips', ['USB-C', 'USB-A', 'HDMI', 'Bluetooth', 'Wi-Fi', '3.5 mm jack', 'Ethernet']],
        'assembly' => ['Assembly', 'select', ['Arrives assembled', 'Simple assembly, tools included', 'Needs a professional']],
        'fits' => ['Fits or works with', 'text', 'e.g. iPhone 15, Galaxy A55', 'List the exact models so buyers order the right one.'],
        'safety' => ['Safety mark', 'select', ['UKCA / CE and AU standard', 'UKCA or CE only', 'AU standard only', 'Not certified yet'], 'Checked by Compliance before the listing goes live.'],

        // Handmade
        'technique' => ['How it is made', 'text', 'e.g. hand-waxed, woven on a pit loom'],
        'oneoff' => ['Each piece varies?', 'select', ['Every piece is unique', 'Small differences', 'All the same']],
        'fabric_use' => ['Used for', 'select', ['Wall hanging', 'Cushion cover', 'Table linen', 'Fabric by the metre', 'Clothing or scarf', 'Other']],
        'lace_type' => ['Lace item', 'select', ['Table mats', 'Edging or trim', 'Collar or clothing', 'Table centre', 'Other']],
        'metal_finish' => ['Finish', 'select', ['Polished', 'Antique', 'Lacquered', 'Unfinished']],
        'food_safe' => ['Safe for food?', 'select', ['Yes, food safe', 'Decorative only']],
        'glaze' => ['Glaze', 'select', ['Unglazed', 'Glazed', 'Burnished', 'Painted']],
        'fibre' => ['Fibre', 'select', ['Palmyrah leaf', 'Rush reed', 'Hana (sisal)', 'Coir', 'Rattan or cane', 'Other']],
        'treated' => ['Fibre treated for export?', 'select', self::YES_NO, 'Australia checks untreated plant fibre at the border.'],
        'personalise' => ['Can be personalised?', 'select', self::YES_NO],
        'art_medium' => ['Medium', 'select', ['Oil', 'Acrylic', 'Watercolour', 'Batik', 'Print', 'Mixed media']],
        'framed' => ['Framing', 'select', ['Unframed', 'Framed', 'Stretched canvas', 'Rolled in a tube']],
        'artist' => ['Artist', 'text', 'e.g. name as signed on the work'],
        'festival' => ['Occasion', 'select', ['Vesak', 'Sinhala & Tamil New Year', 'Christmas', 'Deepavali', 'Wedding', 'Any occasion']],
        'set_items' => ['What is in the set', 'text', 'e.g. scarf, 4 cards and a pouch'],
        'gift_box' => ['Gift box included?', 'select', self::YES_NO],
        'paper_type' => ['Paper item', 'select', ['Greeting cards', 'Journal or notebook', 'Gift wrap', 'Envelopes', 'Other']],

        // Fashion, shoes, bags
        'sizes' => ['Sizes available', 'chips', self::ADULT_SIZES],
        'waist' => ['Waist sizes (inches)', 'chips', ['26', '28', '30', '32', '34', '36', '38', '40', '42']],
        'kids_sizes' => ['Sizes by age', 'chips', ['2–3 y', '4–5 y', '6–7 y', '8–9 y', '10–11 y', '12–13 y', '14–15 y']],
        'baby_sizes' => ['Sizes by age', 'chips', ['Newborn', '0–3 m', '3–6 m', '6–12 m', '12–18 m', '18–24 m']],
        'fit' => ['Fit', 'select', ['Slim', 'Regular', 'Relaxed', 'Oversized']],
        'sleeve' => ['Sleeves', 'select', ['Sleeveless', 'Short', 'Three-quarter', 'Long']],
        'dress_length' => ['Length', 'select', ['Mini', 'Knee length', 'Midi', 'Maxi']],
        'neckline' => ['Neckline or collar', 'select', ['Round neck', 'V-neck', 'Polo collar', 'Shirt collar', 'Mandarin collar', 'Other']],
        'saree_length' => ['Saree or cloth length (m)', 'number', 'e.g. 5.5'],
        'blouse_piece' => ['Blouse piece included?', 'select', self::YES_NO],
        'stretch' => ['Stretch', 'select', ['No stretch', 'Slight stretch', 'Very stretchy']],
        'activity' => ['Made for', 'select', ['Gym and training', 'Running', 'Yoga', 'Swimming', 'Everyday wear']],
        'uniform' => ['Uniform item', 'select', ['Shirt or blouse', 'Trousers or shorts', 'Skirt or frock', 'Full set', 'Tie or accessories']],
        'gender' => ['For', 'select', ['Women', 'Men', 'Unisex', 'Girls', 'Boys']],
        'shoe_w' => ['UK sizes available', 'chips', ['UK 3', 'UK 4', 'UK 5', 'UK 6', 'UK 7', 'UK 8']],
        'shoe_m' => ['UK sizes available', 'chips', ['UK 6', 'UK 7', 'UK 8', 'UK 9', 'UK 10', 'UK 11', 'UK 12']],
        'shoe_all' => ['UK sizes available', 'chips', ['UK 3', 'UK 4', 'UK 5', 'UK 6', 'UK 7', 'UK 8', 'UK 9', 'UK 10', 'UK 11', 'UK 12']],
        'shoe_k' => ['UK sizes available', 'chips', ['Kids 8', 'Kids 9', 'Kids 10', 'Kids 11', 'Kids 12', 'Kids 13', 'UK 1', 'UK 2', 'UK 3', 'UK 4', 'UK 5']],
        'heel' => ['Heel height', 'select', ['Flat', 'Low (under 5 cm)', 'Medium (5–8 cm)', 'High (over 8 cm)']],
        'closure' => ['Fastening', 'select', ['Lace-up', 'Slip-on', 'Buckle', 'Zip', 'Velcro', 'Button', 'Magnetic', 'None']],
        'sole' => ['Sole', 'select', ['Rubber', 'EVA foam', 'Leather', 'Non-marking', 'Other']],
        'capacity_l' => ['Capacity (litres)', 'number', 'e.g. 20'],
        'laptop' => ['Fits a laptop up to', 'select', ['Does not fit a laptop', '13 inch', '14 inch', '15.6 inch', '17 inch']],
        'strap' => ['Strap', 'select', ['Top handle', 'Shoulder', 'Crossbody', 'Detachable', 'None']],
        'luggage' => ['Luggage size', 'select', ['Cabin', 'Medium', 'Large', 'Set of 2', 'Set of 3']],
        'wheels' => ['Wheels', 'select', ['None', '2 wheels', '4 wheels']],
        'cards' => ['Card slots', 'number', 'e.g. 6'],

        // Watches & jewellery
        'movement' => ['Movement', 'select', ['Quartz', 'Automatic', 'Mechanical', 'Digital', 'Smart']],
        'case_mm' => ['Case width (mm)', 'number', 'e.g. 40'],
        'water' => ['Water resistance', 'select', ['Not water resistant', 'Splash proof', '30 m', '50 m', '100 m or more']],
        'jewel_type' => ['Jewellery type', 'select', ['Ring', 'Necklace or pendant', 'Earrings', 'Bracelet or bangle', 'Anklet', 'Set']],
        'metal' => ['Metal and purity', 'select', ['24 ct gold', '22 ct gold', '18 ct gold', 'Sterling silver 925', 'Gold plated', 'Brass', 'Stainless steel', 'No metal']],
        'stone' => ['Stone, if any', 'text', 'e.g. blue sapphire, 0.5 ct', 'Pieces set with gems are exported with a stone report.'],
        'jewel_size' => ['Ring size or chain length', 'text', 'e.g. UK size N, or 45 cm'],
        'hallmark' => ['Hallmarked?', 'select', self::YES_NO],
        'lens' => ['Lens', 'select', ['Polarised UV400', 'UV400', 'Clear or blue-light', 'Prescription ready']],
        'gem' => ['Gemstone and weight', 'text', 'e.g. blue sapphire, 1.2 ct'],
        'gem_cert' => ['NGJA certificate number', 'text', 'e.g. certificate number'],

        // Home, furniture, kitchen
        'bed_size' => ['Fits', 'select', ['Single', 'Double', 'Queen', 'King', 'Bath item', 'Not applicable']],
        'thread' => ['Thread count or GSM', 'text', 'e.g. 300 thread count, 500 GSM'],
        'room' => ['Room', 'select', ['Living room', 'Bedroom', 'Dining room', 'Bathroom', 'Office', 'Outdoor']],
        'bulb' => ['Bulb type', 'select', ['LED built in', 'E27', 'B22', 'E14', 'GU10', 'Solar']],
        'mounting' => ['How it is fitted', 'select', ['Stands alone', 'Wall mounted', 'Ceiling', 'Hanging', 'Clamp']],
        'drop' => ['Curtain drop or rug length (cm)', 'number', 'e.g. 210'],
        'heading' => ['Curtain heading', 'select', ['Eyelet', 'Pencil pleat', 'Rod pocket', 'Not a curtain']],
        'max_load' => ['Maximum load (kg)', 'number', 'e.g. 110'],
        'seats' => ['Seats', 'number', 'e.g. 4'],
        'weatherproof' => ['Weatherproof?', 'select', self::YES_NO],
        'adjustable' => ['Adjustable parts', 'chips', ['Height', 'Armrests', 'Backrest', 'Headrest', 'None']],
        'hob' => ['Works on', 'chips', ['Gas', 'Electric', 'Induction', 'Oven', 'Open fire']],
        'nonstick' => ['Non-stick?', 'select', self::YES_NO],
        'dishwasher' => ['Dishwasher safe?', 'select', self::YES_NO],
        'microwave' => ['Microwave safe?', 'select', self::YES_NO],
        'capacity' => ['Capacity', 'text', 'e.g. 500 ml or 2.5 L'],
        'keeps' => ['Keeps drinks', 'select', ['Hot and cold', 'Cold only', 'Not insulated']],
        'serves' => ['Pieces or place settings', 'text', 'e.g. 16 pieces, serves 4'],
        'airtight' => ['Airtight?', 'select', self::YES_NO],

        // Tools & garden
        'power_src' => ['Powered by', 'select', ['Mains', 'Rechargeable battery', 'Petrol', 'Solar', 'Manual']],
        'in_box' => ['What is in the box', 'text', 'e.g. drill, 2 bits, case and manual'],
        'ip' => ['Water and dust rating', 'select', ['Indoor only', 'IP44', 'IP54', 'IP65', 'IP67 or higher']],
        'solar_w' => ['Panel or output (watts)', 'number', 'e.g. 100'],
        'pipe' => ['Pipe or thread size', 'text', 'e.g. ½ inch BSP'],
        'drainage' => ['Drainage holes?', 'select', self::YES_NO],
        'hose_m' => ['Hose length or coverage', 'text', 'e.g. 20 m'],
        'fuel' => ['Fuel', 'select', ['Charcoal', 'Gas', 'Electric', 'Wood']],
        'plant' => ['Plant and stage', 'text', 'e.g. orchid seedlings'],

        // Food
        'net' => ['Net weight or volume', 'text', 'e.g. 250 g or 1 L'],
        'expiry' => ['Best before or expiry date', 'date', null],
        'ingredients' => ['Ingredients', 'text', 'List every ingredient, largest first', 'Required on UK and Australian labels.'],
        'storage' => ['Storage', 'select', ['Cool, dry place', 'Refrigerate after opening', 'Keep refrigerated', 'Keep frozen']],
        'origin' => ['Country of origin', 'text', 'e.g. Sri Lanka'],
        'diet' => ['Dietary information', 'chips', ['Vegetarian', 'Vegan', 'Halal', 'Gluten free', 'Organic', 'Sugar free']],
        'tea_grade' => ['Grade or roast', 'text', 'e.g. BOPF, OP, medium roast'],
        'tea_form' => ['Form', 'select', ['Loose leaf', 'Tea bags', 'Ground', 'Whole bean', 'Instant']],
        'tea_board' => ['Tea Board registration number', 'text', 'e.g. exporter registration number', 'Tea and coffee need Sri Lanka Tea Board export registration.'],
        'rice' => ['Variety', 'text', 'e.g. red samba, keeri samba'],
        'heat' => ['Heat level', 'select', ['Not hot', 'Mild', 'Medium', 'Hot', 'Extra hot']],
        'spice_form' => ['Form', 'select', ['Whole', 'Ground', 'Paste', 'Sauce', 'Blend']],
        'scent' => ['Scent', 'text', 'e.g. lemongrass, or unscented'],
        'usage' => ['How to use it', 'text', 'e.g. apply twice a day'],

        // Beauty, health, baby, pets
        'skin' => ['Skin type', 'chips', ['All', 'Dry', 'Oily', 'Combination', 'Sensitive']],
        'hair' => ['Hair type', 'chips', ['All', 'Dry', 'Oily', 'Curly', 'Coloured', 'Damaged']],
        'shades' => ['Shades', 'text', 'e.g. 01 Ivory, 02 Sand, 03 Honey'],
        'spf' => ['SPF', 'select', ['None', 'SPF 15', 'SPF 30', 'SPF 50 or higher']],
        'batch' => ['Batch number', 'text', 'e.g. printed on the pack'],
        'scent_family' => ['Scent family', 'select', ['Floral', 'Woody', 'Fresh', 'Spicy', 'Sweet']],
        'dose' => ['Dose and form', 'text', 'e.g. 500 mg tablets, one a day'],
        'count' => ['Number in the pack', 'number', 'e.g. 60'],
        'approval' => ['Regulator approval number', 'text', 'e.g. NMRA registration', 'Checked by Compliance before the listing goes live.'],
        'flavour' => ['Flavour', 'text', 'e.g. chocolate'],
        'measures' => ['Measures or does', 'text', 'e.g. blood pressure, upper arm'],
        'nappy' => ['Nappy size', 'select', ['Newborn', 'Small', 'Medium', 'Large', 'XL', 'XXL', 'Wipes']],
        'bpa' => ['BPA free?', 'select', self::YES_NO],
        'child_kg' => ['Child weight range', 'text', 'e.g. 9–18 kg'],
        'foldable' => ['Folds flat?', 'select', self::YES_NO],
        'pet_size' => ['Pet size', 'chips', ['Small', 'Medium', 'Large', 'All sizes']],
        'pet_type' => ['Pet product', 'select', ['Food or treats', 'Bed', 'Toy', 'Collar or lead', 'Bowl or feeder', 'Grooming', 'Other']],
        'tank' => ['Tank size (litres)', 'number', 'e.g. 60'],

        // Toys, sport, books, music
        'pieces' => ['Number of pieces', 'number', 'e.g. 250'],
        'small_parts' => ['Contains small parts?', 'select', self::YES_NO, 'A choking warning is added for under-3s.'],
        'players' => ['Players', 'text', 'e.g. 2–6'],
        'skill' => ['Learning area', 'select', ['Science', 'Maths', 'Language', 'Coding', 'Creativity', 'Motor skills']],
        'range_m' => ['Control range (m)', 'number', 'e.g. 50'],
        'batteries' => ['Batteries', 'select', ['None needed', 'AA or AAA, not included', 'AA or AAA, included', 'Built-in rechargeable']],
        'sport_size' => ['Size', 'text', 'e.g. size 5, full size, short handle'],
        'level' => ['Level', 'select', ['Beginner', 'Club', 'Professional', 'All levels']],
        'handed' => ['Hand', 'select', ['Right', 'Left', 'Either']],
        'resist' => ['Weight or resistance', 'text', 'e.g. 10 kg pair'],
        'wheel_in' => ['Wheel or frame size', 'text', 'e.g. 27.5 inch, medium frame'],
        'sleeps' => ['People or capacity', 'text', 'e.g. 4-person tent'],
        'thick_mm' => ['Thickness (mm)', 'number', 'e.g. 6'],
        'author' => ['Author', 'text', 'e.g. name on the cover'],
        'publisher' => ['Publisher', 'text', 'e.g. publisher and year'],
        'isbn' => ['ISBN', 'text', 'e.g. 978-…'],
        'language' => ['Language', 'select', ['English', 'Sinhala', 'Tamil', 'Bilingual']],
        'format' => ['Format', 'select', ['Paperback', 'Hardback', 'Board book', 'Box set']],
        'pages' => ['Pages', 'number', 'e.g. 240'],
        'instrument' => ['Type', 'text', 'e.g. acoustic, 6 string'],
        'keys' => ['Number of keys', 'select', ['25', '49', '61', '76', '88']],
        'inst_size' => ['Instrument size', 'text', 'e.g. full size, 10 inch head'],

        // Automotive
        'vehicle' => ['Fits vehicle', 'text', 'e.g. Toyota Aqua 2012–2020, or universal', 'Give make, model and years.'],
        'part_no' => ['Part number', 'text', 'e.g. OEM or maker’s number'],
        'helmet' => ['Helmet or gear size', 'chips', ['XS', 'S', 'M', 'L', 'XL', 'Not sized']],
        'tyre' => ['Tyre or part size', 'text', 'e.g. 185/65 R15'],
        'battery_ah' => ['Battery capacity (Ah)', 'number', 'e.g. 45'],

        // Electronics
        'storage_gb' => ['Storage', 'chips', ['32 GB', '64 GB', '128 GB', '256 GB', '512 GB', '1 TB', '2 TB']],
        'ram' => ['Memory (RAM)', 'select', ['2 GB', '4 GB', '6 GB', '8 GB', '12 GB', '16 GB', '32 GB or more']],
        'screen' => ['Screen size (inches)', 'number', 'e.g. 6.6'],
        'sim' => ['SIM', 'select', ['Single SIM', 'Dual SIM', 'SIM and eSIM', 'Wi-Fi only']],
        'network' => ['Network', 'select', ['5G', '4G', '3G', '2G', 'None']],
        'imei' => ['TRCSL approved?', 'select', self::YES_NO],
        'mah' => ['Battery (mAh)', 'number', 'e.g. 5000'],
        'cable' => ['Connector', 'select', ['USB-C to USB-C', 'USB-A to USB-C', 'Lightning', 'Micro-USB', 'Wireless', 'Other']],
        'cable_m' => ['Cable length (m)', 'number', 'e.g. 1.5'],
        'glass' => ['Protector type', 'select', ['Tempered glass', 'Privacy glass', 'Film', 'Camera lens']],
        'cpu' => ['Processor', 'text', 'e.g. Intel Core i5-1335U'],
        'gpu' => ['Graphics', 'text', 'e.g. integrated, or RTX 4060'],
        'os' => ['Operating system', 'select', ['Windows 11', 'macOS', 'ChromeOS', 'Linux', 'None']],
        'resolution' => ['Resolution', 'select', ['HD', 'Full HD', '2K / QHD', '4K', '8K']],
        'refresh' => ['Refresh rate (Hz)', 'number', 'e.g. 144'],
        'layout' => ['Type and layout', 'text', 'e.g. mechanical keyboard, US layout'],
        'drive' => ['Drive or memory type', 'select', ['SSD', 'Hard drive', 'USB flash drive', 'Memory card', 'RAM']],
        'speed' => ['Speed or standard', 'text', 'e.g. Wi-Fi 6, 1,800 Mbps'],
        'print' => ['Printer or ink type', 'select', ['Inkjet', 'Laser', 'Ink tank', 'Ink or toner cartridge']],
        'smart_tv' => ['Smart TV system', 'select', ['Google TV / Android', 'webOS', 'Tizen', 'Not smart']],
        'wear' => ['Style', 'select', ['In-ear', 'Over-ear', 'On-ear', 'True wireless']],
        'battery_h' => ['Battery life (hours)', 'number', 'e.g. 30'],
        'mp' => ['Megapixels', 'number', 'e.g. 24'],
        'mount' => ['Lens or mount', 'text', 'e.g. 18–55 mm, Canon RF'],
        'phone_os' => ['Works with', 'chips', ['Android', 'iPhone', 'Alexa', 'Google Home', 'Apple Home']],
        'load_kg' => ['Load (kg)', 'number', 'e.g. 8'],
        'washer' => ['Machine type', 'select', ['Front loading', 'Top loading', 'Semi-automatic', 'Washer dryer']],
        'btu' => ['Cooling (BTU) or fan size', 'text', 'e.g. 12,000 BTU, or 16 inch'],
        'fridge' => ['Door type', 'select', ['Single door', 'Double door', 'Side by side', 'Mini fridge', 'Freezer']],
        'filter' => ['Filter stages', 'text', 'e.g. RO, 5 stage'],
        'platform' => ['Platform', 'chips', ['PlayStation 5', 'PlayStation 4', 'Xbox Series', 'Nintendo Switch', 'PC']],
        'rating' => ['Age rating', 'select', ['PEGI 3', 'PEGI 7', 'PEGI 12', 'PEGI 16', 'PEGI 18']],
        'edition' => ['Edition', 'select', ['Physical disc or cartridge', 'Collector’s edition', 'Download code']],
        'region' => ['Region', 'select', ['Region free', 'Europe / UK', 'Australia', 'Asia']],
    ];

    /** Defaults are in for(). 'example' is [name, size, weight in g, description]. */
    private const DEPARTMENTS = [
        'handmade' => [
            'example' => ['Batik cushion cover', '45 × 45', 150, 'Hand-waxed batik cushion cover in indigo and saffron. Cover only, zip closure.'],
            'fields' => ['making*', 'technique*', 'oneoff'],
            'materials' => ['Cotton', 'Silk', 'Wax-resist dyes', 'Natural dyes', 'Brass', 'Silver', 'Clay', 'Palm, reed or coir', 'Coconut shell', 'Paper', 'Cattle leather', 'Sri Lankan timber', 'Ebony', 'Shell or coral', 'Feather or bone', 'Protected-species leather'],
            'photos' => ['Front', 'Detail', 'Scale', 'In the workshop'],
            'subs' => [
                'Batik & handloom' => ['fabric_use*', 'colours', 'care*'], 'Beeralu lace' => ['lace_type*', 'pack', 'care*'],
                'Brass & metalwork' => ['metal_finish*', 'food_safe*'], 'Pottery & clay' => ['glaze*', 'food_safe*', 'capacity'],
                'Baskets & weaving' => ['fibre*', 'treated*', 'colours'], 'Coconut & coir crafts' => ['food_safe*', 'treated*'],
                'Handmade jewellery' => ['jewel_type*', 'metal*', 'stone', 'jewel_size'], 'Leather crafts' => ['colours*', 'closure', 'personalise'],
                'Handmade bags & hats' => ['colours*', 'closure', 'strap'], 'Handmade clothing' => ['gender*', 'sizes*', 'colours*', 'care*'],
                'Eco paper & cards' => ['paper_type*', 'pack*', 'pages'], 'Art & paintings' => ['artist*', 'art_medium*', 'framed*'],
                'Festive crafts' => ['festival*', 'pack', 'colours'], 'Handmade toys & baby' => ['age*', 'small_parts*', 'safety*', 'care'],
                'Handmade gift sets' => ['set_items*', 'gift_box*', 'personalise'], 'Woodcraft & masks' => ['metal_finish'],
            ],
        ],
        'womens-fashion' => [
            'example' => ['Cotton midi dress', '30 × 25 × 3', 300, 'Fabric, fit and how it feels to wear.'],
            'fields' => ['brand', 'colours*', 'care*'], 'materials' => 'fabric', 'photos' => ['Front', 'Back', 'Fabric close-up', 'Size chart'],
            'subs' => [
                'Dresses' => ['sizes*', 'dress_length*', 'sleeve*', 'neckline', 'fit'], 'Tops & blouses' => ['sizes*', 'sleeve*', 'neckline*', 'fit'],
                'Sarees & ethnic wear' => ['saree_length*', 'blouse_piece*', 'technique'], 'Jeans & trousers' => ['waist*', 'fit*', 'stretch'],
                'Nightwear & lingerie' => ['sizes*', 'pack', 'stretch'], 'Activewear' => ['sizes*', 'activity*', 'stretch*'],
            ],
        ],
        'mens-fashion' => [
            'example' => ['Slim-fit office shirt', '30 × 25 × 3', 280, 'Fabric, fit and how it feels to wear.'],
            'fields' => ['brand', 'colours*', 'care*'], 'materials' => 'fabric', 'photos' => ['Front', 'Back', 'Fabric close-up', 'Size chart'],
            'subs' => [
                'T-shirts & polos' => ['sizes*', 'neckline*', 'sleeve', 'fit*'], 'Shirts' => ['sizes*', 'sleeve*', 'fit*', 'neckline'],
                'Trousers & jeans' => ['waist*', 'fit*', 'stretch'], 'Sarongs & national wear' => ['saree_length*', 'technique'],
                'Innerwear & socks' => ['sizes*', 'pack*', 'stretch'], 'Jackets & blazers' => ['sizes*', 'fit*', 'closure', 'weatherproof'],
            ],
        ],
        'kids-fashion' => [
            'example' => ['Girls’ cotton frock', '25 × 20 × 3', 180, 'Fabric, fastenings and what is included.'],
            'fields' => ['brand', 'colours*', 'care*'], 'materials' => 'fabric', 'photos' => ['Front', 'Back', 'Label', 'Size chart'],
            'subs' => [
                'Girls’ clothing' => ['kids_sizes*', 'sleeve', 'closure'], 'Boys’ clothing' => ['kids_sizes*', 'sleeve', 'closure'],
                'Baby clothing' => ['baby_sizes*', 'closure*', 'pack'], 'School uniforms' => ['uniform*', 'gender*', 'kids_sizes*'],
            ],
        ],
        'shoes' => [
            'example' => ['Lace-up Oxford shoes', '32 × 20 × 12', 1100, 'Upper, lining, sole and fit.'],
            'fields' => ['brand', 'colours*', 'closure*', 'sole*'],
            'materials' => ['Cattle leather', 'Synthetic leather', 'Canvas', 'Mesh', 'Rubber', 'EVA foam', 'Cork', 'Protected-species leather'],
            'photos' => ['Side', 'Top', 'Sole', 'On foot'],
            'subs' => [
                'Women’s shoes' => ['shoe_w*', 'heel*'], 'Men’s shoes' => ['shoe_m*'], 'Sports shoes' => ['gender*', 'shoe_all*', 'activity*'],
                'Sandals & slippers' => ['gender*', 'shoe_all*', 'heel'], 'Kids’ & school shoes' => ['gender*', 'shoe_k*'],
            ],
        ],
        'bags-travel' => [
            'example' => ['Water-resistant backpack', '45 × 30 × 15', 800, 'Compartments, lining and what fits inside.'],
            'fields' => ['brand', 'colours*', 'warranty'],
            'materials' => ['Cattle leather', 'Synthetic leather', 'Canvas', 'Nylon', 'Polyester', 'Polycarbonate', 'Metal', 'Protected-species leather'],
            'photos' => ['Front', 'Inside', 'Back', 'Worn, for scale'],
            'subs' => [
                'Handbags' => ['strap*', 'closure*', 'laptop'], 'Backpacks' => ['capacity_l*', 'laptop*', 'weatherproof'],
                'Luggage & suitcases' => ['luggage*', 'wheels*', 'capacity_l'], 'Wallets & cardholders' => ['cards*', 'closure', 'gender'],
                'Travel accessories' => ['pack', 'in_box'],
            ],
        ],
        'watches-jewellery' => [
            'example' => ['Classic quartz watch', '10 × 10 × 8', 200, 'Finish, strap or setting, and what is in the box.'],
            'fields' => ['brand'],
            'materials' => ['Gold', 'Silver', 'Stainless steel', 'Brass', 'Glass or crystal', 'Set gemstones', 'Cattle leather', 'Plastic', 'Shell or coral', 'Loose gemstones', 'Protected-species leather'],
            'photos' => ['Front', 'Close-up', 'Hallmark or back', 'Worn, for scale'],
            'subs' => [
                'Men’s watches' => ['model', 'movement*', 'case_mm*', 'water*', 'warranty*'], 'Women’s watches' => ['model', 'movement*', 'case_mm*', 'water*', 'warranty*'],
                'Gold & fine jewellery' => ['jewel_type*', 'metal*', 'hallmark*', 'stone', 'jewel_size*'], 'Fashion jewellery' => ['jewel_type*', 'metal*', 'jewel_size', 'colours'],
                'Sunglasses & eyewear' => ['lens*', 'gender*', 'colours*'], 'Gemstones' => ['gem*', 'gem_cert*'],
            ],
        ],
        'home-living' => [
            'example' => ['Cotton bedsheet set', '35 × 28 × 8', 1200, 'What it is, where it goes and what is included.'],
            'fields' => ['brand', 'colours*'],
            'materials' => ['Cotton', 'Polyester', 'Linen', 'Wool', 'Glass', 'Ceramic', 'Metal', 'Plastic', 'Plywood or MDF', 'Bamboo', 'Sri Lankan timber', 'Ebony'],
            'photos' => ['Front', 'Detail', 'In a room', 'Packaging'],
            'subs' => [
                'Bedding & bath' => ['bed_size*', 'thread', 'pack*', 'care*'], 'Home décor' => ['room', 'mounting*'],
                'Lighting' => ['bulb*', 'power', 'voltage*', 'mounting*', 'safety*'], 'Storage & organisation' => ['capacity_l', 'max_load', 'pack'],
                'Curtains & rugs' => ['drop*', 'heading*', 'pack', 'care*'], 'Cleaning & laundry' => ['pack*', 'usage'],
            ],
        ],
        'furniture' => [
            'example' => ['Ergonomic office chair', '70 × 60 × 35', 14000, 'Finish, comfort and what is in the box.'],
            'fields' => ['brand', 'colours*', 'assembly*', 'max_load*', 'warranty'],
            'materials' => ['Plywood or MDF', 'Steel', 'Aluminium', 'Rattan or cane', 'Fabric', 'Foam', 'Glass', 'Cattle leather', 'Synthetic leather', 'Sri Lankan timber', 'Ebony'],
            'photos' => ['Front', 'Side', 'In a room', 'Measurements'],
            'subs' => [
                'Living room' => ['seats'], 'Bedroom' => ['bed_size*'], 'Office furniture' => ['adjustable*'], 'Dining' => ['seats*'],
                'Outdoor & rattan' => ['weatherproof*', 'seats'], 'Solid timber furniture' => ['room'],
            ],
        ],
        'kitchen' => [
            'example' => ['Non-stick frying pan 28 cm', '48 × 29 × 6', 950, 'Sizes, finish and how to look after it.'],
            'fields' => ['brand', 'colours'],
            'materials' => ['Stainless steel', 'Aluminium', 'Cast iron', 'Ceramic', 'Glass', 'Plastic', 'Silicone', 'Bamboo', 'Sri Lankan timber', 'Ebony'],
            'photos' => ['Front', 'Inside', 'In use', 'Packaging'],
            'subs' => [
                'Cookware' => ['hob*', 'nonstick*', 'capacity', 'dishwasher*'], 'Dinnerware' => ['serves*', 'microwave*', 'dishwasher*'],
                'Kitchen tools & gadgets' => ['pack', 'dishwasher*'], 'Drinkware & flasks' => ['capacity*', 'keeps*', 'dishwasher'],
                'Food storage' => ['capacity*', 'pack*', 'airtight*', 'microwave'], 'Bakeware' => ['nonstick*', 'dishwasher*', 'pack'],
            ],
        ],
        'tools' => [
            'example' => ['Cordless drill 18 V', '35 × 28 × 11', 1900, 'What it does and what is included.'],
            'fields' => ['brand*', 'model', 'warranty*'], 'materials' => 'hardware', 'photos' => ['Front', 'Rating label', 'What is in the box', 'In use'],
            'subs' => [
                'Power tools' => ['power_src*', 'power', 'in_box*', 'safety*'], 'Hand tools' => ['pack*', 'in_box'],
                'Electrical & lighting' => ['voltage*', 'power', 'ip', 'safety*'], 'Solar & power backup' => ['solar_w*', 'ip*', 'in_box*', 'safety*'],
                'Plumbing & bathroom' => ['pipe*', 'mounting'], 'Safety & security' => ['power_src', 'connect', 'safety*'],
            ],
        ],
        'garden' => [
            'example' => ['Terracotta planter 30 cm', '32 × 32 × 30', 1800, 'Size, finish and where it can be used.'],
            'fields' => ['brand', 'weatherproof*'],
            'materials' => ['Clay', 'Plastic', 'Metal', 'Coir', 'Fabric', 'Rubber', 'Rattan or cane', 'Sri Lankan timber', 'Live plants or seeds'],
            'photos' => ['Front', 'Detail', 'In the garden', 'Scale'],
            'subs' => [
                'Pots & planters' => ['drainage*', 'capacity_l', 'colours'], 'Garden tools' => ['power_src*', 'in_box'],
                'Watering & irrigation' => ['hose_m*', 'pipe'], 'Outdoor lighting & décor' => ['bulb*', 'ip*', 'mounting'],
                'BBQ & outdoor cooking' => ['fuel*', 'assembly*'], 'Plants & seeds' => ['plant*'],
            ],
        ],
        'grocery' => [
            'example' => ['Ceylon black tea, 250 g', '15 × 10 × 7', 290, 'Taste, serving ideas and what makes it good.'],
            'fields' => ['brand*', 'net*', 'expiry*', 'origin*'], 'materials' => 'food', 'photos' => ['Front of pack', 'Ingredients label', 'Best-before date', 'Contents'],
            'subs' => [
                'Tea & coffee' => ['tea_form*', 'tea_grade', 'tea_board*', 'storage'], 'Rice & grains' => ['rice*', 'diet', 'storage*'],
                'Spices & condiments' => ['spice_form*', 'heat*', 'ingredients*', 'diet'], 'Snacks & sweets' => ['flavour', 'ingredients*', 'diet', 'storage*'],
                'Beverages' => ['ingredients*', 'pack*', 'storage*'], 'Cooking essentials' => ['ingredients*', 'diet', 'storage*'],
                'Household cleaning' => ['scent', 'usage*', 'ingredients*'], 'Fresh fruit & vegetables' => ['storage*'],
            ],
        ],
        'beauty' => [
            'example' => ['Coconut milk body lotion', '18 × 6 × 6', 260, 'What it does and who it suits.'],
            'fields' => ['brand*'], 'materials' => 'care', 'photos' => ['Front of pack', 'Ingredients label', 'Texture or shade', 'Packaging'],
            'subs' => [
                'Skin care' => ['net*', 'skin*', 'spf', 'ingredients*', 'usage*', 'expiry*'], 'Make-up' => ['shades*', 'skin', 'ingredients*', 'expiry*'],
                'Hair care' => ['net*', 'hair*', 'ingredients*', 'usage', 'expiry*'], 'Bath & body' => ['net*', 'scent*', 'ingredients*', 'expiry*'],
                'Men’s grooming' => ['net', 'ingredients', 'usage*', 'expiry'], 'Beauty tools' => ['voltage*', 'in_box', 'warranty'],
                'Fragrances' => ['net*', 'scent_family*', 'gender*'],
            ],
        ],
        'health' => [
            'example' => ['Vitamin C 500 mg tablets', '12 × 6 × 6', 120, 'What it is for. Don’t claim it treats or cures an illness.'],
            'fields' => ['brand*'], 'materials' => 'care', 'photos' => ['Front of pack', 'Label', 'Expiry and batch', 'Contents'],
            'subs' => [
                'Vitamins & supplements' => ['dose*', 'count*', 'ingredients*', 'approval*', 'batch*', 'expiry*'], 'Medical devices' => ['model*', 'measures*', 'batteries', 'approval*', 'warranty*'],
                'Sports nutrition' => ['net*', 'flavour*', 'ingredients*', 'diet', 'expiry*'], 'Personal hygiene' => ['pack*', 'usage', 'expiry'],
                'First aid' => ['in_box*', 'expiry*'], 'Ayurveda & herbal' => ['ingredients*', 'approval*', 'expiry*'],
            ],
        ],
        'baby' => [
            'example' => ['Anti-colic feeding bottle', '20 × 8 × 8', 180, 'What it is, the age it suits and how to clean it.'],
            'fields' => ['brand*'],
            'materials' => ['Cotton', 'Polyester', 'Plastic', 'Silicone', 'Metal', 'Foam', 'Plywood or MDF', 'Sri Lankan timber'],
            'photos' => ['Front', 'Safety label', 'In use', 'Packaging'],
            'subs' => [
                'Diapers & wipes' => ['nappy*', 'count*'], 'Feeding' => ['age*', 'bpa*', 'capacity', 'pack'],
                'Strollers & car seats' => ['child_kg*', 'foldable*', 'colours', 'safety*'], 'Nursery' => ['assembly*', 'colours', 'safety*'],
                'Baby care' => ['age*', 'ingredients*', 'expiry*'], 'Maternity' => ['sizes*', 'colours', 'care'],
            ],
        ],
        'pets' => [
            'example' => ['Washable dog bed', '70 × 50 × 18', 1300, 'Which pets it suits and how to clean it.'],
            'fields' => ['brand'],
            'materials' => ['Cotton', 'Polyester', 'Nylon', 'Plastic', 'Rubber', 'Metal', 'Cattle leather', 'Dry pet food', 'Sri Lankan timber', 'Feather or bone'],
            'photos' => ['Front', 'Label', 'In use', 'Scale'],
            'subs' => [
                'Dog supplies' => ['pet_type*', 'pet_size*', 'ingredients', 'expiry'], 'Cat supplies' => ['pet_type*', 'ingredients', 'expiry'],
                'Fish & aquarium' => ['tank*', 'power', 'voltage'], 'Birds' => ['pet_type*', 'ingredients', 'expiry'], 'Grooming & health' => ['pet_size*', 'usage*', 'ingredients', 'expiry'],
            ],
        ],
        'toys' => [
            'example' => ['250-piece building block set', '35 × 25 × 7', 850, 'What is in the box and how it is played with.'],
            'fields' => ['brand', 'age*', 'small_parts*', 'safety*'],
            'materials' => ['Plastic', 'Cotton', 'Polyester', 'Paper or card', 'Metal', 'Rubber', 'Plywood or MDF', 'Sri Lankan timber', 'Loose lithium battery'],
            'photos' => ['Front of box', 'Contents', 'Safety label', 'In use'],
            'subs' => [
                'Building blocks' => ['pieces*'], 'Dolls & action figures' => ['pack', 'batteries'], 'Educational & STEM' => ['skill*', 'pieces', 'batteries'],
                'Board games & puzzles' => ['players*', 'pieces', 'language'], 'Remote control toys' => ['range_m*', 'batteries*'], 'Outdoor play' => ['assembly*', 'max_load'],
            ],
        ],
        'sports' => [
            'example' => ['Match cricket ball', '8 × 8 × 8', 170, 'Who it is for and what is included.'],
            'fields' => ['brand*'],
            'materials' => ['Cattle leather', 'Rubber', 'Steel', 'Aluminium', 'Carbon fibre', 'Plastic', 'Nylon', 'Polyester', 'Foam', 'Cork', 'Sri Lankan timber', 'Feather or bone'],
            'photos' => ['Front', 'Detail', 'In use', 'Packaging'],
            'subs' => [
                'Cricket' => ['sport_size*', 'level*', 'handed'], 'Football & rugby' => ['sport_size*', 'level*'], 'Badminton & racket sports' => ['level*', 'sport_size', 'pack'],
                'Fitness equipment' => ['resist*', 'max_load', 'assembly*'], 'Cycling' => ['wheel_in*', 'level', 'assembly*'], 'Camping & hiking' => ['sleeps*', 'weatherproof*', 'in_box'],
                'Swimming' => ['gender*', 'sizes', 'colours'], 'Yoga' => ['thick_mm*', 'colours*'],
            ],
        ],
        'books' => [
            'example' => ['Sri Lankan folk tales', '21 × 14 × 2', 320, 'A short summary, or what is in the pack.'],
            'fields' => [], 'materials' => ['Paper or card', 'Plastic', 'Metal', 'Cotton', 'Cattle leather', 'Sri Lankan timber', 'Alcohol-based liquid'], 'photos' => ['Front cover', 'Back cover', 'Inside page', 'Contents'],
            'subs' => [
                'Fiction' => ['author*', 'publisher*', 'isbn*', 'language*', 'format*', 'pages', 'condition*'], 'Non-fiction' => ['author*', 'publisher*', 'isbn*', 'language*', 'format*', 'pages', 'condition*'],
                'Children’s books' => ['author*', 'publisher', 'isbn*', 'language*', 'format*', 'age*', 'condition*'], 'School supplies' => ['brand', 'pack*', 'age'],
                'Office supplies' => ['brand', 'pack*', 'colours'], 'Art supplies' => ['brand*', 'pack*', 'colours', 'level'],
            ],
        ],
        'music' => [
            'example' => ['Acoustic guitar with bag', '105 × 42 × 14', 3200, 'Tone, finish and what is included.'],
            'fields' => ['brand*', 'model', 'condition*', 'warranty'],
            'materials' => ['Plywood or MDF', 'Metal', 'Plastic', 'Nylon', 'Brass', 'Cattle leather', 'Sri Lankan timber', 'Ebony', 'Shell or coral', 'Protected-species leather'],
            'photos' => ['Front', 'Back', 'Close-up', 'What is included'],
            'subs' => [
                'Guitars' => ['instrument*', 'inst_size*', 'handed*'], 'Keyboards & pianos' => ['keys*', 'connect', 'voltage*'], 'Drums & percussion' => ['instrument*', 'inst_size*'],
                'Studio & recording' => ['connect*', 'voltage*'], 'Instrument accessories' => ['fits*', 'pack'],
            ],
        ],
        'automotive' => [
            'example' => ['Universal car phone holder', '15 × 12 × 8', 250, 'What it does and how it is fitted.'],
            'fields' => ['brand*', 'warranty'], 'materials' => 'hardware', 'photos' => ['Front', 'Label or part number', 'Fitted', 'Packaging'],
            'subs' => [
                'Car accessories' => ['vehicle*', 'colours'], 'Car electronics' => ['vehicle*', 'model*', 'connect*', 'safety*'], 'Car care' => ['net*', 'usage*', 'ingredients*'],
                'Motorbike & helmets' => ['helmet*', 'vehicle', 'colours', 'safety*'], 'Tyres & parts' => ['vehicle*', 'tyre*', 'part_no*', 'condition*'], 'Car batteries' => ['vehicle*', 'battery_ah*'],
            ],
        ],
        'mobiles' => [
            'example' => ['Smartphone 128 GB', '17 × 9 × 5', 420, 'Main features and what is in the box.'],
            'fields' => ['brand*', 'colours*'], 'materials' => 'electronics', 'photos' => ['Front', 'Back', 'Box and contents', 'Screen on'],
            'subs' => [
                'Smartphones' => ['model*', 'storage_gb*', 'ram*', 'screen*', 'mah', 'network*', 'sim*', 'condition*', 'imei*', 'warranty*'], 'Tablets' => ['model*', 'storage_gb*', 'ram*', 'screen*', 'sim*', 'condition*', 'warranty*'],
                'Feature phones' => ['model*', 'network*', 'sim*', 'mah', 'imei*', 'warranty*'], 'Cases & covers' => ['fits*'],
                'Chargers & cables' => ['cable*', 'power*', 'cable_m', 'voltage*', 'safety*'], 'Screen protectors' => ['fits*', 'glass*', 'pack*'], 'Power banks' => ['mah*', 'cable*'],
            ],
        ],
        'computers' => [
            'example' => ['14-inch laptop, 16 GB', '40 × 28 × 7', 2100, 'Main features and what is in the box.'],
            'fields' => ['brand*', 'model*', 'condition*', 'warranty*'], 'materials' => 'electronics', 'photos' => ['Front', 'Ports', 'Box and contents', 'Specification label'],
            'subs' => [
                'Laptops' => ['cpu*', 'ram*', 'storage_gb*', 'screen*', 'gpu', 'os*'], 'Desktops & all-in-ones' => ['cpu*', 'ram*', 'storage_gb*', 'gpu', 'os*', 'voltage*'],
                'Monitors' => ['screen*', 'resolution*', 'refresh*', 'connect*', 'voltage*'], 'Keyboards & mice' => ['layout*', 'connect*', 'colours'],
                'Storage & memory' => ['drive*', 'storage_gb', 'ram', 'connect'], 'Networking' => ['speed*', 'connect*', 'voltage*'], 'Printers & ink' => ['print*', 'fits', 'connect', 'voltage'],
            ],
        ],
        'electronics' => [
            'example' => ['Wireless headphones', '20 × 18 × 8', 480, 'Main features and what is in the box.'],
            'fields' => ['brand*', 'model*', 'warranty*'], 'materials' => 'electronics', 'photos' => ['Front', 'Back and ports', 'Box and contents', 'In use'],
            'subs' => [
                'Televisions' => ['screen*', 'resolution*', 'smart_tv*', 'connect*', 'voltage*', 'energy'], 'Headphones & earbuds' => ['wear*', 'connect*', 'battery_h', 'colours*'],
                'Speakers & soundbars' => ['power*', 'connect*', 'voltage*', 'water'], 'Cameras' => ['mp*', 'mount*', 'resolution', 'condition*'],
                'Wearables' => ['phone_os*', 'battery_h*', 'water*', 'colours*'], 'Smart home' => ['phone_os*', 'connect*', 'voltage*'],
            ],
        ],
        'appliances' => [
            'example' => ['Steam iron 2400 W', '32 × 16 × 14', 1400, 'Main features and what is in the box.'],
            'fields' => ['brand*', 'model*', 'voltage*', 'warranty*', 'safety*'], 'materials' => 'electronics', 'photos' => ['Front', 'Inside or controls', 'Rating label', 'Box and contents'],
            'subs' => [
                'Refrigerators' => ['fridge*', 'capacity_l*', 'energy*', 'colours'], 'Washing machines' => ['washer*', 'load_kg*', 'energy*'], 'Air conditioners & fans' => ['btu*', 'mounting*', 'energy*'],
                'Kitchen appliances' => ['power*', 'capacity', 'colours'], 'Vacuum cleaners' => ['power*', 'power_src*', 'capacity_l'], 'Irons & garment care' => ['power*', 'capacity'], 'Water purifiers' => ['filter*', 'capacity*', 'mounting'],
            ],
        ],
        'gaming' => [
            'example' => ['Wireless controller', '18 × 16 × 8', 400, 'What it works with and what is in the box.'],
            'fields' => ['brand*', 'condition*'], 'materials' => 'electronics', 'photos' => ['Front', 'Back', 'Box and contents', 'In use'],
            'subs' => [
                'Consoles' => ['model*', 'storage_gb*', 'region*', 'voltage*', 'warranty*'], 'Video games' => ['platform*', 'rating*', 'edition*', 'region*'],
                'Controllers & accessories' => ['platform*', 'connect*', 'colours', 'warranty'], 'Gaming chairs' => ['max_load*', 'adjustable*', 'assembly*', 'colours*', 'warranty'],
                'PC gaming gear' => ['model*', 'connect*', 'layout', 'warranty*'],
            ],
        ],
    ];

    /** Material lists shared by several departments. */
    private const MATERIALS = [
        'fabric' => ['Cotton', 'Polyester', 'Linen', 'Silk', 'Rayon or viscose', 'Denim', 'Wool', 'Elastane', 'Nylon', 'Cattle leather', 'Shell or coral', 'Feather or bone', 'Protected-species leather'],
        'hardware' => ['Steel', 'Aluminium', 'Brass', 'Plastic', 'Rubber', 'Copper', 'Glass', 'Liquid, not flammable', 'Sri Lankan timber', 'Loose lithium battery', 'Alcohol-based liquid'],
        'electronics' => ['Plastic', 'Aluminium', 'Glass', 'Steel', 'Silicone', 'Synthetic leather', 'Built-in battery', 'Loose lithium battery'],
        'food' => ['Nuts', 'Milk', 'Gluten', 'Soya', 'Egg', 'Fish', 'Sesame', 'Mustard', 'Sulphites', 'None of these allergens', 'Fresh produce', 'Herbal or Ayurvedic ingredient'],
        'care' => ['Plant oils', 'Synthetic ingredients', 'Fragrance', 'Animal-derived ingredients', 'Plastic or metal parts', 'Fabric', 'Alcohol-based liquid', 'Herbal or Ayurvedic ingredient'],
    ];

    /** Everything the form needs, ready for JSON: departments, fields, blocked materials and shipping rates. */
    public static function config(array $rates): array
    {
        $departments = [];
        foreach (Catalog::departments() as $slug => $dept) {
            $departments[] = ['slug' => $slug, 'name' => $dept['name']] + self::for($slug, array_keys($dept['subs']));
        }

        return [
            'departments' => $departments,
            'fields' => array_map(fn ($f) => [
                'label' => $f[0], 'type' => $f[1], 'hint' => $f[3] ?? null,
                'options' => is_array($f[2]) ? $f[2] : [], 'placeholder' => is_array($f[2]) ? null : $f[2],
            ], self::FIELDS),
            'blocked' => array_map(fn ($r) => Catalog::REASONS[$r] ?? $r, self::BLOCKED),
            'rates' => self::rates($rates),
        ];
    }

    private static function for(string $slug, array $subs): array
    {
        $d = self::DEPARTMENTS[$slug];
        $lead = $slug === 'handmade' ? [] : ['dispatch*'];

        return [
            'example' => array_combine(['name', 'size', 'weight', 'description'], $d['example']),
            'materials' => is_string($d['materials']) ? self::MATERIALS[$d['materials']] : $d['materials'],
            'materialsTitle' => match ($d['materials']) {
                'food' => 'Allergens and restricted contents', 'care' => 'Contents', default => 'Materials',
            },
            'photos' => $d['photos'],
            'subs' => array_map(fn ($sub) => [
                'name' => $sub,
                'restriction' => Catalog::restriction($slug, $sub),
                'fields' => array_map(
                    fn ($f) => ['key' => rtrim($f, '*'), 'required' => str_ends_with($f, '*')],
                    array_merge($d['subs'][$sub], $d['fields'], $lead),
                ),
            ], $subs),
        ];
    }

    /** Priced rate-card steps only: ['GB' => [[min g, max g, usd], ...]]. */
    private static function rates(array $rates): array
    {
        $out = ['GB' => [], 'AU' => []];
        foreach ($rates as [$country, , $step, , $usd]) {
            if ($usd !== null && preg_match('/^([\d,]+)–([\d,]+) g$/u', $step, $m)) {
                $out[$country][] = [(int) str_replace(',', '', $m[1]), (int) str_replace(',', '', $m[2]), $usd];
            }
        }

        return $out;
    }
}
