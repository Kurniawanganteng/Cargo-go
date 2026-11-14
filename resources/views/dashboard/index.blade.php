@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $statsData = $statistics ?? $stats ?? [];
    $totalShipments = $statsData['total'] ?? 0;
    $inTransit = $statsData['in_transit'] ?? 0;
    $delivered = $statsData['delivered'] ?? 0;
    $delayed = $statsData['delayed'] ?? 0;
    $openExceptionsCount = $statsData['open_exceptions'] ?? 0;
    $statusCounts = $statsData['by_status'] ?? [];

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

<div class="px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">Real-time overview of active freight, exceptions, and carrier metrics.</p>
        </div>
        <div class="flex items-center gap-3">
            @if(in_array(auth()->user()->role->value, ['admin', 'operator']))
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#0F172A] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                New Shipment
            </a>
            @endif
        </div>
    </div>

    {{-- 5 Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        {{-- Total Shipments --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Shipments</span>
                <div class="h-8 w-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-bold font-mono text-slate-900">{{ number_format($totalShipments) }}</span>
                <span class="text-xs text-slate-400">managed</span>
            </div>
        </div>

        {{-- In Transit --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">In Transit</span>
                <div class="h-8 w-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-bold font-mono text-sky-600">{{ number_format($inTransit) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-sky-50 text-sky-700">active</span>
            </div>
        </div>

        {{-- Delivered --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Delivered</span>
                <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-bold font-mono text-emerald-600">{{ number_format($delivered) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700">completed</span>
            </div>
        </div>

        {{-- Delayed --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Delayed</span>
                <div class="h-8 w-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-bold font-mono text-amber-600">{{ number_format($delayed) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-700">behind ETA</span>
            </div>
        </div>

        {{-- Open Exceptions --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Open Exceptions</span>
                <div class="h-8 w-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl font-bold font-mono text-rose-600">{{ number_format($openExceptionsCount) }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-rose-50 text-rose-700">critical</span>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Doughnut: Shipments by Status --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Shipments by Status</h2>
                    <p class="text-xs text-slate-500">Distribution across active shipment states</p>
                </div>
            </div>
            <div class="relative flex items-center justify-center" style="height: 280px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        {{-- Bar Chart: Shipments by Carrier --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Shipments by Carrier</h2>
                    <p class="text-xs text-slate-500">Carrier volume and allocation</p>
                </div>
            </div>
            <div class="relative" style="height: 280px;">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Two Columns: Recent Shipments & Recent Exceptions --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Recent Shipments (2 cols) --}}
        <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Recent Shipments</h2>
                    <p class="text-xs text-slate-500">Latest active and completed cargo</p>
                </div>
                <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-[#0F172A] hover:underline">
                    View all &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/75 text-xs font-semibold text-slate-600">
                            <th class="py-3 px-4">Shipment #</th>
                            <th class="py-3 px-4">Customer</th>
                            <th class="py-3 px-4">Carrier</th>
                            <th class="py-3 px-4">Route</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Estimated Arrival</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($recentShipments as $shipment)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3 px-4 font-mono font-medium text-slate-900">
                                <a href="{{ route('shipments.show', $shipment) }}" class="text-slate-900 hover:text-indigo-600 hover:underline">
                                    {{ $shipment->shipment_number }}
                                </a>
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                {{ $shipment->customer->name ?? '—' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                <span class="inline-flex items-center gap-1.5">
                                    <span>{{ $shipment->carrier->type?->icon() ?? '📦' }}</span>
                                    <span>{{ $shipment->carrier->name ?? '—' }}</span>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                <div class="flex items-center gap-1.5 text-xs">
                                    <span class="font-medium text-slate-800">{{ $shipment->origin->code ?? $shipment->origin->city ?? '—' }}</span>
                                    <span class="text-slate-400">&rarr;</span>
                                    <span class="font-medium text-slate-800">{{ $shipment->destination->code ?? $shipment->destination->city ?? '—' }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border {{ $badgeColors[$shipment->current_status->value] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                    {{ $shipment->current_status->label() }}
                                </span>
                                @if($shipment->is_delayed)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 ml-1">
                                    Delayed
                                </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-xs text-slate-600">
                                {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('M d, H:i') : ($shipment->expected_arrival ? $shipment->expected_arrival->format('M d, H:i') : '—') }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('shipments.show', $shipment) }}" class="text-xs font-medium text-slate-600 hover:text-slate-900 hover:underline">
                                    View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-sm text-slate-500">
                                No shipments found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Open Exceptions (1 col) --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Open Exceptions</h2>
                    <p class="text-xs text-slate-500">Unresolved logistics incidents</p>
                </div>
                @if(in_array(auth()->user()->role->value, ['admin', 'operator']))
                <a href="{{ route('exceptions.index') }}" class="text-xs font-semibold text-[#0F172A] hover:underline">
                    View all &rarr;
                </a>
                @endif
            </div>

            <div class="p-6 divide-y divide-slate-100 flex-1 overflow-y-auto max-h-[380px]">
                @forelse($openExceptions as $exception)
                <div class="py-3.5 first:pt-0 last:pb-0">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <a href="{{ route('shipments.show', $exception->shipment_id) }}" class="font-mono text-xs font-semibold text-slate-900 hover:underline">
                                {{ $exception->shipment->shipment_number ?? '#' . $exception->shipment_id }}
                            </a>
                            <p class="text-sm font-medium text-slate-800 mt-0.5">
                                {{ $exception->type->label() }}
                            </p>
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold border {{ $severityColors[$exception->severity->value] ?? 'bg-amber-50 text-amber-700 border-amber-200' }}">
                            {{ $exception->severity->value }}
                        </span>
                    </div>
                    @if($exception->notes)
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                        {{ $exception->notes }}
                    </p>
                    @endif
                    <p class="text-[11px] font-mono text-slate-400 mt-1.5">
                        {{ $exception->detected_at ? $exception->detected_at->diffForHumans() : $exception->created_at->diffForHumans() }}
                    </p>
                </div>
                @empty
                <div class="py-12 text-center">
                    <div class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-emerald-50 text-emerald-600 mb-2">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-slate-800">All clear</p>
                    <p class="text-xs text-slate-500 mt-0.5">No open cargo exceptions at this time.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusRaw = @json($statusCounts);
    const carrierRaw = @json($shipmentsByCarrier ?? []);

    // 1. Doughnut Chart: Shipments by Status
    const statusLabels = ['Created', 'Booked', 'Picked Up', 'In Transit', 'Delivered'];
    const statusKeys = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
    const statusValues = statusKeys.map(k => statusRaw[k] || 0);

    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusValues,
                    backgroundColor: [
                        '#94A3B8', // slate (CREATED)
                        '#6366F1', // indigo (BOOKED)
                        '#8B5CF6', // violet (PICKED_UP)
                        '#0EA5E9', // sky (IN_TRANSIT)
                        '#10B981', // emerald (DELIVERED)
                    ],
                    borderWidth: 2,
                    borderColor: '#FFFFFF',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { family: 'Inter', size: 12 },
                            boxWidth: 12,
                            padding: 16
                        }
                    }
                },
                cutout: '68%'
            }
        });
    }

    // 2. Bar Chart: Shipments by Carrier
    const carrierCtx = document.getElementById('carrierChart');
    if (carrierCtx) {
        const carrierLabels = Array.isArray(carrierRaw) ? carrierRaw.map(c => c.carrier || c.name || 'Unknown') : [];
        const carrierCounts = Array.isArray(carrierRaw) ? carrierRaw.map(c => c.count || 0) : [];

        new Chart(carrierCtx, {
            type: 'bar',
            data: {
                labels: carrierLabels.length > 0 ? carrierLabels : ['No Carrier Data'],
                datasets: [{
                    label: 'Active Shipments',
                    data: carrierCounts.length > 0 ? carrierCounts : [0],
                    backgroundColor: '#0F172A',
                    borderRadius: 6,
                    maxBarThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 12 }, color: '#64748B' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: { family: 'JetBrains Mono', size: 11 },
                            color: '#64748B'
                        },
                        grid: { color: '#F1F5F9' }
                    }
                }
            }
        });
    }
});
</script>
@endpush
