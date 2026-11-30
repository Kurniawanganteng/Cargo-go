<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargo Go — International Freight &amp; Global Shipment Visibility</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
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
        #global-network-map { height: 460px; width: 100%; z-index: 1; }
        @keyframes ken-burns {
            0% { transform: scale(1) translate3d(0, 0, 0); }
            50% { transform: scale(1.05) translate3d(-0.5%, -0.5%, 0); }
            100% { transform: scale(1) translate3d(0, 0, 0); }
        }
        .anim-ken-burns {
            animation: ken-burns 26s ease-in-out infinite;
            will-change: transform;
        }
        .leaflet-popup-content-wrapper {
            border-radius: 0.75rem;
            border: 1px solid #E2E8F0;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15);
            padding: 0;
        }
        .leaflet-popup-content { margin: 0; }
    </style>
</head>
<body class="bg-[#F8FAFC] font-sans text-slate-800 antialiased selection:bg-[#0F172A] selection:text-white">

    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                <div class="h-8 w-8 rounded-lg bg-[#0F172A] flex items-center justify-center shadow-xs transition-transform group-hover:scale-105">
                    <span class="text-white text-xs font-bold tracking-widest" style="letter-spacing:.12em">CG</span>
                </div>
                <div class="leading-tight">
                    <span class="block text-[15px] font-bold text-[#0F172A] tracking-tight leading-none">Cargo Go</span>
                    <span class="block text-[10px] text-slate-400 font-medium tracking-wider uppercase leading-none mt-0.5">International Logistics</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-xs font-semibold text-slate-600">
                <a href="#track" class="hover:text-[#0F172A] transition">Track Cargo</a>
                <a href="#corridors" class="hover:text-[#0F172A] transition">Global Corridors</a>
                <a href="#services" class="hover:text-[#0F172A] transition">Freight Modes</a>
                <a href="#hubs" class="hover:text-[#0F172A] transition">Ports &amp; Hubs</a>
            </nav>

            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#0F172A] px-4 py-2 text-xs font-semibold text-white shadow-xs hover:bg-slate-800 transition">
                        Open Dashboard
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 text-xs font-semibold text-slate-700 hover:text-[#0F172A] transition">
                        Sign in
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-[#0F172A] px-4 py-2 text-xs font-semibold text-white shadow-xs hover:bg-slate-800 transition">
                        Create Account
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Section 1: International Hero & Quick Waybill Tracker --}}
    <section id="track" class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                {{-- Left Column: Headline, Public Waybill Search & Coverage Stats --}}
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-semibold text-slate-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        <span>Ocean Freight &bull; Air Cargo &bull; Cross-Border Overland</span>
                    </div>

                    <div class="space-y-3">
                        <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold tracking-tight text-[#0F172A] leading-[1.15]">
                            Global Cargo Visibility Across International Corridors.
                        </h1>
                        <p class="text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed">
                            Track container shipments, air cargo consignments, and cross-border logistics across major seaports and air hubs connecting Asia-Pacific, Middle East, Europe, and North America.
                        </p>
                    </div>

                    {{-- Public Waybill Lookup Bar --}}
                    <div class="bg-[#F8FAFC] p-4 sm:p-5 rounded-xl border border-slate-200 shadow-2xs space-y-3">
                        <form method="GET" action="{{ route('home') }}#track" class="flex flex-col sm:flex-row gap-2.5">
                            <div class="relative flex-1">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                    </svg>
                                </div>
                                <input type="text" name="track" value="{{ $trackingQuery }}"
                                    placeholder="Enter shipment / waybill number (e.g. CT-20261114-PAC001)"
                                    class="w-full rounded-lg border border-slate-300 bg-white pl-10 pr-3.5 py-2.5 text-sm font-mono text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-2 focus:ring-[#0F172A]/10 outline-none transition">
                            </div>
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F172A] hover:bg-slate-800 px-5 py-2.5 text-xs font-semibold text-white shadow-xs transition shrink-0">
                                Track Shipment
                            </button>
                        </form>
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                            <span>Instant milestone &amp; ETA lookup by exact waybill number.</span>
                            @guest
                            <a href="{{ route('login') }}" class="font-semibold text-[#0F172A] hover:underline">
                                Sign in for full customer portal &rarr;
                            </a>
                            @endguest
                        </div>

                        {{-- Public Tracking Result Card (Sanitized) --}}
                        @if($trackedShipment)
                        <div class="mt-3 bg-white rounded-xl border border-slate-200 p-4 space-y-4 shadow-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                                <div>
                                    <span class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 block">Waybill Status</span>
                                    <span class="font-mono text-sm font-bold text-[#0F172A]">{{ $trackedShipment['shipment_number'] }}</span>
                                    <span class="text-xs text-slate-500 ml-2">&bull; {{ $trackedShipment['carrier_name'] }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                        {{ $trackedShipment['status_label'] }}
                                    </span>
                                    @if($trackedShipment['is_delayed'])
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Delayed +{{ $trackedShipment['delay_hours'] }}h
                                    </span>
                                    @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        On Schedule
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs items-center">
                                <div>
                                    <span class="text-[10px] uppercase text-slate-400 font-semibold block">Origin Hub</span>
                                    <span class="font-semibold text-slate-900">{{ $trackedShipment['origin']['name'] ?? 'Origin' }}</span>
                                    <span class="block font-mono text-[11px] text-slate-500">{{ $trackedShipment['origin']['code'] ?? '' }} &bull; {{ $trackedShipment['origin']['country'] ?? '' }}</span>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between text-[11px] font-mono text-slate-600 mb-1">
                                        <span>Transit Progress</span>
                                        <span>{{ $trackedShipment['progress'] }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                        <div class="bg-[#0F172A] h-2 rounded-full" style="width: {{ $trackedShipment['progress'] }}%"></div>
                                    </div>
                                    <span class="block text-[10px] font-mono text-slate-400 mt-1 text-center">
                                        ETA: {{ $trackedShipment['estimated_arrival'] ?? $trackedShipment['expected_arrival'] ?? 'Pending' }}
                                    </span>
                                </div>
                                <div class="sm:text-right">
                                    <span class="text-[10px] uppercase text-slate-400 font-semibold block">Destination Hub</span>
                                    <span class="font-semibold text-slate-900">{{ $trackedShipment['destination']['name'] ?? 'Destination' }}</span>
                                    <span class="block font-mono text-[11px] text-slate-500">{{ $trackedShipment['destination']['code'] ?? '' }} &bull; {{ $trackedShipment['destination']['country'] ?? '' }}</span>
                                </div>
                            </div>

                            @if(count($trackedShipment['events']) > 0)
                            <div class="pt-3 border-t border-slate-100 space-y-2">
                                <span class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 block">Recent Milestones</span>
                                @foreach($trackedShipment['events'] as $ev)
                                <div class="flex items-start justify-between gap-3 text-xs">
                                    <div class="flex items-start gap-2">
                                        <span class="mt-1 h-2 w-2 rounded-full bg-[#0F172A] shrink-0"></span>
                                        <div>
                                            <span class="font-semibold text-slate-800">{{ $ev['status'] }}</span>
                                            <span class="text-slate-500">at {{ $ev['location'] }}</span>
                                            @if($ev['description'])
                                            <p class="text-[11px] text-slate-500">{{ $ev['description'] }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="font-mono text-[11px] text-slate-400 shrink-0">{{ $ev['occurred_at'] }}</span>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @elseif($trackingNotFound)
                        <div class="mt-3 rounded-lg bg-amber-50 border border-amber-200 px-4 py-3 text-xs text-amber-800">
                            No active waybill found for <strong class="font-mono">{{ $trackingQuery }}</strong>. Please check the shipment number or sign in to view your account shipments.
                        </div>
                        @endif
                    </div>

                    {{-- Coverage KPI Strip --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2">
                        <div class="border-l-2 border-[#0F172A] pl-3">
                            <span class="text-xl font-bold font-mono text-[#0F172A]">{{ $stats['countries'] }}</span>
                            <span class="block text-xs text-slate-500">Countries Linked</span>
                        </div>
                        <div class="border-l-2 border-emerald-500 pl-3">
                            <span class="text-xl font-bold font-mono text-[#0F172A]">{{ $stats['ports'] }}</span>
                            <span class="block text-xs text-slate-500">Deep-Sea Ports</span>
                        </div>
                        <div class="border-l-2 border-sky-500 pl-3">
                            <span class="text-xl font-bold font-mono text-[#0F172A]">{{ $stats['airports'] }}</span>
                            <span class="block text-xs text-slate-500">Air Cargo Hubs</span>
                        </div>
                        <div class="border-l-2 border-slate-400 pl-3">
                            <span class="text-xl font-bold font-mono text-[#0F172A]">{{ $stats['carriers'] }}</span>
                            <span class="block text-xs text-slate-500">Global Carriers</span>
                        </div>
                    </div>
                </div>

                {{-- Right Column: HD Maritime Container Port Visual --}}
                <div class="lg:col-span-5">
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200 shadow-lg bg-slate-900 aspect-[4/5] max-h-[500px] w-full">
                        <img src="{{ asset('images/cargo-hero.jpg') }}"
                             alt="International Container Shipping Terminal"
                             class="h-full w-full object-cover object-center anim-ken-burns">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <div class="absolute bottom-0 inset-x-0 p-6 text-white space-y-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/15 backdrop-blur-md border border-white/20">
                                International Trade Network
                            </span>
                            <p class="text-sm font-semibold leading-snug">
                                Real-time corridor coordination from Asia-Pacific export terminals to European &amp; North American gateways.
                            </p>
                            <p class="text-[11px] font-mono text-slate-300">
                                SGSIN &bull; CNSHA &bull; IDTPP &bull; AEJEA &bull; NLRTM &bull; USLAX
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Section 2: Interactive Global Corridors Map --}}
    <section id="corridors" class="py-14 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">International Network</span>
                <h2 class="text-2xl font-bold tracking-tight text-[#0F172A] mt-1">Active Shipping Corridors &amp; Global Hubs</h2>
                <p class="text-sm text-slate-500 mt-1">Explore live port and airport connections across transpacific, European, and Southeast Asian trade lanes.</p>
            </div>

            {{-- Corridor Interactive Filter Tabs --}}
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="selectCorridor('all')" id="corridor-btn-all"
                    class="corridor-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#0F172A] text-white shadow-xs transition">
                    All Lanes
                </button>
                @foreach($corridors as $corridor)
                <button type="button" onclick="selectCorridor('{{ $corridor['id'] }}')" id="corridor-btn-{{ $corridor['id'] }}"
                    class="corridor-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                    {{ $corridor['name'] }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Map Container Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="relative bg-slate-100">
                <div id="global-network-map"></div>
                <div class="absolute bottom-4 left-4 z-[400] bg-white/95 backdrop-blur-sm p-3 rounded-xl border border-slate-200 shadow-md text-[11px] text-slate-700 space-y-1.5 hidden sm:block">
                    <span class="font-bold text-slate-900 uppercase tracking-wider block text-[10px]">Network Legend</span>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        <span>Maritime Seaport Terminal</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                        <span>International Air Cargo Hub</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-4 border-t-2 border-dashed border-[#0F172A] inline-block"></span>
                        <span>Ocean / Air Freight Corridor</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4 Trade Corridor Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($corridors as $corridor)
            <button type="button" onclick="selectCorridor('{{ $corridor['id'] }}')"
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
                <span class="mt-4 text-[11px] font-semibold text-[#0F172A] inline-flex items-center gap-1">
                    Focus on map &rarr;
                </span>
            </button>
            @endforeach
        </div>
    </section>

    {{-- Section 3: Multi-Modal Services & Global Carrier Partners --}}
    <section id="services" class="bg-white border-y border-slate-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Multi-Modal Operations</span>
                <h2 class="text-2xl font-bold tracking-tight text-[#0F172A] mt-1">Integrated International Freight Modes</h2>
                <p class="text-sm text-slate-500 mt-1">Unified milestone logging, weather context, and delay threshold rules across every transport mode.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 rounded-xl border border-slate-200 bg-[#F8FAFC]">
                    <div class="h-10 w-10 rounded-lg bg-[#0F172A] text-white flex items-center justify-center mb-4">
                        <x-carrier-icon type="SEA" class="h-5 w-5" />
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Ocean Container Freight</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Full-container (FCL) and consolidated ocean shipments across transpacific and Asia-Europe shipping lines with port checkpoint logging.
                    </p>
                </div>

                <div class="p-6 rounded-xl border border-slate-200 bg-[#F8FAFC]">
                    <div class="h-10 w-10 rounded-lg bg-[#0F172A] text-white flex items-center justify-center mb-4">
                        <x-carrier-icon type="AIR" class="h-5 w-5" />
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Priority Air Cargo</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        High-priority international air freight connecting major cargo airports in Jakarta, Singapore, Dubai, and Frankfurt with destination weather telemetry.
                    </p>
                </div>

                <div class="p-6 rounded-xl border border-slate-200 bg-[#F8FAFC]">
                    <div class="h-10 w-10 rounded-lg bg-[#0F172A] text-white flex items-center justify-center mb-4">
                        <x-carrier-icon type="LAND" class="h-5 w-5" />
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Cross-Border Overland</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Seamless port-to-warehouse intermodal road and rail distribution with strict lifecycle state validation and customs exception workflows.
                    </p>
                </div>
            </div>

            {{-- Partner Carriers --}}
            @if($carriers->count() > 0)
            <div class="pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Active Global Carrier Partners</h3>
                        <p class="text-xs text-slate-500">Registered maritime, air, and overland transport operators</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($carriers as $carrier)
                    <div class="p-4 rounded-xl border border-slate-200 bg-white flex items-start gap-3">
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

    {{-- Section 4: Global Ports & Air Hubs Directory --}}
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
                            <th class="py-3 px-4 sm:px-6 text-right">Coordinates</th>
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
                            <td class="py-3 px-4 sm:px-6 text-right font-mono text-slate-500">
                                {{ number_format((float) $loc->latitude, 4) }}, {{ number_format((float) $loc->longitude, 4) }}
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
            <div class="flex items-center gap-5">
                <a href="#track" class="hover:text-[#0F172A] transition">Track Cargo</a>
                <a href="{{ route('login') }}" class="hover:text-[#0F172A] transition">Sign In</a>
                <a href="{{ route('register') }}" class="hover:text-[#0F172A] transition">Register</a>
                <span>&copy; {{ date('Y') }} Cargo Go</span>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        const hubs = @json($networkHubs);
        const corridors = @json($corridors);
        let networkMap = null;
        let networkLayer = null;

        function unwrapAntimeridian(points) {
            if (!points || points.length === 0) return [];
            const unwrapped = [[points[0][0], points[0][1]]];
            for (let i = 1; i < points.length; i++) {
                let lng = points[i][1];
                const prevLng = unwrapped[i - 1][1];
                while (lng - prevLng > 180) lng -= 360;
                while (lng - prevLng < -180) lng += 360;
                unwrapped.push([points[i][0], lng]);
            }
            return unwrapped;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const el = document.getElementById('global-network-map');
            if (!el) return;

            networkMap = L.map('global-network-map', {
                worldCopyJump: true,
                minZoom: 2,
                maxZoom: 16
            }).setView([22, 65], 2);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(networkMap);

            networkLayer = L.featureGroup().addTo(networkMap);
            renderNetwork('all');
        });

        function renderNetwork(corridorId) {
            if (!networkLayer) return;
            networkLayer.clearLayers();

            const hubByCode = {};
            hubs.forEach(h => { hubByCode[h.code] = h; });

            const bounds = [];
            const activeCorridors = corridorId === 'all'
                ? corridors
                : corridors.filter(c => c.id === corridorId);

            // Draw trade corridors
            activeCorridors.forEach(c => {
                const orig = hubByCode[c.origin_code];
                const dest = hubByCode[c.destination_code];
                if (!orig || !dest) return;

                const points = unwrapAntimeridian([[orig.lat, orig.lng], [dest.lat, dest.lng]]);
                points.forEach(p => bounds.push(p));

                const color = c.mode === 'AIR' ? '#0284C7' : (c.mode === 'LAND' ? '#4F46E5' : '#0F172A');
                L.polyline(points, {
                    color: color,
                    weight: corridorId === 'all' ? 2.2 : 3.2,
                    opacity: 0.78,
                    dashArray: c.mode === 'LAND' ? null : '7, 6'
                }).addTo(networkLayer).bindPopup(`
                    <div style="padding:12px;font-family:Inter,sans-serif;min-width:200px;">
                        <span style="font-size:10px;font-weight:700;color:#64748B;text-transform:uppercase;">${c.mode} Corridor</span>
                        <strong style="display:block;font-size:13px;color:#0F172A;margin-top:2px;">${c.name}</strong>
                        <span style="display:block;font-family:JetBrains Mono,monospace;font-size:11px;color:#334155;margin-top:4px;">${c.route}</span>
                        <span style="display:inline-block;margin-top:6px;font-size:10px;font-weight:600;color:#047857;background:#ECFDF5;padding:2px 6px;border-radius:4px;">Transit: ${c.transit}</span>
                    </div>
                `);
            });

            // Plot hubs (including Pacific +360 wraparound for Americas hubs so Transpacific routes terminate cleanly on markers)
            hubs.forEach(h => {
                const isAir = h.type === 'AIRPORT';
                const markerColor = isAir ? '#0EA5E9' : '#10B981';
                const lngCopies = h.lng < 0 ? [h.lng, h.lng + 360] : [h.lng];

                lngCopies.forEach(lngVal => {
                    const marker = L.circleMarker([h.lat, lngVal], {
                        radius: 6,
                        fillColor: markerColor,
                        color: '#FFFFFF',
                        weight: 2,
                        fillOpacity: 0.95
                    }).addTo(networkLayer);

                    marker.bindPopup(`
                        <div style="padding:12px;font-family:Inter,sans-serif;min-width:190px;">
                            <span style="font-size:10px;font-weight:700;color:${markerColor};text-transform:uppercase;">${h.type}</span>
                            <strong style="display:block;font-size:13px;color:#0F172A;margin-top:2px;">${h.name} (${h.code})</strong>
                            <span style="display:block;font-size:11px;color:#64748B;margin-top:2px;">${h.city}, ${h.country}</span>
                            <span style="display:block;font-family:JetBrains Mono,monospace;font-size:10px;color:#94A3B8;margin-top:4px;">${h.lat.toFixed(4)}, ${h.lng.toFixed(4)}</span>
                        </div>
                    `);
                });

                if (corridorId === 'all') {
                    bounds.push([h.lat, h.lng < 0 ? h.lng + 360 : h.lng]);
                }
            });

            if (bounds.length > 0) {
                networkMap.fitBounds(bounds, { padding: [50, 50], maxZoom: 5 });
            }
        }

        function selectCorridor(id) {
            document.querySelectorAll('.corridor-btn').forEach(btn => {
                btn.classList.remove('bg-[#0F172A]', 'text-white');
                btn.classList.add('bg-white', 'text-slate-700', 'border', 'border-slate-300');
            });
            const active = document.getElementById('corridor-btn-' + id);
            if (active) {
                active.classList.remove('bg-white', 'text-slate-700', 'border', 'border-slate-300');
                active.classList.add('bg-[#0F172A]', 'text-white');
            }
            renderNetwork(id);
        }
    </script>
</body>
</html>
