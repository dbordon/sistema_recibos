<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Editar Recibo {{ $receipt->full_number }}</h2>
    </x-slot>

    <div class="p-6">
        @if ($errors->any())
            <div class="border p-3 mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        @if(session('ok')) <div class="mb-4">{{ session('ok') }}</div> @endif

        <div class="border rounded p-4 mb-4 text-sm">
            <div><b>Emisor:</b> {{ $receipt->issuer?->name }}</div>
            <div><b>Serie/Nro:</b> {{ $receipt->full_number }}</div>
        </div>

        <form method="POST" action="{{ route('receipts.update', $receipt) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label>Fecha</label>
                    <input type="date" name="receipt_date"
                           value="{{ old('receipt_date', $receipt->receipt_date?->format('Y-m-d')) }}"
                           class="border rounded w-full">
                </div>
                <div>
                    <label>Lugar</label>
                    <input type="text" name="place"
                           value="{{ old('place', $receipt->place) }}"
                           class="border rounded w-full">
                </div>
                <div>
                    <label>Monto (Gs.)</label>
                    <input type="number" name="amount" min="1" step="1"
                           value="{{ old('amount', $receipt->amount) }}"
                           class="border rounded w-full">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label>Recibí de</label>
                    <input type="text" name="received_from"
                           value="{{ old('received_from', $receipt->received_from) }}"
                           class="border rounded w-full">
                </div>
                <div>
                    <label>RUC (opcional)</label>
                    <input type="text" name="received_from_ruc"
                           value="{{ old('received_from_ruc', $receipt->received_from_ruc) }}"
                           class="border rounded w-full">
                </div>
            </div>

            <div>
                <label>Concepto</label>
                <textarea name="concept" class="border rounded w-full" rows="3">{{ old('concept', $receipt->concept) }}</textarea>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label>Medio de pago</label>
                    <select name="payment_method" class="border rounded w-full">
                        @php($pm = old('payment_method', $receipt->payment_method))
                        <option value="cash" {{ $pm==='cash'?'selected':'' }}>Efectivo</option>
                        <option value="cheque" {{ $pm==='cheque'?'selected':'' }}>Cheque</option>
                        <option value="transfer" {{ $pm==='transfer'?'selected':'' }}>Transferencia</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label>Referencia (cheque/transfer) opcional</label>
                    <input type="text" name="payment_ref"
                           value="{{ old('payment_ref', $receipt->payment_ref) }}"
                           class="border rounded w-full">
                </div>
            </div>

            <div>
                <label>Estado</label>
                @php($st = old('status', $receipt->status))
                <select name="status" class="border rounded w-full">
                    <option value="issued" {{ $st==='issued'?'selected':'' }}>Emitido</option>
                    <option value="void" {{ $st==='void'?'selected':'' }}>Anulado</option>
                </select>
            </div>

            <div class="flex gap-4 items-center">
                <button class="border rounded px-4 py-2">Guardar cambios</button>
                <a class="underline" href="{{ route('receipts.show', $receipt) }}">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
