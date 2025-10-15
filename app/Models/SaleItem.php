<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'product_name',
        'product_sku',
        'quantity',
        'unit_price',
        'suggested_price',
        'cost_price',
        'profit_amount',
        'profit_margin',
        'discount_amount',
        'subtotal',
        'total_amount',
        'notes'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'suggested_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'profit_amount' => 'decimal:2',
        'profit_margin' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    // Relationships
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function serialNumbers()
    {
        return $this->hasMany(SerialNumber::class);
    }

    // Profit calculation methods
    public function getActualProfitAmountAttribute()
    {
        return $this->unit_price - $this->cost_price;
    }

    public function getActualProfitMarginAttribute()
    {
        return $this->cost_price > 0 ? (($this->unit_price - $this->cost_price) / $this->cost_price) * 100 : 0;
    }

    public function getSuggestedProfitAmountAttribute()
    {
        return $this->suggested_price - $this->cost_price;
    }

    public function getSuggestedProfitMarginAttribute()
    {
        return $this->cost_price > 0 ? (($this->suggested_price - $this->cost_price) / $this->cost_price) * 100 : 0;
    }

    public function getPriceDifferenceAttribute()
    {
        return $this->unit_price - $this->suggested_price;
    }

    public function getProfitDifferenceAttribute()
    {
        return $this->actual_profit_amount - $this->suggested_profit_amount;
    }
}
