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
                            @php
                                $oldPayload = is_string($log->old_values) ? json_decode($log->old_values, true) : $log->old_values;
                                $newPayload = is_string($log->new_values) ? json_decode($log->new_values, true) : $log->new_values;
                                $hasPayload = !empty($oldPayload) || !empty($newPayload);
                                $payloadMeta = [
                                    'id' => $log->id,
                                    'action' => $log->action,
                                    'entity' => class_basename($log->auditable_type) . ' #' . $log->auditable_id,
                                    'user' => $log->user->name ?? 'System',
                                    'email' => $log->user->email ?? null,
                                    'ip' => $log->ip_address ?? '—',
                                    'timestamp' => $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '—',
                                    'old_values' => $oldPayload,
                                    'new_values' => $newPayload,
                                ];
                                $fieldCount = count(array_unique(array_merge(
                                    is_array($oldPayload) ? array_keys($oldPayload) : [],
                                    is_array($newPayload) ? array_keys($newPayload) : []
                                )));
                            @endphp
                            @if($hasPayload)
                            <div class="flex items-center gap-2">
                                <button type="button"
                                        onclick="openAuditPayloadModal({{ $log->id }})"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition shadow-xs cursor-pointer">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                                    </svg>
                                    <span>Inspect Payload</span>
                                </button>
                                <span class="text-[11px] font-mono text-slate-400">{{ $fieldCount }} {{ $fieldCount === 1 ? 'field' : 'fields' }}</span>
                            </div>
                            <script type="application/json" id="audit-payload-{{ $log->id }}">@json($payloadMeta)</script>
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

{{-- Payload Inspector Modal --}}
<div id="audit-payload-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" aria-labelledby="audit-modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeAuditPayloadModal()"></div>
    <div class="relative w-full max-w-4xl max-h-[calc(100vh-2rem)] sm:max-h-[calc(100vh-3rem)] flex flex-col rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden z-10">
        {{-- Modal Header --}}
        <div class="shrink-0 px-5 sm:px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-start sm:items-center justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 id="audit-modal-title" class="text-base font-bold text-slate-900">Audit Payload Inspector</h3>
                    <span id="audit-modal-action" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-semibold bg-slate-200 text-slate-800"></span>
                </div>
                <p id="audit-modal-meta" class="text-xs font-mono text-slate-500 mt-1 break-words"></p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="copyAuditPayloadJson()" id="audit-copy-btn"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100 transition cursor-pointer whitespace-nowrap shrink-0">
                    Copy JSON
                </button>
                <button type="button" onclick="closeAuditPayloadModal()"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 transition cursor-pointer shrink-0" aria-label="Close modal">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Modal Body (single clean scroll area) --}}
        <div class="flex-1 min-h-0 overflow-y-auto p-5 sm:p-6 space-y-5">
            {{-- Field Diff Table --}}
            <div id="audit-diff-section" class="space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Field Changes Summary</h4>
                <div class="rounded-xl border border-slate-200 overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                                <th class="py-2.5 px-3">Field</th>
                                <th class="py-2.5 px-3">Before</th>
                                <th class="py-2.5 px-3">After</th>
                            </tr>
                        </thead>
                        <tbody id="audit-diff-tbody" class="divide-y divide-slate-100 font-mono"></tbody>
                    </table>
                </div>
            </div>

            {{-- Raw JSON Before / After --}}
            <div id="audit-json-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div id="audit-old-wrap" class="space-y-1.5 min-w-0">
                    <span class="text-xs font-bold text-rose-600 uppercase tracking-wider block">Before (Old Values)</span>
                    <pre id="audit-old-json" class="p-3.5 rounded-xl bg-slate-900 text-slate-100 text-[11px] font-mono overflow-x-auto whitespace-pre-wrap break-words"></pre>
                </div>
                <div id="audit-new-wrap" class="space-y-1.5 min-w-0">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider block">After (New Values)</span>
                    <pre id="audit-new-json" class="p-3.5 rounded-xl bg-slate-900 text-slate-100 text-[11px] font-mono overflow-x-auto whitespace-pre-wrap break-words"></pre>
                </div>
            </div>
        </div>

        {{-- Modal Footer --}}
        <div class="shrink-0 px-5 sm:px-6 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-end">
            <button type="button" onclick="closeAuditPayloadModal()"
                    class="px-4 py-1.5 rounded-lg bg-[#0F172A] text-white text-xs font-semibold hover:bg-slate-800 transition cursor-pointer">
                Close
            </button>
        </div>
    </div>
