@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>
    #distribution-map {
        height: 520px;
        width: 100%;
        border-radius: 0.75rem;
        z-index: 1;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 0.75rem;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15), 0 8px 10px -6px rgba(15, 23, 42, 0.1);
        border: 1px solid #E2E8F0;
        padding: 0;
    }
    .leaflet-popup-content {
        margin: 0;
        line-height: 1.4;
    }
    .pulse-beacon {
        box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.7);
        animation: pulse-ring 2s infinite cubic-bezier(0.4, 0, 0.6, 1);
    }
    .pulse-delayed {
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
        animation: pulse-ring-amber 2s infinite cubic-bezier(0.4, 0, 0.6, 1);
    }
    @keyframes pulse-ring {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(56, 189, 248, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
    }
    @keyframes pulse-ring-amber {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }
</style>
@endpush

@section('content')
@php
    $statsData = $stats ?? $statistics ?? [];
    $totalShipments = $statsData['total'] ?? 0;
    $inTransit = $statsData['in_transit'] ?? 0;
    $delivered = $statsData['delivered'] ?? 0;
    $delayed = $statsData['delayed'] ?? 0;
    $openExceptionsCount = $statsData['open_exceptions'] ?? 0;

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
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-7 space-y-7 max-w-7xl mx-auto">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-xl font-bold tracking-tight text-[#0F172A]">
                    @if(auth()->user()->isCustomer())
                        Customer Consignment Portal
                    @elseif(auth()->user()->isOperator())
                        Logistics Operations Console
                    @else
                        Operations Dashboard
                    @endif
                </h1>
                @if(auth()->user()->isCustomer())
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Customer View
                    </span>
                @elseif(auth()->user()->isOperator())
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                        Operator View
                    </span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Admin View
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-0.5">
                @if(auth()->user()->isCustomer())
                    Real-time status, route maps, and delivery telemetry for {{ auth()->user()->name }}.
                @elseif(auth()->user()->isOperator())
                    Consignment management, milestone tracking, and exception resolution.
                @else
                    Multi-modal fleet distribution, route telemetry, and system-wide monitoring.
                @endif
            </p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 text-xs text-slate-500 bg-white border border-slate-200 rounded-lg px-3 py-2 shadow-2xs">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="font-mono text-slate-700 font-medium">Live</span>
                <span class="text-slate-400 font-mono">UTC {{ now('UTC')->format('H:i') }}</span>
            </div>
            @if(in_array(auth()->user()->role->value, ['admin', 'operator']))
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#0F172A] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                New Shipment
            </a>
            @endif
        </div>
    </div>

    {{-- 5 High-Impact KPI Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        {{-- Total Shipments --}}
        <div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ auth()->user()->isCustomer() ? 'My Consignments' : 'Total Fleet' }}</span>
                <span class="h-8 w-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center">
                    <svg class="h-4 w-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0h-16.5m16.5 0h.01M3.75 7.5L5.625 3.75h12.75L20.25 7.5" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-3xl font-bold font-mono text-[#0F172A]">{{ number_format($totalShipments) }}</span>
                <span class="text-xs font-mono text-slate-400">consignments</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-400 flex items-center gap-1">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                <span>{{ auth()->user()->isCustomer() ? 'Total shipments under your account' : 'Active cargo under tracking' }}</span>
            </div>
        </div>

        {{-- In Transit --}}
        <div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">In Transit</span>
                <span class="h-8 w-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="h-4 w-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21V3m0 0a3 3 0 100-6 3 3 0 000 6zm-7 6h14" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-3xl font-bold font-mono text-sky-600">{{ number_format($inTransit) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                    voyaging
                </span>
            </div>
            <div class="mt-2 text-[11px] text-sky-600 flex items-center gap-1">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                <span>Active maritime & air routes</span>
            </div>
        </div>

        {{-- Delivered --}}
        <div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Delivered</span>
                <span class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-3xl font-bold font-mono text-emerald-600">{{ number_format($delivered) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    cleared
                </span>
            </div>
            <div class="mt-2 text-[11px] text-emerald-600 flex items-center gap-1">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                <span>Safely discharged at destination</span>
            </div>
        </div>

        {{-- Delayed --}}
        <div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Delayed</span>
                <span class="h-8 w-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-3xl font-bold font-mono text-amber-600">{{ number_format($delayed) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                    behind ETA
                </span>
            </div>
            <div class="mt-2 text-[11px] text-amber-600 flex items-center gap-1">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                <span>Subject to threshold classification</span>
            </div>
        </div>

        {{-- Open Exceptions --}}
        <div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Exceptions</span>
                <span class="h-8 w-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-3xl font-bold font-mono text-rose-600">{{ number_format($openExceptionsCount) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                    action req.
                </span>
            </div>
            <div class="mt-2 text-[11px] text-rose-600 flex items-center gap-1">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-rose-500 animate-ping"></span>
                <span>Active customs / weather incidents</span>
            </div>
        </div>
    </div>

    {{-- Operational SLA & Performance Rates Ribbon --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-slate-50/70 p-4 rounded-xl border border-slate-200 text-xs">
        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-slate-200/80 shadow-sm">
            <div>
                <span class="text-slate-400 uppercase tracking-wider font-semibold text-[10px] block">On-Time Performance Rate</span>
                <strong class="text-emerald-700 font-mono text-base">{{ $statsData['on_time_rate'] ?? 100 }}%</strong>
                <span class="text-slate-400 text-[10px] ml-1">within SLA</span>
            </div>
            <div class="w-16 bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ min(100, $statsData['on_time_rate'] ?? 100) }}%"></div>
            </div>
        </div>

        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-slate-200/80 shadow-sm">
            <div>
                <span class="text-slate-400 uppercase tracking-wider font-semibold text-[10px] block">Fleet Delay Rate</span>
                <strong class="text-amber-700 font-mono text-base">{{ $statsData['delay_rate'] ?? 0 }}%</strong>
                <span class="text-slate-400 text-[10px] ml-1">exceeding expected</span>
            </div>
            <div class="w-16 bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-amber-500 h-2 rounded-full" style="width: {{ min(100, $statsData['delay_rate'] ?? 0) }}%"></div>
            </div>
        </div>

        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-slate-200/80 shadow-sm">
            <div>
                <span class="text-slate-400 uppercase tracking-wider font-semibold text-[10px] block">Average Delay Duration</span>
                <strong class="text-slate-900 font-mono text-base">{{ $statsData['avg_delay_hours'] ?? 0 }} hrs</strong>
                <span class="text-slate-400 text-[10px] ml-1">per delayed cargo</span>
            </div>
            @if(in_array(auth()->user()->role->value, ['admin']))
            <a href="{{ route('settings.index') }}" class="text-[11px] font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded transition" title="Adjust group delay thresholds">
                Rules &rarr;
            </a>
            @endif
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- CENTERPIECE: GLOBAL FLEET DISTRIBUTION & LIVE ROUTE TELEMETRY MAP        --}}
    {{-- ========================================================================= --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        {{-- Map Toolbar --}}
        <div class="p-5 border-b border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-slate-50/50">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold text-slate-900 tracking-tight">Global Fleet Distribution & Active Routes Map</h2>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-900 text-white font-mono">
                        Live Telemetry
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Real-time global geographic distribution of active consignments, origin-destination corridors, and carrier nodes.
                </p>
            </div>

            {{-- Filter Pills for Map --}}
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="filterMapRoutes('all')" id="filter-btn-all"
                        class="map-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-[#0F172A] text-white transition shadow-sm">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21V3m0 0a3 3 0 100-6 3 3 0 000 6zm-7 6h14" />
                    </svg>
                    All Corridors
                </button>
                <button type="button" onclick="filterMapRoutes('SEA')" id="filter-btn-SEA"
                        class="map-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                    <x-carrier-icon type="SEA" class="h-3.5 w-3.5 text-slate-500" />
                    Ocean Freight
                </button>
                <button type="button" onclick="filterMapRoutes('AIR')" id="filter-btn-AIR"
                        class="map-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                    <x-carrier-icon type="AIR" class="h-3.5 w-3.5 text-slate-500" />
                    Air Cargo
                </button>
                <button type="button" onclick="filterMapRoutes('LAND')" id="filter-btn-LAND"
                        class="map-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                    <x-carrier-icon type="LAND" class="h-3.5 w-3.5 text-slate-500" />
                    Overland
                </button>
                <button type="button" onclick="filterMapRoutes('DELAYED')" id="filter-btn-DELAYED"
                        class="map-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-amber-300 text-amber-700 hover:bg-amber-50 transition">
                    <svg class="h-3.5 w-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Delayed Only
                </button>
                <button type="button" onclick="resetMapView()" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition" title="Center Map Globally">
                    Reset View
                </button>
            </div>
        </div>

        {{-- Map Canvas --}}
        <div class="relative bg-slate-100">
            <div id="distribution-map"></div>

            {{-- Map Legend Overlay --}}
            <div class="absolute bottom-4 left-4 z-[400] bg-white/95 backdrop-blur-sm p-3 rounded-xl border border-slate-200 shadow-lg text-[11px] text-slate-700 space-y-1.5 max-w-xs hidden sm:block">
                <span class="font-bold text-slate-900 uppercase tracking-wider block text-[10px]">Map Legend</span>
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-emerald-500 border border-white"></span>
                    <span>Origin Port / Airport Node</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-rose-500 border border-white"></span>
                    <span>Destination Discharging Terminal</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-sky-500 border border-white"></span>
                    <span>Active Vessel / Plane / Truck</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-0.5 border-t-2 border-dashed border-[#0284C7] inline-block"></span>
                    <span>Ocean Sea Lane (SEA)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-0.5 border-t-2 border-dotted border-[#0EA5E9] inline-block"></span>
                    <span>Great-Circle Air Route (AIR)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-0.5 bg-indigo-600 inline-block"></span>
                    <span>Overland Freight Corridor (LAND)</span>
                </div>
            </div>
        </div>

        {{-- Map Status Footnote --}}
        <div class="px-5 py-3 bg-white border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between text-xs text-slate-500 gap-2">
            <div>
                Showing <strong class="text-slate-800 font-mono" id="visible-routes-count">{{ count($distributionMapShipments ?? []) }}</strong> active international freight lanes across transpacific, Europe, and Asian corridors.
            </div>
            <div class="text-slate-400 font-mono text-[11px]">
                OpenStreetMap &copy; Cartographic Telemetry
            </div>
        </div>
    </div>

    {{-- Two Graphical Analytics Charts (Side by Side) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Doughnut: Shipments by Status --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Shipments by Status</h2>
                    <p class="text-xs text-slate-500">Distribution across discrete lifecycle stages</p>
                </div>
                <span class="text-xs font-mono bg-slate-100 px-2 py-0.5 rounded text-slate-600">State Breakdown</span>
            </div>
            <div class="relative flex items-center justify-center" style="height: 270px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        {{-- Bar Chart: Shipments by Carrier --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Carrier Volume Allocation</h2>
                    <p class="text-xs text-slate-500">Consignment distribution across transport partners</p>
                </div>
                <span class="text-xs font-mono bg-slate-100 px-2 py-0.5 rounded text-slate-600">Capacity Share</span>
            </div>
            <div class="relative" style="height: 270px;">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Two Columns: Recent Shipments Ledger & Incident Center --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Recent Shipments (2 cols) --}}
        <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/50">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Recent Consignment Ledger</h2>
                    <p class="text-xs text-slate-500">Active and recently completed global waybills</p>
                </div>
                <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-[#0F172A] hover:underline">
                    View Complete Directory &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/75 text-xs font-semibold text-slate-600">
                            <th class="py-3 px-4">Waybill Number</th>
                            <th class="py-3 px-4">Customer</th>
                            <th class="py-3 px-4">Carrier</th>
                            <th class="py-3 px-4">Routing Corridor</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Estimated Arrival</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($recentShipments as $shipment)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-mono font-medium text-slate-900">
                                <a href="{{ route('shipments.show', $shipment) }}" class="text-[#0F172A] hover:underline font-bold">
                                    {{ $shipment->shipment_number }}
                                </a>
                            </td>
                            <td class="py-3 px-4 text-slate-700 text-xs">
                                {{ $shipment->customer->name ?? '—' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600 text-xs">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-carrier-icon :type="$shipment->carrier->type" class="h-3.5 w-3.5 text-slate-500" />
                                    <span class="font-medium text-slate-800">{{ $shipment->carrier->name ?? '—' }}</span>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                <div class="flex items-center gap-1.5 text-xs font-mono">
                                    <span class="font-semibold text-slate-800 bg-slate-100 px-1.5 py-0.5 rounded">{{ $shipment->origin->code ?? 'ORG' }}</span>
                                    <span class="text-slate-400">&rarr;</span>
                                    <span class="font-semibold text-slate-800 bg-slate-100 px-1.5 py-0.5 rounded">{{ $shipment->destination->code ?? 'DST' }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium border {{ $badgeColors[$shipment->current_status->value] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                    {{ $shipment->current_status->label() }}
                                </span>
                                @if($shipment->is_delayed)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 ml-1">
                                    +{{ (int)$shipment->delay_hours }}h
                                </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-600">
                                {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('M d, H:i') : ($shipment->expected_arrival ? $shipment->expected_arrival->format('M d, H:i') : '—') }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('shipments.show', $shipment) }}" class="text-xs font-semibold text-[#0F172A] hover:underline">
                                    Inspect &rarr;
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-sm text-slate-500">
                                No shipments found in active registry.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Open Exceptions Incident Center (1 col) --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/50">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Incident Center</h2>
                    <p class="text-xs text-slate-500">Active disruptions requiring operational review</p>
                </div>
                @if(in_array(auth()->user()->role->value, ['admin', 'operator']))
                <a href="{{ route('exceptions.index') }}" class="text-xs font-semibold text-rose-600 hover:underline">
                    Manage all &rarr;
                </a>
                @endif
            </div>

            <div class="p-6 flex-1 overflow-y-auto space-y-3">
                @forelse($openExceptions as $exception)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-slate-50 transition">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $severityColors[$exception->severity->value] ?? 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                {{ $exception->severity->value }}
                            </span>
                            <span class="font-semibold text-xs text-slate-900">{{ $exception->type->label() }}</span>
                        </div>
                        <span class="text-[10px] font-mono text-slate-400">
                            {{ $exception->detected_at ? $exception->detected_at->diffForHumans() : '' }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-600 mt-2 line-clamp-2">
                        {{ $exception->notes }}
                    </p>

                    <div class="mt-3 pt-2 border-t border-slate-200/60 flex items-center justify-between text-xs">
                        <a href="{{ route('shipments.show', $exception->shipment_id) }}" class="font-mono text-slate-700 hover:underline text-[11px] font-semibold">
                            {{ $exception->shipment->shipment_number ?? 'Shipment #' . $exception->shipment_id }}
                        </a>
                        <span class="text-[10px] font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                            {{ $exception->status->label() }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="py-12 text-center text-xs text-slate-400 flex flex-col items-center justify-center">
                    <div class="h-10 w-10 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 mb-2">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </div>
                    <p class="font-semibold text-slate-800 text-sm">No Active Freight Exceptions</p>
                    <p class="text-slate-400 mt-1 max-w-xs">All active cargo movements are operating within designated schedule tolerances.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Leaflet Map & Chart.js CDN --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let distributionMap = null;
let mapLayersGroup = null;
const allMapShipments = @json($distributionMapShipments ?? []);

document.addEventListener('DOMContentLoaded', function() {
    initDistributionMap();
    initAnalyticsCharts();
});

// =========================================================================
// 1. GLOBAL FLEET DISTRIBUTION MAP INITIALIZATION
// =========================================================================
function initDistributionMap() {
    const mapContainer = document.getElementById('distribution-map');
    if (!mapContainer) return;

    // Center on international shipping median (approx Singapore / Indian Ocean)
    distributionMap = L.map('distribution-map', {
        worldCopyJump: true,
        minZoom: 2,
        maxZoom: 18,
    }).setView([20, 40], 2);

    // High quality OpenStreetMap cartography
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(distributionMap);

    mapLayersGroup = L.featureGroup().addTo(distributionMap);

    renderShipmentsOnMap(allMapShipments);

    // Invalidate size on window resize
    setTimeout(() => {
        distributionMap.invalidateSize();
    }, 250);
}

function unwrapLng(lng, refLng) {
    let val = parseFloat(lng);
    while (val - refLng > 180) val -= 360;
    while (val - refLng < -180) val += 360;
    return val;
}

function renderShipmentsOnMap(shipments) {
    if (!mapLayersGroup) return;
    mapLayersGroup.clearLayers();

    const bounds = [];

    shipments.forEach(function(s) {
        if (!s.origin || !s.destination) return;

        const origLat = parseFloat(s.origin.lat);
        const origLng = parseFloat(s.origin.lng);

        // Use mode-aware precomputed route_points (SEA ocean lanes, AIR great-circle, LAND highways)
        let routePoints = [];
        if (s.route_points && s.route_points.length >= 2) {
            routePoints = s.route_points.map(pt => [parseFloat(pt.lat), parseFloat(pt.lng)]);
            routePoints.forEach(pt => bounds.push(pt));
        } else {
            routePoints = [[origLat, origLng]];
            bounds.push([origLat, origLng]);
            let prevLng = origLng;
            if (s.waypoints && s.waypoints.length > 0) {
                s.waypoints.forEach(wp => {
                    const wpLat = parseFloat(wp.lat);
                    const wpLng = unwrapLng(wp.lng, prevLng);
                    routePoints.push([wpLat, wpLng]);
                    bounds.push([wpLat, wpLng]);
                    prevLng = wpLng;
                });
            }
            const fallbackDestLat = parseFloat(s.destination.lat);
            const fallbackDestLng = unwrapLng(s.destination.lng, prevLng);
            routePoints.push([fallbackDestLat, fallbackDestLng]);
            bounds.push([fallbackDestLat, fallbackDestLng]);
        }

        const destCoord = routePoints[routePoints.length - 1];
        const destLat = destCoord[0];
        const destLng = destCoord[1];

        // Origin Marker (Green)
        const originMarker = L.circleMarker([origLat, origLng], {
            radius: 6,
            fillColor: '#10B981',
            color: '#FFFFFF',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.9
        }).addTo(mapLayersGroup);
        originMarker.bindPopup(`
            <div class="p-3 text-xs" style="font-family:Inter,sans-serif">
                <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block">Origin Node</span>
                <strong class="text-slate-900 text-sm block mt-0.5">${s.origin.name} (${s.origin.code})</strong>
                <span class="text-slate-500">${s.origin.city}, ${s.origin.country}</span>
            </div>
        `);

        // Destination Marker (Red) placed at unwrapped route end coordinate
        const destMarker = L.circleMarker([destLat, destLng], {
            radius: 6,
            fillColor: '#EF4444',
            color: '#FFFFFF',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.9
        }).addTo(mapLayersGroup);
        destMarker.bindPopup(`
            <div class="p-3 text-xs" style="font-family:Inter,sans-serif">
                <span class="text-[10px] font-bold text-rose-600 uppercase tracking-wider block">Destination Terminal</span>
                <strong class="text-slate-900 text-sm block mt-0.5">${s.destination.name} (${s.destination.code})</strong>
                <span class="text-slate-500">${s.destination.city}, ${s.destination.country}</span>
            </div>
        `);

        // Mode-aware Route Polyline (SEA ocean lanes, AIR flight arcs, LAND highways)
        const modeColors = {
            SEA: '#0284C7',
            AIR: '#0EA5E9',
            LAND: '#4F46E5'
        };
        const lineColor = s.is_delayed ? '#F59E0B' : (s.status === 'DELIVERED' ? '#10B981' : (modeColors[s.carrier_type] || '#0F172A'));
        const lineDash = s.carrier_type === 'AIR' ? '4, 6' : (s.carrier_type === 'LAND' || s.status === 'DELIVERED' ? null : '7, 5');

        L.polyline(routePoints, {
            color: lineColor,
            weight: s.carrier_type === 'LAND' ? 3 : 2.5,
            opacity: 0.8,
            dashArray: lineDash
        }).addTo(mapLayersGroup);

        // Vessel / Aircraft / Truck Current Telemetry Marker
        if (s.current && s.current.lat && s.current.lng) {
            const curLat = parseFloat(s.current.lat);
            const curLng = unwrapLng(s.current.lng, origLng);
            bounds.push([curLat, curLng]);

            // Distinct vector icon for Sea (Ship) vs Air (Plane) vs Land (Truck)
            let vehicleSvg;
            if (s.carrier_type === 'AIR') {
                vehicleSvg = `<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>`;
            } else if (s.carrier_type === 'LAND') {
                vehicleSvg = `<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>`;
            } else {
                vehicleSvg = `<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;"><path d="M2 20a2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 1 2 1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1"/><path d="M4 18L2.5 13h19l-1.5 5H4z"/><path d="M6 13V8h12v5"/><path d="M9 8V5h6v3"/></svg>`;
            }

            const markerBg = s.is_delayed ? '#B45309' : '#0F172A';
            const markerBorder = s.is_delayed ? '#F59E0B' : '#38BDF8';
            const pulseClass = (s.status === 'IN_TRANSIT') ? (s.is_delayed ? 'pulse-delayed' : 'pulse-beacon') : '';

            const markerHtml = `
                <div class="${pulseClass}" style="background:${markerBg};color:white;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(15,23,42,0.35);border:2px solid ${markerBorder};">
                    ${vehicleSvg}
                </div>
            `;
            const vesselIcon = L.divIcon({
                className: 'vessel-marker-icon',
                html: markerHtml,
                iconSize: [28, 28],
                iconAnchor: [14, 14]
            });

            const vesselMarker = L.marker([curLat, curLng], { icon: vesselIcon }).addTo(mapLayersGroup);

            const delayBadge = s.is_delayed
                ? `<span style="background:#FEF3C7;color:#B45309;padding:2px 6px;border-radius:4px;font-weight:700;font-size:10px;">DELAYED +${Math.round(s.delay_hours || 0)}h</span>`
                : `<span style="background:#E0F2FE;color:#0369A1;padding:2px 6px;border-radius:4px;font-weight:600;font-size:10px;">ON SCHEDULE</span>`;

            vesselMarker.bindPopup(`
                <div style="padding:14px;font-family:Inter,sans-serif;min-width:230px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                        <span style="font-family:JetBrains Mono,monospace;font-size:12px;font-weight:700;color:#0F172A;">${s.number}</span>
                        ${delayBadge}
                    </div>
                    <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#475569;margin-bottom:8px;">
                        <span style="display:inline-block;padding:1px 5px;background:#F1F5F9;border:1px solid #CBD5E1;border-radius:3px;font-family:JetBrains Mono,monospace;font-size:10px;font-weight:700;color:#0F172A;">${s.carrier_code || s.carrier_type}</span>
                        <strong>${s.carrier}</strong>
                        <span style="color:#94A3B8;">&bull;</span>
                        <span>${s.customer}</span>
                    </div>
                    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:6px;padding:6px 8px;font-size:11px;margin-bottom:10px;">
                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#64748B;">Origin:</span>
                            <strong style="color:#0F172A;">${s.origin.code} (${s.origin.city})</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-top:2px;">
                            <span style="color:#64748B;">Destination:</span>
                            <strong style="color:#0F172A;">${s.destination.code} (${s.destination.city})</strong>
                        </div>
                    </div>
                    <a href="${s.url}" style="display:block;text-align:center;background:#0F172A;color:white;font-weight:600;font-size:11px;padding:6px 10px;border-radius:6px;text-decoration:none;">
                        Open Detailed Route Telemetry &rarr;
                    </a>
                </div>
            `);
        }
    });

    if (bounds.length > 0) {
        distributionMap.fitBounds(bounds, { padding: [50, 50], maxZoom: 5 });
    }
}

// Map filter triggers
function filterMapRoutes(type) {
    document.querySelectorAll('.map-filter-btn').forEach(btn => {
        btn.classList.remove('bg-[#0F172A]', 'text-white');
        btn.classList.add('bg-white', 'text-slate-700');
    });

    const activeBtn = document.getElementById('filter-btn-' + type);
    if (activeBtn) {
        activeBtn.classList.remove('bg-white', 'text-slate-700');
        activeBtn.classList.add('bg-[#0F172A]', 'text-white');
    }

    let filtered = allMapShipments;
    if (type === 'SEA') {
        filtered = allMapShipments.filter(s => s.carrier_type === 'SEA');
    } else if (type === 'AIR') {
        filtered = allMapShipments.filter(s => s.carrier_type === 'AIR');
    } else if (type === 'LAND') {
        filtered = allMapShipments.filter(s => s.carrier_type === 'LAND');
    } else if (type === 'DELAYED') {
        filtered = allMapShipments.filter(s => s.is_delayed === true);
    }

    document.getElementById('visible-routes-count').innerText = filtered.length;
    renderShipmentsOnMap(filtered);
}

function resetMapView() {
    distributionMap.setView([20, 40], 2);
}

// =========================================================================
// 2. CHART.JS ANALYTICS INITIALIZATION
// =========================================================================
function initAnalyticsCharts() {
    const rawStatusCounts = @json($stats['by_status'] ?? []);
    const carrierData = @json($shipmentsByCarrier ?? []);

    // 1. Status Chart
    const statusLabels = ['Created', 'Booked', 'Picked Up', 'In Transit', 'Delivered'];
    const statusKeys = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
    const statusValues = statusKeys.map(k => rawStatusCounts[k] || 0);

    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusValues,
                    backgroundColor: [
                        '#94A3B8', // Created (Slate)
                        '#6366F1', // Booked (Indigo)
                        '#8B5CF6', // Picked Up (Violet)
                        '#0284C7', // In Transit (Sky Blue)
                        '#10B981', // Delivered (Emerald)
                    ],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            font: { family: 'Inter', size: 11 },
                            boxWidth: 12,
                            padding: 12
                        }
                    }
                },
                cutout: '68%'
            }
        });
    }

    // 2. Carrier Chart
    const carrierCtx = document.getElementById('carrierChart');
    if (carrierCtx) {
        const cLabels = carrierData.map(c => c.carrier || 'Unknown');
        const cValues = carrierData.map(c => c.count || 0);

        new Chart(carrierCtx, {
            type: 'bar',
            data: {
                labels: cLabels,
                datasets: [{
                    label: 'Active Consignments',
                    data: cValues,
                    backgroundColor: '#0F172A',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { family: 'JetBrains Mono', size: 10 } },
                        grid: { color: '#F1F5F9' }
                    },
                    x: {
                        ticks: { font: { family: 'Inter', size: 10 } },
                        grid: { display: false }
                    }
                }
            }
        });
    }
}
</script>
@endpush
