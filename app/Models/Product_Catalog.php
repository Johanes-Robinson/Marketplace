<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product_Catalog extends Model
{
    use HasFactory;

    protected $table = 'product_catalogs';
    protected $primaryKey = 'ProductID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ProductID',
        'Productname',
        'ProductDescription',
        'ProductCategory',
        'PictureURL',
        'created_at',
        'updated_at',
    ];

    // Relasi ke ProductSupply
    public function productSupplies()
    {
        return $this->hasMany(Product_Supply::class, 'ProductID', 'ProductID');
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class, 'ShopID', 'ShopID');
    }

    // Relasi ke Cart
    public function carts()
    {
        return $this->hasMany(Cart::class, 'ProductID', 'ProductID');
    }
}
