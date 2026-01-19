<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'original_price',
        'image_url',
        'product_type',
        'brand',
        'category',
        'mount',
        'filter_size',
        'misc_features',
        'stock',
        'is_featured',
        'is_new_arrival',
    ];

    protected $casts = [
        'misc_features' => 'array',
        'is_featured' => 'boolean',
        'is_new_arrival' => 'boolean',
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
    ];
}