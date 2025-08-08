<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
protected $casts = [
    'sale_date' => 'datetime',
];

    protected $fillable = [
    'customer_id',
    'user_id',
    'warehouse_id',
    'invoice_number',
    'sale_date',
    'total',
    'discount_type',
    'discount_value',
    'tax_amount',
    'shipping_charge',
    'grand_total',
    'payment_status',
    'payment_method',
    'note',
    'status',
];
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function product()
{
    return $this->belongsTo(\App\Models\Product::class);
}
}
