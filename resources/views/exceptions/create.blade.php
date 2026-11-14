@extends('layouts.app')

@section('title', 'Log Exception — ' . $shipment->shipment_number)

@section('content')
@php
    $types = \App\Enums\ExceptionType::cases();
    $severities = \App\Enums\ExceptionSeverity::cases();

    $postUrl = Route::has('shipments.exceptions.store')
        ? route('shipments.exceptions.store', $shipment)
        : url("/shipments/{$shipment->id}/exceptions");
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 max-w-3xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('shipments.index') }}" class="hover:text-slate-900 transition">Shipments</a>
                <span>/</span>
                <a href="{{ route('shipments.show', $shipment) }}" class="font-mono hover:text-slate-900 transition">{{ $shipment->shipment_number }}</a>
                <span>/</span>
                <span>Report Exception</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Log Shipment Exception</h1>
            <p class="text-sm text-slate-500 mt-0.5">Report damage, transit delay, customs hold, or handling anomaly.</p>
        </div>
        <a href="{{ route('shipments.show', $shipment) }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
            Back to Shipment
        </a>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ $postUrl }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            {{-- Shipment Meta Summary --}}
            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-between text-xs">
                <div>
                    <span class="text-slate-500">Target Shipment:</span>
                    <span class="font-mono font-bold text-slate-900 ml-1">{{ $shipment->shipment_number }}</span>
                </div>
                <div>
                    <span class="text-slate-500">Route:</span>
                    <span class="font-medium text-slate-800 ml-1">{{ $shipment->origin->code ?? $shipment->origin->city }} &rarr; {{ $shipment->destination->code ?? $shipment->destination->city }}</span>
                </div>
            </div>

            {{-- Exception Type --}}
            <div>
                <label for="type" class="block text-xs font-semibold text-slate-700 mb-1">Exception Category <span class="text-rose-500">*</span></label>
                <select name="type" id="type" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                    <option value="">Select Incident Type</option>
                    @foreach($types as $t)
                    <option value="{{ $t->value }}" {{ old('type') === $t->value ? 'selected' : '' }}>
                        {{ $t->label() }} ({{ $t->value }})
                    </option>
                    @endforeach
                </select>
                @error('type')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Severity --}}
            <div>
                <label for="severity" class="block text-xs font-semibold text-slate-700 mb-1">Severity Level <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach($severities as $s)
                    <label class="cursor-pointer border rounded-lg p-3 flex flex-col items-center justify-center text-center transition hover:border-slate-400 has-[:checked]:border-slate-900 has-[:checked]:bg-slate-50">
                        <input type="radio" name="severity" value="{{ $s->value }}" {{ old('severity', 'MEDIUM') === $s->value ? 'checked' : '' }} class="sr-only">
                        <span class="text-xs font-bold uppercase tracking-wider
                            @if($s->value === 'LOW') text-amber-600
                            @elseif($s->value === 'MEDIUM') text-orange-600
                            @else text-rose-600 @endif">
                            {{ $s->value }}
                        </span>
                        <span class="text-[11px] text-slate-400 mt-0.5">
                            @if($s->value === 'LOW') 0–6h delay risk
                            @elseif($s->value === 'MEDIUM') >6–24h delay risk
                            @else Critical / >24h @endif
                        </span>
                    </label>
                    @endforeach
                </div>
                @error('severity')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Detected At --}}
            <div>
                <label for="detected_at" class="block text-xs font-semibold text-slate-700 mb-1">Incident Detection Timestamp <span class="text-rose-500">*</span></label>
                <input type="datetime-local" name="detected_at" id="detected_at" required
                    value="{{ old('detected_at', now()->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                @error('detected_at')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Notes --}}
            <div>
                <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Incident Details & Observations</label>
                <textarea name="notes" id="notes" rows="4"
                    placeholder="Provide details on the cause, port clearance holds, cargo physical inspection results, or expected delay window..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">{{ old('notes') }}</textarea>
                @error('notes')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('shipments.show', $shipment) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-rose-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-rose-700 transition">
                Submit Incident Report
            </button>
        </div>
    </form>
</div>
@endsection
