@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Quotation queue'])

@section('content')
<x-page-header title="Quotation queue" subtitle="Most quotes are automatic from the rate card. These need a manual price (oversize, unusual destination or no rate step)."/>
<div class="space-y-4">
    @foreach ([['Q-2027-1011-031', 'Brass elephant ×3 → Perth, AU', '2.8 kg · 30 × 25 × 20 cm', 'AU step 2,501–3,000 g has no rate'], ['Q-2027-1011-034', 'Dumbara mat ×2 → Edinburgh, UK', '1.4 kg · 65 × 15 × 15 cm (roll)', 'Over length limit for letter-post rate']] as [$id, $what, $dims, $why])
        <x-card x-data="{ p: '' }">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[240px]"><p class="font-semibold">{{ $what }}</p><p class="text-xs text-stone-500">{{ $id }} · {{ $dims }} · {{ $why }}</p></div>
                <div class="w-36"><input x-model="p" placeholder="LKR" class="block w-full rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-stone-300"></div>
                <x-btn x-bind:disabled="!p" @click="$dispatch('toast', '{{ $id }} quoted. The customer has 48 h to accept.')">Send quote</x-btn>
            </div>
            <p class="mt-2 text-xs text-amber-700">Answer within 24 h or the customer is told the item can’t ship.</p>
        </x-card>
    @endforeach
    <x-card title="Wholesale freight (preview)" subtitle="Quote air or sea freight from Colombo to the buyer, with import VAT and duty left out.">
        @foreach (collect($demo['rfqs'])->where('status', 'Awaiting supplier') as $r)
            @php $rp = $demo['products'][$r['product']]; @endphp
            <div class="flex flex-wrap items-center gap-4 border-b border-stone-100 py-3 last:border-0" x-data="{ p: '' }">
                <div class="min-w-[240px] flex-1"><p class="font-medium">{{ $r['qty'] }} × {{ $rp['name'] }} → {{ $r['country'] }}</p><p class="text-xs text-stone-500">{{ $r['no'] }} · {{ $r['freight'] }} freight · about {{ number_format($r['qty'] * $rp['weight'] / 1000) }} kg packed</p></div>
                <input type="number" min="1" x-model="p" placeholder="USD" aria-label="Freight price for {{ $r['no'] }}" class="w-36 rounded-lg border-0 py-2 px-3 text-sm ring-1 ring-stone-300">
                <x-btn x-bind:disabled="!(p > 0)" @click="$dispatch('toast', 'Freight added to {{ $r['no'] }}')">Send freight price</x-btn>
            </div>
        @endforeach
    </x-card>
</div>
@endsection
