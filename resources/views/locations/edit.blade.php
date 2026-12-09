@extends('layouts.app')

@section('title', 'Edit Location')

@section('content')
@php
    $selectedType = old('type', $location->type ?? 'PORT');
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('locations.index') }}" class="hover:text-slate-900 transition">Locations</a>
                <span>/</span>
                <span>Edit {{ $location->code }}</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Logistics Location</h1>
            <p class="text-sm text-slate-500 mt-0.5">Update hub code, coordinates, node type, or active status.</p>
        </div>
        <a href="{{ route('locations.index') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
            Cancel
        </a>
    </div>

    <form method="POST" action="{{ route('locations.update', $location) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Location / Hub Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $location->name) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="block text-xs font-semibold text-slate-700 mb-1">UN/LOCODE or IATA Code <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" id="code" value="{{ old('code', $location->code) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono uppercase focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('code')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label for="city" class="block text-xs font-semibold text-slate-700 mb-1">City <span class="text-rose-500">*</span></label>
                    <input type="text" name="city" id="city" value="{{ old('city', $location->city) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('city')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="country" class="block text-xs font-semibold text-slate-700 mb-1">Country <span class="text-rose-500">*</span></label>
                    <input type="text" name="country" id="country" value="{{ old('country', $location->country) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('country')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="type" class="block text-xs font-semibold text-slate-700 mb-1">Hub Type</label>
                    <select name="type" id="type"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="PORT" {{ $selectedType === 'PORT' ? 'selected' : '' }}>Seaport / Maritime Terminal</option>
                        <option value="AIRPORT" {{ $selectedType === 'AIRPORT' ? 'selected' : '' }}>Airport Cargo Hub</option>
                        <option value="WAREHOUSE" {{ $selectedType === 'WAREHOUSE' ? 'selected' : '' }}>Distribution Warehouse</option>
                        <option value="TERMINAL" {{ $selectedType === 'TERMINAL' ? 'selected' : '' }}>Inland Terminal / Railhead</option>
                    </select>
                    @error('type')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label for="latitude" class="block text-xs font-semibold text-slate-700 mb-1">Latitude (°N) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.000001" min="-90" max="90" name="latitude" id="latitude" value="{{ old('latitude', $location->latitude) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('latitude')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="longitude" class="block text-xs font-semibold text-slate-700 mb-1">Longitude (°E) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.000001" min="-180" max="180" name="longitude" id="longitude" value="{{ old('longitude', $location->longitude) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('longitude')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $location->is_active) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-[#0F172A] focus:ring-[#0F172A]">
                    <span class="text-xs font-semibold text-slate-700">Location is active for routing</span>
                </label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('locations.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-[#0F172A] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
