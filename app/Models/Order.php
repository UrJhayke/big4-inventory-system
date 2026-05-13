<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Order extends Model
{
    use HasFactory;

    // 🔥 Allow mass assignment
    protected $fillable = [
        'customer',
        'product_id',
        'quantity',
        'total_price',
        'status',
    ];

    // 🔥 Default values
    protected $attributes = [
        'status' => 'Pending',
    ];

    // 🔥 Type casting
    protected $casts = [
        'total' => 'decimal:2',
        'total_price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    // 🔥 Relationship with Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}