<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">
                    Campus Utilization & Facility Reports
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">Real-time room occupancy rate, seating capacity, and IT equipment inventory summary</p>
            </div>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold rounded-lg transition shadow print:hidden">
                🖨️ Print / Export PDF Report
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @php
                $occupancyRate = $summary['total_rooms'] > 0
                    ? round(($summary['occupied'] / $summary['total_rooms']) * 100, 1)
                    : 0;
            @endphp

            <!-- Executive KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Current Occupancy Rate</p>
                    <p class="text-3xl font-bold text-rose-400 mt-2">{{ $occupancyRate }}%</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $summary['occupied'] }} of {{ $summary['total_rooms'] }} rooms in use</p>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Total Campus Seating</p>
                    <p class="text-3xl font-bold text-white mt-2">{{ number_format($summary['total_capacity']) }}</p>
                    <p class="text-xs text-slate-500 mt-1">Across {{ $summary['total_buildings'] }} buildings</p>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Working Laboratory PCs</p>
                    <p class="text-3xl font-bold text-emerald-400 mt-2">{{ number_format($summary['total_pcs']) }}</p>
                    <p class="text-xs text-slate-500 mt-1">Active desktop workstations</p>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Projector-Equipped Rooms</p>
                    <p class="text-3xl font-bold text-sky-400 mt-2">{{ $summary['with_projector'] }} / {{ $summary['total_rooms'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">Multimedia-ready facilities</p>
                </div>
            </div>

            <!-- Breakdown by Room Category -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-md">
                <h3 class="text-lg font-bold text-white mb-4">Facility Breakdown by Room Category</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-200">
                        <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                            <tr>
                                <th class="px-4 py-3">Room Type</th>
                                <th class="px-4 py-3">Total Rooms</th>
                                <th class="px-4 py-3">Total Seating Capacity</th>
                                <th class="px-4 py-3">Total PC Units</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach($roomsByType as $type)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-white">{{ $type->room_type }}</td>
                                    <td class="px-4 py-3">{{ $type->total }}</td>
                                    <td class="px-4 py-3">{{ number_format($type->total_seats) }} seats</td>
                                    <td class="px-4 py-3">{{ number_format($type->total_pcs) }} PCs</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Building-by-Building Status Breakdown -->
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-white">Building-by-Building Room Inventory & Status</h3>
                @foreach($buildings as $building)
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-md">
                        <div class="px-6 py-4 bg-slate-950 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <span class="text-xs font-mono text-emerald-400 font-bold">{{ $building->code }}</span>
                                <h4 class="font-bold text-white text-base">{{ $building->name }}</h4>
                            </div>
                            <div class="flex gap-3 text-xs">
                                <span class="text-emerald-400 font-semibold">Available: {{ $building->rooms->where('status', 'Available')->count() }}</span>
                                <span class="text-rose-400 font-semibold">Occupied: {{ $building->rooms->where('status', 'Occupied')->count() }}</span>
                                <span class="text-amber-400 font-semibold">Maintenance: {{ $building->rooms->where('status', 'Maintenance')->count() }}</span>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs text-slate-300">
                                <thead class="uppercase bg-slate-900/50 text-slate-400 border-b border-slate-800">
                                    <tr>
                                        <th class="px-6 py-2.5">Room</th>
                                        <th class="px-6 py-2.5">Floor</th>
                                        <th class="px-6 py-2.5">Type</th>
                                        <th class="px-6 py-2.5">Specs</th>
                                        <th class="px-6 py-2.5">Status</th>
                                        <th class="px-6 py-2.5">Current Activity</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800">
                                    @forelse($building->rooms as $room)
                                        <tr>
                                            <td class="px-6 py-3 font-bold text-white">{{ $room->room_number }} — {{ $room->room_name }}</td>
                                            <td class="px-6 py-3">Floor {{ $room->floor_level }}</td>
                                            <td class="px-6 py-3">{{ $room->room_type }}</td>
                                            <td class="px-6 py-3">{{ $room->capacity }} seats • {{ $room->pc_count }} PCs • {{ $room->has_projector ? 'Projector' : 'No Proj.' }}</td>
                                            <td class="px-6 py-3 font-semibold
                                                {{ $room->status === 'Available' ? 'text-emerald-400' : '' }}
                                                {{ $room->status === 'Occupied' ? 'text-rose-400' : '' }}
                                                {{ $room->status === 'Maintenance' ? 'text-amber-400' : '' }}">
                                                {{ $room->status }}
                                            </td>
                                            <td class="px-6 py-3 text-slate-400">{{ $room->current_activity ?: '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-4 text-center text-slate-500">No rooms assigned to this building yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>