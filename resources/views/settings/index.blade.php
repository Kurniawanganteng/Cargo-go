@extends('layouts.app')

@section('title', 'Logistics Configuration & Delay Thresholds')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-8">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">Logistics Parameters & Delay Thresholds</h1>
            <p class="text-sm text-slate-500 mt-1">
                Configure operational thresholds, lifecycle rules, and external telemetry parameters.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <form method="POST" action="{{ route('settings.reset') }}" onsubmit="return confirm('Reset thresholds to default config values?');">
                @csrf
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-sm">
                    Reset to Defaults
                </button>
            </form>
        </div>
    </div>

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Left Form (7 cols): Delay Threshold Parameters --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Deterministic Delay Severity Engine</h2>
                        <p class="text-xs text-slate-500">Configurable thresholds for classifying transit delay</p>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Active Engine
                    </span>
                </div>

                <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
                    @csrf

                    {{-- Threshold Low --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="low" class="block text-sm font-semibold text-slate-800">
                                Low Severity Threshold (<span class="text-amber-600 font-mono">LOW</span>)
                            </label>
                            <span class="text-xs text-slate-400 font-mono">Default: {{ $defaultThresholds['low'] }}h</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-2">
                            Delays from <strong class="text-slate-700">0.01</strong> up to this limit are classified as <strong>LOW</strong> severity (Amber badge).
                        </p>
                        <div class="relative rounded-lg shadow-sm">
                            <input type="number" step="0.5" min="1" max="168" name="low" id="low"
                                   value="{{ old('low', $currentThresholds['low']) }}" required
                                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-xs text-slate-400 font-mono">
                                Hours
                            </div>
                        </div>
                    </div>

                    {{-- Threshold Medium --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="medium" class="block text-sm font-semibold text-slate-800">
                                Medium Severity Threshold (<span class="text-orange-600 font-mono">MEDIUM</span>)
                            </label>
                            <span class="text-xs text-slate-400 font-mono">Default: {{ $defaultThresholds['medium'] }}h</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-2">
                            Delays exceeding the Low threshold up to this limit are classified as <strong>MEDIUM</strong> severity (Orange badge).
                        </p>
                        <div class="relative rounded-lg shadow-sm">
                            <input type="number" step="0.5" min="2" max="720" name="medium" id="medium"
                                   value="{{ old('medium', $currentThresholds['medium']) }}" required
                                   class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-xs text-slate-400 font-mono">
                                Hours
                            </div>
                        </div>
                    </div>

                    {{-- High Severity Visual Explanation --}}
                    <div class="p-4 rounded-lg bg-rose-50/60 border border-rose-200 text-xs">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="inline-flex items-center justify-center h-4 w-4 rounded-full bg-rose-600 text-white font-bold text-[10px]">!</span>
                            <span class="font-semibold text-rose-900">High Severity Tier (<span class="font-mono">HIGH</span>)</span>
                        </div>
                        <p class="text-rose-800">
                            Any delay exceeding <strong class="font-mono">&gt; <span id="highLabel">{{ $currentThresholds['medium'] }}</span> hours</strong> is automatically classified as <strong>HIGH</strong> severity (Rose/Red critical banner).
                        </p>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#0F172A] text-white text-xs font-semibold hover:bg-slate-800 transition shadow-sm">
                        Save & Recalculate Active Shipments
                    </button>
                </form>
            </div>

            {{-- External Weather API Parameters --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">External Telemetry Service</h2>
                        <p class="text-xs text-slate-500">Open-Meteo REST API parameters</p>
                    </div>
                    <span class="text-xs font-mono text-slate-500 bg-slate-100 px-2 py-0.5 rounded">HTTP Client</span>
                </div>

                <dl class="divide-y divide-slate-100 text-xs">
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Service Endpoint</dt>
                        <dd class="font-mono text-slate-800 font-medium">{{ $weatherConfig['base_url'] ?? 'https://api.open-meteo.com/v1/forecast' }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Request Timeout</dt>
                        <dd class="font-mono text-slate-800 font-medium">{{ $weatherConfig['timeout'] ?? 5 }} seconds (Graceful fallback)</dd>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <dt class="text-slate-500">Cache TTL</dt>
                        <dd class="font-mono text-slate-800 font-medium">{{ ($weatherConfig['cache_ttl'] ?? 1800) / 60 }} minutes</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Right Side (5 cols): Lifecycle State Machine Visualization --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Lifecycle State Machine</h2>
                    <p class="text-xs text-slate-500">Enforced status transitions defined in config/logistics.php</p>
                </div>

                <div class="space-y-3 text-xs">
                    @foreach($transitions as $from => $to)
                    <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-bold text-slate-800">{{ $from }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                            @if(count($to) > 0)
                                @foreach($to as $target)
                                <span class="font-mono font-semibold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">
                                    {{ $target }}
                                </span>
                                @endforeach
                            @else
                                <span class="font-mono font-medium text-slate-400 italic">Terminal State (Immutable)</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-2">
                    <p>
                        <strong>Backward transitions:</strong> Strictly rejected with an <code class="bg-slate-100 px-1 py-0.5 rounded font-mono">InvalidArgumentException</code>.
                    </p>
                    <p>
                        <strong>Delivered immutability:</strong> Once a shipment transitions to <code class="bg-slate-100 px-1 py-0.5 rounded font-mono">DELIVERED</code>, further tracking milestones or attribute edits are locked.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('medium').addEventListener('input', function(e) {
    document.getElementById('highLabel').innerText = e.target.value || '24';
});
</script>
@endsection
