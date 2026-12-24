@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Wholesale orders'])

@php $splits = collect($demo['wholesale'])->pluck('split'); @endphp

@section('content')
<x-page-header title="Wholesale orders" subtitle="Production, inspection, payments and freight for bulk orders."/>
@include('partials.wholesale-note')
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <x-stat label="Open order value" :value="usd($splits->sum('total'))" :hint="$splits->count().' orders, including freight'"/>
    <x-stat label="Balance not paid yet" :value="usd($splits->sum('total') - collect($demo['wholesale'])->sum(fn ($o) => \App\Support\TradeDemo::paid($o)))" hint="Goods don’t ship until this is paid" tone="amber"/>
    <x-stat label="Company keeps" :value="usd($splits->sum('company'))" hint="Commission and freight referral, less bank charges"/>
</div>
@include('partials.ws-orders-table', ['orders' => $demo['wholesale'], 'role' => 'admin'])
@endsection
