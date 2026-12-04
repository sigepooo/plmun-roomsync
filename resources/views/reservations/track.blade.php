<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark overflow-y-scroll">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Track Reservation, Check-In & Early Time-Out — PLMun RoomSync</title>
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
            <div class="flex items-center gap-3">
                <a href="{{ route('reservations.create') }}" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition">
                    + New Reservation
                </a>
                <a href="{{ route('directory') }}" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-sm font-medium transition">
                    ← Live Public Board
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-6">
        @if(session('reservation_success'))
            <div class="p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-sm font-medium">
                {{ session('reservation_success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-sm font-medium">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        <div class="bg-slate-900 border border-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl space-y-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Faculty & Class Rep Verification Portal</span>
                <h1 class="text-2xl font-bold text-white mt-1">Track Status, Confirm Check-In & Early Time-Out</h1>
                <p class="text-xs text-slate-400 mt-1">Search your name or section to check approval status, confirm arrival, or release the room early if your class finishes ahead of schedule.</p>
            </div>

            <form method="GET" action="{{ route('reservations.track') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ $search }}" placeholder="Enter Professor name, Class Rep name, or section (e.g. Cielo, Santos, ACT 2A)..." required
                    class="flex-1 rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition">
                    🔍 Check Status
                </button>
            </form>
        </div>

        @if($search !== '')
            <div class="space-y-4">
                <h2 class="text-sm font-semibold text-slate-300">
                    Search Results for "<span class="text-white">{{ $search }}</span>" ({{ $results->count() }})
                </h2>

                @if($results->isEmpty())
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center text-sm text-slate-400">
                        No reservation requests found matching "{{ $search }}".
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($results as $res)
                            @php
                                $badge = match($res->status) {
                                    'Pending' => 'bg-amber-500/15 text-amber-400 border-amber-500/40',
                                    'Approved' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/40',
                                    'Declined' => 'bg-rose-500/15 text-rose-400 border-rose-500/40',
                                };
                            @endphp
                            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-lg space-y-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-800 pb-3">
                                    <div>
                                        <span class="text-xs font-mono uppercase text-emerald-400">{{ $res->room->building->name }}</span>
                                        <h3 class="text-lg font-bold text-white">{{ $res->room->room_number }} — {{ $res->room->room_name }}</h3>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 self-start">
                                        @if($res->checked_out_at)
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-700/60 text-slate-300 border border-slate-600">
                                                🚪 Timed Out @ {{ $res->checked_out_at->format('g:i A') }}
                                            </span>
                                        @elseif($res->checked_in_at)
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-500/15 text-sky-300 border border-sky-500/40">
                                                ✓ Checked In @ {{ $res->checked_in_at->format('g:i A') }}
                                            </span>
                                        @endif
                                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $badge }}">
                                            {{ $res->status }}
                                        </span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <p class="text-slate-400">Date & Time Slot</p>
                                        <p class="text-amber-300 font-mono font-semibold mt-0.5">
                                            📅 {{ $res->reservation_date->format('M d, Y') }} • {{ $res->formatted_time_range }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-slate-400">Accountable Professor / Class Rep</p>
                                        <p class="text-slate-200 font-medium mt-0.5">{{ $res->requester_name }} ({{ $res->requester_role }})</p>
                                        <p class="text-slate-400">{{ $res->purpose }}</p>
                                    </div>
                                </div>

                                <!-- Step 1: Room Arrival Check-In Confirmation -->
                                @if($res->status === 'Approved' && !$res->checked_in_at && !$res->checked_out_at)
                                    <div class="bg-emerald-950/30 border border-emerald-500/30 rounded-xl p-4 space-y-2.5">
                                        <p class="text-xs font-semibold text-emerald-300">
                                            🚪 Step 1 — Confirm Room Arrival (Check-In):
                                        </p>
                                        <p class="text-[11px] text-slate-300">
                                            Once your class enters <strong>{{ $res->room->room_number }}</strong>, enter your PIN below to confirm occupancy in real time.
                                        </p>
                                        <form method="POST" action="{{ route('reservations.checkIn', $res) }}" class="flex flex-col sm:flex-row gap-2.5 pt-1">
                                            @csrf
                                            <input type="password" name="pin_code" placeholder="Enter Verification PIN" required
                                                class="sm:w-48 rounded-lg bg-slate-950 border-slate-700 text-white text-xs focus:border-emerald-500 focus:ring-emerald-500">
                                            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition">
                                                ✅ Confirm Check-In (We Are Inside)
                                            </button>
                                        </form>
                                    </div>
                                @endif

                                <!-- Step 2: Early Time-Out (Release Room Immediately if Finished Early) -->
                                @if($res->status === 'Approved' && !$res->checked_out_at && $res->reservation_date->isToday())
                                    <div class="bg-sky-950/30 border border-sky-500/30 rounded-xl p-4 space-y-2.5">
                                        <p class="text-xs font-semibold text-sky-300">
                                            ⏱️ Finished Class Early? Release Room Now (Early Time-Out):
                                        </p>
                                        <p class="text-[11px] text-slate-300">
                                            If your session ended ahead of <strong>{{ \Carbon\Carbon::parse($res->end_time)->format('g:i A') }}</strong>, enter your PIN to immediately mark <strong>{{ $res->room->room_number }}</strong> as <strong>Available</strong> for others.
                                        </p>
                                        <form method="POST" action="{{ route('reservations.checkOut', $res) }}" class="flex flex-col sm:flex-row gap-2.5 pt-1">
                                            @csrf
                                            <input type="password" name="pin_code" placeholder="Enter Verification PIN" required
                                                class="sm:w-48 rounded-lg bg-slate-950 border-slate-700 text-white text-xs focus:border-sky-500 focus:ring-sky-500">
                                            <button type="submit" class="px-4 py-2 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-xs font-semibold transition">
                                                🚪 Early Time-Out (Make Room Available Now)
                                            </button>
                                        </form>
                                    </div>
                                @endif

                                <div class="bg-slate-950 border border-slate-800 rounded-xl p-3 text-xs">
                                    <p class="text-slate-400 font-semibold">Staff Review Remarks:</p>
                                    <p class="text-slate-200 mt-0.5">
                                        @if($res->status === 'Pending')
                                            ⏳ Awaiting review from Campus Custodian or Administrator.
                                        @else
                                            {{ $res->remarks }}
                                            @if($res->reviewer)
                                                <span class="text-slate-500">— Reviewed by {{ $res->reviewer->name }}</span>
                                            @endif
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </main>
</body>
</html>