<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    // ✅ Allow mass assignment
    protected $fillable = [
        'product_id',
        'quantity',
        'total'
    ];

    // 🔥 Relationship (optional but useful)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}