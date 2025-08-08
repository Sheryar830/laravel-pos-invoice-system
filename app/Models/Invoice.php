<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number', 'customer_id', 'subtotal',
        'tax', 'shipping', 'discount', 'round_off',
        'total', 'status'
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(InvoicePayment::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
