<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReceiptRequest;
use App\Models\Issuer;
use App\Models\Receipt;
use App\Models\ReceiptSeries;
use App\Services\MoneyToWordsPy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Mpdf\Mpdf;
use App\Http\Requests\UpdateReceiptRequest;

use App\Models\Customer;

class ReceiptController extends Controller
{
    public function index()
    {
        $receipts = Receipt::with(['issuer','customer'])
            ->latest('id')
            ->paginate(20);

        return view('receipts.index', compact('receipts'));
    }

    public function create()
{
    $issuers = Issuer::orderBy('name')->get();
    $series = ReceiptSeries::with('issuer')->orderBy('series')->get();
    $customers = Customer::orderBy('name')->get();

    return view('receipts.create', compact('issuers','series','customers'));
}

    public function store(StoreReceiptRequest $request, MoneyToWordsPy $words)
    {

        $data = $request->validated();

        $receipt = DB::transaction(function () use ($data, $words) {
            
            $series = ReceiptSeries::whereKey($data['series_id'])
            ->where('issuer_id', $data['issuer_id'])
            ->lockForUpdate()
            ->firstOrFail();


            $number = $series->next_number;
            $series->next_number = $number + 1;
            $series->save();

            $full = sprintf('%s%06d', $series->series, $number);

            $uuid = (string) Str::uuid();
            $amountWords = $words->guarani((int)$data['amount']);

            $receipt = Receipt::create([
                ...$data,
                'number' => $number,
                'full_number' => $full,
                'amount_words' => $amountWords,
                'uuid' => $uuid,
                'hash' => hash('sha256', $uuid.'|'.$full.'|'.$data['amount']),
                
            ]);
            

            return $receipt;
        });

        return redirect()->route('receipts.show', $receipt)->with('ok', 'Recibo creado.');
    }

   public function show(Receipt $receipt)
{
    $receipt->load(['issuer','series','customer']);
    return view('receipts.show', compact('receipt'));
}

    

public function pdf(Receipt $receipt)
{
    $receipt->load(['issuer','series','customer']);

    $html = view('receipts.pdf', compact('receipt'))->render();

    $mpdf = new Mpdf([
        'format' => 'A4',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10,
    ]);

    $mpdf->WriteHTML($html);

    return response($mpdf->Output('', 'S'), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="recibo-'.$receipt->full_number.'.pdf"',
    ]);
}

public function edit(Receipt $receipt)
{
    $receipt->load(['issuer','series','customer']);
    return view('receipts.edit', compact('receipt'));
}
public function update(UpdateReceiptRequest $request, Receipt $receipt, MoneyToWordsPy $words)
{
    $data = $request->validated();

    // Recalcular letras si cambia el monto (o recalculamos siempre)
    $data['amount_words'] = $words->guarani((int)$data['amount']);

    $receipt->update($data);

    return redirect()->route('receipts.show', $receipt)->with('ok', 'Recibo actualizado.');
}

public function duplicate(Receipt $receipt, MoneyToWordsPy $words)
{
    $receipt->load(['series', 'issuer', 'customer']);

    $newReceipt = DB::transaction(function () use ($receipt, $words) {

        // Usar la MISMA serie del recibo original
        $series = ReceiptSeries::whereKey($receipt->series_id)
            ->lockForUpdate()
            ->firstOrFail();

        $number = $series->next_number;
        $series->next_number = $number + 1;
        $series->save();

        $full = sprintf('%s-%06d', $series->series, $number);

        $uuid = (string) Str::uuid();

        // Copiamos datos del recibo original
        $amount = (int) $receipt->amount;

        return Receipt::create([
            'issuer_id' => $receipt->issuer_id,
            'customer_id' => $receipt->customer_id,
            'series_id' => $receipt->series_id,

            'number' => $number,
            'full_number' => $full,

            // default: HOY (si querés igual que el original, cambiá a $receipt->receipt_date)
            'receipt_date' => now()->toDateString(),
            'place' => $receipt->place,

            'amount' => $amount,
            'amount_words' => $words->guarani($amount),

            'received_from' => $receipt->received_from,
            'received_from_ruc' => $receipt->received_from_ruc,

            'concept' => $receipt->concept,

            'payment_method' => $receipt->payment_method,
            'payment_ref' => $receipt->payment_ref,

            'status' => 'issued',

            'uuid' => $uuid,
            'hash' => hash('sha256', $uuid.'|'.$full.'|'.$amount),
        ]);
    });

    return redirect()
        ->route('receipts.edit', $newReceipt)
        ->with('ok', 'Recibo duplicado. Ajustá fecha/monto/concepto si hace falta.');
}



}
