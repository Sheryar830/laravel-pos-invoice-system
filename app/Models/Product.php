<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
    'warehouse_id', 'name', 'slug', 'selling_type', 'category_id',
    'sub_category_id', 'brand_id', 'unit_id', 'barcode_symbology',
    'item_barcode', 'description', 'price', 'discount_type', 'discount_value',
    'quantity_alert', 'tax_id'
];

public function media()
{
    return $this->hasMany(ProductMedia::class);
}

public function category()
{
    return $this->belongsTo(Category::class);
}

public function brand()
{
    return $this->belongsTo(Brand::class);
}

public function unit()
{
    return $this->belongsTo(Unit::class);
}

public function stock()
{
    return $this->hasOne(ProductStock::class);
}
public function product_media()
{
    return $this->hasMany(ProductMedia::class, 'product_id');
}
}
