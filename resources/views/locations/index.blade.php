@extends('layouts.app')

@section('title', 'Locations')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Locations & Hubs</h1>
            <p class="text-sm text-slate-500 mt-1">Seaports, air freight terminals, container depots, and inland waypoints.</p>
        </div>
        @if(auth()->user()->role->value === 'admin')
        <div>
            <a href="{{ route('locations.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#0F172A] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Location
            </a>
        </div>
        @endif
    </div>

    {{-- Locations Table Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/75 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-4 sm:px-6">Location Name</th>
                        <th class="py-3.5 px-4">Code</th>
                        <th class="py-3.5 px-4">City</th>
                        <th class="py-3.5 px-4">Country</th>
                        <th class="py-3.5 px-4">Coordinates</th>
                        <th class="py-3.5 px-4">Hub Type</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($locations as $loc)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-4 px-4 sm:px-6 font-semibold text-slate-900">
                            {{ $loc->name }}
                        </td>
                        <td class="py-4 px-4 font-mono font-medium text-slate-700">
                            {{ $loc->code }}
                        </td>
                        <td class="py-4 px-4 text-slate-700">
                            {{ $loc->city }}
                        </td>
                        <td class="py-4 px-4 text-slate-600">
                            {{ $loc->country }}
                        </td>
                        <td class="py-4 px-4 font-mono text-xs text-slate-600 whitespace-nowrap">
                            {{ number_format($loc->latitude, 4) }}, {{ number_format($loc->longitude, 4) }}
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                {{ ucfirst($loc->type ?? 'Hub') }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            @if($loc->is_active ?? true)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Active
                            </span>
                            @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                Inactive
                            </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 sm:px-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('locations.edit', $loc) }}" class="px-2.5 py-1 rounded-md border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('locations.destroy', $loc) }}" class="inline" onsubmit="return confirm('Delete location {{ addslashes($loc->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-md border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-sm text-slate-500">
                            No logistics nodes registered yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($locations, 'hasPages') && $locations->hasPages())
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
            {{ $locations->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
