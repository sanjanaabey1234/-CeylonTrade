<?php

namespace Tests\Feature;

use App\Support\Demo;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class WholesaleTest extends TestCase
{
    public function test_every_fixed_page_opens(): void
    {
        foreach (Route::getRoutes() as $route) {
            if (in_array('GET', $route->methods()) && ! str_contains($route->uri(), '{') && $route->uri() !== 'up') {
                $this->assertSame(200, $this->get('/'.ltrim($route->uri(), '/'))->status(), $route->uri());
            }
        }
    }

    public function test_menu_links_all_open(): void
    {
        foreach (['account', 'maker', 'agent', 'driver', 'admin'] as $portal) {
            foreach (Demo::nav($portal) as $links) {
                foreach ($links as [, $href]) {
                    $this->get($href)->assertOk();
                }
            }
        }
    }

    public function test_buyers_and_suppliers_only_open_their_own_records(): void
    {
        $this->get('/account/wholesale/WS-0001')->assertOk()->assertDontSee('Company keeps');
        $this->get('/account/wholesale/WS-0002')->assertNotFound();
        $this->get('/maker/wholesale/WS-0001')->assertOk()->assertDontSee('Perera');
        $this->get('/maker/wholesale/WS-0003')->assertNotFound();
        $this->get('/account/rfqs/RFQ-0006')->assertOk()->assertSee('$15.50');
        $this->get('/account/rfqs/RFQ-0009')->assertNotFound();
        $this->get('/admin/wholesale/WS-0002')->assertOk()->assertSee('Company keeps');
    }

    public function test_product_page_offers_wholesale_only_when_the_product_is_for_sale(): void
    {
        $this->get('/shop/product/handloom-table-runner')->assertSee('Wholesale · from 50')->assertSee('$11.70');
        $this->get('/shop/product/nova-a55-smartphone?buy=wholesale')->assertSee('Price by quotation')->assertDontSee('Add to bulk cart');
        $this->get('/shop/product/kolam-mask')->assertDontSee('Wholesale · from');
    }
}
