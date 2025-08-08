<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{

    protected $fillable = [
    'sale_id',
    'amount',
    'payment_method',
    'transaction_id',
    'paid_on',
];

   public function sale()
{
    return $this->belongsTo(Sale::class);
}
}
