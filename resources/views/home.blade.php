<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargo Go — International Freight &amp; Global Shipment Visibility</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        .font-mono { font-family: 'JetBrains Mono', monospace !important; }
        @keyframes ken-burns {
            0% { transform: scale(1) translate3d(0, 0, 0); }
            50% { transform: scale(1.05) translate3d(-0.5%, -0.5%, 0); }
            100% { transform: scale(1) translate3d(0, 0, 0); }
        }
        .anim-ken-burns {
            animation: ken-burns 26s ease-in-out infinite;
            will-change: transform;
        }
        .globe-ambient-glow {
            background: radial-gradient(circle at 50% 48%, rgba(56, 189, 248, 0.14) 0%, rgba(16, 185, 129, 0.06) 32%, rgba(15, 23, 42, 0.4) 58%, #040812 85%);
        }
        .hud-panel {
            background: rgba(10, 17, 32, 0.80);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(148, 163, 184, 0.18);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] font-sans text-slate-800 antialiased selection:bg-[#0F172A] selection:text-white">

    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-40 bg-[#040812]/92 backdrop-blur-md border-b border-slate-800/80 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                <div class="h-8 w-8 rounded-lg bg-white text-[#0F172A] flex items-center justify-center shadow-xs transition-transform group-hover:scale-105">
                    <span class="text-xs font-bold tracking-widest" style="letter-spacing:.12em">CG</span>
                </div>
                <div class="leading-tight">
                    <span class="block text-[15px] font-bold text-white tracking-tight leading-none">Cargo Go</span>
                    <span class="block text-[10px] text-slate-400 font-medium tracking-wider uppercase leading-none mt-0.5">International Logistics</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-xs font-semibold text-slate-300">
                <a href="#globe-stage" class="hover:text-white transition">3D Network Globe</a>
                <a href="#track" class="hover:text-white transition">Waybill Track</a>
                <a href="#corridors" class="hover:text-white transition">Trade Corridors</a>
                <a href="#services" class="hover:text-white transition">Freight Modes</a>
                <a href="#hubs" class="hover:text-white transition">Ports &amp; Hubs</a>
            </nav>

            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-xs font-semibold text-[#0F172A] shadow-xs hover:bg-slate-100 transition">
                        Open Dashboard
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 text-xs font-semibold text-slate-200 hover:text-white border border-slate-700/80 hover:border-slate-500 rounded-lg transition">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-xs font-semibold text-[#0F172A] shadow-xs hover:bg-slate-100 transition">
                        Create Account
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Section 1: Interactive 3D Global Trade Globe Stage --}}
    <section id="globe-stage" class="relative bg-[#040812] text-white overflow-hidden border-b border-slate-800">
        <div class="absolute inset-0 globe-ambient-glow pointer-events-none"></div>

        {{-- Top Hero Header Bar --}}
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-2 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-900/90 border border-slate-700/80 text-[11px] font-semibold text-slate-200">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
                    <span>Ocean Container &bull; Air Cargo &bull; Cross-Border Intermodal</span>
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-bold tracking-tight text-white leading-tight">
                    Global Cargo Visibility Across International Corridors.
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    Drag, zoom, and inspect live maritime seaports, international air hubs, and container shipping corridors across a unified 3D Earth view.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <div class="hud-panel rounded-lg px-3 py-1.5 flex items-center gap-2 text-[11px] font-mono text-slate-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span>NETWORK ONLINE</span>
                    <span class="text-slate-500">|</span>
                    <span id="live-utc-clock" class="text-sky-300">UTC {{ now('UTC')->format('H:i:s') }}</span>
                </div>
                <div class="hud-panel rounded-lg p-1 flex items-center gap-1 text-[11px] font-semibold">
                    <button type="button" onclick="setGlobeStyle('day')" id="style-btn-day"
                        class="px-2.5 py-1 rounded-md bg-white text-[#0F172A] transition">
                        Daylight
                    </button>
                    <button type="button" onclick="setGlobeStyle('night')" id="style-btn-night"
                        class="px-2.5 py-1 rounded-md text-slate-300 hover:text-white transition">
                        Night Ops
                    </button>
                </div>
            </div>
        </div>

        {{-- Interactive 3D Globe Viewport + Floating Enterprise HUD Panels --}}
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
            <div class="relative rounded-2xl border border-slate-800/90 bg-[#050B18] shadow-2xl overflow-hidden">

                {{-- 3D Canvas Container --}}
                <div class="relative w-full h-[400px] sm:h-[490px] lg:h-[600px]">
                    <div id="global-globe-viz" class="w-full h-full cursor-grab active:cursor-grabbing"></div>

                    {{-- Fallback message if WebGL is unavailable --}}
                    <div id="globe-fallback" class="hidden absolute inset-0 flex flex-col items-center justify-center p-6 text-center bg-slate-950/95">
                        <div class="h-12 w-12 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center mb-3 text-sky-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-white">Interactive 3D Globe Preview Unavailable</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-md">Your browser does not support WebGL rendering or external textures could not load. Use the waybill search bar and corridor cards below to inspect active routes.</p>
                    </div>

                    {{-- Quick Camera Controls (Top Center Pill inside Globe) --}}
                    <div class="hidden sm:flex absolute top-4 left-1/2 -translate-x-1/2 z-20 hud-panel rounded-full px-3 py-1.5 items-center gap-1.5 text-[11px] font-medium text-slate-200 shadow-lg">
                        <button type="button" onclick="focusRegion('global')" class="px-2.5 py-0.5 rounded-full hover:bg-white/15 transition">Global</button>
                        <span class="text-slate-600">&bull;</span>
                        <button type="button" onclick="focusRegion('apac')" class="px-2.5 py-0.5 rounded-full hover:bg-white/15 transition">Asia-Pacific</button>
                        <span class="text-slate-600">&bull;</span>
                        <button type="button" onclick="focusRegion('europe')" class="px-2.5 py-0.5 rounded-full hover:bg-white/15 transition">Europe</button>
                        <span class="text-slate-600">&bull;</span>
                        <button type="button" onclick="focusRegion('americas')" class="px-2.5 py-0.5 rounded-full hover:bg-white/15 transition">Americas</button>
                        <span class="text-slate-600">&bull;</span>
                        <button type="button" onclick="zoomGlobe(-0.35)" class="px-1.5 py-0.5 rounded-full hover:bg-white/15 font-mono" title="Zoom In">+</button>
                        <button type="button" onclick="zoomGlobe(0.35)" class="px-1.5 py-0.5 rounded-full hover:bg-white/15 font-mono" title="Zoom Out">&minus;</button>
                    </div>

                    {{-- Desktop Floating Left HUD: Corridors & Layers --}}
                    <div class="hidden lg:flex flex-col gap-3 absolute top-4 left-4 w-72 z-20 pointer-events-auto">
                        <div class="hud-panel rounded-xl p-4 shadow-xl space-y-3">
                            <div class="flex items-center justify-between border-b border-slate-700/60 pb-2">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Trade Corridors</span>
                                <span class="font-mono text-[10px] text-emerald-400">{{ count($corridors) }} Lanes</span>
                            </div>

                            <div class="space-y-1.5">
                                <button type="button" onclick="selectCorridor('all')" id="hud-corridor-all"
                                    class="hud-corridor-btn w-full text-left px-3 py-2 rounded-lg text-xs font-semibold bg-white text-[#0F172A] flex items-center justify-between transition">
                                    <span>All Global Corridors</span>
                                    <span class="font-mono text-[10px] opacity-75">ALL</span>
                                </button>
                                @foreach($corridors as $corridor)
                                <button type="button" onclick="selectCorridor('{{ $corridor['id'] }}')" id="hud-corridor-{{ $corridor['id'] }}"
                                    class="hud-corridor-btn w-full text-left px-3 py-2 rounded-lg text-xs font-medium text-slate-200 hover:bg-white/10 border border-transparent flex items-center justify-between transition">
                                    <span class="truncate pr-2">{{ $corridor['name'] }}</span>
                                    <span class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 shrink-0">{{ $corridor['mode'] }}</span>
                                </button>
                                @endforeach
                            </div>

                            <div class="pt-2 border-t border-slate-700/60 space-y-2">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 block">Map Layers</span>
                                <label class="flex items-center justify-between text-xs text-slate-200 cursor-pointer select-none">
                                    <span class="flex items-center gap-2">
                                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                        Deep-Sea Ports
                                    </span>
                                    <input type="checkbox" id="toggle-ports" checked onchange="applyGlobeLayers()" class="rounded border-slate-600 bg-slate-800 text-emerald-500 focus:ring-0">
                                </label>
                                <label class="flex items-center justify-between text-xs text-slate-200 cursor-pointer select-none">
                                    <span class="flex items-center gap-2">
                                        <span class="h-2 w-2 rounded-full bg-sky-400"></span>
                                        Air Cargo Hubs
                                    </span>
                                    <input type="checkbox" id="toggle-airports" checked onchange="applyGlobeLayers()" class="rounded border-slate-600 bg-slate-800 text-sky-500 focus:ring-0">
                                </label>
                                <label class="flex items-center justify-between text-xs text-slate-200 cursor-pointer select-none">
                                    <span class="flex items-center gap-2">
                                        <span class="h-2 w-2 rounded-full bg-indigo-400"></span>
                                        Live Shipment Lanes
                                    </span>
                                    <input type="checkbox" id="toggle-lanes" checked onchange="applyGlobeLayers()" class="rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-0">
                                </label>
                                <label class="flex items-center justify-between text-xs text-slate-200 cursor-pointer select-none">
                                    <span class="flex items-center gap-2">
                                        <span class="h-2 w-2 rounded-full bg-white/80"></span>
                                        Country Names &amp; Borders
                                    </span>
                                    <input type="checkbox" id="toggle-countries" checked onchange="applyGlobeLayers()" class="rounded border-slate-600 bg-slate-800 text-emerald-500 focus:ring-0">
                                </label>
                                <label class="flex items-center justify-between text-xs text-slate-200 cursor-pointer select-none">
                                    <span class="flex items-center gap-2">
                                        <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                                        Auto-Rotate Globe
                                    </span>
                                    <input type="checkbox" id="toggle-rotate" checked onchange="toggleAutoRotate()" class="rounded border-slate-600 bg-slate-800 text-emerald-500 focus:ring-0">
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Desktop Floating Right HUD: Live Network Telemetry & Inspector --}}
                    <div class="hidden lg:flex flex-col gap-3 absolute top-4 right-4 w-72 z-20 pointer-events-auto">
                        <div class="hud-panel rounded-xl p-4 shadow-xl space-y-3">
                            <div class="flex items-center justify-between border-b border-slate-700/60 pb-2">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Network Telemetry</span>
                                <span class="font-mono text-[10px] text-sky-400">LIVE DB</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="rounded-lg bg-slate-950/60 border border-slate-800 p-2.5">
                                    <span class="text-lg font-bold font-mono text-white leading-none">{{ $stats['countries'] }}</span>
                                    <span class="block text-[10px] text-slate-400 mt-1">Countries Linked</span>
                                </div>
                                <div class="rounded-lg bg-slate-950/60 border border-slate-800 p-2.5">
                                    <span class="text-lg font-bold font-mono text-emerald-400 leading-none">{{ $stats['ports'] }}</span>
                                    <span class="block text-[10px] text-slate-400 mt-1">Deep-Sea Ports</span>
                                </div>
                                <div class="rounded-lg bg-slate-950/60 border border-slate-800 p-2.5">
                                    <span class="text-lg font-bold font-mono text-sky-400 leading-none">{{ $stats['airports'] }}</span>
                                    <span class="block text-[10px] text-slate-400 mt-1">Air Cargo Hubs</span>
                                </div>
                                <div class="rounded-lg bg-slate-950/60 border border-slate-800 p-2.5">
                                    <span class="text-lg font-bold font-mono text-white leading-none">{{ $stats['carriers'] }}</span>
                                    <span class="block text-[10px] text-slate-400 mt-1">Carrier Partners</span>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-700/60 space-y-1.5">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 block">Selected Inspector</span>
                                <div id="globe-inspector-box" class="rounded-lg bg-slate-950/75 border border-slate-800 p-3 space-y-1 text-xs">
                                    @if($trackedShipment)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-mono font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                            TRACKING {{ $trackedShipment['shipment_number'] }}
                                        </span>
                                        <p class="font-semibold text-white mt-1">{{ $trackedShipment['origin']['code'] ?? 'ORG' }} &rarr; {{ $trackedShipment['destination']['code'] ?? 'DST' }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $trackedShipment['status_label'] }} &bull; {{ $trackedShipment['progress'] }}% Progress</p>
                                    @else
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-mono font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            MULTI-MODAL GLOBAL VIEW
                                        </span>
                                        <p class="font-semibold text-white mt-1">{{ $stats['active_shipments'] }} Active Shipments Tracked</p>
                                        <p class="text-[11px] text-slate-400">Click any port beacon or shipping arc on the Earth to inspect coordinates and transit details.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Bottom Command Waybill Search Bar (Desktop overlaid at bottom center) --}}
                    <div class="hidden lg:block absolute bottom-4 left-1/2 -translate-x-1/2 w-full max-w-2xl px-4 z-20">
                        <div class="hud-panel rounded-2xl p-2.5 shadow-2xl">
                            <form method="GET" action="{{ route('home') }}#track" class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                        </svg>
                                    </div>
                                    <input type="text" name="track" id="desktopWaybillInput" value="{{ $trackingQuery }}"
                                        placeholder="Enter waybill number (e.g. CT-20261114-PAC001)"
                                        class="w-full rounded-xl border border-slate-700 bg-slate-950/80 pl-10 pr-3.5 py-2.5 text-xs font-mono text-white placeholder-slate-400 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 outline-none transition">
                                </div>
                                <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white hover:bg-slate-100 px-5 py-2.5 text-xs font-semibold text-[#0F172A] shadow-xs transition shrink-0">
                                    Track Waybill
                                </button>
                            </form>
                            @if(isset($sampleWaybills) && $sampleWaybills->count() > 0)
                            <div class="flex flex-wrap items-center gap-1.5 px-1.5 pt-2 text-[10px] text-slate-400">
                                <span>Quick lookup:</span>
                                @foreach($sampleWaybills as $sw)
                                <a href="{{ route('home', ['track' => $sw['number']]) }}#track"
                                   class="font-mono px-2 py-0.5 rounded bg-slate-800/80 hover:bg-slate-700 text-slate-200 border border-slate-700/80 transition">
                                    {{ $sw['number'] }} <span class="text-slate-400">({{ $sw['lane'] }})</span>
                                </a>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Mobile / Tablet Control Deck (cleanly below globe so Earth stays unobstructed on smaller screens) --}}
                <div class="lg:hidden border-t border-slate-800 bg-slate-950/95 p-4 space-y-4">
                    {{-- Mobile Waybill Search --}}
                    <form method="GET" action="{{ route('home') }}#track" class="flex flex-col sm:flex-row gap-2">
                        <input type="text" name="track" value="{{ $trackingQuery }}"
                            placeholder="Enter waybill # (e.g. CT-20261114-PAC001)"
                            class="flex-1 rounded-lg border border-slate-700 bg-slate-900 px-3.5 py-2.5 text-xs font-mono text-white placeholder-slate-400 focus:border-sky-400 outline-none">
                        <button type="submit" class="rounded-lg bg-white text-[#0F172A] px-4 py-2.5 text-xs font-semibold shrink-0">
                            Track Waybill
                        </button>
                    </form>

                    {{-- Mobile Corridor Filters --}}
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" onclick="selectCorridor('all')" id="mob-corridor-all"
                            class="mob-corridor-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white text-[#0F172A]">
                            All Corridors
                        </button>
                        @foreach($corridors as $corridor)
                        <button type="button" onclick="selectCorridor('{{ $corridor['id'] }}')" id="mob-corridor-{{ $corridor['id'] }}"
                            class="mob-corridor-btn px-2.5 py-1 rounded-lg text-[11px] font-medium bg-slate-800 text-slate-200 border border-slate-700">
                            {{ $corridor['name'] }}
                        </button>
                        @endforeach
                    </div>

                    {{-- Mobile Quick Stats --}}
                    <div class="grid grid-cols-4 gap-2 text-center pt-1">
                        <div class="rounded-lg bg-slate-900 border border-slate-800 p-2">
                            <span class="font-mono font-bold text-sm text-white block">{{ $stats['countries'] }}</span>
                            <span class="text-[10px] text-slate-400">Countries</span>
                        </div>
                        <div class="rounded-lg bg-slate-900 border border-slate-800 p-2">
                            <span class="font-mono font-bold text-sm text-emerald-400 block">{{ $stats['ports'] }}</span>
                            <span class="text-[10px] text-slate-400">Seaports</span>
                        </div>
                        <div class="rounded-lg bg-slate-900 border border-slate-800 p-2">
                            <span class="font-mono font-bold text-sm text-sky-400 block">{{ $stats['airports'] }}</span>
                            <span class="text-[10px] text-slate-400">Air Hubs</span>
                        </div>
                        <div class="rounded-lg bg-slate-900 border border-slate-800 p-2">
                            <span class="font-mono font-bold text-sm text-white block">{{ $stats['carriers'] }}</span>
                            <span class="text-[10px] text-slate-400">Carriers</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: Public Waybill Tracking Result & Portal Entry --}}
    <section id="track" class="bg-white border-b border-slate-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if($trackedShipment)
                <div class="bg-[#F8FAFC] rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-200">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 block">Public Waybill Telemetry</span>
                            <div class="flex flex-wrap items-center gap-2 mt-0.5">
                                <span class="font-mono text-lg font-bold text-[#0F172A]">{{ $trackedShipment['shipment_number'] }}</span>
                                <span class="text-xs text-slate-500">&bull; {{ $trackedShipment['carrier_name'] }}</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                {{ $trackedShipment['status_label'] }}
                            </span>
                            @if($trackedShipment['is_delayed'])
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                Delayed +{{ $trackedShipment['delay_hours'] }}h
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                On Schedule
                            </span>
                            @endif
                            <button type="button" onclick="focusTrackedShipment()" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-[#0F172A] text-white text-xs font-semibold hover:bg-slate-800 transition">
                                Focus on 3D Globe &uarr;
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center text-xs bg-white rounded-xl border border-slate-200 p-4">
                        <div>
                            <span class="text-[10px] uppercase text-slate-400 font-semibold block">Origin Hub</span>
                            <span class="text-sm font-semibold text-slate-900">{{ $trackedShipment['origin']['name'] ?? 'Origin' }}</span>
                            <span class="block font-mono text-[11px] text-slate-500">{{ $trackedShipment['origin']['code'] ?? '' }} &bull; {{ $trackedShipment['origin']['country'] ?? '' }}</span>
                        </div>
                        <div>
                            <div class="flex items-center justify-between text-[11px] font-mono text-slate-600 mb-1.5">
                                <span>Transit Progress</span>
                                <span class="font-bold">{{ $trackedShipment['progress'] }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-[#0F172A] h-2.5 rounded-full transition-all" style="width: {{ $trackedShipment['progress'] }}%"></div>
                            </div>
                            <span class="block text-[11px] font-mono text-slate-500 mt-1.5 text-center">
                                ETA: {{ $trackedShipment['estimated_arrival'] ?? $trackedShipment['expected_arrival'] ?? 'Pending' }}
                            </span>
                        </div>
                        <div class="md:text-right">
                            <span class="text-[10px] uppercase text-slate-400 font-semibold block">Destination Hub</span>
                            <span class="text-sm font-semibold text-slate-900">{{ $trackedShipment['destination']['name'] ?? 'Destination' }}</span>
                            <span class="block font-mono text-[11px] text-slate-500">{{ $trackedShipment['destination']['code'] ?? '' }} &bull; {{ $trackedShipment['destination']['country'] ?? '' }}</span>
                        </div>
                    </div>

                    @if(count($trackedShipment['events']) > 0)
                    <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
                        <span class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 block">Recent Custody Milestones</span>
                        <div class="divide-y divide-slate-100">
                            @foreach($trackedShipment['events'] as $ev)
                            <div class="py-2.5 first:pt-0 last:pb-0 flex items-start justify-between gap-4 text-xs">
                                <div class="flex items-start gap-2.5">
                                    <span class="mt-1.5 h-2 w-2 rounded-full bg-[#0F172A] shrink-0"></span>
                                    <div>
                                        <span class="font-semibold text-slate-900">{{ $ev['status'] }}</span>
                                        <span class="text-slate-500">at {{ $ev['location'] }}</span>
                                        @if($ev['description'])
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $ev['description'] }}</p>
                                        @endif
                                    </div>
                                </div>
                                <span class="font-mono text-[11px] text-slate-400 shrink-0">{{ $ev['occurred_at'] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            @elseif($trackingNotFound)
                <div class="rounded-xl bg-amber-50 border border-amber-200 px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-amber-900">
                    <div>
                        <strong class="font-semibold">Waybill Not Found:</strong> No active consignment matches <code class="font-mono font-bold bg-amber-100 px-1.5 py-0.5 rounded">{{ $trackingQuery }}</code>. Verify the shipment number or sign in to access your account portal.
                    </div>
                    <a href="{{ route('home') }}#globe-stage" class="font-semibold underline shrink-0">Clear search</a>
                </div>
            @else
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#F8FAFC] rounded-xl border border-slate-200 p-5">
                    <div class="space-y-1">
                        <h2 class="text-sm font-bold text-[#0F172A]">Instant Waybill Lookup &amp; Customer Workspace</h2>
                        <p class="text-xs text-slate-500">Search any active consignment number on the globe command bar above, or sign in for full route telemetry, cargo manifests, and incident alerts.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <form method="GET" action="{{ route('home') }}#track" class="flex items-center gap-2">
                            <input type="text" name="track" value="{{ $trackingQuery }}"
                                placeholder="Waybill # (e.g. CT-20261114-PAC001)"
                                class="w-56 sm:w-64 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-mono text-slate-900 placeholder-slate-400 focus:border-[#0F172A] outline-none">
                            <button type="submit" class="rounded-lg bg-[#0F172A] hover:bg-slate-800 px-4 py-2 text-xs font-semibold text-white transition">
                                Track
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Section 3: International Shipping Corridors Cards --}}
    <section id="corridors" class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Global Shipping Lanes</span>
                <h2 class="text-2xl font-bold tracking-tight text-[#0F172A] mt-1">Primary International Trade Corridors</h2>
                <p class="text-sm text-slate-500 mt-1">Select any lane to orient the 3D Earth Globe to that maritime, air, or rail route.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($corridors as $corridor)
            <button type="button" onclick="focusCorridorFromSection('{{ $corridor['id'] }}')"
                class="text-left bg-white rounded-xl border border-slate-200 p-5 shadow-xs hover:border-[#0F172A] hover:shadow-md transition flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 font-mono">
                            <x-carrier-icon :type="$corridor['mode']" class="h-3 w-3 text-slate-600" />
                            {{ $corridor['mode'] }}
                        </span>
                        <span class="text-[11px] font-mono font-semibold text-emerald-700">{{ $corridor['transit'] }}</span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#0F172A]">{{ $corridor['name'] }}</h3>
                    <p class="text-xs font-mono text-slate-600 mt-1">{{ $corridor['route'] }}</p>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $corridor['description'] }}</p>
                </div>
                <span class="mt-4 text-[11px] font-semibold text-[#0F172A] inline-flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                    Inspect on 3D Globe &uarr;
                </span>
            </button>
            @endforeach
        </div>
    </section>

    {{-- Section 4: Multi-Modal Operations, HD Port Spotlight & Global Carriers --}}
    <section id="services" class="bg-white border-y border-slate-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            {{-- Editorial Maritime Terminal Spotlight --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5">
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200 shadow-md bg-slate-900 aspect-[16/11] w-full">
                        <img src="{{ asset('images/cargo-hero.jpg') }}"
                             alt="International Container Shipping Terminal"
                             class="h-full w-full object-cover object-center anim-ken-burns">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/15 to-transparent"></div>
                        <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/15 backdrop-blur-md border border-white/20 mb-2">
                                Gate-In to Final Discharge
                            </span>
                            <p class="text-xs font-mono text-slate-200">
                                SGSIN &bull; CNSHA &bull; IDTPP &bull; AEJEA &bull; NLRTM &bull; USLAX
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-6">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Multi-Modal Control Tower</span>
                        <h2 class="text-2xl font-bold tracking-tight text-[#0F172A] mt-1">Integrated International Freight Modes</h2>
                        <p class="text-sm text-slate-500 mt-1">Deterministic lifecycle state machine, destination weather telemetry, and delay threshold rules across every transport leg.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-5 rounded-xl border border-slate-200 bg-[#F8FAFC]">
                            <div class="h-9 w-9 rounded-lg bg-[#0F172A] text-white flex items-center justify-center mb-3">
                                <x-carrier-icon type="SEA" class="h-5 w-5" />
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Ocean Container</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Full-container (FCL) and consolidated ocean freight across transpacific and Asia-Europe lanes.
                            </p>
                        </div>

                        <div class="p-5 rounded-xl border border-slate-200 bg-[#F8FAFC]">
                            <div class="h-9 w-9 rounded-lg bg-[#0F172A] text-white flex items-center justify-center mb-3">
                                <x-carrier-icon type="AIR" class="h-5 w-5" />
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Priority Air Cargo</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Time-definite air corridors linking Jakarta, Singapore, Dubai, and Frankfurt cargo terminals.
                            </p>
                        </div>

                        <div class="p-5 rounded-xl border border-slate-200 bg-[#F8FAFC]">
                            <div class="h-9 w-9 rounded-lg bg-[#0F172A] text-white flex items-center justify-center mb-3">
                                <x-carrier-icon type="LAND" class="h-5 w-5" />
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Overland &amp; Rail</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Intermodal road and rail distribution with customs hold workflows and immutable audit ledgers.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Partner Carriers --}}
            @if($carriers->count() > 0)
            <div class="pt-6 border-t border-slate-100">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Active Global Carrier Partners</h3>
                        <p class="text-xs text-slate-500">Registered maritime, air, and overland transport operators</p>
                    </div>
                    <span class="font-mono text-xs text-slate-500">{{ $carriers->count() }} Active Carriers</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($carriers as $carrier)
                    <div class="p-4 rounded-xl border border-slate-200 bg-white hover:border-slate-300 transition flex items-start gap-3">
                        <div class="h-9 w-9 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                            <x-carrier-icon :type="$carrier->type" class="h-4 w-4" />
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-slate-900 truncate">{{ $carrier->name }}</span>
                                <span class="font-mono text-[10px] font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">{{ $carrier->code }}</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $carrier->description }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>

    {{-- Section 5: Global Ports & Air Hubs Directory --}}
    @if($locations->count() > 0)
    <section id="hubs" class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Gateway Terminals</span>
                <h2 class="text-2xl font-bold tracking-tight text-[#0F172A] mt-1">Connected International Ports &amp; Air Hubs</h2>
                <p class="text-sm text-slate-500 mt-1">Geocoded international origin and discharge terminals monitored across the network.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/75 text-xs font-semibold text-slate-600">
                            <th class="py-3 px-4 sm:px-6">Hub Code</th>
                            <th class="py-3 px-4">Terminal Name</th>
                            <th class="py-3 px-4">City / Country</th>
                            <th class="py-3 px-4">Facility Type</th>
                            <th class="py-3 px-4 text-right">Coordinates</th>
                            <th class="py-3 px-4 sm:px-6 text-right">Globe</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($locations as $loc)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 sm:px-6 font-mono font-bold text-[#0F172A]">{{ $loc->code }}</td>
                            <td class="py-3 px-4 font-medium text-slate-800">{{ $loc->name }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $loc->city }}, {{ $loc->country }}</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded font-mono text-[10px] font-semibold {{ $loc->type === 'AIRPORT' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $loc->type }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-mono text-slate-500">
                                {{ number_format((float) $loc->latitude, 4) }}, {{ number_format((float) $loc->longitude, 4) }}
                            </td>
                            <td class="py-3 px-4 sm:px-6 text-right">
                                <button type="button" onclick="focusHubFromDirectory('{{ $loc->code }}')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-slate-100 hover:bg-[#0F172A] hover:text-white text-slate-700 font-semibold text-[11px] transition">
                                    Locate &uarr;
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    @endif

    {{-- Footer --}}
    <footer class="bg-white border-t border-slate-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div class="flex items-center gap-2.5">
                <div class="h-6 w-6 rounded bg-[#0F172A] flex items-center justify-center">
                    <span class="text-white text-[10px] font-bold">CG</span>
                </div>
                <span class="font-semibold text-slate-800">Cargo Go</span>
                <span>&bull; Global Shipment Visibility &amp; Tracking</span>
            </div>
            <div class="flex flex-wrap items-center gap-5">
                <a href="#globe-stage" class="hover:text-[#0F172A] transition">3D Globe</a>
                <a href="#track" class="hover:text-[#0F172A] transition">Track Cargo</a>
                <a href="{{ route('login') }}" class="hover:text-[#0F172A] transition">Sign In</a>
                <a href="{{ route('register') }}" class="hover:text-[#0F172A] transition">Register</a>
                <span>&copy; {{ date('Y') }} Cargo Go</span>
            </div>
        </div>
    </footer>

    {{-- 3D Interactive Globe Engine (Globe.GL / Three.js + World Atlas Borders) --}}
    <script src="https://cdn.jsdelivr.net/npm/topojson-client@3"></script>
    <script src="https://cdn.jsdelivr.net/npm/globe.gl"></script>
    <script>
        const hubs = @json($networkHubs);
        const corridors = @json($corridors);
        const liveLanes = @json($networkLanes ?? []);
        const trackedShipment = @json($trackedShipment);

        // Curated global countries, regions, and oceans for direct 3D labels
        const WORLD_REGIONS = [
            // Asia-Pacific & Middle East
            { name: 'INDONESIA', lat: -1.8, lng: 117.5, kind: 'country' },
            { name: 'MALAYSIA', lat: 3.9, lng: 102.2, kind: 'country' },
            { name: 'THAILAND', lat: 15.8, lng: 101.0, kind: 'country' },
            { name: 'VIETNAM', lat: 16.5, lng: 107.6, kind: 'country' },
            { name: 'PHILIPPINES', lat: 12.8, lng: 122.2, kind: 'country' },
            { name: 'CHINA', lat: 35.8, lng: 104.2, kind: 'country' },
            { name: 'JAPAN', lat: 36.2, lng: 138.2, kind: 'country' },
            { name: 'SOUTH KOREA', lat: 36.5, lng: 127.8, kind: 'country' },
            { name: 'INDIA', lat: 21.5, lng: 78.9, kind: 'country' },
            { name: 'AUSTRALIA', lat: -25.3, lng: 133.8, kind: 'country' },
            { name: 'NEW ZEALAND', lat: -41.5, lng: 172.8, kind: 'country' },
            { name: 'SAUDI ARABIA', lat: 24.0, lng: 45.0, kind: 'country' },
            { name: 'UAE', lat: 23.6, lng: 54.0, kind: 'country' },
            { name: 'TURKEY', lat: 39.0, lng: 35.2, kind: 'country' },
            // Europe & Africa
            { name: 'GERMANY', lat: 49.0, lng: 11.8, kind: 'country' },
            { name: 'FRANCE', lat: 46.6, lng: 2.2, kind: 'country' },
            { name: 'UNITED KINGDOM', lat: 54.0, lng: -2.2, kind: 'country' },
            { name: 'SPAIN', lat: 40.4, lng: -3.7, kind: 'country' },
            { name: 'ITALY', lat: 42.5, lng: 12.5, kind: 'country' },
            { name: 'POLAND', lat: 52.0, lng: 19.1, kind: 'country' },
            { name: 'EGYPT', lat: 26.8, lng: 30.8, kind: 'country' },
            { name: 'SOUTH AFRICA', lat: -29.0, lng: 24.5, kind: 'country' },
            { name: 'NIGERIA', lat: 9.1, lng: 8.7, kind: 'country' },
            // Americas
            { name: 'UNITED STATES', lat: 39.5, lng: -98.3, kind: 'country' },
            { name: 'CANADA', lat: 56.1, lng: -106.3, kind: 'country' },
            { name: 'MEXICO', lat: 23.6, lng: -102.5, kind: 'country' },
            { name: 'BRAZIL', lat: -14.2, lng: -51.9, kind: 'country' },
            { name: 'ARGENTINA', lat: -36.5, lng: -64.5, kind: 'country' },
            // Oceans
            { name: 'PACIFIC OCEAN', lat: 14.0, lng: -165.0, kind: 'ocean' },
            { name: 'INDIAN OCEAN', lat: -16.0, lng: 76.0, kind: 'ocean' },
            { name: 'ATLANTIC OCEAN', lat: 22.0, lng: -42.0, kind: 'ocean' },
        ];

        let worldGlobe = null;
        let worldCountryPolygons = [];
        let currentCorridorId = 'all';
        let currentStyle = 'day';

        const TEXTURES = {
            day: {
                globe: 'https://cdn.jsdelivr.net/npm/three-globe/example/img/earth-blue-marble.jpg',
                bump: 'https://cdn.jsdelivr.net/npm/three-globe/example/img/earth-topology.png',
                sky: 'https://cdn.jsdelivr.net/npm/three-globe/example/img/night-sky.png',
                atmosphere: '#38BDF8',
            },
            night: {
                globe: 'https://cdn.jsdelivr.net/npm/three-globe/example/img/earth-night.jpg',
                bump: 'https://cdn.jsdelivr.net/npm/three-globe/example/img/earth-topology.png',
                sky: 'https://cdn.jsdelivr.net/npm/three-globe/example/img/night-sky.png',
                atmosphere: '#0EA5E9',
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            startUtcClock();
            initGlobe();
        });

        function startUtcClock() {
            const clockEl = document.getElementById('live-utc-clock');
            if (!clockEl) return;
            setInterval(() => {
                const now = new Date();
                const hh = String(now.getUTCHours()).padStart(2, '0');
                const mm = String(now.getUTCMinutes()).padStart(2, '0');
                const ss = String(now.getUTCSeconds()).padStart(2, '0');
                clockEl.textContent = `UTC ${hh}:${mm}:${ss}`;
            }, 1000);
        }

        function initGlobe() {
            const container = document.getElementById('global-globe-viz');
            const fallback = document.getElementById('globe-fallback');
            if (!container) return;

            if (typeof Globe !== 'function') {
                if (fallback) fallback.classList.remove('hidden');
                return;
            }

            try {
                worldGlobe = Globe()(container)
                    .width(container.clientWidth)
                    .height(container.clientHeight)
                    .backgroundColor('rgba(0,0,0,0)')
                    .globeImageUrl(TEXTURES.day.globe)
                    .bumpImageUrl(TEXTURES.day.bump)
                    .showAtmosphere(true)
                    .atmosphereColor(TEXTURES.day.atmosphere)
                    .atmosphereAltitude(0.16)
                    .showGraticules(true)
                    // Country Polygons & Borders (loaded asynchronously from world-atlas)
                    .polygonAltitude(0.003)
                    .polygonCapColor(() => 'rgba(15, 23, 42, 0.03)')
                    .polygonSideColor(() => 'rgba(0, 0, 0, 0)')
                    .polygonStrokeColor(() => 'rgba(255, 255, 255, 0.28)')
                    .polygonLabel(({ properties }) => properties?.name ? `
                        <div style="background:rgba(10,17,32,0.88);border:1px solid rgba(148,163,184,0.28);border-radius:8px;padding:6px 10px;color:#fff;font-family:Inter,sans-serif;font-size:12px;font-weight:600;">
                            ${properties.name}
                        </div>
                    ` : '')
                    .onPolygonClick(poly => {
                        if (poly?.properties?.name) {
                            updateInspector('COUNTRY REGION', poly.properties.name, 'International trade territory • Click any port beacon for terminal coordinates.');
                        }
                    })
                    // 3D Hub Points
                    .pointLat(d => Number(d.lat))
                    .pointLng(d => Number(d.lng))
                    .pointColor(d => d.type === 'AIRPORT' ? '#38BDF8' : '#10B981')
                    .pointAltitude(0.035)
                    .pointRadius(0.42)
                    .pointLabel(d => `
                        <div style="background:rgba(10,17,32,0.92);border:1px solid rgba(148,163,184,0.3);border-radius:10px;padding:10px 12px;color:#fff;font-family:Inter,sans-serif;min-width:190px;box-shadow:0 10px 25px rgba(0,0,0,0.4);">
                            <span style="font-size:9px;font-weight:700;letter-spacing:.08em;color:${d.type === 'AIRPORT' ? '#38BDF8' : '#34D399'};text-transform:uppercase;">${d.type}</span>
                            <strong style="display:block;font-size:13px;margin-top:2px;">${d.name}</strong>
                            <span style="display:block;font-family:JetBrains Mono,monospace;font-size:11px;color:#CBD5E1;margin-top:2px;">${d.code} &bull; ${d.city}, ${d.country}</span>
                        </div>
                    `)
                    .onPointClick(hub => {
                        focusHubObject(hub);
                    })
                    // Subtle Radar Pulse Rings
                    .ringLat(d => Number(d.lat))
                    .ringLng(d => Number(d.lng))
                    .ringColor(d => d.tracked
                        ? (t => `rgba(251, 191, 36, ${Math.sqrt(1 - t)})`)
                        : (d.type === 'AIRPORT'
                            ? (t => `rgba(56, 189, 248, ${Math.sqrt(1 - t)})`)
                            : (t => `rgba(16, 185, 129, ${Math.sqrt(1 - t)})`)))
                    .ringMaxRadius(3.2)
                    .ringPropagationSpeed(1.8)
                    .ringRepeatPeriod(1500)
                    // Crisp Country, Ocean & Hub City Labels
                    .labelLat(d => Number(d.lat))
                    .labelLng(d => Number(d.lng))
                    .labelText(d => d.labelText)
                    .labelSize(d => d.kind === 'country' ? 1.08 : (d.kind === 'ocean' ? 0.92 : 0.85))
                    .labelDotRadius(d => d.kind === 'hub' ? 0.24 : 0)
                    .labelColor(d => {
                        if (d.kind === 'country') return 'rgba(248, 250, 252, 0.82)';
                        if (d.kind === 'ocean') return 'rgba(125, 211, 252, 0.45)';
                        return d.type === 'AIRPORT' ? 'rgba(125, 211, 252, 0.98)' : 'rgba(110, 231, 183, 0.98)';
                    })
                    .labelResolution(3)
                    .labelAltitude(d => d.kind === 'hub' ? 0.018 : 0.007)
                    .onLabelClick(item => {
                        if (item.kind === 'hub') {
                            focusHubObject(item);
                        } else if (item.kind === 'country') {
                            pauseAutoRotateUI();
                            worldGlobe.pointOfView({ lat: Number(item.lat), lng: Number(item.lng), altitude: 1.5 }, 950);
                            updateInspector('COUNTRY / TERRITORY', item.name, 'Select any port or air hub beacon within this region to inspect terminal telemetry.');
                        }
                    })
                    // Great-Circle Air Freight Arcs
                    .arcStartLat(d => Number(d.startLat))
                    .arcStartLng(d => Number(d.startLng))
                    .arcEndLat(d => Number(d.endLat))
                    .arcEndLng(d => Number(d.endLng))
                    .arcColor(d => d.colors)
                    .arcAltitudeAutoScale(0.38)
                    .arcStroke(d => d.tracked ? 1.15 : 0.65)
                    .arcDashLength(0.42)
                    .arcDashGap(0.18)
                    .arcDashInitialGap(() => Math.random())
                    .arcDashAnimateTime(2400)
                    .arcLabel(d => `
                        <div style="background:rgba(10,17,32,0.92);border:1px solid rgba(148,163,184,0.3);border-radius:10px;padding:10px 12px;color:#fff;font-family:Inter,sans-serif;min-width:200px;">
                            <span style="font-size:9px;font-weight:700;letter-spacing:.08em;color:#38BDF8;text-transform:uppercase;">${d.mode} CORRIDOR</span>
                            <strong style="display:block;font-size:13px;margin-top:2px;">${d.label}</strong>
                            <span style="display:block;font-family:JetBrains Mono,monospace;font-size:11px;color:#CBD5E1;margin-top:2px;">${d.route}</span>
                            ${d.transit ? `<span style="display:inline-block;margin-top:5px;font-size:10px;color:#34D399;font-family:JetBrains Mono,monospace;">Transit: ${d.transit}</span>` : ''}
                        </div>
                    `)
                    .onArcClick(arc => {
                        updateInspector(arc.mode + ' CORRIDOR', arc.label, arc.route + (arc.transit ? ` (${arc.transit})` : ''));
                    })
                    // Surface Maritime Sea-Lanes & Overland Corridors (never cut across continents)
                    .pathPoints('coords')
                    .pathPointLat(p => p[0])
                    .pathPointLng(p => p[1])
                    .pathPointAlt(() => 0.008)
                    .pathColor(d => d.color)
                    .pathStroke(d => d.tracked ? 2.4 : 1.5)
                    .pathDashLength(0.08)
                    .pathDashGap(0.03)
                    .pathDashAnimateTime(4500)
                    .pathLabel(d => `
                        <div style="background:rgba(10,17,32,0.92);border:1px solid rgba(148,163,184,0.3);border-radius:10px;padding:10px 12px;color:#fff;font-family:Inter,sans-serif;min-width:200px;">
                            <span style="font-size:9px;font-weight:700;letter-spacing:.08em;color:${d.mode === 'LAND' ? '#A5B4FC' : '#34D399'};text-transform:uppercase;">${d.mode} CORRIDOR</span>
                            <strong style="display:block;font-size:13px;margin-top:2px;">${d.label}</strong>
                            <span style="display:block;font-family:JetBrains Mono,monospace;font-size:11px;color:#CBD5E1;margin-top:2px;">${d.route}</span>
                            ${d.transit ? `<span style="display:inline-block;margin-top:5px;font-size:10px;color:#34D399;font-family:JetBrains Mono,monospace;">Transit: ${d.transit}</span>` : ''}
                        </div>
                    `)
                    .onPathClick(p => {
                        updateInspector(p.mode + ' CORRIDOR', p.label, p.route + (p.transit ? ` (${p.transit})` : ''));
                    });

                const controls = worldGlobe.controls();
                controls.enableDamping = true;
                controls.dampingFactor = 0.08;
                controls.autoRotate = true;
                controls.autoRotateSpeed = 0.45;
                controls.minDistance = 140;
                controls.maxDistance = 420;

                // Stop rotation briefly when user drags interactively
                container.addEventListener('pointerdown', () => {
                    const toggle = document.getElementById('toggle-rotate');
                    if (toggle && toggle.checked) {
                        toggle.checked = false;
                        controls.autoRotate = false;
                    }
                });

                applyGlobeLayers();
                loadWorldCountryBorders();

                // Initial camera focus: tracked waybill if queried, otherwise Asia-Europe-Pacific international angle
                if (trackedShipment && trackedShipment.origin && trackedShipment.destination) {
                    setTimeout(() => focusTrackedShipment(false), 350);
                } else {
                    worldGlobe.pointOfView({ lat: 18, lng: 75, altitude: 2.15 }, 0);
                }

                // Responsive Resize Observer
                const resizeGlobe = () => {
                    if (worldGlobe && container.clientWidth > 0 && container.clientHeight > 0) {
                        worldGlobe.width(container.clientWidth).height(container.clientHeight);
                    }
                };
                if (typeof ResizeObserver !== 'undefined') {
                    new ResizeObserver(resizeGlobe).observe(container);
                }
                window.addEventListener('resize', resizeGlobe);

            } catch (err) {
                console.warn('3D Globe initialization fallback:', err);
                if (fallback) fallback.classList.remove('hidden');
            }
        }

        function loadWorldCountryBorders() {
            if (typeof topojson === 'undefined') return;
            fetch('https://cdn.jsdelivr.net/npm/world-atlas@2/countries-110m.json')
                .then(res => res.ok ? res.json() : null)
                .then(topo => {
                    if (!topo || !topo.objects || !topo.objects.countries) return;
                    worldCountryPolygons = topojson.feature(topo, topo.objects.countries).features || [];
                    applyGlobeLayers();
                })
                .catch(() => {
                    // Fail-safe: globe continues smoothly with region labels even if borders fetch is offline
                });
        }

        function modeArcColors(mode, isDelayed = false, isTracked = false) {
            if (isTracked) return ['#FBBF24', '#10B981'];
            if (isDelayed) return ['#F59E0B', '#FB7185'];
            if (mode === 'AIR') return ['#38BDF8', '#E0F2FE'];
            if (mode === 'LAND') return ['#818CF8', '#C7D2FE'];
            return ['#10B981', '#38BDF8'];
        }

        function applyGlobeLayers() {
            if (!worldGlobe) return;

            const showPorts = document.getElementById('toggle-ports')?.checked ?? true;
            const showAirports = document.getElementById('toggle-airports')?.checked ?? true;
            const showLanes = document.getElementById('toggle-lanes')?.checked ?? true;
            const showCountries = document.getElementById('toggle-countries')?.checked ?? true;

            const visibleHubs = hubs.filter(h => {
                if (h.type === 'AIRPORT') return showAirports;
                return showPorts;
            });

            worldGlobe.pointsData(visibleHubs);
            worldGlobe.polygonsData(showCountries ? worldCountryPolygons : []);

            // Combine Country/Region/Ocean labels with non-overlapping Hub City+Code labels
            const portCitySet = new Set(
                visibleHubs.filter(h => h.type !== 'AIRPORT').map(h => (h.city || '').toLowerCase())
            );
            const hubLabels = visibleHubs.map(h => {
                const isAirDuplicateCity = h.type === 'AIRPORT' && portCitySet.has((h.city || '').toLowerCase());
                return {
                    ...h,
                    kind: 'hub',
                    // Offset duplicate-city airport code slightly south-west so Jakarta/Singapore codes stay readable
                    lat: isAirDuplicateCity ? Number(h.lat) - 1.25 : Number(h.lat),
                    lng: isAirDuplicateCity ? Number(h.lng) - 1.15 : Number(h.lng),
                    labelText: isAirDuplicateCity ? `${h.code} Air` : `${h.city} · ${h.code}`,
                };
            });

            const regionLabels = showCountries
                ? WORLD_REGIONS.map(r => ({ ...r, labelText: r.name }))
                : [];

            worldGlobe.labelsData([...regionLabels, ...hubLabels]);

            // Pulse rings: major hubs + tracked waybill origin/dest
            const ringNodes = visibleHubs.slice(0, 6).map(h => ({ ...h, tracked: false }));
            if (trackedShipment && trackedShipment.origin) {
                ringNodes.push({ lat: trackedShipment.origin.lat, lng: trackedShipment.origin.lng, type: 'PORT', tracked: true });
            }
            if (trackedShipment && trackedShipment.destination) {
                ringNodes.push({ lat: trackedShipment.destination.lat, lng: trackedShipment.destination.lng, type: 'PORT', tracked: true });
            }
            worldGlobe.ringsData(ringNodes);

            // Arcs: Corridors + live database lanes + tracked waybill highlight
            const hubByCode = {};
            hubs.forEach(h => { hubByCode[h.code] = h; });

            const arcs = [];
            const paths = [];
            const activeCorridors = currentCorridorId === 'all'
                ? corridors
                : corridors.filter(c => c.id === currentCorridorId);

            activeCorridors.forEach(c => {
                const orig = hubByCode[c.origin_code];
                const dest = hubByCode[c.destination_code];
                if (!orig || !dest) return;
                if (c.mode !== 'AIR' && c.route_points && c.route_points.length >= 2) {
                    paths.push({
                        coords: c.route_points.map(pt => [Number(pt.lat), Number(pt.lng)]),
                        mode: c.mode,
                        label: c.name,
                        route: c.route,
                        transit: c.transit,
                        tracked: false,
                        color: c.mode === 'LAND' ? 'rgba(129, 140, 248, 0.92)' : 'rgba(16, 185, 129, 0.92)',
                    });
                } else {
                    arcs.push({
                        startLat: orig.lat,
                        startLng: orig.lng,
                        endLat: dest.lat,
                        endLng: dest.lng,
                        mode: c.mode,
                        label: c.name,
                        route: c.route,
                        transit: c.transit,
                        tracked: false,
                        colors: modeArcColors(c.mode),
                    });
                }
            });

            if (showLanes && currentCorridorId === 'all') {
                liveLanes.forEach(l => {
                    if (l.mode !== 'AIR' && l.route_points && l.route_points.length >= 2) {
                        paths.push({
                            coords: l.route_points.map(pt => [Number(pt.lat), Number(pt.lng)]),
                            mode: l.mode,
                            label: `Active ${l.mode} Lane`,
                            route: `${l.origin_code} → ${l.destination_code}`,
                            transit: l.is_delayed ? 'Delayed ETA' : 'On Schedule',
                            tracked: false,
                            color: l.is_delayed ? 'rgba(245, 158, 11, 0.9)' : (l.mode === 'LAND' ? 'rgba(129, 140, 248, 0.85)' : 'rgba(56, 189, 248, 0.82)'),
                        });
                    } else {
                        arcs.push({
                            startLat: l.origin_lat,
                            startLng: l.origin_lng,
                            endLat: l.dest_lat,
                            endLng: l.dest_lng,
                            mode: l.mode,
                            label: `Active ${l.mode} Lane`,
                            route: `${l.origin_code} → ${l.destination_code}`,
                            transit: l.is_delayed ? 'Delayed ETA' : 'On Schedule',
                            tracked: false,
                            colors: modeArcColors(l.mode, l.is_delayed, false),
                        });
                    }
                });
            }

            if (trackedShipment && trackedShipment.origin && trackedShipment.destination) {
                const tMode = trackedShipment.carrier_type || 'SEA';
                if (tMode !== 'AIR' && trackedShipment.route_points && trackedShipment.route_points.length >= 2) {
                    paths.push({
                        coords: trackedShipment.route_points.map(pt => [Number(pt.lat), Number(pt.lng)]),
                        mode: tMode,
                        label: `Waybill ${trackedShipment.shipment_number}`,
                        route: `${trackedShipment.origin.code} → ${trackedShipment.destination.code}`,
                        transit: `${trackedShipment.status_label} (${trackedShipment.progress}%)`,
                        tracked: true,
                        color: 'rgba(251, 191, 36, 0.98)',
                    });
                } else {
                    arcs.push({
                        startLat: trackedShipment.origin.lat,
                        startLng: trackedShipment.origin.lng,
                        endLat: trackedShipment.destination.lat,
                        endLng: trackedShipment.destination.lng,
                        mode: trackedShipment.carrier_type || 'WAYBILL',
                        label: `Waybill ${trackedShipment.shipment_number}`,
                        route: `${trackedShipment.origin.code} → ${trackedShipment.destination.code}`,
                        transit: `${trackedShipment.status_label} (${trackedShipment.progress}%)`,
                        tracked: true,
                        colors: modeArcColors(trackedShipment.carrier_type, trackedShipment.is_delayed, true),
                    });
                }
            }

            worldGlobe.arcsData(arcs);
            worldGlobe.pathsData(paths);
        }

        function setGlobeStyle(style) {
            currentStyle = style;
            const dayBtn = document.getElementById('style-btn-day');
            const nightBtn = document.getElementById('style-btn-night');

            if (dayBtn && nightBtn) {
                if (style === 'day') {
                    dayBtn.classList.add('bg-white', 'text-[#0F172A]');
                    dayBtn.classList.remove('text-slate-300');
                    nightBtn.classList.remove('bg-white', 'text-[#0F172A]');
                    nightBtn.classList.add('text-slate-300');
                } else {
                    nightBtn.classList.add('bg-white', 'text-[#0F172A]');
                    nightBtn.classList.remove('text-slate-300');
                    dayBtn.classList.remove('bg-white', 'text-[#0F172A]');
                    dayBtn.classList.add('text-slate-300');
                }
            }

            if (worldGlobe && TEXTURES[style]) {
                worldGlobe
                    .globeImageUrl(TEXTURES[style].globe)
                    .atmosphereColor(TEXTURES[style].atmosphere);
            }
        }

        function toggleAutoRotate() {
            if (!worldGlobe) return;
            const enabled = document.getElementById('toggle-rotate')?.checked ?? false;
            worldGlobe.controls().autoRotate = enabled;
        }

        function pauseAutoRotateUI() {
            const toggle = document.getElementById('toggle-rotate');
            if (toggle) toggle.checked = false;
            if (worldGlobe) worldGlobe.controls().autoRotate = false;
        }

        function selectCorridor(id) {
            currentCorridorId = id;

            // Update desktop HUD buttons
            document.querySelectorAll('.hud-corridor-btn').forEach(btn => {
                btn.classList.remove('bg-white', 'text-[#0F172A]', 'font-semibold');
                btn.classList.add('text-slate-200', 'font-medium');
            });
            const activeDesk = document.getElementById('hud-corridor-' + id);
            if (activeDesk) {
                activeDesk.classList.remove('text-slate-200', 'font-medium');
                activeDesk.classList.add('bg-white', 'text-[#0F172A]', 'font-semibold');
            }

            // Update mobile buttons
            document.querySelectorAll('.mob-corridor-btn').forEach(btn => {
                btn.classList.remove('bg-white', 'text-[#0F172A]', 'font-semibold');
                btn.classList.add('bg-slate-800', 'text-slate-200', 'border', 'border-slate-700');
            });
            const activeMob = document.getElementById('mob-corridor-' + id);
            if (activeMob) {
                activeMob.classList.remove('bg-slate-800', 'text-slate-200', 'border', 'border-slate-700');
                activeMob.classList.add('bg-white', 'text-[#0F172A]', 'font-semibold');
            }

            applyGlobeLayers();

            if (worldGlobe) {
                if (id === 'all') {
                    worldGlobe.pointOfView({ lat: 18, lng: 75, altitude: 2.15 }, 1000);
                    updateInspector('MULTI-MODAL GLOBAL VIEW', '{{ $stats['active_shipments'] }} Active Shipments', 'Viewing all international maritime, air, and overland shipping lanes.');
                } else {
                    const c = corridors.find(item => item.id === id);
                    if (c) {
                        pauseAutoRotateUI();
                        worldGlobe.pointOfView({
                            lat: Number(c.focus_lat || 20),
                            lng: Number(c.focus_lng || 60),
                            altitude: Number(c.focus_alt || 2.0)
                        }, 1100);
                        updateInspector(`${c.mode} CORRIDOR`, c.name, `${c.route} • Est. Transit ${c.transit}`);
                    }
                }
            }
        }

        function focusRegion(region) {
            if (!worldGlobe) return;
            const views = {
                global: { lat: 18, lng: 75, altitude: 2.15, title: 'Global Overview', desc: 'Worldwide freight telemetry across all continents.' },
                apac: { lat: 12, lng: 114, altitude: 1.45, title: 'Asia-Pacific Sector', desc: 'Shanghai, Singapore & Jakarta maritime/air gateways.' },
                europe: { lat: 50, lng: 9, altitude: 1.25, title: 'European Sector', desc: 'Rotterdam, Hamburg & Frankfurt intermodal hubs.' },
                americas: { lat: 33, lng: -102, altitude: 1.55, title: 'North America Sector', desc: 'Transpacific West Coast arrival terminals.' },
            };
            const v = views[region] || views.global;
            if (region !== 'global') pauseAutoRotateUI();
            worldGlobe.pointOfView({ lat: v.lat, lng: v.lng, altitude: v.altitude }, 1000);
            updateInspector('SECTOR CAMERA', v.title, v.desc);
        }

        function zoomGlobe(deltaAlt) {
            if (!worldGlobe) return;
            const pov = worldGlobe.pointOfView();
            const nextAlt = Math.max(0.85, Math.min(3.2, (pov.altitude || 2.1) + deltaAlt));
            worldGlobe.pointOfView({ lat: pov.lat, lng: pov.lng, altitude: nextAlt }, 450);
        }

        function focusHubObject(hub) {
            if (!hub || !worldGlobe) return;
            pauseAutoRotateUI();
            worldGlobe.pointOfView({ lat: Number(hub.lat), lng: Number(hub.lng), altitude: 1.15 }, 1000);
            updateInspector(
                hub.type,
                `${hub.name} (${hub.code})`,
                `${hub.city}, ${hub.country} • ${Number(hub.lat).toFixed(4)}, ${Number(hub.lng).toFixed(4)}`
            );
        }

        function focusHubFromDirectory(code) {
            const hub = hubs.find(h => h.code === code);
            document.getElementById('globe-stage')?.scrollIntoView({ behavior: 'smooth' });
            setTimeout(() => focusHubObject(hub), 350);
        }

        function focusCorridorFromSection(id) {
            document.getElementById('globe-stage')?.scrollIntoView({ behavior: 'smooth' });
            setTimeout(() => selectCorridor(id), 350);
        }

        function focusTrackedShipment(scrollToTop = true) {
            if (!trackedShipment || !trackedShipment.origin) return;
            if (scrollToTop) {
                document.getElementById('globe-stage')?.scrollIntoView({ behavior: 'smooth' });
            }
            if (worldGlobe) {
                pauseAutoRotateUI();
                const midLat = (Number(trackedShipment.origin.lat) + Number(trackedShipment.destination.lat)) / 2;
                let oLng = Number(trackedShipment.origin.lng);
                let dLng = Number(trackedShipment.destination.lng);
                if (Math.abs(dLng - oLng) > 180) {
                    dLng += dLng > oLng ? -360 : 360;
                }
                let midLng = (oLng + dLng) / 2;
                if (midLng > 180) midLng -= 360;
                if (midLng < -180) midLng += 360;

                worldGlobe.pointOfView({ lat: midLat, lng: midLng, altitude: 1.85 }, 1100);
                updateInspector(
                    `WAYBILL ${trackedShipment.shipment_number}`,
                    `${trackedShipment.origin.code} → ${trackedShipment.destination.code}`,
                    `${trackedShipment.status_label} • ${trackedShipment.progress}% Progress`
                );
            }
        }

        function updateInspector(badge, title, detail) {
            const box = document.getElementById('globe-inspector-box');
            if (!box) return;
            box.replaceChildren();

            const badgeEl = document.createElement('span');
            badgeEl.className = 'inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-mono font-semibold bg-sky-500/20 text-sky-300 border border-sky-500/30';
            badgeEl.textContent = badge;

            const titleEl = document.createElement('p');
            titleEl.className = 'font-semibold text-white mt-1';
            titleEl.textContent = title;

            const detailEl = document.createElement('p');
            detailEl.className = 'text-[11px] text-slate-400 font-mono';
            detailEl.textContent = detail;

            box.append(badgeEl, titleEl, detailEl);
        }
    </script>
</body>
</html>
