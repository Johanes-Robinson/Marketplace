<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    protected $table = 'sellers';
    protected $primaryKey = 'SellerID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'SellerID',
        'Username',
        'Email',
        'PhoneNumber',
        'Role',
        'Certified',
        'created_at',
        'updated_at',
    ];


    protected $casts = [
        'Certified' => 'boolean',
    ];

    // Relasi ke Shop
    public function shops()
    {
        return $this->hasMany(Shop::class, 'SellerID', 'SellerID');
    }

    // Relasi ke Register (Training)
    public function registers()
    {
        return $this->hasMany(Register::class, 'SellerID', 'SellerID');
    }
}