<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'cost_price',
        'suggested_price',
        'wholesale_price',
        'stock_quantity',
        'min_stock_level',
        'unit',
        'barcode',
        'image',
        'requires_serial',
        'is_active',
        'specifications'
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'suggested_price' => 'decimal:2',
        'wholesale_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'min_stock_level' => 'integer',
        'requires_serial' => 'boolean',
        'is_active' => 'boolean',
        'specifications' => 'array'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function serialNumbers()
    {
        return $this->hasMany(SerialNumber::class);
    }

    public function batches()
    {
        return $this->hasMany(ProductBatch::class);
    }

    public function activeBatches()
    {
        return $this->hasMany(ProductBatch::class)->active()->withRemainingStock();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock_quantity <= min_stock_level');
    }

    public function scopeRequiresSerial($query)
    {
        return $query->where('requires_serial', true);
    }

    // Accessors
    public function getSuggestedProfitMarginAttribute()
    {
        if ($this->cost_price > 0) {
            return (($this->suggested_price - $this->cost_price) / $this->cost_price) * 100;
        }
        return 0;
    }

    public function getIsLowStockAttribute()
    {
        return $this->stock_quantity <= $this->min_stock_level;
    }

    public function getTotalValueAttribute()
    {
        return $this->stock_quantity * $this->cost_price;
    }

    // Batch Management Methods
    public function getWeightedAverageCostAttribute()
    {
        $totalCost = 0;
        $totalQuantity = 0;

        foreach ($this->activeBatches as $batch) {
            $totalCost += $batch->quantity_remaining * $batch->cost_price;
            $totalQuantity += $batch->quantity_remaining;
        }

        return $totalQuantity > 0 ? $totalCost / $totalQuantity : $this->cost_price;
    }

    public function getCurrentProfitMarginAttribute()
    {
        $currentCost = $this->weighted_average_cost;
        if ($currentCost > 0) {
            return (($this->suggested_price - $currentCost) / $currentCost) * 100;
        }
        return 0;
    }

    public function getCurrentProfitPerUnitAttribute()
    {
        return $this->suggested_price - $this->weighted_average_cost;
    }

    // New methods for actual sale price calculations
    public function calculateActualProfitMargin($actualPrice)
    {
        $currentCost = $this->weighted_average_cost;
        if ($currentCost > 0) {
            return (($actualPrice - $currentCost) / $currentCost) * 100;
        }
        return 0;
    }

    public function calculateActualProfitPerUnit($actualPrice)
    {
        return $actualPrice - $this->weighted_average_cost;
    }

    public function receiveStock($quantity, $costPrice, $supplier = null, $batchNumber = null, $expiryDate = null, $notes = null)
    {
        // Create new batch
        $batch = $this->batches()->create([
            'batch_number' => $batchNumber ?: 'BATCH-' . strtoupper(uniqid()),
            'cost_price' => $costPrice,
            'quantity_received' => $quantity,
            'quantity_remaining' => $quantity,
            'received_date' => now(),
            'expiry_date' => $expiryDate,
            'supplier' => $supplier,
            'notes' => $notes
        ]);

        // Update product stock
        $this->increment('stock_quantity', $quantity);

        // Update weighted average cost
        $this->update(['cost_price' => $this->weighted_average_cost]);

        return $batch;
    }

    public function reduceBatchStock($quantity)
    {
        $remainingQuantity = $quantity;
        
        // Use FIFO (First In, First Out) approach
        $batches = $this->activeBatches()->orderBy('received_date')->get();
        
        foreach ($batches as $batch) {
            if ($remainingQuantity <= 0) break;
            
            $reduceFromBatch = min($remainingQuantity, $batch->quantity_remaining);
            $batch->reduceStock($reduceFromBatch);
            $remainingQuantity -= $reduceFromBatch;
        }

        // Update product stock
        $this->decrement('stock_quantity', $quantity - $remainingQuantity);

        // Update weighted average cost
        $this->update(['cost_price' => $this->weighted_average_cost]);

        return $remainingQuantity; // Return any quantity that couldn't be fulfilled
    }
}
