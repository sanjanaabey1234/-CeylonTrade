<x-table :head="['Date', 'Event', 'Debit', 'Credit', '>USD', 'Note']">
    @foreach ($demo['ledger'] as [$d, $e, $dr, $cr, $u, $n])
        <tr><td class="px-4 py-2 whitespace-nowrap">{{ $d }}</td><td class="px-4 py-2">{{ $e }}</td><td class="px-4 py-2 text-xs">{{ $dr }}</td><td class="px-4 py-2 text-xs">{{ $cr }}</td><td class="px-4 py-2 text-right tnum">{{ usd($u) }}</td><td class="px-4 py-2 text-xs text-stone-500">{{ $n }}</td></tr>
    @endforeach
</x-table>
