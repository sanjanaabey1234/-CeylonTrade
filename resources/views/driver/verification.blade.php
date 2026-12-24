@extends('layouts.phone', ['title' => 'Driver verification'])
@section('heading', 'Verification')

@section('content')
<div class="rounded-xl bg-white ring-1 ring-stone-200 divide-y divide-stone-100 text-sm">
    @foreach ([['NIC', 'Verified'], ['Driving licence (B, D1)', 'Verified'], ['Vehicle revenue licence', 'Verified · exp. Mar 2028'], ['Vehicle insurance', 'Verified'], ['Police clearance', 'Verified'], ['Transport Provider Agreement', 'Signed 20 Jul 2027'], ['Goods-in-transit cover', 'Due 30 Nov']] as [$c, $s])
        <div class="flex items-center justify-between p-3"><span>{{ $c }}</span><x-badge>{{ $s }}</x-badge></div>
    @endforeach
</div>
<p class="text-xs text-stone-500">Your ID and licence are only seen by Compliance. Makers see your first name, vehicle number and photo.</p>
@endsection
