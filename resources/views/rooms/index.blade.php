<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Manage Campus Rooms</h2>
                <p class="text-xs text-slate-400 mt-0.5">Update real-time room occupancy, class schedules, assigned professors, or retrieve archived rooms</p>
            </div>
            <a href="{{ route('rooms.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold rounded-lg transition shadow">
                + Add New Room
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <datalist id="plmun-faculty-list">
                @foreach($facultyList as $prof)
                    <option value="{{ $prof }}">
                @endforeach
            </datalist>

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('rooms.index') }}" class="bg-slate-900 border border-slate-800 rounded-2xl p-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search room number, name, or professor..."
                    class="rounded-lg bg-slate-950 border-slate-700 text-slate-100 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <select name="building_id" class="rounded-lg bg-slate-950 border-slate-700 text-slate-100 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All Campus Buildings</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}" {{ request('building_id') == $building->id ? 'selected' : '' }}>
                            {{ $building->name }}
                        </option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="w-full py-2 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold">Filter</button>
                    @if(request()->hasAny(['search', 'building_id']))
                        <a href="{{ route('rooms.index') }}" class="py-2 px-4 rounded-lg bg-slate-800 text-slate-300 text-sm">Reset</a>
                    @endif
                </div>
            </form>

            <!-- Rooms Table -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-200">
                        <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                            <tr>
                                <th class="px-5 py-3.5">Room & Building</th>
                                <th class="px-5 py-3.5">Current Status</th>
                                <th class="px-5 py-3.5">Quick Real-Time Status, Time & Professor Update</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse($rooms as $room)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-5 py-4 align-top">
                                        <p class="font-bold text-white">{{ $room->room_number }} — {{ $room->room_name }}</p>
                                        <p class="text-xs text-slate-400">{{ $room->building->name }} • Floor {{ $room->floor_level }}</p>
                                        <p class="text-xs text-slate-500 mt-1">👥 {{ $room->capacity }} seats • 💻 {{ $room->pc_count }} PCs</p>
                                        @if($room->formatted_schedule || $room->instructor_name)
                                            <div class="mt-2 text-xs space-y-0.5">
                                                @if($room->formatted_schedule)
                                                    <p class="text-amber-300 font-mono">🕒 {{ $room->formatted_schedule }}</p>
                                                @endif
                                                @if($room->instructor_name)
                                                    <p class="text-sky-300">👤 {{ $room->instructor_name }}</p>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold border inline-block
                                            {{ $room->status === 'Available' ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/40' : '' }}
                                            {{ $room->status === 'Occupied' ? 'bg-rose-500/15 text-rose-400 border-rose-500/40' : '' }}
                                            {{ $room->status === 'Maintenance' ? 'bg-amber-500/15 text-amber-400 border-amber-500/40' : '' }}">
                                            {{ $room->status }}
                                        </span>
                                        <p class="text-[11px] text-slate-500 mt-1.5">{{ $room->updated_at->diffForHumans() }}</p>
                                    </td>
                                    <td class="px-5 py-4 align-top">
                                        <form method="POST" action="{{ route('rooms.status', $room) }}" class="space-y-2">
                                            @csrf
                                            @method('PATCH')
                                            <div class="flex flex-wrap items-center gap-2">
                                                <select name="status" class="rounded-lg bg-slate-950 border-slate-700 text-xs text-slate-100 py-1.5">
                                                    <option value="Available" {{ $room->status === 'Available' ? 'selected' : '' }}>Available</option>
                                                    <option value="Occupied" {{ $room->status === 'Occupied' ? 'selected' : '' }}>Occupied</option>
                                                    <option value="Maintenance" {{ $room->status === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                                </select>
                                                <input type="text" name="current_activity" value="{{ $room->current_activity }}" placeholder="Subject / Section (e.g. WEBTEC2 - ACT 2A)"
                                                    class="rounded-lg bg-slate-950 border-slate-700 text-xs text-slate-100 py-1.5 flex-1 min-w-[180px]">
                                            </div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <div class="flex items-center gap-1 text-xs text-slate-400">
                                                    <span>From:</span>
                                                    <input type="time" name="start_time" value="{{ $room->start_time ? \Carbon\Carbon::parse($room->start_time)->format('H:i') : '' }}"
                                                        class="rounded-lg bg-slate-950 border-slate-700 text-xs text-slate-100 py-1 px-2">
                                                </div>
                                                <div class="flex items-center gap-1 text-xs text-slate-400">
                                                    <span>To:</span>
                                                    <input type="time" name="end_time" value="{{ $room->end_time ? \Carbon\Carbon::parse($room->end_time)->format('H:i') : '' }}"
                                                        class="rounded-lg bg-slate-950 border-slate-700 text-xs text-slate-100 py-1 px-2">
                                                </div>
                                                <input type="text" list="plmun-faculty-list" name="instructor_name" value="{{ $room->instructor_name }}" placeholder="Select or type Professor..."
                                                    class="rounded-lg bg-slate-950 border-slate-700 text-xs text-slate-100 py-1.5 flex-1 min-w-[160px]">
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition">
                                                    Save
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                    <td class="px-5 py-4 align-top text-right whitespace-nowrap space-x-1.5">
                                        <a href="{{ route('rooms.show', $room) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-medium">Logs</a>
                                        <a href="{{ route('rooms.edit', $room) }}" class="px-2.5 py-1.5 rounded-lg bg-sky-500/15 hover:bg-sky-500/25 text-sky-400 text-xs font-medium">Edit</a>
                                        @if(Auth::user()->isAdmin())
                                            <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="inline" onsubmit="return confirm('Archive this room? You can retrieve it later from Archived Rooms.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 text-rose-400 text-xs font-medium">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-slate-400">No rooms found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Retrieve / Restore Archived Rooms (Admin Only) -->
            @if(Auth::user()->isAdmin() && $deletedRooms->isNotEmpty())
                <div class="bg-slate-900 border border-amber-500/30 rounded-2xl p-6 shadow-xl space-y-4">
                    <div>
                        <h3 class="text-base font-bold text-amber-300">♻️ Archived / Deleted Rooms (Retrieve Bin)</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Accidentally deleted a room? Click Retrieve to restore it immediately with all its logs intact.</p>
                    </div>
                    <div class="divide-y divide-slate-800">
                        @foreach($deletedRooms as $archived)
                            <div class="py-3 flex items-center justify-between text-xs">
                                <div>
                                    <p class="font-bold text-white">{{ $archived->room_number }} — {{ $archived->room_name }}</p>
                                    <p class="text-slate-400">{{ $archived->building->name ?? 'Campus Building' }} • Deleted {{ $archived->deleted_at->diffForHumans() }}</p>
                                </div>
                                <form method="POST" action="{{ route('rooms.restore', $archived->id) }}">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition">
                                        ♻️ Retrieve Room
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>