<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Category extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | FILLABLE FIELDS
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    | One category has many products
    */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER METHOD
    |--------------------------------------------------------------------------
    | Automatically count products in this category
    */
    public function getTotalProductsAttribute()
    {
        return $this->products()->count();
    }
}