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
</div>
@endsection
