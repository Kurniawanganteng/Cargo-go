@extends('layouts.app')

@section('title', 'Add Tracking Event — ' . $shipment->shipment_number)

@section('content')
@php
    $allowedTransitions = $allowedTransitions ?? (config('logistics.status_transitions')[$shipment->current_status->value] ?? []);
    $allStatuses = \App\Enums\ShipmentStatus::cases();

    $badgeColors = [
        'CREATED' => 'bg-slate-100 text-slate-700 border-slate-200',
        'BOOKED' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'PICKED_UP' => 'bg-violet-50 text-violet-700 border-violet-200',
        'IN_TRANSIT' => 'bg-sky-50 text-sky-700 border-sky-200',
        'DELIVERED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    ];

    $postUrl = Route::has('shipments.tracking.store')
        ? route('shipments.tracking.store', $shipment)
        : (Route::has('shipments.tracking-events.store') ? route('shipments.tracking-events.store', $shipment) : url("/shipments/{$shipment->id}/tracking"));
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('shipments.index') }}" class="hover:text-slate-900 transition">Shipments</a>
                <span>/</span>
                <a href="{{ route('shipments.show', $shipment) }}" class="font-mono hover:text-slate-900 transition">{{ $shipment->shipment_number }}</a>
                <span>/</span>
                <span>Add Event</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Record Tracking Event</h1>
            <p class="text-sm text-slate-500 mt-0.5">Log real-time custody transition, checkpoint scan, or arrival confirmation.</p>
        </div>
        <a href="{{ route('shipments.show', $shipment) }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
            Back to Shipment
        </a>
    </div>

    {{-- Current Lifecycle State Card --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Current Status</span>
                <div class="mt-1 flex items-center gap-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badgeColors[$shipment->current_status->value] ?? 'bg-slate-100 text-slate-700' }}">
                        {{ $shipment->current_status->label() }}
                    </span>
                    <span class="text-xs font-mono text-slate-500">({{ $shipment->current_status->value }})</span>
                </div>
            </div>

            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Valid Next Transition(s)</span>
                <div class="mt-1 flex flex-wrap items-center gap-2">
                    @forelse($allowedTransitions as $next)
                        @php $nextStatusEnum = \App\Enums\ShipmentStatus::tryFrom($next); @endphp
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-900 text-white">
                            &rarr; {{ $nextStatusEnum ? $nextStatusEnum->label() : $next }}
                        </span>
                    @empty
                        <span class="text-xs text-slate-400 italic">No further transitions allowed (terminal status).</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ $postUrl }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            {{-- Status Selection --}}
            <div>
                <label for="status" class="block text-xs font-semibold text-slate-700 mb-1">
                    Event / Target Status <span class="text-rose-500">*</span>
                </label>
                <select name="status" id="status" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                    <option value="">Select Target Status</option>
                    @foreach($allStatuses as $statusOption)
                        @php
                            $isAllowed = in_array($statusOption->value, $allowedTransitions);
                            $isCurrent = $shipment->current_status->value === $statusOption->value;
                        @endphp
                        <option value="{{ $statusOption->value }}"
                            {{ old('status', $allowedTransitions[0] ?? '') === $statusOption->value ? 'selected' : '' }}
                            {{ (!$isAllowed && !$isCurrent) ? 'class=text-slate-400' : 'class=font-semibold text-slate-900' }}>
                            {{ $statusOption->label() }} ({{ $statusOption->value }})
                            @if($isAllowed) &mdash; Valid Next @elseif($isCurrent) &mdash; Current Status @endif
                        </option>
                    @endforeach
                </select>
                @error('status')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Location Selection --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label for="location_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Registered Location / Port
                    </label>
                    <select name="location_id" id="location_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="">None / Custom Waypoint</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" data-lat="{{ $loc->latitude }}" data-lng="{{ $loc->longitude }}"
                            {{ old('location_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->code }}), {{ $loc->city }}
                        </option>
                        @endforeach
                    </select>
                    @error('location_id')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="custom_location_name" class="block text-xs font-semibold text-slate-700 mb-1">
                        Custom Waypoint Name (if unlisted)
                    </label>
                    <input type="text" name="custom_location_name" id="custom_location_name" value="{{ old('custom_location_name') }}"
                        placeholder="e.g. Malacca Strait Checkpoint #3"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('custom_location_name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Coordinates (Lat/Lng) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="latitude" class="block text-xs font-semibold text-slate-700 mb-1">Latitude (°N)</label>
                    <input type="number" step="0.000001" min="-90" max="90" name="latitude" id="latitude" value="{{ old('latitude') }}"
                        placeholder="e.g. 1.352083"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('latitude')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="longitude" class="block text-xs font-semibold text-slate-700 mb-1">Longitude (°E)</label>
                    <input type="number" step="0.000001" min="-180" max="180" name="longitude" id="longitude" value="{{ old('longitude') }}"
                        placeholder="e.g. 103.819836"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('longitude')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Timestamp & ETA adjustment --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label for="occurred_at" class="block text-xs font-semibold text-slate-700 mb-1">
                        Occurred At <span class="text-rose-500">*</span>
                    </label>
                    <input type="datetime-local" name="occurred_at" id="occurred_at" required
                        value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('occurred_at')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="estimated_arrival" class="block text-xs font-semibold text-slate-700 mb-1">
                        Update Estimated Arrival (optional)
                    </label>
                    <input type="datetime-local" name="estimated_arrival" id="estimated_arrival"
                        value="{{ old('estimated_arrival', $shipment->estimated_arrival ? $shipment->estimated_arrival->format('Y-m-d\TH:i') : '') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    <p class="text-[11px] text-slate-400 mt-1">If set past Expected Arrival, system recalculates delay and triggers notification.</p>
                    @error('estimated_arrival')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Description / Notes --}}
            <div class="pt-2 border-t border-slate-100">
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">Event Remarks / Operational Notes</label>
                <textarea name="description" id="description" rows="3"
                    placeholder="e.g. Vessel berthed at terminal. Discharge scheduled to commence at 14:00."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('shipments.show', $shipment) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-[#0F172A] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                Save Tracking Event
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const locSelect = document.getElementById('location_id');
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    if (locSelect) {
        locSelect.addEventListener('change', function() {
            const selected = locSelect.options[locSelect.selectedIndex];
            if (selected && selected.dataset.lat && selected.dataset.lng) {
                if (latInput) latInput.value = selected.dataset.lat;
                if (lngInput) lngInput.value = selected.dataset.lng;
            }
        });
    }
});
</script>
@endpush
