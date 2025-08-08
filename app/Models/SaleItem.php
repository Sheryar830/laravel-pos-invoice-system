<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{

    protected $fillable = [
    'sale_id',
    'product_id',
    'variant_id',      // nullable
    'quantity',
    'price',
    'tax_id',          // nullable
    'discount_type',   // nullable
    'discount_value',  // nullable
    'subtotal',
];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }
}
