<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    use HasFactory;

    protected $table = 'lecturers';
    protected $primaryKey = 'LecturerID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'LecturerID',
        'Username',
        'Email',
        'PhoneNumber',
        'Faculty',
        'created_at',
        'updated_at',
    ];

    

    // Relasi ke Trainer
    public function training()
    {
        return $this->hasMany(Training::class, 'LecturerID', 'LecturerID');
    }
}