<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class RoomReservation extends Model
{
    protected $fillable = [
        'room_id',
        'class_rep_id',
        'requester_name',
        'requester_role',
        'requester_email',
        'purpose',
        'reservation_date',
        'start_time',
        'end_time',
        'status',
        'remarks',
        'checked_in_at',
        'checked_out_at',
        'reviewed_by',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function classRep()
    {
        return $this->belongsTo(ClassRep::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getFormattedTimeRangeAttribute(): string
    {
        $start = Carbon::parse($this->start_time)->format('g:i A');
        $end = Carbon::parse($this->end_time)->format('g:i A');
        return "{$start} - {$end}";
    }
}