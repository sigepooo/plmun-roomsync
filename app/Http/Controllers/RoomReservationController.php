<?php

namespace App\Http\Controllers;

use App\Models\ClassRep;
use App\Models\Room;
use App\Models\RoomReservation;
use App\Models\RoomStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomReservationController extends Controller
{
    public function create(Request $request)
    {
        Room::syncRealTimeSchedules();

        $rooms = Room::with('building')
            ->where('status', '!=', 'Maintenance')
            ->orderBy('building_id')
            ->orderBy('room_number')
            ->get();

        $classReps = ClassRep::where('is_active', true)
            ->orderBy('position')
            ->orderBy('section')
            ->get();

        $selectedRoomId = $request->query('room_id');

        $upcomingApproved = RoomReservation::with('room.building')
            ->where('status', 'Approved')
            ->whereNull('checked_out_at')
            ->whereDate('reservation_date', '>=', now('Asia/Manila')->toDateString())
            ->orderBy('reservation_date')
            ->orderBy('start_time')
            ->take(8)
            ->get();

        return view('reservations.create', compact('rooms', 'classReps', 'selectedRoomId', 'upcomingApproved'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'class_rep_id' => 'required|exists:class_reps,id',
            'pin_code' => 'required|string',
            'requester_email' => 'nullable|email|max:120',
            'purpose' => 'required|string|max:180',
            'reservation_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ], [
            'class_rep_id.required' => 'Please select an authorized Professor, Class Rep, or Assistant Rep.',
            'reservation_date.after_or_equal' => 'Reservation date cannot be in the past.',
            'end_time.after' => 'End time must be later than the start time.',
        ]);

        $rep = ClassRep::where('id', $validated['class_rep_id'])
            ->where('is_active', true)
            ->firstOrFail();

        if ($rep->pin_code !== trim($validated['pin_code'])) {
            return back()->withInput()->withErrors([
                'pin_code' => "Invalid Verification PIN for {$rep->full_name} ({$rep->position}). Only authorized Professors & Class Reps can reserve rooms.",
            ]);
        }

        $room = Room::findOrFail($validated['room_id']);
        if ($room->status === 'Maintenance') {
            return back()->withInput()->withErrors([
                'room_id' => 'This room is currently under maintenance and cannot be reserved.',
            ]);
        }

        $conflict = RoomReservation::where('room_id', $validated['room_id'])
            ->whereDate('reservation_date', $validated['reservation_date'])
            ->where('status', 'Approved')
            ->whereNull('checked_out_at')
            ->where(function ($q) use ($validated) {
                $q->where('start_time', '<', $validated['end_time'])
                  ->where('end_time', '>', $validated['start_time']);
            })
            ->first();

        if ($conflict) {
            return back()->withInput()->withErrors([
                'start_time' => "Schedule conflict! {$room->room_number} is already reserved on that date from {$conflict->formatted_time_range} ({$conflict->purpose}).",
            ]);
        }

        RoomReservation::create([
            'room_id' => $room->id,
            'class_rep_id' => $rep->id,
            'requester_name' => $rep->full_name,
            'requester_role' => "{$rep->section} — {$rep->position}",
            'requester_email' => $validated['requester_email'] ?? null,
            'purpose' => $validated['purpose'],
            'reservation_date' => $validated['reservation_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => 'Pending',
        ]);

        return redirect()->route('reservations.track', ['q' => $rep->full_name])
            ->with('reservation_success', "Reservation submitted under {$rep->full_name} ({$rep->position})! Track approval, Check-In, or Early Time-Out below.");
    }

    public function track(Request $request)
    {
        Room::syncRealTimeSchedules();

        $search = trim($request->query('q', ''));
        $results = collect();

        if ($search !== '') {
            $results = RoomReservation::with(['room.building', 'reviewer', 'classRep'])
                ->where(function ($q) use ($search) {
                    $q->where('requester_name', 'like', "%{$search}%")
                      ->orWhere('requester_email', 'like', "%{$search}%")
                      ->orWhere('requester_role', 'like', "%{$search}%");
                })
                ->latest()
                ->get();
        }

        return view('reservations.track', compact('search', 'results'));
    }

    // Confirm Room Arrival / Check-In (Professor or Class Rep)
    public function checkIn(Request $request, RoomReservation $reservation)
    {
        $request->validate([
            'pin_code' => 'required|string',
        ]);

        if ($reservation->status !== 'Approved') {
            return back()->with('error', 'Only approved reservations can be checked in.');
        }

        if ($reservation->classRep && $reservation->classRep->pin_code !== trim($request->pin_code)) {
            return back()->with('error', 'Incorrect Verification PIN! Check-in failed.');
        }

        $now = now('Asia/Manila');

        if (!$reservation->reservation_date->isToday()) {
            return back()->with('error', "Check-in is only allowed on the scheduled reservation date ({$reservation->reservation_date->format('M d, Y')}).");
        }

        if ($reservation->end_time <= $now->format('H:i:s')) {
            return back()->with('error', "Cannot check in: this reservation's scheduled end time ({$reservation->formatted_time_range}) has already passed.");
        }

        $reservation->update([
            'checked_in_at' => $now,
            'checked_out_at' => null,
        ]);

        $room = $reservation->room;
        $oldStatus = $room->status;

        $room->update([
            'status' => 'Occupied',
            'current_activity' => "Confirmed Active: {$reservation->purpose}",
            'start_time' => $reservation->start_time,
            'end_time' => $reservation->end_time,
            'instructor_name' => "{$reservation->requester_name} ({$reservation->requester_role})",
        ]);

        RoomStatusLog::create([
            'room_id' => $room->id,
            'user_id' => $reservation->reviewed_by,
            'previous_status' => $oldStatus,
            'new_status' => 'Occupied',
            'activity_note' => "Room Check-In Confirmed by {$reservation->requester_name}",
            'schedule_summary' => $room->formatted_schedule,
            'instructor_name' => $room->instructor_name,
        ]);

        return back()->with('reservation_success', "✅ Check-In Confirmed! {$room->room_number} is now OCCUPIED in real time under {$reservation->requester_name}.");
    }

    // Early Time-Out / End Session Early (Releases Room Immediately to Available)
    public function checkOut(Request $request, RoomReservation $reservation)
    {
        $request->validate([
            'pin_code' => 'required|string',
        ]);

        if ($reservation->status !== 'Approved' || $reservation->checked_out_at !== null) {
            return back()->with('error', 'This session is already closed or not active.');
        }

        if ($reservation->classRep && $reservation->classRep->pin_code !== trim($request->pin_code)) {
            return back()->with('error', 'Incorrect Verification PIN! Early time-out failed.');
        }

        $now = now('Asia/Manila');

        $reservation->update([
            'checked_out_at' => $now,
        ]);

        $room = $reservation->room;
        $oldStatus = $room->status;

        $room->update([
            'status' => 'Available',
            'current_activity' => "Released early by {$reservation->requester_name} @ {$now->format('g:i A')}",
            'start_time' => null,
            'end_time' => null,
            'instructor_name' => null,
        ]);

        RoomStatusLog::create([
            'room_id' => $room->id,
            'user_id' => $reservation->reviewed_by,
            'previous_status' => $oldStatus,
            'new_status' => 'Available',
            'activity_note' => "Early Time-Out by {$reservation->requester_name} ({$reservation->requester_role})",
            'schedule_summary' => null,
            'instructor_name' => null,
        ]);

        return back()->with('reservation_success', "🚪 Early Time-Out Confirmed! {$room->room_number} is now AVAILABLE again on the Live Public Board.");
    }

    public function index(Request $request)
    {
        Room::syncRealTimeSchedules();

        $query = RoomReservation::with(['room.building', 'reviewer', 'classRep']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservations = $query->orderByRaw("CASE status WHEN 'Pending' THEN 1 WHEN 'Approved' THEN 2 ELSE 3 END")
            ->orderBy('reservation_date')
            ->orderBy('start_time')
            ->get();

        $counts = [
            'pending' => RoomReservation::where('status', 'Pending')->count(),
            'approved' => RoomReservation::where('status', 'Approved')->count(),
            'declined' => RoomReservation::where('status', 'Declined')->count(),
        ];

        $classReps = ClassRep::orderBy('position')->orderBy('section')->get();

        return view('reservations.index', compact('reservations', 'counts', 'classReps'));
    }

    public function storeClassRep(Request $request)
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Only Campus Administrators can register authorized reservers.');
        }

        $validated = $request->validate([
            'student_number' => 'required|string|max:30|unique:class_reps,student_number',
            'full_name' => 'required|string|max:120',
            'section' => 'required|string|max:50',
            'position' => 'required|in:Professor / Instructor,Class Representative,Assistant Class Rep',
            'pin_code' => 'required|string|min:4|max:10',
        ]);

        ClassRep::create($validated);

        return back()->with('success', "Authorized {$validated['position']} ({$validated['full_name']}) added!");
    }

    public function destroyClassRep(ClassRep $classRep)
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403);
        }

        $classRep->delete();
        return back()->with('success', 'Authorized reserver removed from list.');
    }

    public function approve(Request $request, RoomReservation $reservation)
    {
        $conflict = RoomReservation::where('room_id', $reservation->room_id)
            ->where('id', '!=', $reservation->id)
            ->whereDate('reservation_date', $reservation->reservation_date)
            ->where('status', 'Approved')
            ->whereNull('checked_out_at')
            ->where(function ($q) use ($reservation) {
                $q->where('start_time', '<', $reservation->end_time)
                  ->where('end_time', '>', $reservation->start_time);
            })
            ->first();

        if ($conflict) {
            return back()->with('error', "Cannot approve: conflicts with an already approved reservation ({$conflict->formatted_time_range}).");
        }

        $reservation->update([
            'status' => 'Approved',
            'remarks' => $request->input('remarks') ?: 'Approved! Confirm Check-In on arrival and Early Time-Out if finished early.',
            'reviewed_by' => Auth::id(),
        ]);

        Room::syncRealTimeSchedules();

        return back()->with('success', "Reservation for {$reservation->room->room_number} ({$reservation->requester_name}) has been APPROVED!");
    }

    public function decline(Request $request, RoomReservation $reservation)
    {
        $reservation->update([
            'status' => 'Declined',
            'remarks' => $request->input('remarks') ?: 'Declined due to room schedule conflict or unavailability.',
            'reviewed_by' => Auth::id(),
        ]);

        return back()->with('success', "Reservation request from {$reservation->requester_name} has been declined.");
    }
}