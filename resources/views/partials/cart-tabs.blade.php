<h1 class="font-display text-3xl font-semibold">Your cart</h1>
<div class="mb-6 mt-4 inline-grid grid-cols-2 gap-1 rounded-lg bg-stone-100 p-1 text-sm">
    <a href="/shop/cart" class="rounded-md px-5 py-2 text-center {{ $on === 'retail' ? 'bg-white font-semibold shadow' : 'text-stone-600' }}">Retail</a>
    <a href="/wholesale/cart" class="rounded-md px-5 py-2 text-center {{ $on === 'wholesale' ? 'bg-white font-semibold shadow' : 'text-stone-600' }}">Wholesale</a>
</div>
