<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Room Reservations & Authorized Reservers</h2>
                <p class="text-xs text-slate-400 mt-0.5">Review bookings, monitor Check-In / Early Time-Out, and manage authorized Professors & Class Reps</p>
            </div>
            <div class="flex gap-2 text-xs">
                <span class="px-3 py-1.5 rounded-lg bg-amber-500/15 border border-amber-500/30 text-amber-300 font-semibold">Pending: {{ $counts['pending'] }}</span>
                <span class="px-3 py-1.5 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 font-semibold">Approved: {{ $counts['approved'] }}</span>
                <span class="px-3 py-1.5 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-300 font-semibold">Declined: {{ $counts['declined'] }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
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

            <div class="space-y-4">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('reservations.index') }}" class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ !request('status') ? 'bg-emerald-600 text-white' : 'bg-slate-900 border border-slate-800 text-slate-300 hover:text-white' }}">
                        All Requests
                    </a>
                    <a href="{{ route('reservations.index', ['status' => 'Pending']) }}" class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ request('status') === 'Pending' ? 'bg-amber-600 text-white' : 'bg-slate-900 border border-slate-800 text-slate-300 hover:text-white' }}">
                        Pending ({{ $counts['pending'] }})
                    </a>
                    <a href="{{ route('reservations.index', ['status' => 'Approved']) }}" class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ request('status') === 'Approved' ? 'bg-emerald-600 text-white' : 'bg-slate-900 border border-slate-800 text-slate-300 hover:text-white' }}">
                        Approved ({{ $counts['approved'] }})
                    </a>
                    <a href="{{ route('reservations.index', ['status' => 'Declined']) }}" class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ request('status') === 'Declined' ? 'bg-rose-600 text-white' : 'bg-slate-900 border border-slate-800 text-slate-300 hover:text-white' }}">
                        Declined ({{ $counts['declined'] }})
                    </a>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-200">
                            <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                                <tr>
                                    <th class="px-5 py-3.5">Room & Schedule</th>
                                    <th class="px-5 py-3.5">Accountable Prof / Class Rep</th>
                                    <th class="px-5 py-3.5">Status & Attendance</th>
                                    <th class="px-5 py-3.5 text-right">Review Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @forelse($reservations as $res)
                                    <tr class="hover:bg-slate-800/40 transition">
                                        <td class="px-5 py-4 align-top">
                                            <p class="font-bold text-white">{{ $res->room->room_number }} — {{ $res->room->room_name }}</p>
                                            <p class="text-xs text-slate-400">{{ $res->room->building->name }}</p>
                                            <p class="text-xs text-amber-300 font-mono mt-1.5">
                                                📅 {{ $res->reservation_date->format('M d, Y') }} • {{ $res->formatted_time_range }}
                                            </p>
                                        </td>
                                        <td class="px-5 py-4 align-top text-xs space-y-1">
                                            <p class="font-semibold text-white text-sm">{{ $res->purpose }}</p>
                                            <p class="text-sky-300">👤 {{ $res->requester_name }} ({{ $res->requester_role }})</p>
                                            @if($res->classRep)
                                                <p class="text-slate-400 font-mono">ID: {{ $res->classRep->student_number }}</p>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 align-top space-y-1.5">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold border inline-block
                                                {{ $res->status === 'Pending' ? 'bg-amber-500/15 text-amber-400 border-amber-500/40' : '' }}
                                                {{ $res->status === 'Approved' ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/40' : '' }}
                                                {{ $res->status === 'Declined' ? 'bg-rose-500/15 text-rose-400 border-rose-500/40' : '' }}">
                                                {{ $res->status }}
                                            </span>
                                            @if($res->checked_out_at)
                                                <p class="text-[11px] text-slate-400 font-semibold">🚪 Early Time-Out @ {{ $res->checked_out_at->format('g:i A') }}</p>
                                            @elseif($res->checked_in_at)
                                                <p class="text-[11px] text-sky-400 font-semibold">✅ Checked In @ {{ $res->checked_in_at->format('g:i A') }}</p>
                                            @elseif($res->status === 'Approved')
                                                <p class="text-[11px] text-slate-400">⏳ Awaiting Check-In</p>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 align-top text-right whitespace-nowrap">
                                            @if($res->status === 'Pending')
                                                <div class="inline-flex items-center gap-2">
                                                    <form method="POST" action="{{ route('reservations.approve', $res) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition">
                                                            ✓ Approve
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('reservations.decline', $res) }}" onsubmit="return confirm('Decline this reservation request?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 text-rose-400 text-xs font-semibold transition">
                                                            ✕ Decline
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-500">Reviewed</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-8 text-center text-slate-400">No room reservation requests yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Authorized Professors & Class Representatives Registry -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-5">
                <div>
                    <h3 class="text-base font-bold text-white">Authorized Professors, Class Representatives & Assistant Reps</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Only registered faculty and section officers below can submit room reservations, confirm check-in, and trigger early time-out.</p>
                </div>

                @if(Auth::user()->isAdmin())
                    <form method="POST" action="{{ route('class-reps.store') }}" class="grid grid-cols-1 sm:grid-cols-6 gap-3 bg-slate-950 p-4 rounded-xl border border-slate-800">
                        @csrf
                        <input type="text" name="student_number" placeholder="Faculty / Student ID" required class="rounded-lg bg-slate-900 border-slate-700 text-white text-xs">
                        <input type="text" name="full_name" placeholder="Full Name" required class="sm:col-span-2 rounded-lg bg-slate-900 border-slate-700 text-white text-xs">
                        <input type="text" name="section" placeholder="Dept / Section (e.g. ACT 2A)" required class="rounded-lg bg-slate-900 border-slate-700 text-white text-xs">
                        <select name="position" class="rounded-lg bg-slate-900 border-slate-700 text-white text-xs">
                            <option value="Professor / Instructor">Professor / Instructor</option>
                            <option value="Class Representative">Class Representative</option>
                            <option value="Assistant Class Rep">Assistant Class Rep</option>
                        </select>
                        <div class="flex gap-2">
                            <input type="text" name="pin_code" placeholder="PIN (4-6)" required class="w-full rounded-lg bg-slate-900 border-slate-700 text-white text-xs">
                            <button type="submit" class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold shrink-0">+ Add</button>
                        </div>
                    </form>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead class="uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                            <tr>
                                <th class="px-4 py-2.5">ID Number</th>
                                <th class="px-4 py-2.5">Name</th>
                                <th class="px-4 py-2.5">Dept / Section</th>
                                <th class="px-4 py-2.5">Role / Position</th>
                                @if(Auth::user()->isAdmin())
                                    <th class="px-4 py-2.5">PIN</th>
                                    <th class="px-4 py-2.5 text-right">Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach($classReps as $rep)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-slate-400">{{ $rep->student_number }}</td>
                                    <td class="px-4 py-3 font-semibold text-white">{{ $rep->full_name }}</td>
                                    <td class="px-4 py-3 text-emerald-400 font-semibold">{{ $rep->section }}</td>
                                    <td class="px-4 py-3">{{ $rep->position }}</td>
                                    @if(Auth::user()->isAdmin())
                                        <td class="px-4 py-3 font-mono text-amber-300">{{ $rep->pin_code }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <form method="POST" action="{{ route('class-reps.destroy', $rep) }}" onsubmit="return confirm('Remove this authorized reserver?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-400 hover:underline">Remove</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>