</div>

<script>
let currentAuditPayload = null;

function formatAuditValue(val) {
    if (val === undefined) return '—';
    if (val === null) return 'null';
    if (typeof val === 'object') return JSON.stringify(val);
    return String(val);
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function openAuditPayloadModal(logId) {
    const scriptEl = document.getElementById('audit-payload-' + logId);
    if (!scriptEl) return;

    try {
        currentAuditPayload = JSON.parse(scriptEl.textContent);
    } catch (e) {
        return;
    }

    document.getElementById('audit-modal-action').textContent = currentAuditPayload.action || 'event';
    document.getElementById('audit-modal-meta').textContent =
        `${currentAuditPayload.entity} • Actor: ${currentAuditPayload.user} • IP: ${currentAuditPayload.ip} • ${currentAuditPayload.timestamp}`;

    const oldObj = (currentAuditPayload.old_values && typeof currentAuditPayload.old_values === 'object') ? currentAuditPayload.old_values : {};
    const newObj = (currentAuditPayload.new_values && typeof currentAuditPayload.new_values === 'object') ? currentAuditPayload.new_values : {};

    const allKeys = Array.from(new Set([...Object.keys(oldObj), ...Object.keys(newObj)]));
    const hasBoth = Object.keys(oldObj).length > 0 && Object.keys(newObj).length > 0;
    const diffKeys = hasBoth
        ? allKeys.filter(k => JSON.stringify(oldObj[k]) !== JSON.stringify(newObj[k]))
        : allKeys;

    const tbody = document.getElementById('audit-diff-tbody');
    const keysToShow = diffKeys.length > 0 ? diffKeys : allKeys;

    if (keysToShow.length > 0) {
        document.getElementById('audit-diff-section').classList.remove('hidden');
        tbody.innerHTML = keysToShow.map(key => {
            const beforeVal = key in oldObj ? formatAuditValue(oldObj[key]) : '—';
            const afterVal = key in newObj ? formatAuditValue(newObj[key]) : '—';
            return `
                <tr class="hover:bg-slate-50">
                    <td class="py-2 px-3 font-semibold text-slate-800 whitespace-nowrap">${escapeHtml(key)}</td>
                    <td class="py-2 px-3 text-rose-700 bg-rose-50/40 break-all">${escapeHtml(beforeVal)}</td>
                    <td class="py-2 px-3 text-emerald-700 bg-emerald-50/40 break-all">${escapeHtml(afterVal)}</td>
                </tr>
            `;
        }).join('');
    } else {
        document.getElementById('audit-diff-section').classList.add('hidden');
    }

    const oldWrap = document.getElementById('audit-old-wrap');
    const newWrap = document.getElementById('audit-new-wrap');
    const jsonGrid = document.getElementById('audit-json-grid');
    const hasOld = Object.keys(oldObj).length > 0;
    const hasNew = Object.keys(newObj).length > 0;

    if (jsonGrid) {
        jsonGrid.classList.toggle('md:grid-cols-2', hasOld && hasNew);
    }

    if (hasOld) {
        oldWrap.classList.remove('hidden');
        document.getElementById('audit-old-json').textContent = JSON.stringify(oldObj, null, 2);
    } else {
        oldWrap.classList.add('hidden');
    }

    if (hasNew) {
        newWrap.classList.remove('hidden');
        document.getElementById('audit-new-json').textContent = JSON.stringify(newObj, null, 2);
    } else {
        newWrap.classList.add('hidden');
    }

    const copyBtn = document.getElementById('audit-copy-btn');
    if (copyBtn) copyBtn.textContent = 'Copy JSON';

    document.getElementById('audit-payload-modal').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeAuditPayloadModal() {
    document.getElementById('audit-payload-modal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function copyAuditPayloadJson() {
    if (!currentAuditPayload) return;
    const text = JSON.stringify({
        old_values: currentAuditPayload.old_values,
        new_values: currentAuditPayload.new_values
    }, null, 2);
    navigator.clipboard?.writeText(text).then(() => {
        const btn = document.getElementById('audit-copy-btn');
        if (btn) {
            btn.textContent = 'Copied!';
            setTimeout(() => { btn.textContent = 'Copy JSON'; }, 1500);
        }
    });
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeAuditPayloadModal();
});
</script>
@endsection
