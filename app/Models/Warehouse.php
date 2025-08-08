<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'contact_person',
        'phone_work',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'status',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function productStocks()
    {
        return $this->hasMany(ProductStock::class);
    }
}
