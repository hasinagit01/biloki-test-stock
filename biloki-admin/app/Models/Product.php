<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'low_stock_threshold',
        'category',
    ];

    protected $casts = [
        'price'               => 'decimal:2',
        'quantity'            => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    protected $appends = ['stock_status'];

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    // Retourne 'ok', 'low' ou 'out' selon la quantité
    public function getStockStatusAttribute(): string
    {
        if ($this->quantity <= 0) {
            return 'out';
        }

        if ($this->quantity <= $this->low_stock_threshold) {
            return 'low';
        }

        return 'ok';
    }
}
