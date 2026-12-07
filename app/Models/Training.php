<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $table = 'trainings';

    protected $primaryKey = 'TrainingID';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'TrainingID',
        'LecturerID',
        'Topic',
        'Faculty',
        'Schedule',
        'Locations',
        'Description',
        'session_status',
        'closed_at',
    ];

    protected $casts = [
        'Schedule' => 'datetime',
        'closed_at' => 'datetime',
    ];

    // Relasi ke Register
    public function registers()
    {
        return $this->hasMany(Register::class, 'TrainingID', 'TrainingID');
    }
}
