@extends('layouts.app')

@section('title', 'Carriers')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Freight Carriers</h1>
            <p class="text-sm text-slate-500 mt-1">Manage global ocean shipping lines, air cargo fleets, and land freight partners.</p>
        </div>
        @if(auth()->user()->role->value === 'admin')
        <div>
            <a href="{{ route('carriers.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#0F172A] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Carrier
            </a>
        </div>
        @endif
    </div>

    {{-- Carriers Table Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/75 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-4 sm:px-6">Carrier Name</th>
                        <th class="py-3.5 px-4">Code</th>
                        <th class="py-3.5 px-4">Transport Mode</th>
                        <th class="py-3.5 px-4">Contact</th>
                        <th class="py-3.5 px-4">Active Loads</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($carriers as $carrier)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-4 px-4 sm:px-6 font-semibold text-slate-900">
                            <div>{{ $carrier->name }}</div>
                            @if($carrier->description)
                            <div class="text-xs text-slate-500 font-normal mt-0.5 line-clamp-1">{{ $carrier->description }}</div>
                            @endif
                        </td>
                        <td class="py-4 px-4 font-mono font-medium text-slate-700">
                            {{ $carrier->code }}
                        </td>
                        <td class="py-4 px-4 text-slate-700 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                <x-carrier-icon :type="$carrier->type" class="h-3.5 w-3.5 text-slate-600" />
                                <span>{{ $carrier->type?->label() ?? $carrier->type }}</span>
                            </span>
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-600">
                            @if($carrier->contact_email)
                            <div>{{ $carrier->contact_email }}</div>
                            @endif
                            @if($carrier->contact_phone)
                            <div class="text-slate-400 font-mono mt-0.5">{{ $carrier->contact_phone }}</div>
                            @endif
                            @if(!$carrier->contact_email && !$carrier->contact_phone)
                            <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 font-mono text-xs text-slate-700">
                            {{ $carrier->shipments_count ?? ($carrier->shipments ? $carrier->shipments->count() : '0') }} shipments
                        </td>
                        <td class="py-4 px-4">
                            @if($carrier->is_active ?? true)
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
                                <a href="{{ route('carriers.edit', $carrier) }}" class="px-2.5 py-1 rounded-md border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('carriers.destroy', $carrier) }}" class="inline" onsubmit="return confirm('Delete carrier {{ addslashes($carrier->name) }}?');">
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
                        <td colspan="7" class="py-12 text-center text-sm text-slate-500">
                            No freight carriers registered yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($carriers, 'hasPages') && $carriers->hasPages())
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
            {{ $carriers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
