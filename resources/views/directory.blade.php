<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark overflow-y-scroll">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PLMun RoomSync — Live Campus Directory & Room Status</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-slate-950 text-slate-100 antialiased min-h-screen flex flex-col">
    @auth
        @include('layouts.navigation')
    @else
        <nav class="bg-slate-900 border-b border-slate-800 sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center text-emerald-400 font-bold text-sm">
                        RS
                    </div>
                    <div>
                        <span class="font-bold text-lg tracking-tight text-white">PLMun <span class="text-emerald-400">RoomSync</span></span>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('reservations.track') }}" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs sm:text-sm font-medium transition">
                        🔍 Track / Check-In
                    </a>
                    <a href="{{ route('reservations.create') }}" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs sm:text-sm font-semibold transition shadow">
                        + Reserve Room
                    </a>
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 text-xs sm:text-sm font-medium transition">
                        Staff Login
                    </a>
                </div>
            </div>
        </nav>
    @endauth

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
        @if(session('reservation_success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-sm font-medium flex items-center justify-between">
                <span>{{ session('reservation_success') }}</span>
            </div>
        @endif

        <!-- Hero & Live Status Summary -->
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="inline-flex flex-wrap items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-medium mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>REAL-TIME CAMPUS MONITOR</span>
                    <span class="text-slate-500">•</span>
                    <span id="live-clock" class="text-amber-300 font-mono font-bold">{{ now('Asia/Manila')->format('g:i:s A') }}</span>
                    <span class="text-slate-500">•</span>
                    <span id="refresh-status" class="text-slate-300 font-mono">Auto-sync in 30s</span>
                </div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Find Available Classrooms & Labs</h1>
                <p class="text-slate-400 text-sm mt-1">Synchronized with live campus clock — auto-releases rooms when classes end & verifies Class Rep reservations.</p>
            </div>

            <!-- Live Counters -->
            <div class="grid grid-cols-4 gap-3 text-center">
                <div class="bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5">
                    <p class="text-xs text-slate-400">Total</p>
                    <p class="text-xl font-bold text-white">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-emerald-950/40 border border-emerald-500/30 rounded-xl px-4 py-2.5">
                    <p class="text-xs text-emerald-400">Available</p>
                    <p class="text-xl font-bold text-emerald-400">{{ $stats['available'] }}</p>
                </div>
                <div class="bg-rose-950/40 border border-rose-500/30 rounded-xl px-4 py-2.5">
                    <p class="text-xs text-rose-400">Occupied</p>
                    <p class="text-xl font-bold text-rose-400">{{ $stats['occupied'] }}</p>
                </div>
                <div class="bg-amber-950/40 border border-amber-500/30 rounded-xl px-4 py-2.5">
                    <p class="text-xs text-amber-400">Maintenance</p>
                    <p class="text-xl font-bold text-amber-400">{{ $stats['maintenance'] }}</p>
                </div>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <form method="GET" action="{{ route('directory') }}" class="bg-slate-900 border border-slate-800 rounded-2xl p-4 mb-8 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1">Search Room, Class, or Professor</label>
                <input id="search-input" type="text" name="search" value="{{ request('search') }}" placeholder="e.g. CL-1, WEBTEC2, Prof. Santos..."
                    class="w-full rounded-lg bg-slate-950 border-slate-700 text-slate-100 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Campus Building</label>
                <select name="building_id" class="w-full rounded-lg bg-slate-950 border-slate-700 text-slate-100 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All Buildings</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}" {{ request('building_id') == $building->id ? 'selected' : '' }}>
                            {{ $building->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Room Status</label>
                <select name="status" class="w-full rounded-lg bg-slate-950 border-slate-700 text-slate-100 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All Statuses</option>
                    <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>Available</option>
                    <option value="Occupied" {{ request('status') == 'Occupied' ? 'selected' : '' }}>Occupied</option>
                    <option value="Maintenance" {{ request('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition">
                    Filter Rooms
                </button>
                @if(request()->hasAny(['search', 'building_id', 'status']))
                    <a href="{{ route('directory') }}" class="py-2 px-3 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Room Status Cards Grid -->
        @if($rooms->isEmpty())
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center">
                <p class="text-slate-400">No rooms matched your search or filter criteria.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($rooms as $room)
                    @php
                        $badgeStyle = match($room->status) {
                            'Available' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/40',
                            'Occupied' => 'bg-rose-500/15 text-rose-400 border-rose-500/40',
                            'Maintenance' => 'bg-amber-500/15 text-amber-400 border-amber-500/40',
                        };
                        $dotStyle = match($room->status) {
                            'Available' => 'bg-emerald-400',
                            'Occupied' => 'bg-rose-400',
                            'Maintenance' => 'bg-amber-400',
                        };
                    @endphp
                    <div class="bg-slate-900 border border-slate-800 hover:border-slate-700 rounded-2xl p-5 flex flex-col justify-between transition shadow-lg">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div>
                                    <span class="text-xs font-mono uppercase tracking-wider text-emerald-400">{{ $room->building->code }} • Floor {{ $room->floor_level }}</span>
                                    <h3 class="text-lg font-bold text-white mt-0.5">{{ $room->room_number }} — {{ $room->room_name }}</h3>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeStyle }} shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotStyle }}"></span>
                                    {{ $room->status }}
                                </span>
                            </div>

                            <p class="text-xs text-slate-400 mb-3">{{ $room->building->name }} ({{ $room->room_type }})</p>

                            <!-- Current Activity, Time Window & Assigned Professor / Class Rep Box -->
                            <div class="bg-slate-950/90 border border-slate-800 rounded-xl p-3.5 mb-4 space-y-2">
                                <div>
                                    <p class="text-[10px] uppercase tracking-wider text-slate-500 font-semibold">Current Activity / Class</p>
                                    <p class="text-sm font-medium text-slate-100 mt-0.5">
                                        {{ $room->current_activity ?: 'No active class scheduled' }}
                                    </p>
                                </div>

                                @if($room->formatted_schedule || $room->instructor_name)
                                    <div class="pt-2 border-t border-slate-800/80 space-y-1 text-xs">
                                        @if($room->formatted_schedule)
                                            <div class="flex items-center justify-between">
                                                <span class="text-amber-300 font-mono">🕒 {{ $room->formatted_schedule }}</span>
                                                @if($room->status === 'Occupied' && $room->formatted_end_time)
                                                    <span class="px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-400 text-[10px] font-semibold">
                                                        Auto-Free @ {{ $room->formatted_end_time }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        @if($room->instructor_name)
                                            <p class="text-sky-300 font-medium">👤 {{ $room->instructor_name }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Amenities & Reserve Action Footer -->
                        <div class="pt-3 border-t border-slate-800 space-y-2.5">
                            <div class="flex items-center justify-between text-xs text-slate-400">
                                <div class="flex items-center gap-3">
                                    <span>👥 {{ $room->capacity }} seats</span>
                                    <span>💻 {{ $room->pc_count }} PCs</span>
                                    <span>📽️ {{ $room->has_projector ? 'Projector' : 'No Projector' }}</span>
                                </div>
                                <span class="text-[11px] text-slate-500">{{ $room->updated_at->diffForHumans() }}</span>
                            </div>

                            @if($room->status !== 'Maintenance')
                                <a href="{{ route('reservations.create', ['room_id' => $room->id]) }}"
                                   class="block w-full text-center py-1.5 px-3 rounded-lg bg-slate-800 hover:bg-emerald-600/20 border border-slate-700 hover:border-emerald-500/40 text-xs font-semibold text-emerald-400 transition">
                                    📅 Reserve This Room (Class Rep)
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer class="border-t border-slate-800/80 py-6 text-center text-xs text-slate-500">
        PLMun RoomSync • Pamantasan ng Lungsod ng Muntinlupa • Group 1 (WEBTEC2)
    </footer>

    <script>
        let seconds = 30;
        const statusEl = document.getElementById('refresh-status');
        const clockEl = document.getElementById('live-clock');
        const searchInput = document.getElementById('search-input');

        setInterval(() => {
            // Update live Manila clock every second
            const now = new Date();
            clockEl.textContent = now.toLocaleTimeString('en-US', { timeZone: 'Asia/Manila' });

            if (document.activeElement === searchInput) {
                statusEl.textContent = 'Paused while typing';
                return;
            }
            seconds--;
            if (seconds <= 0) {
                window.location.reload();
            } else {
                statusEl.textContent = `Auto-sync in ${seconds}s`;
            }
        }, 1000);
    </script>
</body>
</html>