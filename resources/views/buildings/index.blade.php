<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Manage Campus Buildings</h2>
                <p class="text-xs text-slate-400 mt-0.5">Administrator-only campus facility registry & archive recovery</p>
            </div>
            <a href="{{ route('buildings.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold rounded-lg transition">
                + Add Campus Building
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($buildings as $building)
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between shadow-lg">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-2.5 py-1 rounded bg-emerald-500/15 text-emerald-400 font-mono text-xs font-bold">{{ $building->code }}</span>
                                <span class="text-xs text-slate-400">{{ $building->floors }} Floors • {{ $building->rooms_count }} Rooms</span>
                            </div>
                            <h3 class="text-lg font-bold text-white">{{ $building->name }}</h3>
                            <p class="text-xs text-slate-400 mt-2">{{ $building->description ?: 'No description provided.' }}</p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-800 flex justify-end gap-2">
                            <a href="{{ route('buildings.edit', $building) }}" class="px-3 py-1.5 rounded-lg bg-sky-500/15 text-sky-400 text-xs font-semibold">Edit</a>
                            <form method="POST" action="{{ route('buildings.destroy', $building) }}" onsubmit="return confirm('Archive this building? You can retrieve it anytime.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/15 text-rose-400 text-xs font-semibold">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Retrieve / Restore Archived Buildings -->
            @if($deletedBuildings->isNotEmpty())
                <div class="bg-slate-900 border border-amber-500/30 rounded-2xl p-6 shadow-xl space-y-4">
                    <div>
                        <h3 class="text-base font-bold text-amber-300">♻️ Archived / Deleted Buildings (Retrieve Bin)</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Click Retrieve to restore an archived campus building.</p>
                    </div>
                    <div class="divide-y divide-slate-800">
                        @foreach($deletedBuildings as $archived)
                            <div class="py-3 flex items-center justify-between text-xs">
                                <div>
                                    <p class="font-bold text-white">{{ $archived->name }} ({{ $archived->code }})</p>
                                    <p class="text-slate-400">Deleted {{ $archived->deleted_at->diffForHumans() }}</p>
                                </div>
                                <form method="POST" action="{{ route('buildings.restore', $archived->id) }}">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition">
                                        ♻️ Retrieve Building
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