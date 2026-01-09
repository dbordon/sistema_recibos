<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable = [
        'issuer_id','customer_id','series_id',
        'number','full_number',
        'receipt_date','place',
        'amount','amount_words',
        'received_from','received_from_ruc',
        'concept',
        'payment_method','payment_ref',
        'status','uuid','hash'
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'amount' => 'integer',
    ];

    public function issuer() { return $this->belongsTo(Issuer::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function series() { return $this->belongsTo(ReceiptSeries::class, 'series_id'); }
}
