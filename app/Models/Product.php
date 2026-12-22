<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'image',
        'price_usd',
        'stock_quantity',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price_usd' => 'decimal:2',
            'stock_quantity' => 'integer',
            'status' => 'boolean',
        ];
    }

    // A product belongs to one category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
