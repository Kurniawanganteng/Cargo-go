@extends('layouts.app')

@section('title', 'Shipment Exceptions')

@section('content')
@php
    $severityColors = [
        'LOW' => 'bg-amber-50 text-amber-700 border-amber-200',
        'MEDIUM' => 'bg-orange-50 text-orange-700 border-orange-200',
        'HIGH' => 'bg-rose-50 text-rose-700 border-rose-200',
    ];

    $statusColors = [
        'OPEN' => 'bg-rose-50 text-rose-700 border-rose-200',
        'INVESTIGATING' => 'bg-amber-50 text-amber-700 border-amber-200',
        'RESOLVED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    ];
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Shipment Exceptions</h1>
            <p class="text-sm text-slate-500 mt-1">Active transit exceptions, customs holds, weather delays, and incident records.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                {{ count($exceptions) }} Open Issues
            </span>
        </div>
    </div>

    {{-- Exceptions Table Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/75 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-4 sm:px-6">Shipment #</th>
                        <th class="py-3.5 px-4">Exception Type</th>
                        <th class="py-3.5 px-4">Severity</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Notes & Observations</th>
                        <th class="py-3.5 px-4">Detected At</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($exceptions as $exception)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-4 px-4 sm:px-6 font-mono font-semibold text-slate-900 whitespace-nowrap">
                            @if($exception->shipment)
                            <a href="{{ route('shipments.show', $exception->shipment) }}" class="hover:text-indigo-600 hover:underline">
                                {{ $exception->shipment->shipment_number }}
                            </a>
                            @else
                                <span class="text-slate-400">#{{ $exception->shipment_id }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 font-medium text-slate-900 whitespace-nowrap">
                            {{ $exception->type->label() }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border {{ $severityColors[$exception->severity->value] ?? 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                {{ $exception->severity->value }}
                            </span>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium border {{ $statusColors[$exception->status->value] ?? 'bg-slate-50 text-slate-700 border-slate-200' }}">
                                {{ $exception->status->label() }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-600 max-w-xs truncate">
                            {{ $exception->notes ?? '—' }}
                        </td>
                        <td class="py-4 px-4 font-mono text-xs text-slate-500 whitespace-nowrap">
                            {{ $exception->detected_at ? $exception->detected_at->format('M d, Y · H:i') : $exception->created_at->format('M d, Y · H:i') }}
                        </td>
                        <td class="py-4 px-4 sm:px-6 text-right whitespace-nowrap space-x-2">
                            @if(in_array(auth()->user()->role->value, ['admin', 'operator']) && !$exception->isResolved() && Route::has('exceptions.update'))
                            @if($exception->status->value === 'OPEN')
                            <form method="POST" action="{{ route('exceptions.update', $exception) }}" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="INVESTIGATING">
                                <button type="submit" class="inline-flex items-center text-xs font-semibold text-amber-700 hover:text-amber-900 hover:underline">
                                    Investigate
                                </button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('exceptions.update', $exception) }}" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="RESOLVED">
                                <button type="submit" class="inline-flex items-center text-xs font-semibold text-emerald-700 hover:text-emerald-900 hover:underline">
                                    Resolve
                                </button>
                            </form>
                            @endif
                            @if($exception->shipment)
                            <a href="{{ route('shipments.show', $exception->shipment) }}" class="inline-flex items-center text-xs font-semibold text-slate-700 hover:text-slate-900 hover:underline">
                                View Shipment
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-sm text-slate-500">
                            <div class="inline-flex items-center justify-center h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 mb-3">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="font-medium text-slate-800">No Open Exceptions</p>
                            <p class="text-xs text-slate-500 mt-1">All cargo movements are operating within scheduled parameters.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
