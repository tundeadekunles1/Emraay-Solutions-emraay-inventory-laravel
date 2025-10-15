<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerialNumber extends Model
{
    protected $fillable = [
        'sale_id',
        'sale_item_id',
        'product_id',
        'serial_number',
        'warranty_details',
        'warranty_expiry',
        'status'
    ];

    protected $casts = [
        'warranty_expiry' => 'date'
    ];

    // Relationships
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function saleItem()
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    // Accessors
    public function getIsExpiredAttribute()
    {
        return $this->warranty_expiry && $this->warranty_expiry->isPast();
    }

    public function getDaysUntilExpiryAttribute()
    {
        if (!$this->warranty_expiry) return null;
        return now()->diffInDays($this->warranty_expiry, false);
    }
}
