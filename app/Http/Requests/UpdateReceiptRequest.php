<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReceiptRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            // NO dejamos tocar issuer_id, series_id, number, full_number
            'receipt_date' => ['required','date'],
            'place' => ['required','string','max:100'],
            'amount' => ['required','integer','min:1'],
            'received_from' => ['required','string','max:191'],
            'received_from_ruc' => ['nullable','string','max:50'],
            'concept' => ['required','string'],
            'payment_method' => ['required','in:cash,cheque,transfer'],
            'payment_ref' => ['nullable','string','max:100'],
            'status' => ['required','in:issued,void'],
        ];
    }
}
