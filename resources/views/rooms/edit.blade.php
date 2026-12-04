<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-white leading-tight">Edit Room: {{ $room->room_number }} — {{ $room->room_name }}</h2>
            <a href="{{ route('rooms.index') }}" class="text-sm text-slate-400 hover:text-white">← Back to Rooms</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('rooms.update', $room) }}" class="bg-slate-900 border border-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl space-y-5">
                @csrf
                @method('PUT')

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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Campus Building *</label>
                        <select name="building_id" required class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm">
                            @foreach($buildings as $building)
                                <option value="{{ $building->id }}" {{ old('building_id', $room->building_id) == $building->id ? 'selected' : '' }}>
                                    {{ $building->name }} ({{ $building->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Room Code / Number *</label>
                        <input type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Room Name / Title *</label>
                        <input type="text" name="room_name" value="{{ old('room_name', $room->room_name) }}" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Room Type *</label>
                        <select name="room_type" class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm">
                            @foreach(['Classroom', 'Computer Lab', 'Science Lab', 'Lecture Hall', 'AVR / Multi-Purpose'] as $type)
                                <option value="{{ $type }}" {{ old('room_type', $room->room_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Floor Level *</label>
                        <input type="number" name="floor_level" value="{{ old('floor_level', $room->floor_level) }}" min="1" max="20" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Seat Capacity *</label>
                        <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" min="1" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Working PCs *</label>
                        <input type="number" name="pc_count" value="{{ old('pc_count', $room->pc_count) }}" min="0" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Current Status *</label>
                        <select name="status" class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm">
                            @foreach(['Available', 'Occupied', 'Maintenance'] as $status)
                                <option value="{{ $status }}" {{ old('status', $room->status) === $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Current Activity / Class Note</label>
                        <input type="text" name="current_activity" value="{{ old('current_activity', $room->current_activity) }}"
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-950/60 p-4 rounded-xl border border-slate-800">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Class Start Time</label>
                        <input type="time" name="start_time" value="{{ old('start_time', $room->start_time ? \Carbon\Carbon::parse($room->start_time)->format('H:i') : '') }}"
                            class="w-full rounded-lg bg-slate-900 border-slate-700 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Class End Time</label>
                        <input type="time" name="end_time" value="{{ old('end_time', $room->end_time ? \Carbon\Carbon::parse($room->end_time)->format('H:i') : '') }}"
                            class="w-full rounded-lg bg-slate-900 border-slate-700 text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Assigned Professor</label>
                        <input type="text" list="plmun-faculty-list" name="instructor_name" value="{{ old('instructor_name', $room->instructor_name) }}" placeholder="Select or type professor..."
                            class="w-full rounded-lg bg-slate-900 border-slate-700 text-white text-sm">
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input id="has_projector" type="checkbox" name="has_projector" value="1" {{ old('has_projector', $room->has_projector) ? 'checked' : '' }}
                        class="rounded bg-slate-950 border-slate-700 text-emerald-500 focus:ring-emerald-500">
                    <label for="has_projector" class="text-sm text-slate-300">Equipped with Projector / Smart TV</label>
                </div>

                <div class="pt-4 border-t border-slate-800 flex flex-wrap justify-between gap-3">
                    <button type="reset" class="px-4 py-2.5 rounded-lg bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 text-amber-300 text-sm font-semibold transition">
                        ↩️ Retrieve Original Values
                    </button>
                    <div class="flex gap-3">
                        <a href="{{ route('rooms.index') }}" class="px-4 py-2.5 rounded-lg bg-slate-800 text-slate-200 text-sm font-medium">Cancel</a>
                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition">
                            Update Room
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>