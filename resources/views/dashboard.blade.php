<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Custodian & Admin Control Dashboard</h2>
                <p class="text-xs text-slate-400 mt-0.5">Monitor and update real-time room occupancy across PLMun buildings</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('directory') }}" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs sm:text-sm font-medium transition">
                    View Live Public Board
                </a>

                @if(Auth::user()->isAdmin())
                    <form method="POST" action="{{ route('rooms.resetAll') }}" onsubmit="return confirm('Reset all currently OCCUPIED rooms back to AVAILABLE?');">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/40 text-amber-300 text-xs sm:text-sm font-semibold transition">
                            🔄 End-of-Day Reset
                        </button>
                    </form>
                @endif

                <a href="{{ route('rooms.index') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs sm:text-sm font-semibold transition shadow">
                    Manage Rooms
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-lg">
                    <p class="text-xs font-medium text-slate-400">Total Campus Rooms</p>
                    <p class="text-3xl font-extrabold text-white mt-2">{{ $stats['total_rooms'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">Across {{ $stats['total_buildings'] }} PLMun buildings</p>
                </div>

                <div class="bg-slate-900 border border-emerald-500/30 rounded-2xl p-5 shadow-lg">
                    <p class="text-xs font-medium text-emerald-400">Available Rooms</p>
                    <p class="text-3xl font-extrabold text-emerald-400 mt-2">{{ $stats['available'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">Ready for classes or study</p>
                </div>

                <div class="bg-slate-900 border border-rose-500/30 rounded-2xl p-5 shadow-lg">
                    <p class="text-xs font-medium text-rose-400">Occupied / In Session</p>
                    <p class="text-3xl font-extrabold text-rose-400 mt-2">{{ $stats['occupied'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">Ongoing classes or events</p>
                </div>

                <div class="bg-slate-900 border border-amber-500/30 rounded-2xl p-5 shadow-lg">
                    <p class="text-xs font-medium text-amber-400">Under Maintenance</p>
                    <p class="text-3xl font-extrabold text-amber-400 mt-2">{{ $stats['maintenance'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">Temporarily unavailable</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Recent Room Updates -->
                <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-bold text-white">Recent Room Status Updates</h3>
                        <a href="{{ route('rooms.create') }}" class="text-xs font-semibold text-emerald-400 hover:text-emerald-300">+ Add New Room</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-300">
                            <thead class="uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                                <tr>
                                    <th class="px-4 py-3">Room</th>
                                    <th class="px-4 py-3">Building</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Current Activity</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @foreach($recentRooms as $room)
                                    <tr>
                                        <td class="px-4 py-3 font-bold text-white">{{ $room->room_number }} — {{ $room->room_name }}</td>
                                        <td class="px-4 py-3 text-slate-400">{{ $room->building->code }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border
                                                {{ $room->status === 'Available' ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/40' : '' }}
                                                {{ $room->status === 'Occupied' ? 'bg-rose-500/15 text-rose-400 border-rose-500/40' : '' }}
                                                {{ $room->status === 'Maintenance' ? 'bg-amber-500/15 text-amber-400 border-amber-500/40' : '' }}">
                                                {{ $room->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-slate-300">{{ $room->current_activity ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Status Audit Trail -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-bold text-white">Status Audit Trail</h3>
                        <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-700 text-[10px] font-mono text-slate-400">LIVE LOG</span>
                    </div>
                    <div class="space-y-3 max-h-[340px] overflow-y-auto pr-1">
                        @forelse($recentLogs as $log)
                            <div class="p-3 rounded-xl bg-slate-950 border border-slate-800 text-xs space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-white">{{ $log->room->room_number ?? 'Room' }}</span>
                                    <span class="text-[11px] text-slate-500">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-slate-300">
                                    <span class="text-slate-400">{{ $log->previous_status ?: 'New' }}</span>
                                    →
                                    <span class="font-semibold {{ $log->new_status === 'Available' ? 'text-emerald-400' : ($log->new_status === 'Occupied' ? 'text-rose-400' : 'text-amber-400') }}">
                                        {{ $log->new_status }}
                                    </span>
                                </p>
                                <p class="text-slate-400 text-[11px]">{{ $log->activity_note }}</p>
                                @if($log->user)
                                    <p class="text-slate-500 text-[10px]">By: {{ $log->user->name }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 text-center py-4">No audit logs recorded yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>