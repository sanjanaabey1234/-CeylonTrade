@extends('layouts.account', ['title' => 'Wholesale orders'])

@section('page')
<x-page-header title="Wholesale orders" subtitle="Open an order to see production, payments and freight."><x-btn href="/wholesale">Buy in bulk</x-btn></x-page-header>
@include('partials.wholesale-note')
@include('partials.ws-orders-table', ['orders' => collect($demo['wholesale'])->where('buyer', \App\Support\TradeDemo::BUYER), 'role' => 'account'])
@endsection
