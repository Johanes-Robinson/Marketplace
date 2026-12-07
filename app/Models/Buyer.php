<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buyer extends Model
{
    use HasFactory;

    protected $table = 'buyers';
    protected $primaryKey = 'BuyerID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'BuyerID',
        'Username',
        'Email',
        'PhoneNumber',
        'Role',
        'created_at',
        'updated_at',
    ];


    // Relasi ke Cart
    public function carts()
    {
        return $this->hasMany(Cart::class, 'BuyerID', 'BuyerID');
    }
}