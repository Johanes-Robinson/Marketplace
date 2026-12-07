<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'transactionID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false; // karena hanya pakai created_at

    protected $fillable = [
        'transactionID',
        'order_id',
        'product_id',
        'buyerID',
        'SellerID',
        'quantity',
        'total_price',
        'status',
        'created_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'total_price' => 'decimal:2',
        'created_at' => 'date',
    ];

    // Relationships
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product_Catalog::class, 'product_id', 'ProductID');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Buyer::class, 'buyerID', 'BuyerID');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class, 'SellerID', 'SellerID');
    }

    // Scope untuk status
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
}
