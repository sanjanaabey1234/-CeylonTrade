<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Links the photos in Ceylon_Trade_Product_Images to the catalogue.
 *
 * Each subcategory has photos 1 to 3. MATCHES gives an earlier sample product
 * the photo that really shows it. Every other photo is a product of its own in
 * data/photo-products.txt, so no photo appears under the wrong name.
 * Products without a true photo keep their drawn artwork.
 */
class ProductPhotos
{
    /** Earlier sample product => photo number inside its own subcategory. */
    public const MATCHES = [
        'batik-wall-hanging' => 1, 'brass-oil-lamp' => 1, 'brass-elephant' => 2, 'terracotta-vase' => 2, 'clay-curry-pot' => 1, 'palmyrah-basket' => 1,
        'coir-doormat' => 2, 'palmyrah-sun-hat' => 2, 'eco-paper-notebook' => 1, 'stilt-fishermen-print' => 2, 'vesak-lantern-kit' => 1, 'raksha-mask' => 1,
        'floral-wrap-dress' => 1, 'osariya-saree-set' => 1, 'cotton-pyjama-set' => 1, 'yoga-leggings' => 1,
        'pique-polo' => 2, 'oxford-shirt' => 1, 'stretch-chinos' => 1, 'national-dress-set' => 2, 'bomber-jacket' => 2,
        'school-shirt-2pack' => 2, 'school-frock' => 1,
        'mens-oxford-shoes' => 1, 'running-shoes' => 1, 'rubber-flip-flops' => 2, 'black-school-shoes' => 1,
        'faux-leather-tote' => 1, 'anti-theft-backpack' => 1, 'cabin-suitcase-55' => 1, 'rfid-cardholder' => 2,
        'mens-chronograph' => 1, 'gold-chain-22kt' => 1, 'gold-plated-hoops' => 1, 'polarised-aviators' => 1, 'loose-blue-sapphire' => 1,
        'blackout-curtains' => 1, 'spin-mop-bucket' => 1,
        'fabric-sofa-3' => 1, 'mesh-office-chair' => 1, 'computer-desk-120' => 2, 'rattan-lounge-chair' => 1, 'teak-dining-table' => 1,
        'pressure-cooker-5l' => 2, 'porcelain-dinner-set' => 3, 'vacuum-flask-1l' => 1,
        'cordless-drill-18v' => 1, 'led-bulbs-10' => 1, 'solar-panel-kit' => 1, 'solar-garden-lights' => 1, 'charcoal-bbq-grill' => 1,
        'ceylon-cinnamon-quills' => 1, 'king-coconut-water' => 3, 'virgin-coconut-oil-1l' => 1, 'laundry-powder-3kg' => 2, 'karthakolomban-mangoes' => 2,
        'spf50-sunscreen' => 3, 'bp-monitor' => 2, 'whey-protein-1kg' => 1, 'first-aid-kit' => 1, 'travel-stroller' => 1, 'maternity-pillow' => 1,
        'dog-harness' => 1, 'bird-cage-stand' => 1, 'stem-robot-kit' => 2, 'rc-offroad-car' => 1,
        'leather-cricket-balls' => 2, 'match-football' => 1, 'mountain-bike-275' => 1, 'dome-tent-4' => 1, 'swim-goggles' => 1, 'yoga-mat-6mm' => 1,
        'exercise-books-10' => 2, 'acoustic-guitar-41' => 1, 'portable-keyboard-61' => 1, 'dash-cam-1080p' => 1, 'full-face-helmet' => 1,
        'clear-shockproof-case' => 2, 'tempered-glass-2pack' => 1, 'power-bank-20000' => 1,
        'qhd-27-monitor' => 1, 'wireless-keyboard-mouse' => 3, 'portable-ssd-1tb' => 1, 'ink-tank-printer' => 1,
        'smart-tv-43-4k' => 3, 'qled-tv-55' => 2, 'anc-headphones' => 1, 'tws-earbuds' => 2, 'bt-speaker' => 1, 'mirrorless-camera-kit' => 1,
        'action-camera-4k' => 3, 'fitness-smartwatch' => 1, 'smart-plug-4pack' => 1,
        'inverter-fridge-340' => 1, 'front-load-washer-8kg' => 1, 'inverter-ac-12000' => 1, 'pedestal-fan-16' => 2, 'rice-cooker-18' => 1, 'air-fryer-55' => 3,
        'stick-vacuum' => 1, 'steam-iron-2400' => 1, 'ro-water-purifier' => 2,
        'gaming-chair' => 1, 'mechanical-keyboard' => 2, 'gaming-headset' => 3,
    ];

