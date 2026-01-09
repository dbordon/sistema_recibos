<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceiptSeries extends Model
{
    protected $table = 'receipt_series';

    protected $fillable = ['issuer_id','series','next_number','prefix'];

    public function issuer()
    {
        return $this->belongsTo(Issuer::class);
    }
}
