{{-- One wholesale order. $o = order, $role = account | maker | admin --}}
@php
    use App\Support\Trade;
    use App\Support\TradeDemo;
    $p = $demo['products'][$o['product']];
    $s = $o['split'];
    $paid = TradeDemo::paid($o);
    $release = round($s['supplier'] * Trade::SUPPLIER_RELEASE, 2);
@endphp
<x-page-header :eyebrow="'Wholesale order'" :title="$o['no']" :subtitle="$role === 'maker' ? 'For a buyer in '.$o['city'].', '.$o['country'].' · placed '.$o['placed'] : $o['buyer'].' · '.$o['city'].', '.$o['country'].' · placed '.$o['placed']">
    <x-badge tone="blue">{{ TradeDemo::STAGES[$o['stage']][0] }}</x-badge>
</x-page-header>
@include('partials.wholesale-note')
<div class="grid gap-6 lg:grid-cols-[1fr_360px]">
    <x-card title="Progress" :subtitle="'Estimated delivery '.$o['eta']">
        <ol class="space-y-4">
            @foreach (TradeDemo::STAGES as $i => [$name, $text])
                @php $done = $i < $o['stage']; $now = $i === $o['stage']; @endphp
                <li class="flex gap-3">
                    <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full text-xs font-semibold {{ $done ? 'bg-emerald-600 text-white' : ($now ? 'bg-brand-700 text-white' : 'bg-stone-100 text-stone-500') }}">@if ($done)<x-icon name="check" class="h-3.5 w-3.5"/>@else{{ $i + 1 }}@endif</span>
                    <div class="text-sm"><p class="{{ $done || $now ? 'font-semibold text-stone-900' : 'text-stone-500' }}">{{ $name }} @if ($now)<x-badge tone="blue" class="ml-1">Now</x-badge>@endif</p><p class="text-stone-500">{{ $text }}</p></div>
                </li>
            @endforeach
        </ol>
    </x-card>
    <div class="space-y-6">
        <x-card title="Order">
            <div class="flex gap-3"><x-art :pattern="$p['pattern']" :photo="$p['photo'] ?? null" class="h-14 w-14 shrink-0 rounded-lg"/><div class="text-sm"><p class="font-medium">{{ $p['name'] }}</p><p class="text-stone-500 tnum">{{ number_format($o['qty']) }} × {{ usd($o['unit']) }}</p></div></div>
            <dl class="mt-4 space-y-1.5 border-t border-stone-100 pt-4 text-sm">
                @if ($role === 'maker')
                    <div class="flex justify-between"><dt>Agreed product value</dt><dd class="tnum">{{ usd($s['product']) }}</dd></div>
                    <div class="flex justify-between text-stone-500"><dt>Commission {{ $s['rate'] * 100 }}%</dt><dd class="tnum">{{ usd(-$s['commission']) }}</dd></div>
                    <div class="flex justify-between text-stone-500"><dt>Transport to Colombo</dt><dd class="tnum">{{ usd(-$s['transport']) }}</dd></div>
                    <div class="flex justify-between border-t pt-2 font-semibold"><dt>You receive</dt><dd class="tnum">{{ usd($s['supplier']) }}</dd></div>
                    <div class="flex justify-between text-stone-500"><dt>After inspection and balance (90%)</dt><dd class="tnum">{{ usd($release) }}</dd></div>
                    <div class="flex justify-between text-stone-500"><dt>After the claim window (10%)</dt><dd class="tnum">{{ usd($s['supplier'] - $release) }}</dd></div>
                @else
                    <div class="flex justify-between"><dt>Products</dt><dd class="tnum">{{ usd($s['product']) }}</dd></div>
                    <div class="flex justify-between"><dt>Freight</dt><dd class="tnum">{{ usd($s['shipping']) }}</dd></div>
                    <div class="flex justify-between border-t pt-2 font-semibold"><dt>Order total</dt><dd class="tnum">{{ usd($s['total']) }}</dd></div>
                    <div class="flex justify-between text-stone-500"><dt>Deposit (30%)</dt><dd class="tnum">{{ usd($s['deposit']) }} · Paid</dd></div>
                    <div class="flex justify-between text-stone-500"><dt>Balance (70%)</dt><dd class="tnum">{{ usd($s['balance']) }} · {{ $paid === $s['total'] ? 'Paid' : 'Due after inspection' }}</dd></div>
                @endif
            </dl>
            @if ($role === 'account')<p class="mt-3 text-xs text-stone-500">Import VAT and duty are not included. You pay them when the goods enter your country.</p>@endif
        </x-card>
        @if ($role === 'admin')
            <x-card title="Where the money goes">
                <dl class="space-y-1.5 text-sm">
                    @foreach ([['Supplier', $s['supplier']], ['Freight agent', $s['agent']], ['Local transport', $s['transport']], ['Bank charges (2 transfers)', $s['fee']], ['Company keeps', $s['company']]] as [$l, $v])
                        <div class="flex justify-between {{ $loop->last ? 'border-t pt-2 font-semibold' : '' }}"><dt>{{ $l }}</dt><dd class="tnum">{{ usd($v) }}</dd></div>
                    @endforeach
                </dl>
                <p class="mt-3 text-xs text-stone-500">Commission {{ $s['rate'] * 100 }}% = {{ usd($s['commission']) }}, plus 5% freight referral = {{ usd($s['referral']) }}.</p>
            </x-card>
        @endif
        <x-card title="Shipping">
            <p class="text-sm">{{ $o['mode'] }}</p><p class="text-sm text-stone-500">{{ $o['tracking'] }}</p>
            <div class="mt-4 flex flex-wrap gap-2">
                @if ($role === 'account')
                    <x-btn size="sm" variant="secondary" @click="$dispatch('toast', 'Message sent to your account manager')">Ask a question</x-btn>
                    <x-btn size="sm" variant="danger" x-bind:disabled="{{ $o['stage'] < 6 ? 'true' : 'false' }}" class="disabled:opacity-50" @click="$dispatch('toast', 'Claim opened. Add photos within 14 days of delivery.')">Report a problem</x-btn>
                    @if ($o['stage'] < 6)<p class="w-full text-xs text-stone-500">You can report a problem once the goods are delivered.</p>@endif
                @elseif ($role === 'maker')
                    <x-btn size="sm" @click="$dispatch('toast', 'Progress photos sent to the buyer')"><x-icon name="camera" class="h-4 w-4"/> Add progress photos</x-btn>
                @else
                    <x-btn size="sm" @click="$dispatch('toast', '{{ $o['no'] }} moved to the next stage and logged')">Move to next stage</x-btn>
                    <x-btn size="sm" variant="secondary" @click="$dispatch('toast', '{{ $o['no'] }} is on hold. No money will be released.')">Put on hold</x-btn>
                @endif
            </div>
        </x-card>
    </div>
</div>
