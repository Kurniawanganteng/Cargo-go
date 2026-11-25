@extends('layouts.app')

@section('title', 'Logistics Configuration & Delay Thresholds')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-8">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">Logistics Rules & Scenario Engine</h1>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-900 text-white font-mono">
                    UAS Evaluator Ready
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Configure deterministic delay thresholds, examine multi-hop lifecycle rules, and toggle academic group scenario presets.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <form method="POST" action="{{ route('settings.reset') }}" onsubmit="return confirm('Reset thresholds to default configuration values?');">
                @csrf
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition shadow-sm">
                    Reset to Default Values
                </button>
            </form>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- ACADEMIC GROUP SCENARIO PRESET SWITCHER (UAS Slide 23)                   --}}
    {{-- ========================================================================= --}}
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white rounded-xl p-6 shadow-md">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-4 border-b border-slate-700">
            <div>
                <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">Academic Evaluation Control (Slide 23)</span>
                <h2 class="text-lg font-bold tracking-tight text-white mt-0.5">Quick Group Scenario Switcher</h2>
                <p class="text-xs text-slate-300 mt-1">
                    Select your assigned team scenario to instantly update delay thresholds, primary corridor, and reclassify all active shipments in real-time.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-300">Active Scenario:</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-mono font-bold bg-emerald-500 text-white shadow-sm">
                    ● {{ strtoupper(str_replace('_', ' ', $activePreset ?? 'default')) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-4">
            @foreach($scenarioPresets as $key => $preset)
            <div class="p-4 rounded-lg border {{ ($activePreset ?? 'default') === $key ? 'border-emerald-400 bg-slate-800/90 shadow-md' : 'border-slate-700 bg-slate-800/40 hover:bg-slate-800/70' }} transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-bold text-xs text-white">{{ $preset['name'] }}</span>
                        @if(($activePreset ?? 'default') === $key)
                        <span class="text-[9px] font-bold text-emerald-400 uppercase tracking-wider bg-emerald-950 px-1.5 py-0.5 rounded border border-emerald-800">
                            Active
                        </span>
                        @endif
                    </div>
                    <div class="text-[11px] text-slate-300 space-y-1 mb-3">
                        <div>Thresholds: <strong class="text-white font-mono">Low {{ $preset['low'] }}h &bull; Med {{ $preset['medium'] }}h</strong></div>
                        <div class="text-[10px] text-slate-400">Corridor: {{ $preset['corridor'] }}</div>
                        <div class="text-[10px] text-amber-300">Main Focus: {{ $preset['main_exception'] }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('settings.preset') }}">
                    @csrf
                    <input type="hidden" name="preset" value="{{ $key }}">
                    <button type="submit" class="w-full text-center py-1.5 px-3 rounded text-xs font-semibold {{ ($activePreset ?? 'default') === $key ? 'bg-emerald-500 text-white' : 'bg-slate-700 hover:bg-slate-600 text-slate-200' }} transition">
                        {{ ($activePreset ?? 'default') === $key ? 'Current Active' : 'Switch to ' . strtoupper(str_replace('_', ' ', $key)) }}
                    </button>
                </form>
            </div>
            @endforeach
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
                        Save Custom Parameters & Recalculate Shipments
                    </button>
                </form>
            </div>

            {{-- TWO External APIs Panel (Slide 09: "dua disarankan") --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">External Telemetry Integrations (2 Services)</h2>
                        <p class="text-xs text-slate-500">Live Weather & Geocoding REST APIs via Laravel HTTP Client</p>
                    </div>
                    <span class="text-xs font-mono text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded font-semibold">2 Services Active</span>
                </div>

                <div class="space-y-4">
                    {{-- 1. Weather API --}}
                    <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50/70 text-xs space-y-1.5">
                        <div class="flex items-center justify-between font-semibold text-slate-800">
                            <span class="flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z" />
                                </svg>
                                <span>1. Open-Meteo Meteorological API</span>
                            </span>
                            <span class="font-mono text-[11px] text-slate-500">Timeout: {{ $weatherConfig['timeout'] ?? 5 }}s &bull; Cache: {{ ($weatherConfig['cache_ttl'] ?? 1800)/60 }}m</span>
                        </div>
                        <p class="text-slate-500 text-[11px]">
                            Endpoint: <code class="font-mono text-slate-700">{{ $weatherConfig['base_url'] ?? 'https://api.open-meteo.com/v1/forecast' }}</code>
                        </p>
                        <p class="text-slate-400 text-[10px] italic">
                            Used on Shipment Detail to provide destination operational weather without claiming delay causation.
                        </p>
                    </div>

                    {{-- 2. Geocoding API --}}
                    <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50/70 text-xs space-y-1.5">
                        <div class="flex items-center justify-between font-semibold text-slate-800">
                            <span class="flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <span>2. Open-Meteo Port & City Geocoding API</span>
                            </span>
                            <span class="font-mono text-[11px] text-slate-500">Timeout: {{ $geocodingConfig['timeout'] ?? 5 }}s &bull; Cache: 7 days</span>
                        </div>
                        <p class="text-slate-500 text-[11px]">
                            Endpoint: <code class="font-mono text-slate-700">{{ $geocodingConfig['base_url'] ?? 'https://geocoding-api.open-meteo.com/v1/search' }}</code>
                        </p>
                        <p class="text-slate-400 text-[10px] italic">
                            Used to search and resolve global port/hub latitude & longitude coordinates with fallback dictionary.
                        </p>
                    </div>
                </div>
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
