@extends('layouts.app')

@section('title', 'Shipment ' . $shipment->shipment_number)

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>
    #shipment-map { height: 400px; border-radius: 0.75rem; z-index: 10; }
    .custom-marker { display: flex; align-items: center; justify-content: center; }
</style>
@endpush

@section('content')
@php
    $trackingEvents = $timeline ?? $shipment->trackingEvents ?? collect();
    $exceptions = $exceptions ?? $shipment->exceptions ?? collect();

    $badgeColors = [
        'CREATED' => 'bg-slate-100 text-slate-700 border-slate-200',
        'BOOKED' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'PICKED_UP' => 'bg-violet-50 text-violet-700 border-violet-200',
        'IN_TRANSIT' => 'bg-sky-50 text-sky-700 border-sky-200',
        'DELIVERED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    ];

    $severityColors = [
        'LOW' => 'bg-amber-50 text-amber-700 border-amber-200',
        'MEDIUM' => 'bg-orange-50 text-orange-700 border-orange-200',
        'HIGH' => 'bg-rose-50 text-rose-700 border-rose-200',
    ];

    $trackingCreateUrl = Route::has('shipments.tracking.create')
        ? route('shipments.tracking.create', $shipment)
        : (Route::has('tracking.create') ? route('tracking.create', $shipment) : url("/shipments/{$shipment->id}/tracking/create"));

    $exceptionCreateUrl = Route::has('shipments.exceptions.create')
        ? route('shipments.exceptions.create', $shipment)
        : (Route::has('exceptions.create') ? route('exceptions.create', $shipment) : url("/shipments/{$shipment->id}/exceptions/create"));
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Breadcrumb & Back --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('shipments.index') }}" class="hover:text-slate-900 transition">Shipments</a>
            <span>/</span>
            <span class="font-mono text-slate-800 font-medium">{{ $shipment->shipment_number }}</span>
        </div>

        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75V4.5a2.25 2.25 0 012.25-2.25h6a2.25 2.25 0 012.25 2.25v2.25m-10.5 0h10.5m-10.5 0A2.25 2.25 0 004.5 9v6a2.25 2.25 0 002.25 2.25h.75m10.5 0h.75a2.25 2.25 0 002.25-2.25V9a2.25 2.25 0 00-2.25-2.25m-12 9h13.5m-13.5 0v3.75a1.5 1.5 0 001.5 1.5h10.5a1.5 1.5 0 001.5-1.5V15.75" />
                </svg>
                Print Waybill
            </button>

            @if(in_array(auth()->user()->role->value, ['admin', 'operator']) && $shipment->isEditable())
            <a href="{{ $trackingCreateUrl }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#0F172A] px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Tracking Event
            </a>

            <a href="{{ $exceptionCreateUrl }}" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-300 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
                Report Exception
            </a>

            <a href="{{ route('shipments.edit', $shipment) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                Edit
            </a>

            @if(auth()->user()->isAdmin())
            <form method="POST" action="{{ route('shipments.destroy', $shipment) }}" class="inline" onsubmit="return confirm('Delete shipment {{ $shipment->shipment_number }}? This action is recorded in audit logs.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-white px-3.5 py-2 text-xs font-semibold text-rose-600 shadow-sm hover:bg-rose-50 transition">
                    Delete
                </button>
            </form>
            @endif
            @elseif($shipment->isDelivered())
            <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-2 text-xs font-semibold text-emerald-700">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
                Delivered &amp; Locked
            </span>
            @endif
        </div>
    </div>

    {{-- Top Section: Shipment Info Header Card --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 pb-6 border-b border-slate-100">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-bold font-mono text-slate-900 tracking-tight">
                        {{ $shipment->shipment_number }}
                    </h1>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeColors[$shipment->current_status->value] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                        {{ $shipment->current_status->label() }}
                    </span>
                    @if($shipment->is_delayed)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                        Delayed +{{ round($shipment->delay_hours ?? 0, 1) }}h ({{ $shipment->delay_severity?->value ?? 'MEDIUM' }})
                    </span>
                    @endif
                </div>

                <div class="mt-2 flex flex-wrap items-center gap-4 text-xs text-slate-500">
                    <span>Customer: <strong class="text-slate-800 font-medium">{{ $shipment->customer->name ?? '—' }}</strong></span>
                    <span>&bull;</span>
                    <span>Carrier: <strong class="text-slate-800 font-medium">{{ $shipment->carrier->name ?? '—' }}</strong> ({{ $shipment->carrier->code ?? '' }})</span>
                    <span>&bull;</span>
                    <span>Cargo: <strong class="text-slate-800 font-medium">{{ $shipment->cargo_type ?? 'General' }}</strong></span>
                    <span>&bull;</span>
                    <span>Created: <span class="font-mono text-slate-700">{{ $shipment->created_at->format('M d, Y') }}</span></span>
                </div>
            </div>

            {{-- Weather Card (if available) --}}
            @if(!empty($weather))
            <div class="bg-slate-50/80 rounded-xl border border-slate-200 p-3.5 max-w-sm">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center shadow-xs">
                        @if(str_contains(strtolower($weather['description'] ?? ''), 'rain'))
                            {{-- Rain Cloud SVG --}}
                            <svg class="h-5 w-5 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242" />
                                <path d="M16 14v6M8 14v6M12 16v6" />
                            </svg>
                        @elseif(str_contains(strtolower($weather['description'] ?? ''), 'cloud'))
                            {{-- Overcast Cloud SVG --}}
                            <svg class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z" />
                            </svg>
                        @elseif(str_contains(strtolower($weather['description'] ?? ''), 'snow'))
                            {{-- Snowflake SVG --}}
                            <svg class="h-5 w-5 text-cyan-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="2" y1="12" x2="22" y2="12" /><line x1="12" y1="2" x2="12" y2="22" />
                                <path d="m20 16-4-4 4-4M4 8l4 4-4 4M16 4l-4 4-4-4M8 20l4-4 4 4" />
                            </svg>
                        @elseif(str_contains(strtolower($weather['description'] ?? ''), 'thunder'))
                            {{-- Lightning Storm SVG --}}
                            <svg class="h-5 w-5 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z" />
                                <polygon points="13 11 9 17 15 17 11 23" />
                            </svg>
                        @else
                            {{-- Clear Sun SVG --}}
                            <svg class="h-5 w-5 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="4" />
                                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                            </svg>
                        @endif
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-base font-bold font-mono text-slate-900">{{ round($weather['temperature'] ?? 0) }}°C</span>
                            <span class="text-xs font-semibold text-slate-700">{{ $weather['description'] ?? 'Nominal Conditions' }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Station {{ $shipment->destination->code ?? 'DEST' }} ({{ $shipment->destination->city ?? 'Destination' }}) &bull; Wind {{ $weather['windspeed'] ?? 0 }} km/h
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 mt-2 pt-2 border-t border-slate-200/60 text-[10px] text-slate-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    <span>Live destination meteorological telemetry via Open-Meteo.</span>
                </div>
            </div>
            @else
            <div class="bg-slate-50/80 rounded-xl border border-slate-200 p-3.5 max-w-sm">
                <div class="flex items-center gap-2.5 text-xs text-slate-600">
                    <svg class="h-4 w-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z" />
                    </svg>
                    <span>Destination weather telemetry temporarily unavailable.</span>
                </div>
                <p class="text-[10px] text-slate-400 mt-1">
                    Station {{ $shipment->destination->code ?? 'DEST' }} &bull; Open-Meteo fail-safe active
                </p>
            </div>
            @endif
        </div>

        {{-- Route & Progress Bar Section --}}
        <div class="pt-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                {{-- Origin --}}
                <div class="flex items-center gap-3">
                    <div class="h-8 w-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs border border-emerald-200">
                        A
                    </div>
                    <div>
                        <span class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Origin</span>
                        <p class="text-sm font-semibold text-slate-900">{{ $shipment->origin->name ?? 'Origin Port' }}</p>
                        <p class="text-xs text-slate-500">{{ $shipment->origin->city ?? '' }}, {{ $shipment->origin->country ?? '' }}</p>
                    </div>
                </div>

                {{-- Departure / Arrival times --}}
                <div class="flex flex-col justify-center text-center">
                    <span class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Estimated Arrival</span>
                    <p class="text-sm font-bold font-mono text-slate-900 mt-0.5">
                        {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('M d, Y · H:i') : ($shipment->expected_arrival ? $shipment->expected_arrival->format('M d, Y · H:i') : 'Pending') }}
                    </p>
                    <span class="text-[11px] text-slate-400">
                        Expected: {{ $shipment->expected_arrival ? $shipment->expected_arrival->format('M d, Y H:i') : '—' }}
                    </span>
                </div>

                {{-- Destination --}}
                <div class="flex items-center gap-3 justify-start sm:justify-end">
                    <div class="text-left sm:text-right">
                        <span class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Destination</span>
                        <p class="text-sm font-semibold text-slate-900">{{ $shipment->destination->name ?? 'Destination Port' }}</p>
                        <p class="text-xs text-slate-500">{{ $shipment->destination->city ?? '' }}, {{ $shipment->destination->country ?? '' }}</p>
                    </div>
                    <div class="h-8 w-8 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-xs border border-rose-200">
                        B
                    </div>
                </div>
            </div>

            {{-- Transit Progress Bar --}}
            <div>
                <div class="flex items-center justify-between text-xs font-semibold text-slate-600 mb-1.5">
                    <span>Transit Progress</span>
                    <span class="font-mono">{{ $progress ?? 0 }}%</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-[#0F172A] h-2.5 rounded-full transition-all duration-500" style="width: {{ min(100, max(0, $progress ?? 0)) }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Two Column Layout: Map & Cargo (Left) vs Timeline (Right) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Left Column (8 cols): Map + Shipment Items + Exceptions --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Interactive Map --}}
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-semibold text-slate-900">Live Cargo Route Map</h2>
                    <div class="flex items-center gap-3 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Origin
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span> Checkpoints
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span> Destination
                        </span>
                    </div>
                </div>

                {{-- Map Container --}}
                <div id="shipment-map" style="height: 440px; min-height: 440px;" class="w-full border border-slate-200 rounded-xl shadow-inner"></div>
            </div>

            {{-- Cargo Specifications & Items --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-base font-semibold text-slate-900">Cargo & Manifest Details</h2>
                    <div class="flex items-center gap-4 text-xs font-mono text-slate-600">
                        <span>Weight: <strong class="text-slate-900">{{ number_format($shipment->weight_kg, 2) }} kg</strong></span>
                        <span>&bull;</span>
                        <span>Volume: <strong class="text-slate-900">{{ number_format($shipment->volume_cbm, 3) }} m³</strong></span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/75 text-xs font-semibold text-slate-600">
                                    <th class="py-2.5 px-3">Item Description</th>
                                    <th class="py-2.5 px-3">Quantity</th>
                                    <th class="py-2.5 px-3">Unit</th>
                                    <th class="py-2.5 px-3 text-right">Weight (kg)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse($shipment->items as $item)
                                <tr>
                                    <td class="py-3 px-3 font-medium text-slate-800">{{ $item->description }}</td>
                                    <td class="py-3 px-3 font-mono text-slate-700">{{ $item->quantity }}</td>
                                    <td class="py-3 px-3 text-slate-600 uppercase text-xs">{{ $item->unit }}</td>
                                    <td class="py-3 px-3 font-mono text-right text-slate-700">{{ number_format($item->weight_kg, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-xs text-slate-500">
                                        No itemized manifest entries provided.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($shipment->notes)
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Handling Notes</h3>
                        <p class="text-xs text-slate-600 bg-slate-50 rounded-lg p-3 border border-slate-200">
                            {{ $shipment->notes }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Exceptions Section for this Shipment --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Shipment Exceptions & Incidents</h2>
                        <p class="text-xs text-slate-500">Logged anomalies during transport lifecycle</p>
                    </div>
                    @if(in_array(auth()->user()->role->value, ['admin', 'operator']) && $shipment->isEditable())
                    <a href="{{ $exceptionCreateUrl }}" class="text-xs font-semibold text-rose-600 hover:underline">
                        + Log Incident
                    </a>
                    @endif
                </div>

                <div class="p-6">
                    @forelse($exceptions as $exception)
                    <div class="p-4 rounded-lg border border-slate-200 bg-slate-50/50 mb-3 last:mb-0">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-sm text-slate-900">{{ $exception->type->label() }}</span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold border {{ $severityColors[$exception->severity->value] ?? 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                        {{ $exception->severity->value }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium {{ $exception->status->value === 'RESOLVED' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                        {{ $exception->status->label() }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 mt-2">{{ $exception->notes }}</p>
                            </div>
                            <div class="text-right text-[11px] font-mono text-slate-400 whitespace-nowrap space-y-1.5">
                                <div>{{ $exception->detected_at ? $exception->detected_at->format('M d, H:i') : '' }}</div>
                                @if(in_array(auth()->user()->role->value, ['admin', 'operator']) && !$exception->isResolved() && Route::has('exceptions.update'))
                                <div class="flex items-center justify-end gap-2 font-sans">
                                    @if($exception->status->value === 'OPEN')
                                    <form method="POST" action="{{ route('exceptions.update', $exception) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="INVESTIGATING">
                                        <button type="submit" class="text-[11px] font-semibold text-amber-700 hover:underline">Investigate</button>
                                    </form>
                                    @endif
                                    <form method="POST" action="{{ route('exceptions.update', $exception) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="RESOLVED">
                                        <button type="submit" class="text-[11px] font-semibold text-emerald-700 hover:underline">Resolve</button>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="py-6 text-center text-xs text-slate-400">
                        No incidents or exceptions recorded for this cargo shipment.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column (4 cols): Vertical Timeline of Tracking Events --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Tracking Timeline</h2>
                        <p class="text-xs text-slate-500">Chronological custody chain</p>
                    </div>
                    @if(in_array(auth()->user()->role->value, ['admin', 'operator']) && $shipment->isEditable())
                    <a href="{{ $trackingCreateUrl }}" class="text-xs font-semibold text-[#0F172A] hover:underline">
                        + Add Event
                    </a>
                    @endif
                </div>

                {{-- Vertical Timeline List --}}
                <div class="space-y-0">
                    @forelse($trackingEvents as $event)
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="h-3 w-3 rounded-full {{ $loop->last ? 'bg-[#0F172A]' : 'bg-slate-300' }} ring-4 ring-white"></div>
                            @unless($loop->last)
                            <div class="w-0.5 flex-1 bg-slate-200 my-1"></div>
                            @endunless
                        </div>
                        <div class="pb-6">
                            <p class="text-sm font-semibold text-slate-900">{{ $event->status->label() }}</p>
                            <p class="text-sm text-slate-600">{{ $event->location_name }}</p>
                            @if($event->description)
                            <p class="text-sm text-slate-500 mt-0.5">{{ $event->description }}</p>
                            @endif
                            <p class="text-xs text-slate-400 font-mono mt-1">{{ $event->occurred_at ? $event->occurred_at->format('M d, Y · H:i') : '' }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="py-12 text-center text-xs text-slate-400">
                        <svg class="h-8 w-8 mx-auto text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        No tracking events recorded yet.
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Schedule Details Card --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Schedule Milestones</h3>
                <dl class="divide-y divide-slate-100 text-xs">
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Expected Departure</dt>
                        <dd class="font-mono font-medium text-slate-800">{{ $shipment->expected_departure ? $shipment->expected_departure->format('M d, Y H:i') : '—' }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Actual Departure</dt>
                        <dd class="font-mono font-medium text-slate-800">{{ $shipment->actual_departure ? $shipment->actual_departure->format('M d, Y H:i') : 'Pending' }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Expected Arrival</dt>
                        <dd class="font-mono font-medium text-slate-800">{{ $shipment->expected_arrival ? $shipment->expected_arrival->format('M d, Y H:i') : '—' }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Estimated Arrival</dt>
                        <dd class="font-mono font-bold text-slate-900">{{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('M d, Y H:i') : '—' }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Actual Arrival</dt>
                        <dd class="font-mono font-medium text-slate-800">{{ $shipment->actual_arrival ? $shipment->actual_arrival->format('M d, Y H:i') : 'Pending' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapConfig = @json($mapData ?? []);
    const origin = mapConfig.origin || {
        lat: {{ (float) ($shipment->origin->latitude ?? 0) }},
        lng: {{ (float) ($shipment->origin->longitude ?? 0) }},
        name: "{{ addslashes($shipment->origin->name ?? 'Origin') }}"
    };
    const destination = mapConfig.destination || {
        lat: {{ (float) ($shipment->destination->latitude ?? 0) }},
        lng: {{ (float) ($shipment->destination->longitude ?? 0) }},
        name: "{{ addslashes($shipment->destination->name ?? 'Destination') }}"
    };
    const events = (mapConfig.waypoints || []).map(function(item) {
        return {
            lat: item.lat,
            lng: item.lng,
            name: item.name || '',
            status: item.status || '',
            description: item.name || '',
            date: item.occurred_at || ''
        };
    });

    const mapElement = document.getElementById('shipment-map');
    if (!mapElement) return;

    const initialLat = origin.lat || (destination.lat || 20);
    const initialLng = origin.lng || (destination.lng || 0);

    const map = L.map('shipment-map').setView([initialLat, initialLng], 4);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    function unwrapLng(lng, refLng) {
        let val = parseFloat(lng);
        while (val - refLng > 180) val -= 360;
        while (val - refLng < -180) val += 360;
        return val;
    }

    const allPoints = [];
    const routePoints = [];
    let prevLng = parseFloat(origin.lng || 0);

    // Origin marker (green)
    if (origin.lat && origin.lng) {
        const origLat = parseFloat(origin.lat);
        const origLng = parseFloat(origin.lng);
        const originIcon = L.divIcon({
            className: 'custom-marker',
            html: '<div style="background:#10b981;width:14px;height:14px;border-radius:50%;border:3px solid white;box-shadow:0 2px 4px rgba(0,0,0,0.3)"></div>',
            iconSize: [14,14],
            iconAnchor: [7,7]
        });
        L.marker([origLat, origLng], {icon: originIcon}).addTo(map).bindPopup('<strong>Origin:</strong> ' + origin.name);
        allPoints.push([origLat, origLng]);
        routePoints.push([origLat, origLng]);
        prevLng = origLng;
    }

    // Tracking event markers (blue)
    const eventIcon = L.divIcon({
        className: 'custom-marker',
        html: '<div style="background:#3b82f6;width:10px;height:10px;border-radius:50%;border:2px solid white;box-shadow:0 1px 3px rgba(0,0,0,0.3)"></div>',
        iconSize: [10,10],
        iconAnchor: [5,5]
    });

    events.forEach(function(event) {
        const evLat = parseFloat(event.lat);
        const evLng = unwrapLng(event.lng, prevLng);
        routePoints.push([evLat, evLng]);
        allPoints.push([evLat, evLng]);
        prevLng = evLng;
        L.marker([evLat, evLng], {icon: eventIcon}).addTo(map)
            .bindPopup('<div style="font-family:Inter,sans-serif"><strong>' + event.status + '</strong><br>' + event.name + '<br><small>' + (event.description || '') + '</small><br><small style="font-family:JetBrains Mono,monospace">' + event.date + '</small></div>');
    });

    // Destination marker (red) placed at unwrapped coordinate
    if (destination.lat && destination.lng) {
        const destLat = parseFloat(destination.lat);
        const destLng = unwrapLng(destination.lng, prevLng);
        const destIcon = L.divIcon({
            className: 'custom-marker',
            html: '<div style="background:#ef4444;width:14px;height:14px;border-radius:50%;border:3px solid white;box-shadow:0 2px 4px rgba(0,0,0,0.3)"></div>',
            iconSize: [14,14],
            iconAnchor: [7,7]
        });
        L.marker([destLat, destLng], {icon: destIcon}).addTo(map).bindPopup('<strong>Destination:</strong> ' + destination.name);
        allPoints.push([destLat, destLng]);
        routePoints.push([destLat, destLng]);
    }

    // Polyline (mode-aware sea-lane, great-circle air arc, or overland corridor)
    const modePolyPoints = (mapConfig.route_points && mapConfig.route_points.length >= 2)
        ? mapConfig.route_points.map(function(pt) { return [parseFloat(pt.lat), parseFloat(pt.lng)]; })
        : routePoints;

    if (modePolyPoints.length > 1) {
        modePolyPoints.forEach(function(pt) { allPoints.push(pt); });
        const cType = mapConfig.carrier_type || 'SEA';
        const lineColor = cType === 'AIR' ? '#0EA5E9' : (cType === 'LAND' ? '#4F46E5' : '#0284C7');
        const lineDash = cType === 'AIR' ? '4, 6' : (cType === 'LAND' ? null : '8, 4');
        L.polyline(modePolyPoints, {color: lineColor, weight: 2.5, opacity: 0.8, dashArray: lineDash}).addTo(map);
    }

    // Fit bounds
    if (allPoints.length > 1) {
        map.fitBounds(allPoints, {padding: [40, 40]});
    }

    setTimeout(function() {
        map.invalidateSize();
    }, 250);
});
</script>
@endpush
