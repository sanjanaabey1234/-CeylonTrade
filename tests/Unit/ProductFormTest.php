<?php

namespace Tests\Unit;

use App\Support\Catalog;
use App\Support\Demo;
use App\Support\ProductForm;
use PHPUnit\Framework\TestCase;

class ProductFormTest extends TestCase
{
    public function test_every_product_type_has_its_own_valid_questions(): void
    {
        $config = ProductForm::config(Demo::all()['rates']);
        $this->assertSame(array_column(Catalog::departments(), 'name'), array_column($config['departments'], 'name'));

        foreach ($config['departments'] as $dept) {
            $this->assertCount(4, $dept['photos'], $dept['name']);
            foreach ($dept['subs'] as $sub) {
                $where = $dept['name'].' / '.$sub['name'];
                $keys = array_column($sub['fields'], 'key');
                $this->assertGreaterThanOrEqual(3, count($keys), $where);
                $this->assertSame(array_unique($keys), $keys, "$where asks something twice");
                $this->assertSame([], array_diff($keys, array_keys($config['fields'])), "$where uses an unknown field");
            }
        }
    }

    public function test_blocked_materials_are_explained_and_cattle_leather_is_allowed(): void
    {
        $config = ProductForm::config(Demo::all()['rates']);

        foreach ($config['blocked'] as $reason) {
            $this->assertStringContainsString(' ', $reason);
        }
        $this->assertArrayNotHasKey('Cattle leather', $config['blocked']);
        $this->assertArrayHasKey('Sri Lankan timber', $config['blocked']);
    }

    public function test_shipping_uses_only_priced_steps(): void
    {
        $rates = ProductForm::config(Demo::all()['rates'])['rates'];

        $this->assertSame([0, 500, 25.50], $rates['GB'][0]);
        $this->assertSame([[501, 1000, 20.00]], $rates['AU']);
    }
}
