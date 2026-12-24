@extends('layouts.shop', ['title' => 'Sign in'])

@section('content')
<div class="mx-auto max-w-md px-4 py-16" x-data="{ tab: 'customer' }">
    <h1 class="font-display text-3xl font-semibold text-center">Sign in</h1>
    <div class="mt-6 grid grid-cols-2 gap-1 rounded-lg bg-stone-100 p-1 text-sm">
        <button @click="tab = 'customer'" :class="tab === 'customer' ? 'bg-white shadow font-semibold' : ''" class="rounded-md py-2">Customer</button>
        <button @click="tab = 'partner'" :class="tab === 'partner' ? 'bg-white shadow font-semibold' : ''" class="rounded-md py-2">Maker / partner / staff</button>
    </div>
    <x-card class="mt-4">
        <div class="space-y-4">
            <x-field label="Email" value="a.perera@example.co.uk" x-bind:value="tab === 'customer' ? 'a.perera@example.co.uk' : 'kandybatik@example.lk'"/>
            <x-field label="Password" type="password" value="password"/>
            <div x-show="tab === 'partner'" x-cloak><x-field label="One-time code (2FA)" hint="Required for makers, agents, transporters and all staff (D9 security)." value="482 913"/></div>
            <x-btn class="w-full" size="lg" x-bind:href="tab === 'customer' ? '/account/orders' : '/maker'" href="/account/orders">Sign in</x-btn>
        </div>
        <p class="mt-4 text-center text-xs text-stone-500">Prototype: any details work. New here? <a class="underline" href="/shop">Shop as a guest</a> or <a class="underline" href="/sell">apply to sell</a>.</p>
    </x-card>
</div>
@endsection
