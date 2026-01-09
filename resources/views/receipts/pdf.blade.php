<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .title { text-align:center; font-weight:bold; font-size: 16px; margin-bottom: 8px; }
        .row { display: flex; justify-content: space-between; gap: 10px; }
        .box { border:1px solid #000; padding:8px; }
        .small { font-size: 11px; }
        .line { border-bottom: 1px dotted #000; display:inline-block; min-width: 250px; }
        .mt { margin-top: 8px; }
        .right { text-align:right; }
        .w50 { width: 49%; }
        .w40 { width: 39%; }
        .w60 { width: 59%; }
        .checks span { display:inline-block; min-width: 110px; }
        .datebox { border:1px solid #000; padding:4px 8px; display:inline-block; min-width: 30px; text-align:center; }
        .sig { margin-top: 35px; text-align:right; }
        .sig .line2 { border-top:1px solid #000; width: 220px; display:inline-block; }
        .page-frame {
        border: 2px solid #000;
        border-radius: 12px;
        padding: 15px;
}

    </style>
</head>
<body>
    <div class="page-frame">

        <div class="title">RECIBO DE DINERO</div>

        <div class="row">
            <div class="box w60">
                <b>{{ $receipt->issuer?->name }}</b><br>
                @if($receipt->issuer?->ruc)<span class="small"><b>RUC:</b> {{ $receipt->issuer->ruc }}</span><br>@endif
                @if($receipt->issuer?->address)<span class="small">{{ $receipt->issuer->address }}</span><br>@endif
                @if($receipt->issuer?->phone)<span class="small">Tel: {{ $receipt->issuer->phone }}</span><br>@endif
                @if($receipt->issuer?->email)<span class="small">{{ $receipt->issuer->email }}</span>@endif
            </div>

            <div class="box w40">
                <div><b>N°:</b> {{ $receipt->full_number }}</div>
                <div class="mt"><b>Gs.</b> {{ number_format($receipt->amount, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="mt">
            <b>Recibí de:</b> <span class="line">{{ $receipt->received_from }}</span>
            @if($receipt->received_from_ruc)
                &nbsp;&nbsp;<b>RUC:</b> <span class="line" style="min-width:150px">{{ $receipt->received_from_ruc }}</span>
            @endif
        </div>

        <div class="mt">
            <b>La cantidad de guaraníes:</b> <span class="line" style="min-width:420px">{{ $receipt->amount_words }}</span>
        </div>

        <div class="mt">
            <b>Por concepto de:</b><br>
            <div class="box" style="min-height:60px;">
                {{ $receipt->concept }}
            </div>
        </div>

        <div class="mt checks">
            <b>Forma de pago:</b>
            <span>[{{ $receipt->payment_method === 'cash' ? 'X' : ' ' }}] Efectivo</span>
            <span>[{{ $receipt->payment_method === 'cheque' ? 'X' : ' ' }}] Cheque</span>
            <span>[{{ $receipt->payment_method === 'transfer' ? 'X' : ' ' }}] Transferencia</span>
            @if($receipt->payment_ref)
                <div class="mt small"><b>Referencia:</b> {{ $receipt->payment_ref }}</div>
            @endif
        </div>

        <div class="mt row">
            <div>
                <b>Lugar:</b> {{ $receipt->place }}
            </div>
            <div>
                <b>Fecha:</b>
                <span class="datebox">{{ $receipt->receipt_date->format('d') }}</span>
                <span class="datebox">{{ $receipt->receipt_date->format('m') }}</span>
                <span class="datebox">{{ $receipt->receipt_date->format('Y') }}</span>
            </div>
        </div>

        <div class="sig">
            <span class="line2"></span><br>
            <span class="small">Firma autorizada</span>
        </div>
    </div>
</body>
</html>
