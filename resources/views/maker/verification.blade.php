@extends('layouts.portal', ['portal' => 'maker', 'title' => 'Verification'])

@section('content')
<x-page-header title="Verification (KYC)" subtitle="We check every maker before they can sell. Verified 2 Jul 2027 by Compliance."><x-badge class="text-sm">Verified</x-badge></x-page-header>
<div class="grid gap-6 lg:grid-cols-2">
    <x-card title="Checks">
        <ul class="divide-y divide-stone-100 text-sm">
            @foreach ([['NIC front and back', '1987•••••••V', 'Verified'], ['Selfie matches NIC', 'Liveness check', 'Verified'], ['Business registration', 'BR KY/12345 (optional)', 'Verified'], ['Bank account name match', 'N. Jayawardena = account holder', 'Verified'], ['Workshop visit / video call', 'Field officer, 28 Jun', 'Verified'], ['Supply Agreement v1.2', 'Signed online 2 Jul 2027', 'Signed']] as [$c, $d, $s])
                <li class="flex items-center gap-3 py-2.5"><x-icon name="check" class="h-4 w-4 text-emerald-600"/><div class="flex-1"><p class="font-medium">{{ $c }}</p><p class="text-xs text-stone-500">{{ $d }}</p></div><x-badge>{{ $s }}</x-badge></li>
            @endforeach
        </ul>
    </x-card>
    <x-card title="Documents on file" subtitle="Stored encrypted; only Compliance can view.">
        <div class="grid grid-cols-3 gap-3"><x-photo label="NIC front"/><x-photo label="NIC back"/><x-photo label="Selfie"/><x-photo label="Workshop"/><x-photo label="Sample 1"/><x-photo label="Sample 2"/></div>
        <p class="mt-4 text-xs text-stone-500">Re-verification is due every 2 years or when your bank or legal details change.</p>
    </x-card>
</div>
@endsection
