<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Room Details: {{ $room->room_number }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">Complete specifications, active schedule, assigned professor, and audit history</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('rooms.edit', $room) }}" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold transition">Edit Room</a>
                <a href="{{ route('rooms.index') }}" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-sm font-medium transition">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-slate-900 border border-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b border-slate-800 pb-5">
                    <div>
                        <span class="text-xs font-mono uppercase tracking-wider text-emerald-400">{{ $room->building->name }} • Floor {{ $room->floor_level }}</span>
                        <h3 class="text-2xl font-bold text-white mt-1">{{ $room->room_number }} — {{ $room->room_name }}</h3>
                        <p class="text-sm text-slate-400 mt-1">Category: {{ $room->room_type }}</p>
                    </div>
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border self-start
                        {{ $room->status === 'Available' ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/40' : '' }}
                        {{ $room->status === 'Occupied' ? 'bg-rose-500/20 text-rose-400 border-rose-500/40' : '' }}
                        {{ $room->status === 'Maintenance' ? 'bg-amber-500/20 text-amber-400 border-amber-500/40' : '' }}">
                        {{ $room->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800">
                        <p class="text-xs text-slate-400">Seating Capacity</p>
                        <p class="text-xl font-bold text-white mt-1">{{ $room->capacity }} Seats</p>
                    </div>
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800">
                        <p class="text-xs text-slate-400">Computer Units</p>
                        <p class="text-xl font-bold text-white mt-1">{{ $room->pc_count }} PCs</p>
                    </div>
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800">
                        <p class="text-xs text-slate-400">Projector / TV</p>
                        <p class="text-xl font-bold text-white mt-1">{{ $room->has_projector ? 'Available' : 'None' }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-950 p-4 rounded-xl border border-slate-800">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Current Activity</p>
                        <p class="text-slate-100 mt-1 text-sm font-medium">{{ $room->current_activity ?: 'No activity recorded' }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Time Schedule</p>
                        <p class="text-amber-300 font-mono mt-1 text-sm">{{ $room->formatted_schedule ?: 'No time set' }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Assigned Professor</p>
                        <p class="text-sky-300 mt-1 text-sm font-medium">{{ $room->instructor_name ?: 'None assigned' }}</p>
                    </div>
                </div>

                <div class="text-xs text-slate-400 pt-2 border-t border-slate-800 flex justify-between">
                    <span>Last updated by: <strong class="text-slate-200">{{ $room->updater->name ?? 'System' }}</strong></span>
                    <span>{{ $room->updated_at->format('M d, Y h:i A') }}</span>
                </div>
            </div>

            <!-- Room Status Change History Log -->
            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-xl">
                <h3 class="text-base font-bold text-white mb-4">Room Status & Schedule Audit Log</h3>
                @if($room->logs->isEmpty())
                    <p class="text-xs text-slate-400">No status changes recorded for this room yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-300">
                            <thead class="uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                                <tr>
                                    <th class="px-4 py-2.5">Date & Time</th>
                                    <th class="px-4 py-2.5">Status</th>
                                    <th class="px-4 py-2.5">Schedule & Prof</th>
                                    <th class="px-4 py-2.5">Activity Note</th>
                                    <th class="px-4 py-2.5">Updated By</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @foreach($room->logs as $log)
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap text-slate-400">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                                        <td class="px-4 py-3 font-semibold">
                                            @if($log->previous_status)
                                                <span class="text-slate-400">{{ $log->previous_status }}</span> →
                                            @endif
                                            <span class="{{ $log->new_status === 'Available' ? 'text-emerald-400' : ($log->new_status === 'Occupied' ? 'text-rose-400' : 'text-amber-400') }}">
                                                {{ $log->new_status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($log->schedule_summary)
                                                <p class="text-amber-300 font-mono text-[11px]">{{ $log->schedule_summary }}</p>
                                            @endif
                                            @if($log->instructor_name)
                                                <p class="text-sky-300 text-[11px]">{{ $log->instructor_name }}</p>
                                            @endif
                                            @if(!$log->schedule_summary && !$log->instructor_name)
                                                <span class="text-slate-500">—</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-slate-200">{{ $log->activity_note ?: '—' }}</td>
                                        <td class="px-4 py-3 text-slate-300">{{ $log->user->name ?? 'System' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>