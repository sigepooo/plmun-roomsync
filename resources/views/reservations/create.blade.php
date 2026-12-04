<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark overflow-y-scroll">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reserve a Room — PLMun RoomSync</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-slate-950 text-slate-100 antialiased min-h-screen flex flex-col">
    <nav class="bg-slate-900 border-b border-slate-800 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('directory') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center text-emerald-400 font-bold text-sm">
                    RS
                </div>
                <span class="font-bold text-lg tracking-tight text-white">PLMun <span class="text-emerald-400">RoomSync</span></span>
            </a>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('reservations.track') }}" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs sm:text-sm font-medium transition">
                    🔍 Track / Check-In / Out
                </a>
                <a href="{{ route('directory') }}" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs sm:text-sm font-medium transition">
                    ← Live Public Board
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('reservations.store') }}" class="bg-slate-900 border border-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl space-y-5">
                @csrf
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Authorized Faculty & Class Representative Portal</span>
                    <h1 class="text-2xl font-bold text-white mt-1">Request a Room Reservation</h1>
                    <p class="text-xs text-slate-400 mt-1">Only registered Professors, Class Representatives, and Assistant Class Reps with a valid PIN may reserve rooms.</p>
                </div>

                @if($errors->any())
                    <div class="p-4 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1">Select Classroom / Laboratory *</label>
                    <select name="room_id" required class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">-- Choose a Room --</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ old('room_id', $selectedRoomId) == $room->id ? 'selected' : '' }}>
                                {{ $room->building->code }} • {{ $room->room_number }} — {{ $room->room_name }} ({{ $room->capacity }} seats, {{ $room->pc_count }} PCs)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-950/70 p-4 rounded-xl border border-slate-800">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Authorized Professor / Class Rep *</label>
                        <select name="class_rep_id" required class="w-full rounded-lg bg-slate-900 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">-- Select Prof or Class Rep --</option>
                            @foreach($classReps as $rep)
                                <option value="{{ $rep->id }}" {{ old('class_rep_id') == $rep->id ? 'selected' : '' }}>
                                    [{{ $rep->position }}] {{ $rep->full_name }} ({{ $rep->section }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Verification PIN *</label>
                        <input type="password" name="pin_code" placeholder="Enter your 4-digit PIN" required
                            class="w-full rounded-lg bg-slate-900 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <p class="text-[11px] text-slate-500 mt-1">Used for booking, Check-In, and Early Time-Out.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Purpose / Subject *</label>
                        <input type="text" name="purpose" value="{{ old('purpose') }}" placeholder="e.g. WEBTEC2 Makeup Class / Lecture" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Contact Email (Optional)</label>
                        <input type="email" name="requester_email" value="{{ old('requester_email') }}" placeholder="name@plmun.edu.ph"
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Reservation Date *</label>
                        <input type="date" name="reservation_date" value="{{ old('reservation_date', now('Asia/Manila')->toDateString()) }}" min="{{ now('Asia/Manila')->toDateString() }}" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Start Time *</label>
                        <input type="time" name="start_time" value="{{ old('start_time', '20:00') }}" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">End Time *</label>
                        <input type="time" name="end_time" value="{{ old('end_time', '22:00') }}" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                    <a href="{{ route('directory') }}" class="px-4 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition">Cancel</a>
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition shadow-lg">
                        Verify PIN & Submit Request
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-xl h-fit space-y-4">
            <div>
                <h2 class="text-base font-bold text-white">Approved Room Bookings</h2>
                <p class="text-xs text-slate-400 mt-0.5">Active & upcoming confirmed slots:</p>
            </div>

            @if($upcomingApproved->isEmpty())
                <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 text-xs text-slate-400 text-center">
                    No active advance reservations yet.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($upcomingApproved as $item)
                        <div class="p-3 rounded-xl bg-slate-950 border border-slate-800 text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-emerald-400">{{ $item->room->room_number }}</span>
                                <span class="text-slate-400 font-mono">{{ $item->reservation_date->format('M d, Y') }}</span>
                            </div>
                            <p class="text-amber-300 font-mono text-[11px]">🕒 {{ $item->formatted_time_range }}</p>
                            <p class="text-slate-200 font-medium">{{ $item->purpose }}</p>
                            <p class="text-slate-500 text-[11px]">By: {{ $item->requester_name }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
</body>
</html>