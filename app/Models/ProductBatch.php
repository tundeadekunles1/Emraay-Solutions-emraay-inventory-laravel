<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ProductBatch extends Model
{
    protected $fillable = [
        'product_id',
        'batch_number',
        'cost_price',
        'quantity_received',
        'quantity_remaining',
        'received_date',
        'expiry_date',
        'supplier',
        'invoice_number',
        'notes',
        'is_active'
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'quantity_received' => 'integer',
        'quantity_remaining' => 'integer',
        'received_date' => 'date',
        'expiry_date' => 'date',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeWithRemainingStock($query)
    {
        return $query->where('quantity_remaining', '>', 0);
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereNotNull('expiry_date')
                    ->where('expiry_date', '<=', Carbon::now()->addDays($days))
                    ->where('quantity_remaining', '>', 0);
    }

    // Accessors
    public function getTotalValueAttribute()
    {
        return $this->quantity_remaining * $this->cost_price;
    }

    public function getIsExpiredAttribute()
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function getIsExpiringSoonAttribute()
    {
        return $this->expiry_date && $this->expiry_date->isFuture() && 
               $this->expiry_date->diffInDays(Carbon::now()) <= 30;
    }

    // Methods
    public function reduceStock($quantity)
    {
        if ($this->quantity_remaining >= $quantity) {
            $this->decrement('quantity_remaining', $quantity);
            return true;
        }
        return false;
    }

    public function getRemainingPercentage()
    {
        if ($this->quantity_received > 0) {
            return ($this->quantity_remaining / $this->quantity_received) * 100;
        }
        return 0;
    }
}

