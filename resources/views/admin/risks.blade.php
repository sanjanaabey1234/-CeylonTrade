@extends('layouts.portal', ['portal' => 'admin', 'title' => 'Risk register'])

@section('content')
<x-page-header title="Risk register" subtitle="The 25 risks from D12, plus 6 for the wholesale phase (26–31). Impact is Financial / Operational / Legal."/>
<div x-data="{ sev: 'All' }">
    <div class="mb-4 flex gap-2">@foreach (['All', 'Critical', 'High', 'Medium', 'Low'] as $s)<button @click="sev = '{{ $s }}'" class="rounded-lg px-3 py-1.5 text-sm ring-1" :class="sev === '{{ $s }}' ? 'bg-brand-700 text-white ring-brand-700' : 'bg-white ring-stone-300'">{{ $s }} @if ($s !== 'All')({{ collect($demo['risks'])->where(4, $s)->count() }})@endif</button>@endforeach</div>
    <x-card :pad="false">
        <x-table :head="['#', 'Risk', 'Prob.', 'Impact', 'Severity', 'Mitigation', 'Owner', 'Status']">
            @foreach ($demo['risks'] as [$n, $r, $p, $i, $s, $m, $o, $st])
                <tr x-show="sev === 'All' || sev === '{{ $s }}'"><td class="px-4 py-2.5 tnum">{{ $n }}</td><td class="px-4 py-2.5 font-medium min-w-[220px]">{{ $r }}</td><td class="px-4 py-2.5">{{ $p }}</td><td class="px-4 py-2.5 font-mono text-xs">{{ $i }}</td><td class="px-4 py-2.5"><x-badge :tone="['Critical' => 'red', 'High' => 'amber', 'Medium' => 'blue', 'Low' => 'gray'][$s]">{{ $s }}</x-badge></td><td class="px-4 py-2.5 text-xs text-stone-600 min-w-[220px]">{{ $m }}</td><td class="px-4 py-2.5">{{ $o }}</td><td class="px-4 py-2.5 text-xs">{{ $st }}</td></tr>
            @endforeach
        </x-table>
    </x-card>
</div>
@endsection
