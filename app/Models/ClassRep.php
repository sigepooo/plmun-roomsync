<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRep extends Model
{
    protected $fillable = [
        'student_number',
        'full_name',
        'section',
        'position',
        'pin_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function reservations()
    {
        return $this->hasMany(RoomReservation::class);
    }
}