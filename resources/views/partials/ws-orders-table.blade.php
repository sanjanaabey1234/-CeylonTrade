{{-- $orders = wholesale orders, $role = account | maker | admin --}}
<x-card :pad="false">
    <x-table :head="array_filter(['Order', 'Placed', $role === 'maker' ? 'Ships to' : 'Buyer', $role === 'maker' ? null : 'Supplier', 'Product', '>Quantity', $role === 'maker' ? '>You receive' : '>Order total', $role === 'maker' ? null : '>Still to pay', 'Stage'])">
        @foreach ($orders as $o)
            @php $s = $o['split']; @endphp
            <tr class="hover:bg-stone-50">
                <td class="px-4 py-2.5"><a href="/{{ $role }}/wholesale/{{ $o['no'] }}" class="font-medium text-brand-700 hover:underline whitespace-nowrap">{{ $o['no'] }}</a></td>
                <td class="px-4 py-2.5 whitespace-nowrap">{{ $o['placed'] }}</td>
                <td class="px-4 py-2.5">{{ $role === 'maker' ? $o['city'].', '.$o['country'] : $o['buyer'] }}</td>
                @if ($role !== 'maker')<td class="px-4 py-2.5">{{ $demo['makers'][$o['maker']]['name'] }}</td>@endif
                <td class="px-4 py-2.5">{{ $demo['products'][$o['product']]['name'] }}</td>
                <td class="px-4 py-2.5 text-right tnum">{{ number_format($o['qty']) }}</td>
                <td class="px-4 py-2.5 text-right tnum">{{ usd($role === 'maker' ? $s['supplier'] : $s['total']) }}</td>
                @if ($role !== 'maker')<td class="px-4 py-2.5 text-right tnum">{{ usd($s['total'] - \App\Support\TradeDemo::paid($o)) }}</td>@endif
                <td class="px-4 py-2.5"><x-badge tone="blue">{{ \App\Support\TradeDemo::STAGES[$o['stage']][0] }}</x-badge></td>
            </tr>
        @endforeach
    </x-table>
</x-card>
