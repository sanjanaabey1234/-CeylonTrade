<?php

namespace Tests\Feature;

use App\Support\Demo;
use Tests\TestCase;

class ShopHomeTest extends TestCase
{
    public function test_every_main_category_is_a_tab_in_the_agreed_order(): void
    {
        $html = $this->get('/shop')->assertOk()->getContent();
        preg_match_all('/role="tab" id="tab-([a-z-]+)"/', $html, $tabs);
        preg_match_all('/role="tabpanel" id="panel-([a-z-]+)"/', $html, $panels);

        $this->assertCount(27, $tabs[1]);
        $this->assertSame(array_keys(Demo::all()['departments']), $tabs[1]);
        $this->assertSame($tabs[1], $panels[1]);
        $this->assertSame([
            'Handmade & crafts', 'Women’s fashion', 'Men’s fashion', 'Kids’ fashion', 'Shoes & footwear', 'Bags, luggage & travel', 'Watches, jewellery & eyewear',
            'Home & living', 'Furniture', 'Kitchen & dining', 'Tools & home improvement', 'Garden & outdoor', 'Groceries', 'Beauty & personal care', 'Health & wellness',
            'Mother & baby', 'Pet supplies', 'Toys & games', 'Sports & outdoors', 'Books & stationery', 'Musical instruments', 'Automotive & motorbike',
            'Mobiles & tablets', 'Computers & laptops', 'TV, audio & cameras', 'Home appliances', 'Gaming',
        ], array_values(array_column(Demo::all()['departments'], 'name')));
    }
}
