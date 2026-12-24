@extends('layouts.account', ['title' => 'My reviews'])

@section('page')
<x-page-header title="My reviews" subtitle="Only customers with a delivered order can review. Reviews are moderated, never edited."/>
<div class="space-y-4">
    <x-card>
        <div class="flex gap-4"><x-art pattern="batik" :photo="$demo['products']['batik-wall-hanging']['photo']" class="h-16 w-16 rounded-lg"/><div><p class="font-semibold">Hand-waxed cotton batik wall hanging <span class="text-saffron-500">★★★★★</span></p><p class="text-xs text-stone-500">CT-0001 · 23 Sep 2027 · <x-badge>Published</x-badge></p><p class="mt-2 text-sm">“Beautiful colours, even better than the photos. Nice to see the maker’s name and story. Arrived well packed in two weeks.”</p></div></div>
    </x-card>
    <x-card title="Waiting for your review">
        <div class="flex items-center gap-4" x-data="{ s: 0 }"><x-art pattern="stripes" class="h-16 w-16 rounded-lg"/><div class="flex-1"><p class="font-semibold">Handloom cotton table runner</p><div class="text-2xl text-stone-300"><template x-for="i in 5"><button @click="s = i" :class="i <= s ? 'text-saffron-500' : ''">★</button></template></div></div><x-btn x-bind:disabled="!s" @click="$dispatch('toast', 'Review submitted for moderation')">Submit</x-btn></div>
    </x-card>
</div>
@endsection
