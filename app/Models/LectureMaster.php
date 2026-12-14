<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LectureMaster extends Model
{
    protected $table = 'lecture_master';
    protected $primaryKey = 'lecture_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'lecture_id', 
        'username', 
        'faculty'
    ];
}
