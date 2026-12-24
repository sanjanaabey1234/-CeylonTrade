@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Business profile'])

@section('content')
<x-page-header title="Business profile" subtitle="Shown on your public maker page."><x-btn variant="secondary" href="/shop/maker/kandy-batik"><x-icon name="eye" class="h-4 w-4"/> View public page</x-btn></x-page-header>
<div class="grid gap-6 lg:grid-cols-[1fr_320px]">
    <x-card>
        @php $m = $demo['makers']['kandy-batik']; @endphp
        <div class="grid sm:grid-cols-2 gap-4">
            <x-field label="Display name" :value="$m['name']"/><x-field label="District" :value="$m['district']"/>
            <x-field label="Craft" :value="$m['craft']"/><x-field label="Making since" :value="$m['since']"/>
            <div class="sm:col-span-2"><x-field label="Your story"><textarea rows="5" class="block w-full rounded-lg border-0 ring-1 ring-stone-300 text-sm">{{ $m['story'] }}</textarea></x-field></div>
            <x-field label="Language for messages"><select class="block w-full rounded-lg border-0 py-2 ring-1 ring-stone-300 text-sm"><option>සිංහල (Sinhala)</option><option>தமிழ் (Tamil)</option><option selected>English</option></select></x-field>
            <x-field label="Pickup address" value="22 Peradeniya Road, Kandy 20000"/>
        </div>
        <x-btn class="mt-5" @click="$dispatch('toast', 'Profile sent for review')">Save</x-btn>
    </x-card>
    <x-art :pattern="$m['pattern']" :photo="$m['photo'] ?? null" class="aspect-square rounded-xl" label="Cover photo"/>
</div>
@endsection
