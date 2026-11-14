@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Audit Logs</h1>
            <p class="text-sm text-slate-500 mt-1">Immutable traceability ledger of system transactions, state changes, and security operations.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                {{ method_exists($logs, 'total') ? $logs->total() : count($logs) }} Records
            </span>
        </div>
    </div>

    {{-- Audit Logs Table Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/75 text-xs font-semibold text-slate-600">
                        <th class="py-3.5 px-4 sm:px-6">Timestamp</th>
                        <th class="py-3.5 px-4">User</th>
                        <th class="py-3.5 px-4">Action</th>
                        <th class="py-3.5 px-4">Target Entity</th>
                        <th class="py-3.5 px-4">IP Address</th>
                        <th class="py-3.5 px-4 sm:px-6">Payload / Changes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/60 transition align-top">
                        <td class="py-4 px-4 sm:px-6 font-mono text-xs text-slate-600 whitespace-nowrap">
                            {{ $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '—' }}
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="font-medium text-slate-900">{{ $log->user->name ?? 'System' }}</span>
                            @if($log->user)
                            <span class="text-[11px] text-slate-400 block font-mono">{{ $log->user->email }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            @php
                                $actionColors = [
                                    'created' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'updated' => 'bg-sky-50 text-sky-700 border-sky-200',
                                    'status_changed' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'deleted' => 'bg-rose-50 text-rose-700 border-rose-200',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-medium border {{ $actionColors[$log->action] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-xs font-mono text-slate-800 whitespace-nowrap">
                            <span class="font-semibold text-slate-900">{{ class_basename($log->auditable_type) }}</span>
                            <span class="text-slate-400">#{{ $log->auditable_id }}</span>
                        </td>
                        <td class="py-4 px-4 font-mono text-xs text-slate-500 whitespace-nowrap">
                            {{ $log->ip_address ?? '—' }}
                        </td>
                        <td class="py-4 px-4 sm:px-6">
                            @if(!empty($log->new_values) || !empty($log->old_values))
                            <details class="group">
                                <summary class="cursor-pointer text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1 select-none">
                                    <span>Inspect Payload</span>
                                    <svg class="h-3.5 w-3.5 transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </summary>
                                <div class="mt-2 p-3 rounded-lg bg-slate-900 text-slate-100 text-[11px] font-mono overflow-x-auto max-w-md max-h-48 space-y-2">
                                    @if(!empty($log->old_values))
                                    <div>
                                        <span class="text-rose-400 font-bold block mb-1">Before:</span>
                                        <pre class="whitespace-pre-wrap">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </div>
                                    @endif
                                    @if(!empty($log->new_values))
                                    <div>
                                        <span class="text-emerald-400 font-bold block mb-1">After:</span>
                                        <pre class="whitespace-pre-wrap">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </div>
                                    @endif
                                </div>
                            </details>
                            @else
                            <span class="text-xs text-slate-400 italic">No delta</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-sm text-slate-500">
                            No audit log events recorded.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($logs, 'hasPages') && $logs->hasPages())
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
