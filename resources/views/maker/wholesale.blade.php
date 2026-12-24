@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Wholesale orders'])

@section('content')
<x-page-header title="Wholesale orders" subtitle="Start production only after the deposit is marked as paid."/>
@include('partials.wholesale-note')
@include('partials.ws-orders-table', ['orders' => collect($demo['wholesale'])->where('maker', 'kandy-batik'), 'role' => 'maker'])
@endsection
