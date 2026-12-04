<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Edit Building: {{ $building->name }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">Update building information, code, or floor count</p>
            </div>
            <a href="{{ route('buildings.index') }}" class="text-sm text-slate-300 hover:text-white transition">← Back to Buildings</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900 border border-slate-800 p-6 sm:p-8 rounded-2xl shadow-xl">
                <form method="POST" action="{{ route('buildings.update', $building) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-slate-200 mb-1">Building Name *</label>
                            <input type="text" name="name" value="{{ old('name', $building->name) }}"
                                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('name') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-200 mb-1">Building Code *</label>
                            <input type="text" name="code" value="{{ old('code', $building->code) }}"
                                class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm uppercase focus:border-emerald-500 focus:ring-emerald-500">
                            @error('code') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Number of Floors *</label>
                        <input type="number" name="floors_count" value="{{ old('floors_count', $building->floors_count) }}" min="1" max="20"
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @error('floors_count') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-1">Description / Landmark Notes</label>
                        <textarea name="description" rows="3"
                            class="w-full rounded-lg bg-slate-950 border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $building->description) }}</textarea>
                        @error('description') <p class="text-rose-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                        <a href="{{ route('buildings.index') }}" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition">Cancel</a>
                        <button type="submit" class="px-6 py-2 rounded-lg bg-amber-600 hover:bg-amber-500 text-white font-semibold text-sm transition shadow">
                            Update Building
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>