@extends('layouts.account', ['title' => $o['no']])

@section('page')
@include('partials.ws-order', ['role' => 'account'])
@endsection
