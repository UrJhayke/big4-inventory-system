<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // This array tells Laravel: "It is safe to save these fields into the database"
    protected $fillable = [
        'name',
        'sku',
        'stock_level',
        'threshold',
        'price',
        'category_id' // ADD THIS
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    | A product belongs to one category
    */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /*
    |--------------------------------------------------------------------------
    | STOCK STATUS HELPER
    |--------------------------------------------------------------------------
    | Automatically check if product is low stock
    */
    public function isLowStock()
    {
        return $this->stock_level <= $this->threshold;
    }
}