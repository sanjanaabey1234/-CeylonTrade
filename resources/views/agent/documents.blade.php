@extends('layouts.portal', ['portal' => 'agent', 'title' => 'Export documents'])

@section('content')
<x-page-header title="Export documents · CT-0001" subtitle="Exporter of record: [Company] (Pvt) Ltd. You (or the CHA) prepare and lodge them on the company’s behalf."/>
<div class="grid gap-6 lg:grid-cols-3">
    @foreach ([['Commercial invoice', 'INV-CT-0001 · seller [Company] → A. Perera · $60.00 goods, $30.00 freight · HS 6304.91, 6302.51', 'Generated'], ['CN23 postal customs declaration', 'Contents: textile wall hanging, table runner · cotton · handmade · gift: no · value USD 60.00 · 0.96 kg', 'Generated'], ['Export declaration (CusDec)', 'Lodged via CHA under company TIN · ref E-2027-CMB-448812 · cleared 13 Sep', 'Lodged']] as [$t, $d, $s])
        <x-card :title="$t">
            <div class="aspect-[3/4] rounded-lg bg-stone-50 ring-1 ring-stone-200 p-4 text-[10px] leading-relaxed text-stone-500"><p class="font-semibold text-stone-700 text-xs mb-2">{{ $t }}</p>{{ $d }}<div class="mt-3 space-y-1.5">@for ($i = 0; $i < 6; $i++)<div class="h-1.5 rounded bg-stone-200" style="width: {{ 90 - $i * 9 }}%"></div>@endfor</div></div>
            <div class="mt-3 flex items-center justify-between"><x-badge>{{ $s }}</x-badge><x-btn size="sm" variant="secondary" @click="$dispatch('toast', '{{ $t }} PDF downloaded (prototype)')">PDF</x-btn></div>
        </x-card>
    @endforeach
</div>
<x-card class="mt-6" title="UK VAT on the label"><p class="text-sm text-stone-600">For UK consignments ≤ £135, the CN23 and electronic data carry our UK VAT number (GB 123 4567 89) so Royal Mail doesn’t charge VAT again on delivery.</p></x-card>
@endsection
