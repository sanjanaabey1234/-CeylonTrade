@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Retail vs wholesale'])

@php
    use App\Support\Trade;
    use App\Support\TradeDemo;
    $r = Trade::retailSplit(60, 30, 0.20, 2.40);
    $ws = TradeDemo::order('WS-0001');
    $w = $ws['split'];
    $shared = TradeDemo::shared();
@endphp

@section('content')
<x-page-header title="Retail vs wholesale" subtitle="Two ways to sell on one marketplace. Retail launches first; wholesale opens after Gate 3."/>
<div class="grid gap-6 lg:grid-cols-2">
    @foreach ([['Retail example: CT-0001', 'Two handmade items to a customer in Manchester. Rates are the agreed ones.', $r, 'Card fee', 'UK VAT collected for HMRC'], ['Wholesale example: WS-0001', $ws['qty'].' table runners at '.usd($ws['unit']).' to a shop in Manchester. All rates are assumptions.', $w, 'Bank charges', null]] as [$t, $sub, $x, $fee, $tax])
        <x-card :title="$t" :subtitle="$sub">
            <dl class="space-y-1.5 text-sm">
                <div class="flex justify-between"><dt>Products</dt><dd class="tnum">{{ usd($x['product']) }}</dd></div>
                <div class="flex justify-between"><dt>Shipping or freight</dt><dd class="tnum">{{ usd($x['shipping']) }}</dd></div>
                @if ($tax)<div class="flex justify-between"><dt>{{ $tax }}</dt><dd class="tnum">{{ usd($x['tax']) }}</dd></div>@else<div class="flex justify-between text-stone-500"><dt>Import VAT and duty</dt><dd>buyer pays at import</dd></div>@endif
                <div class="flex justify-between border-t pt-2 font-semibold"><dt>Customer pays</dt><dd class="tnum">{{ usd($x['total']) }}</dd></div>
                @foreach ([['Supplier receives', $x['supplier']], ['Shipping agent', $x['agent']], ['Local transport', $x['transport']], [$fee, $x['fee']]] as [$l, $v])<div class="flex justify-between text-stone-600"><dt>{{ $l }}</dt><dd class="tnum">{{ usd($v) }}</dd></div>@endforeach
                <div class="flex justify-between border-t pt-2 font-semibold"><dt>Company keeps</dt><dd class="tnum">{{ usd($x['company']) }}</dd></div>
            </dl>
            <p class="mt-3 text-xs text-stone-500">Commission {{ $x['rate'] * 100 }}% = {{ usd($x['commission']) }}; shipping referral {{ usd($x['referral']) }}. Before staff, marketing and other fixed costs.</p>
        </x-card>
    @endforeach
</div>
<x-card title="Side by side" class="mt-6" :pad="false">
    <x-table :head="['', 'Retail (B2C)', 'Wholesale (B2B)', 'Shared']">
        @foreach (TradeDemo::comparison() as [$topic, $b2c, $b2b, $both])
            <tr class="align-top"><td class="px-4 py-3 font-medium whitespace-nowrap">{{ $topic }}</td><td class="px-4 py-3 min-w-[200px]">{{ $b2c }}</td><td class="px-4 py-3 min-w-[220px]">{{ $b2b }}</td><td class="px-4 py-3 min-w-[180px] text-stone-500">{{ $both }}</td></tr>
        @endforeach
    </x-table>
</x-card>
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    @foreach ([['Built once, used by both', $shared['shared']], ['Only for wholesale', $shared['separate']]] as [$t, $items])
        <x-card :title="$t"><ul class="space-y-2 text-sm">@foreach ($items as $i)<li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-700"/> {{ $i }}</li>@endforeach</ul></x-card>
    @endforeach
</div>
@endsection
