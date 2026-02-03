<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'price',
        'order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'order' => 'integer',
    ];

    // Категория товара
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Покупки товара
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }
}
