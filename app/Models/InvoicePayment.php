<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePayment extends Model
{
 protected $fillable = [
        'invoice_id',
        'amount_paid',
        'remaining_amount',
        'payment_method',
        'transaction_id',
        'payment_date',
    ];
}
