@extends('layouts.portal', ['portal' => 'admin', 'title' => $o['no']])

@section('content')
@include('partials.ws-order', ['role' => 'admin'])
@endsection
