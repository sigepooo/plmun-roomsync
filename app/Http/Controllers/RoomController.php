<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Room;
use App\Models\RoomStatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    private function getFacultyList(): array
    {
        return [
            'Prof. Juan Dela Cruz (CITCS)',
            'Prof. Maria Santos (CITCS)',
            'Prof. Mark Anthony Reyes (CITCS)',
            'Prof. Angela Mae Mendoza (CITCS)',
            'Prof. John Paul Bautista (CITCS)',
            'Prof. Christine Joy Navarro (CITCS)',
            'Prof. Ryan Christian Garcia (CITCS)',
            'Prof. Kathleen Rose Villanueva (CITCS)',
            'Prof. Dennis Michael Ramos (CITCS)',
            'Prof. Michelle Anne Torres (CITCS)',
            'Engr. Carlo Miguel Fernandez (CITCS)',
            'Dr. Roberto Luis Aquino (Dean - CITCS)',
        ];
    }

    private function normalizeRoomType(string $roomType): string
    {
        $map = [
            'Computer Laboratory' => 'Computer Lab',
            'Computer Lab' => 'Computer Lab',
            'Lecture Room' => 'Classroom',
            'Classroom' => 'Classroom',
            'Lecture Hall' => 'Lecture Hall',
            'Multimedia Hall' => 'Lecture Hall',
            'Lecture Hall / Multimedia Hall' => 'Lecture Hall',
            'Auditorium' => 'Auditorium',
            'Office' => 'Office',
            'Faculty / Department Office' => 'Office',
        ];

        return $map[$roomType] ?? 'Classroom';
    }

    public function directory(Request $request)
    {
        Room::syncRealTimeSchedules();

        $query = Room::with('building');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('room_number', 'like', "%{$search}%")
                  ->orWhere('room_name', 'like', "%{$search}%")
                  ->orWhere('current_activity', 'like', "%{$search}%")
                  ->orWhere('instructor_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('building_id')) {
            $query->where('building_id', $request->building_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rooms = $query->orderBy('building_id')
                       ->orderBy('floor_level')
                       ->orderBy('room_number')
                       ->get();

        $buildings = Building::all();

        $stats = [
            'total' => Room::count(),
            'available' => Room::where('status', 'Available')->count(),
            'occupied' => Room::where('status', 'Occupied')->count(),
            'maintenance' => Room::where('status', 'Maintenance')->count(),
        ];

        return view('directory', compact('rooms', 'buildings', 'stats'));
    }

    public function dashboard()
    {
        Room::syncRealTimeSchedules();

        $stats = [
            'total_buildings' => Building::count(),
            'total_rooms' => Room::count(),
            'available' => Room::where('status', 'Available')->count(),
            'occupied' => Room::where('status', 'Occupied')->count(),
            'maintenance' => Room::where('status', 'Maintenance')->count(),
        ];

        $recentRooms = Room::with(['building', 'updater'])
            ->latest('updated_at')
            ->take(6)
            ->get();

        $recentLogs = RoomStatusLog::with(['room.building', 'user'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact('stats', 'recentRooms', 'recentLogs'));
    }

    public function index(Request $request)
    {
        Room::syncRealTimeSchedules();

        $query = Room::with(['building', 'updater']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('room_number', 'like', "%{$search}%")
                  ->orWhere('room_name', 'like', "%{$search}%")
                  ->orWhere('instructor_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('building_id')) {
            $query->where('building_id', $request->building_id);
        }

        $rooms = $query->orderBy('building_id')
                       ->orderBy('floor_level')
                       ->orderBy('room_number')
                       ->get();

        $deletedRooms = Room::onlyTrashed()->with('building')->latest('deleted_at')->get();
        $buildings = Building::all();
        $facultyList = $this->getFacultyList();

        return view('rooms.index', compact('rooms', 'deletedRooms', 'buildings', 'facultyList'));
    }

    public function create()
    {
        $buildings = Building::all();
        $facultyList = $this->getFacultyList();
        return view('rooms.create', compact('buildings', 'facultyList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'room_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('rooms')->where(fn ($q) => $q->where('building_id', $request->building_id)->whereNull('deleted_at')),
            ],
            'room_name' => 'required|string|max:100',
            'room_type' => 'required|string|max:50',
            'floor_level' => 'required|integer|min:1|max:20',
            'capacity' => 'required|integer|min:1|max:500',
            'pc_count' => 'required|integer|min:0|max:200',
            'status' => 'required|in:Available,Occupied,Maintenance',
            'current_activity' => 'nullable|string|max:150',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'instructor_name' => 'nullable|string|max:120',
        ], [
            'room_number.unique' => 'This room number already exists in the selected campus building.',
            'end_time.after' => 'End time must be later than the start time.',
        ]);

        $validated['room_type'] = $this->normalizeRoomType($validated['room_type']);

        if ($validated['status'] === 'Available') {
            $validated['start_time'] = null;
            $validated['end_time'] = null;
            $validated['instructor_name'] = null;
        }

        $validated['has_projector'] = $request->has('has_projector');
        $validated['updated_by'] = Auth::id();

        $room = Room::create($validated);

        RoomStatusLog::create([
            'room_id' => $room->id,
            'user_id' => Auth::id(),
            'previous_status' => null,
            'new_status' => $room->status,
            'activity_note' => $room->current_activity ?: 'Initial room registration',
            'schedule_summary' => $room->formatted_schedule,
            'instructor_name' => $room->instructor_name,
        ]);

        return redirect()->route('rooms.index')
            ->with('success', 'New room added successfully to PLMun RoomSync!');
    }

    public function show(Room $room)
    {
        $room->load(['building', 'updater', 'logs.user']);
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $buildings = Building::all();
        $facultyList = $this->getFacultyList();
        return view('rooms.edit', compact('room', 'buildings', 'facultyList'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'room_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('rooms')
                    ->where(fn ($q) => $q->where('building_id', $request->building_id)->whereNull('deleted_at'))
                    ->ignore($room->id),
            ],
            'room_name' => 'required|string|max:100',
            'room_type' => 'required|string|max:50',
            'floor_level' => 'required|integer|min:1|max:20',
            'capacity' => 'required|integer|min:1|max:500',
            'pc_count' => 'required|integer|min:0|max:200',
            'status' => 'required|in:Available,Occupied,Maintenance',
            'current_activity' => 'nullable|string|max:150',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'instructor_name' => 'nullable|string|max:120',
        ], [
            'room_number.unique' => 'This room number already exists in the selected campus building.',
            'end_time.after' => 'End time must be later than the start time.',
        ]);

        $validated['room_type'] = $this->normalizeRoomType($validated['room_type']);

        if ($validated['status'] === 'Available') {
            $validated['start_time'] = null;
            $validated['end_time'] = null;
            $validated['instructor_name'] = null;
        }

        $oldStatus = $room->status;
        $oldActivity = $room->current_activity;
        $oldSchedule = $room->formatted_schedule;
        $oldInstructor = $room->instructor_name;

        $validated['has_projector'] = $request->has('has_projector');
        $validated['updated_by'] = Auth::id();

        $room->update($validated);

        if (
            $oldStatus !== $room->status ||
            $oldActivity !== $room->current_activity ||
            $oldSchedule !== $room->formatted_schedule ||
            $oldInstructor !== $room->instructor_name
        ) {
            RoomStatusLog::create([
                'room_id' => $room->id,
                'user_id' => Auth::id(),
                'previous_status' => $oldStatus,
                'new_status' => $room->status,
                'activity_note' => $room->current_activity ?: 'Updated via room edit form',
                'schedule_summary' => $room->formatted_schedule,
                'instructor_name' => $room->instructor_name,
            ]);
        }

        return redirect()->route('rooms.index')
            ->with('success', "Room {$room->room_number} updated successfully!");
    }

    public function destroy(Room $room)
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Unauthorized. Only Campus Administrators can archive/delete rooms.');
        }

        $code = $room->room_number;
        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', "Room {$code} moved to Archived / Deleted Rooms (can be retrieved anytime).");
    }

    // Retrieve / Restore Soft-Deleted Room (Admin Only)
    public function restore($id)
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Unauthorized. Only Campus Administrators can retrieve deleted rooms.');
        }

        $room = Room::onlyTrashed()->findOrFail($id);
        $room->restore();

        return redirect()->route('rooms.index')
            ->with('success', "♻️ Room {$room->room_number} has been retrieved and restored to the active directory!");
    }

    public function resetAll()
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Unauthorized. Only Campus Administrators can perform a campus-wide reset.');
        }

        $occupiedRooms = Room::where('status', 'Occupied')->get();

        foreach ($occupiedRooms as $room) {
            $room->update([
                'status' => 'Available',
                'current_activity' => 'Cleared after end-of-day reset',
                'start_time' => null,
                'end_time' => null,
                'instructor_name' => null,
                'updated_by' => Auth::id(),
            ]);

            RoomStatusLog::create([
                'room_id' => $room->id,
                'user_id' => Auth::id(),
                'previous_status' => 'Occupied',
                'new_status' => 'Available',
                'activity_note' => 'End-of-day campus-wide reset',
                'schedule_summary' => null,
                'instructor_name' => null,
            ]);
        }

        return back()->with('success', "End-of-day reset complete! {$occupiedRooms->count()} occupied rooms are now marked Available.");
    }

    public function updateStatus(Request $request, Room $room)
    {
        $validated = $request->validate([
            'status' => 'required|in:Available,Occupied,Maintenance',
            'current_activity' => 'nullable|string|max:150',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'instructor_name' => 'nullable|string|max:120',
        ], [
            'end_time.after' => 'End time must be later than the start time.',
        ]);

        $oldStatus = $room->status;

        if ($validated['status'] === 'Available') {
            $validated['start_time'] = null;
            $validated['end_time'] = null;
            $validated['instructor_name'] = null;
            if (empty($validated['current_activity'])) {
                $validated['current_activity'] = 'Open for study / walk-in';
            }
        }

        $room->update([
            'status' => $validated['status'],
            'current_activity' => $validated['current_activity'] ?? null,
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'instructor_name' => $validated['instructor_name'] ?? null,
            'updated_by' => Auth::id(),
        ]);

        RoomStatusLog::create([
            'room_id' => $room->id,
            'user_id' => Auth::id(),
            'previous_status' => $oldStatus,
            'new_status' => $room->status,
            'activity_note' => $room->current_activity ?: 'Quick status change',
            'schedule_summary' => $room->formatted_schedule,
            'instructor_name' => $room->instructor_name,
        ]);

        return back()->with('success', "{$room->room_number} status & schedule updated!");
    }

    public function reports(Request $request)
    {
        Room::syncRealTimeSchedules();

        $buildings = Building::with(['rooms' => function ($q) {
            $q->orderBy('floor_level')->orderBy('room_number');
        }])->get();

        $summary = [
            'total_buildings' => Building::count(),
            'total_rooms' => Room::count(),
            'available' => Room::where('status', 'Available')->count(),
            'occupied' => Room::where('status', 'Occupied')->count(),
            'maintenance' => Room::where('status', 'Maintenance')->count(),
            'total_capacity' => Room::sum('capacity'),
            'total_pcs' => Room::sum('pc_count'),
            'with_projector' => Room::where('has_projector', true)->count(),
        ];

        $roomsByType = Room::selectRaw('room_type, count(*) as total, sum(capacity) as total_seats, sum(pc_count) as total_pcs')
            ->groupBy('room_type')
            ->get();

        return view('reports', compact('buildings', 'summary', 'roomsByType'));
    }
}