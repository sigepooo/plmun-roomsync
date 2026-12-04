<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'building_id',
        'room_number',
        'room_name',
        'room_type',
        'floor_level',
        'capacity',
        'pc_count',
        'has_projector',
        'status',
        'current_activity',
        'start_time',
        'end_time',
        'instructor_name',
        'updated_by',
    ];

    protected $casts = [
        'has_projector' => 'boolean',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class)->withTrashed();
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function logs()
    {
        return $this->hasMany(RoomStatusLog::class)->latest();
    }

    public function reservations()
    {
        return $this->hasMany(RoomReservation::class);
    }

    public function getFormattedScheduleAttribute(): ?string
    {
        if (!$this->start_time && !$this->end_time) {
            return null;
        }

        $start = $this->start_time ? Carbon::parse($this->start_time)->format('g:i A') : 'TBA';
        $end = $this->end_time ? Carbon::parse($this->end_time)->format('g:i A') : 'TBA';

        return "{$start} - {$end}";
    }

    public function getFormattedEndTimeAttribute(): ?string
    {
        return $this->end_time ? Carbon::parse($this->end_time)->format('g:i A') : null;
    }

    public static function syncRealTimeSchedules(): void
    {
        $now = now('Asia/Manila');
        $today = $now->toDateString();
        $currentTime = $now->format('H:i:s');

        $expiredRooms = self::where('status', 'Occupied')
            ->whereNotNull('end_time')
            ->where('end_time', '<=', $currentTime)
            ->get();

        foreach ($expiredRooms as $room) {
            $oldActivity = $room->current_activity;
            $room->update([
                'status' => 'Available',
                'current_activity' => 'Auto-released after scheduled class ended',
                'start_time' => null,
                'end_time' => null,
                'instructor_name' => null,
            ]);

            RoomStatusLog::create([
                'room_id' => $room->id,
                'user_id' => $room->updated_by,
                'previous_status' => 'Occupied',
                'new_status' => 'Available',
                'activity_note' => "System Real-Time Auto-Release (Ended: {$oldActivity})",
                'schedule_summary' => null,
                'instructor_name' => null,
            ]);
        }

        $activeReservations = RoomReservation::with('room')
            ->where('status', 'Approved')
            ->whereNull('checked_out_at')
            ->whereDate('reservation_date', $today)
            ->where('start_time', '<=', $currentTime)
            ->where('end_time', '>', $currentTime)
            ->get();

        foreach ($activeReservations as $res) {
            $room = $res->room;
            if (!$room || $room->status === 'Maintenance') {
                continue;
            }

            $expectedActivity = $res->checked_in_at
                ? "Confirmed Active: {$res->purpose}"
                : "Reserved (Awaiting Check-In): {$res->purpose}";

            if ($room->status === 'Available' || $room->current_activity !== $expectedActivity) {
                $oldStatus = $room->status;
                $room->update([
                    'status' => 'Occupied',
                    'current_activity' => $expectedActivity,
                    'start_time' => $res->start_time,
                    'end_time' => $res->end_time,
                    'instructor_name' => "{$res->requester_name} ({$res->requester_role})",
                ]);

                if ($oldStatus !== 'Occupied') {
                    RoomStatusLog::create([
                        'room_id' => $room->id,
                        'user_id' => $res->reviewed_by,
                        'previous_status' => $oldStatus,
                        'new_status' => 'Occupied',
                        'activity_note' => $expectedActivity,
                        'schedule_summary' => $room->formatted_schedule,
                        'instructor_name' => $room->instructor_name,
                    ]);
                }
            }
        }
    }
}