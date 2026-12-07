<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Thiagoprz\CompositeKey\HasCompositeKey;

class Product_Supply extends Model
{
    use HasFactory, HasCompositeKey;

    protected $table = 'product_supplies';
    protected $primaryKey = ['ProductID', 'ShopID'];
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ProductID',
        'ShopID',
        'Quantity',
        'Price',
    ];

    // Relasi ke Product
    public function product()
    {
        return $this->belongsTo(Product_Catalog::class, 'ProductID', 'ProductID');
    }

    // Relasi ke Shop
    public function shop()
    {
        return $this->belongsTo(Shop::class, 'ShopID', 'ShopID');
    }
}