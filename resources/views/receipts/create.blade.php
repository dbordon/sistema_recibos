<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Nuevo recibo</h2></x-slot>

    <div class="p-6">
        @if ($errors->any())
            <div class="border p-3 mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('receipts.store') }}" class="space-y-4">
            @csrf

            <div>
                <label>Emisor</label>
                <select name="issuer_id" class="border rounded w-full">
                    @foreach($issuers as $i)
                        <option value="{{ $i->id }}">{{ $i->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Serie</label>
                <select name="series_id" class="border rounded w-full">
                    @foreach($series as $s)
                        <option value="{{ $s->id }}">{{ $s->issuer->name }} • {{ $s->series }} (sig: {{ $s->next_number }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label>Fecha</label>
                    <input type="date" name="receipt_date" value="{{ date('Y-m-d') }}" class="border rounded w-full">
                </div>
                <div>
                    <label>Lugar</label>
                    <input type="text" name="place" value="Asunción" class="border rounded w-full">
                </div>
                <div>
                    <label>Monto (Gs.)</label>
                    <input type="number" name="amount" class="border rounded w-full" min="1" step="1">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
    <div>
        <label>Recibí de</label>
        <select name="customer_id" id="customer_id" class="border rounded w-full">
            <option value="">-- Seleccionar --</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}"
                        data-name="{{ $c->name }}"
                        data-ruc="{{ $c->ruc }}">
                    {{ $c->name }} {{ $c->ruc ? ' - '.$c->ruc : '' }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label>RUC</label>
        <input type="text" id="received_from_ruc" name="received_from_ruc"
               class="border rounded w-full">
    </div>
</div>

<div>
    <label>Nombre (editable)</label>
    <input type="text" id="received_from" name="received_from"
           class="border rounded w-full">
</div>


            <div>
                <label>Concepto</label>
                <textarea name="concept" class="border rounded w-full" rows="3"></textarea>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label>Medio de pago</label>
                    <select name="payment_method" class="border rounded w-full">
                        <option value="cash">Efectivo</option>
                        <option value="cheque">Cheque</option>
                        <option value="transfer">Transferencia</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label>Referencia (cheque/transfer) opcional</label>
                    <input type="text" name="payment_ref" class="border rounded w-full">
                </div>
            </div>

            <button class="border rounded px-4 py-2">Guardar</button>
        </form>
    </div>
</x-app-layout>
<script>
document.getElementById('customer_id').addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];

    document.getElementById('received_from').value = opt.dataset.name || '';
    document.getElementById('received_from_ruc').value = opt.dataset.ruc || '';
});
</script>
