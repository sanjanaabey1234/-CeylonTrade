<?php

namespace Tests\Unit;

use App\Support\Demo;
use App\Support\ProductPhotos;
use PHPUnit\Framework\TestCase;

class ProductPhotosTest extends TestCase
{
    public function test_every_photo_is_used_once_in_its_own_subcategory(): void
    {
        $demo = Demo::all();
        $used = array_count_values(array_filter(array_column($demo['products'], 'photo')));
        $expected = [];
        foreach ($demo['departments'] as $dept => $d) {
            foreach (array_keys($d['subs']) as $sub) {
                foreach ([1, 2, 3] as $n) {
                    $expected[] = $path = ProductPhotos::path($dept, $sub, $n);
                    $this->assertFileExists(__DIR__.'/../../public'.$path);
                    $this->assertFileExists(__DIR__.'/../../public'.ProductPhotos::small($path));
                }
            }
        }
        $this->assertCount(519, $expected);
        $this->assertEqualsCanonicalizing($expected, array_keys($used));
        $this->assertSame([1], array_values(array_unique($used)));

        foreach ($demo['products'] as $slug => $p) {
            if ($p['photo']) {
                $this->assertStringStartsWith(substr(ProductPhotos::path($p['dept'], $p['category']), 0, -6), $p['photo'], $slug);
            }
        }
    }

    public function test_photo_products_do_not_replace_earlier_products(): void
    {
        $this->assertCount(519 - count(ProductPhotos::MATCHES), ProductPhotos::products());
        $this->assertCount(276 + 519 - count(ProductPhotos::MATCHES), Demo::all()['products']);
    }

    public function test_photo_product_names_match_the_supplied_file_names(): void
    {
        $csv = fopen(__DIR__.'/../../Ceylon_Trade_Product_Images/Image_sources.csv', 'r');
        fgetcsv($csv, 0, ',', '"', '');
        $names = $seen = [];
        while ($r = fgetcsv($csv, 0, ',', '"', '')) {
            $n = $seen[$r[0].$r[1]] = ($seen[$r[0].$r[1]] ?? 0) + 1;
            $dept = array_search($r[0], array_column(Demo::all()['departments'], 'name', null), true);
            $names[ProductPhotos::path(array_keys(Demo::all()['departments'])[$dept], $r[1], $n)] = $r[3];
        }
        foreach (ProductPhotos::products() as $p) {
            $this->assertStringContainsStringIgnoringCase($names[$p['photo']], $p['name']);
        }
    }
}
