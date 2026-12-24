@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Audit log'])

@section('content')
<x-page-header title="Audit log" subtitle="Who did what, when, to which record, with before and after values. Kept 7 years; can’t be edited."/>
<x-card :pad="false">
    <x-table :head="['When', 'Who', 'Action', 'Record', 'Before', 'After']">
        @foreach ($demo['audit'] as $r)
            <tr>@foreach ($r as $k => $c)<td class="px-4 py-2.5 {{ $k >= 3 ? 'text-xs font-mono text-stone-600' : '' }} {{ $k === 0 ? 'whitespace-nowrap' : '' }}">{{ $c }}</td>@endforeach</tr>
        @endforeach
    </x-table>
</x-card>
@endsection
