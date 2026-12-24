@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Categories'])

@php $products = collect($demo['products']); @endphp

@section('content')
<x-page-header title="Categories" :subtitle="'All '.count($demo['departments']).' categories can sell retail and wholesale. Products that need a permit stay closed in both.'"/>
<x-card :pad="false">
    <x-table :head="['Category', '>Products', '>Product types', '>Not open yet', 'Retail', 'Wholesale']">
        @foreach ($demo['departments'] as $slug => $d)
            @php
                $closed = collect(array_keys($d['subs']))->filter(fn ($s) => \App\Support\Catalog::restriction($slug, $s))->count();
                $quote = in_array($slug, \App\Support\Catalog::GROUPS['Electronics & tech'], true);
            @endphp
            <tr x-data="{ r: true, w: true }"><td class="px-4 py-2.5"><a href="/shop/category/{{ $slug }}" class="font-medium hover:underline">{{ $d['name'] }}</a></td><td class="px-4 py-2.5 text-right tnum">{{ $products->where('dept', $slug)->count() }}</td><td class="px-4 py-2.5 text-right tnum">{{ count($d['subs']) }}</td><td class="px-4 py-2.5 text-right tnum">{{ $closed ?: '—' }}</td>
                <td class="px-4 py-2.5"><label class="inline-flex items-center gap-2"><input type="checkbox" x-model="r" @change="$dispatch('toast', 'Saved for {{ addslashes($d['name']) }}')" class="rounded text-brand-700"> <span x-text="r ? 'On' : 'Off'">On</span></label></td>
                <td class="px-4 py-2.5"><label class="inline-flex items-center gap-2"><input type="checkbox" x-model="w" @change="$dispatch('toast', 'Saved for {{ addslashes($d['name']) }}')" class="rounded text-brand-700"> <span x-text="w ? '{{ $quote ? 'By quotation only' : 'On at launch' }}' : 'Off'">On</span></label></td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
