@extends('layouts.portal', ['portal' => 'maker', 'title' => $o['no']])

@section('content')
@include('partials.ws-order', ['role' => 'maker'])
@endsection
