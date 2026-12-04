<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-white leading-tight">Add New Campus Room</h2>
            <p class="text-xs text-slate-400 mt-0.5">Register a new classroom, laboratory, or office in PLMun RoomSync</p>
        </div>
    </x-slot>

    <datalist id="citcs-faculty-list">
        @foreach($facultyList as $prof)
            <option value="{{ $prof }}">
        @endforeach
    </datalist>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('rooms.store') }}" class="bg-slate-900 border border-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Campus Building *</label>
                        <select name="building_id" required class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @foreach($buildings as $building)
                                <option value="{{ $building->id }}" {{ old('building_id') == $building->id ? 'selected' : '' }}>
                                    {{ $building->name }} ({{ $building->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('building_id') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Room Type *</label>
                        <select name="room_type" required class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="Classroom" {{ old('room_type') == 'Classroom' ? 'selected' : '' }}>Classroom</option>
                            <option value="Computer Laboratory" {{ old('room_type') == 'Computer Laboratory' ? 'selected' : '' }}>Computer Laboratory</option>
                            <option value="Science Laboratory" {{ old('room_type') == 'Science Laboratory' ? 'selected' : '' }}>Science Laboratory</option>
                            <option value="Audio-Visual Room" {{ old('room_type') == 'Audio-Visual Room' ? 'selected' : '' }}>Audio-Visual Room</option>
                            <option value="Administrative Office" {{ old('room_type') == 'Administrative Office' ? 'selected' : '' }}>Administrative Office</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Room Number / Code *</label>
                        <input type="text" name="room_number" value="{{ old('room_number') }}" placeholder="e.g. CL-1 or M-204" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @error('room_number') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Room Name *</label>
                        <input type="text" name="room_name" value="{{ old('room_name') }}" placeholder="e.g. Computer Lab 1" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @error('room_name') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Floor Level *</label>
                        <input type="number" name="floor_level" value="{{ old('floor_level', 1) }}" min="1" max="20" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Seating Capacity *</label>
                        <input type="number" name="capacity" value="{{ old('capacity', 40) }}" min="1" max="500" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Working PC Count *</label>
                        <input type="number" name="pc_count" value="{{ old('pc_count', 0) }}" min="0" max="200" required
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Initial Status *</label>
                        <select name="status" required class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="Available" {{ old('status') == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Occupied" {{ old('status') == 'Occupied' ? 'selected' : '' }}>Occupied</option>
                            <option value="Maintenance" {{ old('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Assigned Professor / Instructor</label>
                        <input type="text" name="instructor_name" list="citcs-faculty-list" value="{{ old('instructor_name') }}" placeholder="Select CITCS Prof or type name..."
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Class Start Time</label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}"
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @error('start_time') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Class End Time</label>
                        <input type="time" name="end_time" value="{{ old('end_time') }}"
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @error('end_time') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Subject / Activity Note</label>
                        <input type="text" name="current_activity" value="{{ old('current_activity') }}" placeholder="e.g. ACT 2A - WEBTEC2"
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white placeholder-slate-500 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="pt-1">
                    <label class="inline-flex items-center gap-2.5 text-sm text-slate-200 cursor-pointer">
                        <input type="checkbox" name="has_projector" value="1" {{ old('has_projector') ? 'checked' : '' }}
                            class="rounded bg-slate-950 border-slate-700 text-emerald-500 focus:ring-emerald-500">
                        <span>Equipped with Multimedia Projector / Smart TV</span>
                    </label>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
                    <a href="{{ route('rooms.index') }}" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition">Cancel</a>
                    <button type="submit" class="px-6 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition shadow">Save Room</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>