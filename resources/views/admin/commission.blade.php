@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Commission & fees'])

@section('content')
<x-page-header title="Commission & fees" subtitle="Rate changes take effect from a future date and are never backdated to existing orders (Supply Agreement)."/>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Current rates" :pad="false">
        <x-table :head="['Fee', 'Rate', 'Applies to', 'From']">
            @foreach ([['Maker commission', '18%', 'Product price', '1 Sep 2027'], ['Shipping referral', '8%', 'Shipping charge (from agent)', '1 Sep 2027'], ['Local transport', 'Pass-through', 'Deducted from maker', '1 Sep 2027'], ['PayHere (paid by company)', '3.3% + 1% FX', 'Gross payment', 'PLUS plan']] as $r)
                <tr>@foreach ($r as $c)<td class="px-4 py-2.5">{{ $c }}</td>@endforeach</tr>
            @endforeach
        </x-table>
    </x-card>
    <x-card title="Schedule a change" x-data="{ r: 18, d: '2028-01-01' }">
        <div class="grid grid-cols-2 gap-4"><x-field label="Maker commission (%)"><input type="number" x-model.number="r" class="block w-full rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-stone-300"></x-field><x-field label="Effective from"><input type="date" x-model="d" min="2027-10-13" class="block w-full rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-stone-300"></x-field></div>
        <p class="mt-3 text-sm text-stone-600">On a $60 order the maker would get <strong class="tnum" x-text="'$' + (60 * (1 - r / 100) - 2.40).toFixed(2)"></strong> (now $46.80). Makers get 30 days’ notice.</p>
        <x-btn class="mt-4" @click="$dispatch('toast', 'Change scheduled; needs Finance lead approval')">Schedule</x-btn>
    </x-card>
</div>
@endsection
