{{-- A doorway into a subcategory: $dslug, $sub, optional $dark --}}
<a href="/shop/category/{{ $dslug }}?c={{ urlencode($sub) }}" class="group block w-32 text-center sm:w-36">
    <x-art :photo="\App\Support\ProductPhotos::path($dslug, $sub)" class="arch aspect-[4/5] w-full ring-1 {{ ($dark ?? false) ? 'ring-white/20' : 'ring-stone-200' }}"/>
    <span class="mt-2.5 block text-sm font-medium leading-tight {{ ($dark ?? false) ? 'text-white group-hover:text-saffron-300' : 'text-stone-800 group-hover:text-brand-700' }}">{{ $sub }}</span>
    @if (\App\Support\Catalog::restriction($dslug, $sub))<span class="mt-0.5 block text-xs {{ ($dark ?? false) ? 'text-brand-200' : 'text-stone-500' }}">Coming soon</span>@endif
</a>
