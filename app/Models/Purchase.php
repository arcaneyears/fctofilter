<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'purchased_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'purchased_at' => 'datetime',
    ];

    // Товар
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
