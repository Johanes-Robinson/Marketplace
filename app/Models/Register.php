<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Thiagoprz\CompositeKey\HasCompositeKey;

class Register extends Model
{
    use HasCompositeKey, HasFactory;

    protected $table = 'registers';

    protected $primaryKey = ['TrainingID', 'SellerID'];

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'TrainingID',
        'SellerID',
        'attendance_status',
        'attended_at',
        'marked_by',
        'marked_at',
    ];

    protected $casts = [
        'attended_at' => 'datetime',
        'marked_at' => 'datetime',
    ];

    // Relasi ke Training
    public function training()
    {
        return $this->belongsTo(Training::class, 'TrainingID', 'TrainingID');
    }

    // Relasi ke Seller
    public function seller()
    {
        return $this->belongsTo(Seller::class, 'SellerID', 'SellerID');
    }
}
