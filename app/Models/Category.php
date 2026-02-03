<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_id',
        'order',
        'price',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    // Родительская категория
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Дочерние категории
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order');
    }

    // Все дочерние категории рекурсивно
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
    }

    // Товары в категории
    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->orderBy('order');
    }

    // Scope для корневых категорий
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id')->orderBy('order');
    }
}
