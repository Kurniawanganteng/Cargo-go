@extends('layouts.app')

@section('title', 'Shipments')

@section('content')
@php
    $badgeColors = [
        'CREATED' => 'bg-slate-100 text-slate-700 border-slate-200',
        'BOOKED' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'PICKED_UP' => 'bg-violet-50 text-violet-700 border-violet-200',
        'IN_TRANSIT' => 'bg-sky-50 text-sky-700 border-sky-200',
        'DELIVERED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    ];

    $statuses = \App\Enums\ShipmentStatus::cases();
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    {{ auth()->user()->isCustomer() ? 'My Consignments' : 'Shipments Management' }}
                </h1>
                @if(auth()->user()->isCustomer())
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Customer Portal
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-1">
                {{ auth()->user()->isCustomer() ? 'Track your active cargo deliveries, milestones, and arrival schedules.' : 'Manage, filter, and trace freight cargo across all global transport lanes.' }}
            </p>
        </div>
        @if(in_array(auth()->user()->role->value, ['admin', 'operator']))
        <div>
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#0F172A] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                New Shipment
            </a>
        </div>
        @endif
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <form method="GET" action="{{ route('shipments.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Search --}}
                <div class="lg:col-span-2">
                    <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Search</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                        </div>
                        <input type="text" name="search" id="search" value="{{ $filters['search'] ?? '' }}"
                            placeholder="Shipment number, customer, or carrier..."
                            class="w-full rounded-lg border border-slate-300 pl-9 pr-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    </div>
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                    <select name="status" id="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                        <option value="{{ $status->value }}" {{ ($filters['status'] ?? '') === $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Carrier --}}
                <div>
                    <label for="carrier_id" class="block text-xs font-semibold text-slate-600 mb-1">Carrier</label>
                    <select name="carrier_id" id="carrier_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="">All Carriers</option>
                        @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}" {{ ($filters['carrier_id'] ?? '') == $carrier->id ? 'selected' : '' }}>
                            {{ $carrier->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Origin --}}
                <div>
                    <label for="origin_id" class="block text-xs font-semibold text-slate-600 mb-1">Origin</label>
                    <select name="origin_id" id="origin_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="">All Origins</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ ($filters['origin_id'] ?? '') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->code }})
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Destination --}}
                <div>
                    <label for="destination_id" class="block text-xs font-semibold text-slate-600 mb-1">Destination</label>
                    <select name="destination_id" id="destination_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="">All Destinations</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ ($filters['destination_id'] ?? '') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->code }})
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Date From --}}
                <div>
                    <label for="date_from" class="block text-xs font-semibold text-slate-600 mb-1">Expected From</label>
                    <input type="date" name="date_from" id="date_from" value="{{ $filters['date_from'] ?? '' }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                </div>

                {{-- Date To --}}
                <div>
                    <label for="date_to" class="block text-xs font-semibold text-slate-600 mb-1">Expected To</label>
                    <input type="date" name="date_to" id="date_to" value="{{ $filters['date_to'] ?? '' }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-2 border-t border-slate-100 gap-3">
                <div class="flex items-center gap-3">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_delayed" value="1" {{ !empty($filters['is_delayed']) ? 'checked' : '' }}
                            class="rounded border-slate-300 text-[#0F172A] focus:ring-[#0F172A]">
                        <span class="text-sm font-medium text-slate-700">Delayed Shipments Only</span>
                    </label>
                </div>

                <div class="flex items-center gap-2 self-end">
                    <a href="{{ route('shipments.index') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Reset
                    </a>
                    <button type="submit" class="rounded-lg bg-[#0F172A] px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 transition">
                        Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Shipments Table Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/75 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-4 sm:px-6">Shipment #</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Carrier</th>
                        <th class="py-3.5 px-4">Origin &rarr; Destination</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">ETA</th>
                        <th class="py-3.5 px-4">Schedule</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($shipments as $shipment)
                    <tr class="hover:bg-slate-50/60 transition group cursor-pointer" onclick="window.location='{{ route('shipments.show', $shipment) }}'">
                        <td class="py-4 px-4 sm:px-6 font-mono font-semibold text-slate-900 group-hover:text-indigo-600">
                            {{ $shipment->shipment_number }}
                        </td>
                        <td class="py-4 px-4 text-slate-700">
                            {{ $shipment->customer->name ?? '—' }}
                        </td>
                        <td class="py-4 px-4 text-slate-600">
                            <span class="inline-flex items-center gap-1.5">
                                <x-carrier-icon :type="$shipment->carrier->type" class="h-3.5 w-3.5 text-slate-500" />
                                <span class="font-medium text-slate-800">{{ $shipment->carrier->name ?? '—' }}</span>
                            </span>
                        </td>
                        <td class="py-4 px-4 text-slate-600">
                            <div class="flex items-center gap-1.5 text-xs">
                                <span class="font-semibold text-slate-900">{{ $shipment->origin->code ?? $shipment->origin->city ?? 'Origin' }}</span>
                                <span class="text-slate-400">&rarr;</span>
                                <span class="font-semibold text-slate-900">{{ $shipment->destination->code ?? $shipment->destination->city ?? 'Dest' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-400 truncate max-w-[200px]">
                                {{ $shipment->origin->city ?? '' }} to {{ $shipment->destination->city ?? '' }}
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeColors[$shipment->current_status->value] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                {{ $shipment->current_status->label() }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-mono text-xs text-slate-700">
                            @if($shipment->estimated_arrival)
                                <span>{{ $shipment->estimated_arrival->format('M d, Y') }}</span>
                                <span class="text-slate-400 block text-[11px]">{{ $shipment->estimated_arrival->format('H:i') }}</span>
                            @elseif($shipment->expected_arrival)
                                <span>{{ $shipment->expected_arrival->format('M d, Y') }}</span>
                                <span class="text-slate-400 block text-[11px]">{{ $shipment->expected_arrival->format('H:i') }}</span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            @if($shipment->is_delayed)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                                +{{ $shipment->delay_hours ? round($shipment->delay_hours) . 'h' : 'Delay' }}
                            </span>
                            @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200">
                                On Time
                            </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 sm:px-6 text-right space-x-2" onclick="event.stopPropagation();">
                            <a href="{{ route('shipments.show', $shipment) }}" class="inline-flex items-center text-xs font-semibold text-[#0F172A] hover:underline">
                                View
                            </a>
                            @if(in_array(auth()->user()->role->value, ['admin', 'operator']) && $shipment->isEditable())
                            <a href="{{ route('shipments.edit', $shipment) }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-slate-800 hover:underline">
                                Edit
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-sm text-slate-500">
                            <div class="inline-flex items-center justify-center h-12 w-12 rounded-xl bg-slate-100 text-slate-400 mb-3">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                            </div>
                            <p class="font-medium text-slate-800">No shipments found</p>
                            <p class="text-xs text-slate-500 mt-1">Try adjusting your filters or search terms.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($shipments->hasPages())
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
            {{ $shipments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
