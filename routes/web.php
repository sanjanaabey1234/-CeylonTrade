<?php

use App\Support\Demo;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Clickable prototype routes
|--------------------------------------------------------------------------
| One route per screen listed in D3. No controllers or database yet: each
| screen renders sample data from App\Support\Demo. When the real build
| starts (D8/D9), these become Livewire components backed by the schema.
*/

$screens = [
    // Prototype hub and public pages
    '/' => 'home',
    '/journey' => 'journey',
    '/how-it-works' => 'shop.how',
    '/sell' => 'shop.sell',
    '/login' => 'shop.login',

    // Customer storefront (responsive web)
    '/shop' => 'shop.index',
    '/shop/catalogue' => 'shop.catalogue',
    '/shop/cart' => 'shop.cart',
    '/shop/checkout' => 'shop.checkout',
    '/shop/pay' => 'shop.pay',
    '/shop/confirmed' => 'shop.confirmed',

    // Customer account
    '/account/orders' => 'account.orders',
    '/account/refunds' => 'account.refunds',
    '/account/reviews' => 'account.reviews',
    '/account/profile' => 'account.profile',
    '/account/support' => 'account.support',

    // Maker / supplier (mobile-first web app)
    '/maker' => 'maker.dashboard',
    '/maker/verification' => 'maker.verification',
    '/maker/profile' => 'maker.profile',
    '/maker/bank' => 'maker.bank',
    '/maker/products' => 'maker.products',
    '/maker/products/create' => 'maker.product-edit',
    '/maker/eligibility' => 'maker.eligibility',
    '/maker/orders' => 'maker.orders',
    '/maker/transport' => 'maker.transport',
    '/maker/handover' => 'maker.handover',
    '/maker/earnings' => 'maker.earnings',
    '/maker/payouts' => 'maker.payouts',
    '/maker/disputes' => 'maker.disputes',

    // Shipping agent (web)
    '/agent' => 'agent.dashboard',
    '/agent/verification' => 'agent.verification',
    '/agent/company' => 'agent.company',
    '/agent/services' => 'agent.services',
    '/agent/rates' => 'agent.rates',
    '/agent/quotes' => 'agent.quotes',
    '/agent/incoming' => 'agent.incoming',
    '/agent/receipt' => 'agent.receipt',
    '/agent/documents' => 'agent.documents',
    '/agent/dispatch' => 'agent.dispatch',
    '/agent/financials' => 'agent.financials',

    // Local transport provider (mobile-first)
    '/driver' => 'driver.jobs',
    '/driver/collect' => 'driver.collect',
    '/driver/deliver' => 'driver.deliver',
    '/driver/earnings' => 'driver.earnings',
    '/driver/areas' => 'driver.areas',
    '/driver/bank' => 'driver.bank',
    '/driver/verification' => 'driver.verification',

    // Admin
    '/admin' => 'admin.dashboard',
    '/admin/orders' => 'admin.orders',
    '/admin/verification' => 'admin.verification',
    '/admin/cases' => 'admin.cases',
    '/admin/products' => 'admin.products',
    '/admin/eligibility' => 'admin.eligibility',
    '/admin/fraud' => 'admin.fraud',
    '/admin/ledger' => 'admin.ledger',
    '/admin/settlements' => 'admin.settlements',
    '/admin/commission' => 'admin.commission',
    '/admin/tax' => 'admin.tax',
    '/admin/reports' => 'admin.reports',
    '/admin/audit' => 'admin.audit',
    '/admin/risks' => 'admin.risks',
    '/admin/roadmap' => 'admin.roadmap',
    '/admin/config' => 'admin.config',
];

foreach ($screens as $uri => $view) {
    Route::view($uri, $view);
}

Route::get('/shop/product/{slug}', fn (string $slug) => view('shop.product', ['p' => Demo::product($slug)]));
Route::get('/shop/maker/{slug}', function (string $slug) {
    $maker = Demo::all()['makers'][$slug] ?? abort(404);

    return view('shop.maker', ['m' => $maker, 'slug' => $slug]);
});
Route::get('/account/orders/{no}', fn (string $no) => view('account.order', ['o' => Demo::order($no)]));
Route::get('/maker/orders/{no}', fn (string $no) => view('maker.order', ['o' => Demo::order($no)]));
Route::get('/admin/orders/{no}', fn (string $no) => view('admin.order', ['o' => Demo::order($no)]));

// Storefront category tree (App\Support\Catalog)
Route::view('/shop/categories', 'shop.categories');
Route::view('/shop/makers', 'shop.makers');
Route::get('/shop/category/{slug}', function (string $slug) {
    $dept = Demo::all()['departments'][$slug] ?? abort(404);

    return view('shop.category', ['d' => $dept, 'slug' => $slug]);
});
