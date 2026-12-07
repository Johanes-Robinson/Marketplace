<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';
    protected $primaryKey = 'CartID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'CartID',
        'ProductID',
        'Quantity',
        'BuyerID',
        'created_at',
        'updated_at',
    ];

    // Relasi ke Buyer
    public function buyer()
    {
        return $this->belongsTo(Buyer::class, 'BuyerID', 'BuyerID');
    }

    // Relasi ke Product
    public function product()
    {
        return $this->belongsTo(Product_Catalog::class, 'ProductID', 'ProductID');
    }
}