    /** Who sells the photo products: by handmade subcategory, or by department. */
    private const SELLERS = [
        'Batik & handloom' => 'galle-handloom', 'Beeralu lace' => 'weligama-lace', 'Brass & metalwork' => 'pilimathalawa-brass', 'Pottery & clay' => 'negombo-ceramics',
        'Baskets & weaving' => 'batticaloa-reed', 'Coconut & coir crafts' => 'kurunegala-coconut', 'Handmade jewellery' => 'ratnapura-gems', 'Leather crafts' => 'colombo-leather',
        'Handmade bags & hats' => 'galle-handloom', 'Handmade clothing' => 'kandy-batik', 'Eco paper & cards' => 'kegalle-paper', 'Art & paintings' => 'ambalangoda-arts',
        'Festive crafts' => 'kelaniya-lanterns', 'Handmade toys & baby' => 'matara-toys', 'Handmade gift sets' => 'kelani-soap', 'Woodcraft & masks' => 'ambalangoda-arts',
        'womens-fashion' => 'style-street', 'mens-fashion' => 'style-street', 'kids-fashion' => 'little-lanka', 'shoes' => 'stride-footwear', 'bags-travel' => 'carry-co',
        'watches-jewellery' => 'gem-time', 'home-living' => 'home-nest', 'furniture' => 'moratuwa-furniture', 'kitchen' => 'kitchen-pro', 'tools' => 'buildpro',
        'garden' => 'green-thumb', 'grocery' => 'lanka-pantry', 'beauty' => 'glow-beauty', 'health' => 'wellcare', 'baby' => 'baby-bloom', 'pets' => 'paws-claws',
        'toys' => 'playtime', 'sports' => 'sports-arena', 'books' => 'book-nook', 'music' => 'melody-house', 'automotive' => 'automart', 'mobiles' => 'colombo-mobile',
        'computers' => 'digital-den', 'electronics' => 'hill-capital-electronics', 'appliances' => 'coolhome', 'gaming' => 'level-up',
    ];

    /** Cover photo of each main category: [subcategory, photo number]. */
    private const COVERS = [
        'handmade' => ['Brass & metalwork', 2], 'womens-fashion' => ['Sarees & ethnic wear', 2], 'mens-fashion' => ['T-shirts & polos', 3], 'kids-fashion' => ['Baby clothing', 3],
        'shoes' => ['Kids’ & school shoes', 2], 'bags-travel' => ['Luggage & suitcases', 1], 'watches-jewellery' => ['Women’s watches', 1], 'home-living' => ['Lighting', 1],
        'furniture' => ['Living room', 3], 'kitchen' => ['Dinnerware', 3], 'tools' => ['Power tools', 1], 'garden' => ['Watering & irrigation', 1],
        'grocery' => ['Tea & coffee', 1], 'beauty' => ['Make-up', 1], 'health' => ['First aid', 1], 'baby' => ['Feeding', 3], 'pets' => ['Dog supplies', 2],
        'toys' => ['Building blocks', 1], 'sports' => ['Cricket', 3], 'books' => ['Children’s books', 1], 'music' => ['Guitars', 1], 'automotive' => ['Motorbike & helmets', 1],
        'mobiles' => ['Smartphones', 1], 'computers' => ['Laptops', 1], 'electronics' => ['Headphones & earbuds', 1], 'appliances' => ['Kitchen appliances', 2], 'gaming' => ['Controllers & accessories', 1],
    ];

    public static function path(string $dept, string $sub, int $n = 1): string
    {
        return "/img/products/$dept/".Str::slug($sub)."-$n.webp";
    }

    /** The 160 px version, for menus, lists and small tiles. */
    public static function small(?string $photo): ?string
    {
        return $photo ? str_replace('.webp', '-s.webp', $photo) : null;
    }

    public static function cover(string $dept): string
    {
        return self::path($dept, ...self::COVERS[$dept]);
    }

    /** One product per photo that no earlier product uses, in Catalog's product shape. */
    public static function products(): array
    {
        $out = [];
        $dept = $sub = '';
        foreach (file(__DIR__.'/data/photo-products.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if ($line[0] === '#') {
                continue;
            }
            if ($line[0] === '@') {
                [$dept, $sub] = explode('|', substr($line, 1));

                continue;
            }
            [$n, $name, $price, $grams, $size, $materials, $desc] = explode('|', $line);
            $out[Str::slug($name)] = [
                'name' => $name, 'maker' => self::SELLERS[$sub] ?? self::SELLERS[$dept], 'dept' => $dept, 'category' => $sub, 'price' => (float) $price,
                'weight' => (int) $grams, 'dims' => $size, 'materials' => explode(', ', $materials), 'stock' => 4 + strlen($name) % 9, 'desc' => $desc,
                'photo' => self::path($dept, $sub, (int) $n),
            ];
        }

        return $out;
    }
}
