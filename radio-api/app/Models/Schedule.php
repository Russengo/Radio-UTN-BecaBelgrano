<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'day_of_week',
        'start_time',
        'end_time',
    ];

    // Definimos la relación: un horario pertenece a un programa.
    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}