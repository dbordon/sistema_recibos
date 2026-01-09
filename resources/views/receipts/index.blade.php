<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Recibos</h2></x-slot>

    <div class="p-6">
        <a class="underline" href="{{ route('receipts.create') }}">+ Nuevo recibo</a>

        @if(session('ok')) <div class="mt-4">{{ session('ok') }}</div> @endif

        <div class="mt-4 space-y-2">
            @foreach($receipts as $r)
                <div class="border p-3 rounded">
    <div class="flex items-center justify-between gap-4">
        <div>
            <a class="underline" href="{{ route('receipts.show', $r) }}">
                {{ $r->full_number }}
            </a>
            <div>{{ $r->received_from }} — Gs. {{ number_format($r->amount, 0, ',', '.') }}</div>
            <div class="text-sm text-gray-600">{{ $r->receipt_date->format('d/m/Y') }} • {{ $r->place }}</div>
        </div>

        <div class="flex gap-3">
            <a class="underline" href="{{ route('receipts.edit', $r) }}">Editar</a>
            <a class="underline" target="_blank" href="{{ route('receipts.pdf', $r) }}">Imprimir/PDF</a>
        </div>
    </div>
</div>
<form method="POST" action="{{ route('receipts.duplicate', $r) }}">
    @csrf
    <button class="underline" type="submit"
        onclick="return confirm('¿Duplicar este recibo?')">
        Duplicar
    </button>
</form>


            @endforeach
        </div>

        <div class="mt-4">{{ $receipts->links() }}</div>
    </div>
</x-app-layout>
