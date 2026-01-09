<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Recibo {{ $receipt->full_number }}</h2>
    </x-slot>

    <div class="p-6 space-y-3">
        <div class="border rounded p-4 space-y-2">
            <div><b>Emisor:</b> {{ $receipt->issuer?->name }}</div>
            <div><b>Serie:</b> {{ $receipt->series?->series }} | <b>Número:</b> {{ $receipt->number }}</div>
            <div><b>Fecha:</b> {{ $receipt->receipt_date?->format('d/m/Y') }} — <b>Lugar:</b> {{ $receipt->place }}</div>

            <hr class="my-2">

            <div><b>Recibí de:</b> {{ $receipt->received_from }}</div>
            @if($receipt->received_from_ruc)
                <div><b>RUC:</b> {{ $receipt->received_from_ruc }}</div>
            @endif

            <div><b>Monto:</b> Gs. {{ number_format($receipt->amount, 0, ',', '.') }}</div>
            <div><b>En letras:</b> {{ $receipt->amount_words }}</div>

            <div><b>Concepto:</b><br>{{ $receipt->concept }}</div>

            <div><b>Medio de pago:</b> {{ strtoupper($receipt->payment_method) }}
                @if($receipt->payment_ref)
                    — <b>Ref:</b> {{ $receipt->payment_ref }}
                @endif
            </div>

            <div><b>Estado:</b> {{ $receipt->status }}</div>
        </div>

        <div class="flex gap-3">
            <a class="underline" href="{{ route('receipts.edit', $receipt) }}">Editar</a>

            {{-- luego agregamos: Descargar PDF --}}
            <a class="underline" target="_blank" href="{{ route('receipts.pdf', $receipt) }}">Descargar / Ver PDF</a>

                        <a class="underline" href="{{ route('receipts.index') }}">← Volver</a>

            
        <form method="POST" action="{{ route('receipts.duplicate', $receipt) }}" class="inline">
    @csrf
    <button class="underline" type="submit"
        onclick="return confirm('¿Duplicar este recibo? Se generará un nuevo número correlativo.')">
        Duplicar
    </button>
</form>

        </div>
    </div>
</x-app-layout>
