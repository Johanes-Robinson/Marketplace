<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    protected $table = 'shops';

    protected $primaryKey = 'ShopID';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'ShopID',
        'Shopname',
        'SellerID',
        'Description',
        'Logo',
        'QRISPath',
        'created_at',
        'updated_at',
    ];

    // Relasi ke Seller
    public function seller()
    {
        return $this->belongsTo(Seller::class, 'SellerID', 'SellerID');
    }

    // Relasi ke ProductSupply
    public function productSupplies()
    {
        return $this->hasMany(Product_Supply::class, 'ShopID', 'ShopID');
    }
}
