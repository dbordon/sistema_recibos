<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issuer extends Model
{
    protected $fillable = ['name','ruc','address','phone','email','logo_path'];

    public function series()
    {
        return $this->hasMany(ReceiptSeries::class);
    }

    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }
}
