<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LectureMaster extends Model
{
    protected $table = 'Lecture_Master';
    protected $primaryKey = 'lecture_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'lecture_id', 
        'username', 
        'faculty'
    ];
}
