<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Cargo Go</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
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

        @keyframes dash-travel {
            from { stroke-dashoffset: 200; }
            to { stroke-dashoffset: 0; }
        }
        .anim-corridor {
            stroke-dasharray: 6 4;
            animation: dash-travel 8s linear infinite;
        }

        @keyframes pulse-radar {
            0% { transform: scale(0.95); opacity: 0.8; }
            50% { transform: scale(1.8); opacity: 0; }
            100% { transform: scale(0.95); opacity: 0; }
        }
        .radar-ping {
            animation: pulse-radar 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes float-telemetry {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        .anim-float {
            animation: float-telemetry 4s ease-in-out infinite;
        }
        .anim-float-delayed {
            animation: float-telemetry 5s ease-in-out 1.5s infinite;
        }

        .bg-grid-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
        }
    </style>
</head>
<body class="h-full bg-[#0B1120] text-slate-100 font-sans antialiased overflow-x-hidden flex">
    <div class="min-h-screen w-full flex flex-col lg:flex-row">

        {{-- Left Hero Showcase (Animated Logistics Telemetry) --}}
        <div class="relative hidden lg:flex lg:w-7/12 flex-col justify-between p-12 bg-[#080D1A] border-r border-slate-800/80 bg-grid-pattern overflow-hidden">
            {{-- Radial Gradient Glows --}}
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

            {{-- Top Branding Header --}}
            <div class="relative z-10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-slate-800 to-[#0F172A] border border-slate-700/80 flex items-center justify-center shadow-lg shadow-black/40">
                        <span class="text-white text-sm font-bold tracking-widest" style="font-family:'Inter',sans-serif;letter-spacing:.12em">CG</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-lg font-bold tracking-tight text-white leading-none">Cargo Go</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-sky-500/10 text-sky-400 border border-sky-500/20">v2.4 LTS</span>
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium tracking-wide uppercase block mt-1">Enterprise Global Logistics Platform</span>
                    </div>
                </div>

                {{-- Telemetry Online Pill --}}
                <div class="flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-slate-900/80 border border-slate-800 text-xs shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="font-mono text-slate-300 font-medium">Telemetry Online</span>
                    <span class="text-slate-500 text-[11px] font-mono">UTC {{ now('UTC')->format('H:i') }}</span>
                </div>
            </div>

            {{-- Center Visual: Animated Global Transit Corridor Graphic --}}
            <div class="relative z-10 my-auto py-8">
                <div class="max-w-xl mx-auto">
                    {{-- Animated Vector Graphic Map --}}
                    <div class="relative rounded-2xl bg-slate-900/60 border border-slate-800 p-6 backdrop-blur-sm shadow-2xl">
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-800/80">
                            <div class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-sky-400"></span>
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-300">Live Telemetry Corridor Stream</span>
                            </div>
                            <span class="text-[11px] font-mono text-slate-400">Transpacific & European Corridors</span>
                        </div>

                        {{-- SVG Route Simulation with Keyframe Animation --}}
                        <div class="relative h-56 w-full flex items-center justify-center">
                            <svg class="w-full h-full" viewBox="0 0 540 220" fill="none" xmlns="http://www.w3.org/2000/svg">
                                {{-- Continental outlines (simplified aesthetic vector geometry) --}}
                                <path d="M40,50 Q100,40 140,70 T170,140 Q130,180 80,160 Z" fill="#131D31" opacity="0.6"/>
                                <path d="M220,40 Q310,30 360,60 T380,120 Q330,150 250,130 Z" fill="#131D31" opacity="0.6"/>
                                <path d="M410,70 Q490,60 520,100 T480,170 Q430,160 400,120 Z" fill="#131D31" opacity="0.6"/>

                                {{-- Transit Corridor Path 1 (Shanghai -> Los Angeles) --}}
                                <path d="M120,80 Q260,30 460,110" stroke="#38BDF8" stroke-width="2" class="anim-corridor" stroke-linecap="round"/>

                                {{-- Transit Corridor Path 2 (Singapore -> Rotterdam) --}}
                                <path d="M140,130 Q280,170 470,120" stroke="#818CF8" stroke-width="1.75" class="anim-corridor" stroke-linecap="round" style="animation-duration: 11s; animation-direction: reverse;"/>

                                {{-- Transit Node: Shanghai Hub (Origin) --}}
                                <g transform="translate(120, 80)">
                                    <circle r="14" fill="#38BDF8" fill-opacity="0.2" class="radar-ping" />
                                    <circle r="5" fill="#38BDF8" />
                                    <circle r="2" fill="#FFFFFF" />
                                    <text x="-10" y="-12" fill="#94A3B8" font-size="10" font-family="'JetBrains Mono', monospace" font-weight="600">CNSHA</text>
                                </g>

                                {{-- In-Transit Active Vessel Node (Moving Corridor Blip) --}}
                                <g transform="translate(290, 68)">
                                    <circle r="12" fill="#34D399" fill-opacity="0.25" class="radar-ping" style="animation-delay: 1s;" />
                                    <rect x="-4" y="-4" width="8" height="8" rx="2" fill="#34D399" />
                                    <text x="-25" y="18" fill="#34D399" font-size="9" font-family="'JetBrains Mono', monospace" font-weight="600">IN-VOYAGE</text>
                                </g>

                                {{-- Transit Node: Los Angeles Discharging Node --}}
                                <g transform="translate(460, 110)">
                                    <circle r="12" fill="#F43F5E" fill-opacity="0.2" class="radar-ping" style="animation-delay: 2s;" />
                                    <circle r="5" fill="#F43F5E" />
                                    <circle r="2" fill="#FFFFFF" />
                                    <text x="-8" y="-10" fill="#94A3B8" font-size="10" font-family="'JetBrains Mono', monospace" font-weight="600">USLAX</text>
                                </g>

                                {{-- Transit Node: Singapore Hub --}}
                                <g transform="translate(140, 130)">
                                    <circle r="4" fill="#818CF8" />
                                    <text x="-10" y="16" fill="#64748B" font-size="9" font-family="'JetBrains Mono', monospace">SGSIN</text>
                                </g>
                            </svg>
                        </div>

                        {{-- Floating Telemetry Badges --}}
                        <div class="grid grid-cols-3 gap-3 pt-4 border-t border-slate-800/80 text-center">
                            <div class="p-2.5 rounded-lg bg-slate-800/40 border border-slate-800">
                                <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider block">State Machine</span>
                                <span class="text-xs font-mono font-bold text-white mt-0.5 block">5-Stage Strict</span>
                            </div>
                            <div class="p-2.5 rounded-lg bg-slate-800/40 border border-slate-800">
                                <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider block">Delay Classifier</span>
                                <span class="text-xs font-mono font-bold text-emerald-400 mt-0.5 block">Deterministic</span>
                            </div>
                            <div class="p-2.5 rounded-lg bg-slate-800/40 border border-slate-800">
                                <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider block">External APIs</span>
                                <span class="text-xs font-mono font-bold text-sky-400 mt-0.5 block">2 Live Services</span>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Feature Cards --}}
                    <div class="mt-6 grid grid-cols-2 gap-4">
                        <div class="p-3.5 rounded-xl bg-slate-900/50 border border-slate-800/80 anim-float">
                            <div class="flex items-center gap-2.5">
                                <div class="h-7 w-7 rounded-lg bg-sky-500/10 text-sky-400 flex items-center justify-center shrink-0">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-white">Append-Only Milestones</p>
                                    <p class="text-[11px] text-slate-400">Audit-grade event integrity</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-xl bg-slate-900/50 border border-slate-800/80 anim-float-delayed">
                            <div class="flex items-center gap-2.5">
                                <div class="h-7 w-7 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center shrink-0">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-white">3-Role RBAC & Multi-Tenant</p>
                                    <p class="text-[11px] text-slate-400">Strict data isolation policy</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bottom Academic / UAS Footer Note --}}
            <div class="relative z-10 flex items-center justify-between text-xs text-slate-500 border-t border-slate-800/80 pt-4">
                <span>UAS Web Programming 2 • Project Examination</span>
                <span class="font-mono">Laravel 12 • Leaflet.js • Sanctum</span>
            </div>
        </div>

        {{-- Right Form Pane (Authentication & UAS Quick-Fill Role Switcher) --}}
        <div class="w-full lg:w-5/12 flex items-center justify-center p-6 sm:p-10 lg:p-14 bg-white text-slate-900 min-h-screen">
            <div class="w-full max-w-md">

                {{-- Mobile Brand Logo Header --}}
                <div class="lg:hidden text-center mb-8">
                    <div class="inline-flex items-center justify-center h-12 w-12 rounded-xl bg-[#0F172A] mb-3 shadow-md">
                        <span class="text-white text-sm font-bold tracking-widest" style="font-family:'Inter',sans-serif;letter-spacing:.12em">CG</span>
                    </div>
                    <h1 class="text-2xl font-bold text-[#0F172A] tracking-tight">Cargo Go</h1>
                    <p class="mt-1 text-xs text-slate-500">Global Shipment Visibility Platform</p>
                </div>

                {{-- Sign In Title Header --}}
                <div class="mb-7">
                    <div class="hidden lg:flex items-center gap-2.5 mb-5">
                        <div class="h-8 w-8 rounded-lg bg-[#0F172A] flex items-center justify-center shrink-0">
                            <span class="text-white text-xs font-bold" style="letter-spacing:.12em">CG</span>
                        </div>
                        <span class="text-sm font-bold tracking-tight text-[#0F172A]">Cargo Go</span>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">Sign in to your account</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Access your logistics operations dashboard and consignment stream.</p>
                </div>

                {{-- UAS EVALUATOR QUICK ROLE SELECTOR (Essential for smooth exam defense!) --}}
                <div class="mb-6 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            Demo Role Quick-Fill (UAS Defense)
                        </span>
                        <span class="text-[10px] text-slate-400">1-Click Auto-Fill</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        {{-- Admin Button --}}
                        <button type="button" onclick="fillCredentials('admin@cargotrace.com', 'password', 'admin')"
                            id="btn-role-admin"
                            class="role-selector-btn py-2 px-2.5 rounded-lg border border-slate-200 bg-white hover:border-emerald-500 hover:bg-emerald-50/50 text-left transition flex flex-col group">
                            <span class="text-[11px] font-bold text-slate-800 group-hover:text-emerald-700 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Admin
                            </span>
                            <span class="text-[10px] text-slate-400 mt-0.5 font-mono">Full Control</span>
                        </button>

                        {{-- Operator Button --}}
                        <button type="button" onclick="fillCredentials('operator@cargotrace.com', 'password', 'operator')"
                            id="btn-role-operator"
                            class="role-selector-btn py-2 px-2.5 rounded-lg border border-slate-200 bg-white hover:border-blue-500 hover:bg-blue-50/50 text-left transition flex flex-col group">
                            <span class="text-[11px] font-bold text-slate-800 group-hover:text-blue-700 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span> Operator
                            </span>
                            <span class="text-[10px] text-slate-400 mt-0.5 font-mono">Logistics Ops</span>
                        </button>

                        {{-- Customer Button --}}
                        <button type="button" onclick="fillCredentials('customer@cargotrace.com', 'password', 'customer')"
                            id="btn-role-customer"
                            class="role-selector-btn py-2 px-2.5 rounded-lg border border-slate-200 bg-white hover:border-indigo-500 hover:bg-indigo-50/50 text-left transition flex flex-col group">
                            <span class="text-[11px] font-bold text-slate-800 group-hover:text-indigo-700 flex items-center gap-1">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span> Customer
                            </span>
                            <span class="text-[10px] text-slate-400 mt-0.5 font-mono">Multi-Tenant</span>
                        </button>
                    </div>
                </div>

                {{-- Status Messages --}}
                @if(session('status'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-3.5">
                    <p class="text-xs text-emerald-800 font-medium">{{ session('status') }}</p>
                </div>
                @endif

                @if($errors->any())
                <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 p-3.5">
                    <ul class="text-xs text-rose-800 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-4" id="loginForm">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email address</label>
                        <div class="relative rounded-lg shadow-2xs">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email', 'admin@cargotrace.com') }}" required autofocus
                                class="w-full rounded-lg border border-slate-300 pl-10 pr-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                                placeholder="name@company.com">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                        </div>
                        <div class="relative rounded-lg shadow-2xs">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </div>
                            <input type="password" name="password" id="password" value="password" required
                                class="w-full rounded-lg border border-slate-300 pl-10 pr-10 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition">
                                <svg id="eyeIcon" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" id="remember" checked class="rounded border-slate-300 text-[#0F172A] focus:ring-[#0F172A]">
                            <span class="text-xs text-slate-600">Keep me signed in</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full rounded-lg bg-[#0F172A] hover:bg-slate-800 text-white py-2.5 px-4 text-sm font-semibold shadow-sm hover:shadow transition-all duration-200 flex items-center justify-center gap-2 group">
                            <span>Sign in</span>
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </div>
                </form>

                <p class="mt-6 text-center text-xs text-slate-500">
                    New stakeholder? <a href="{{ route('register') }}" class="font-semibold text-[#0F172A] hover:underline">Register customer account</a>
                </p>

                {{-- Academic Defense Badge --}}
                <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                    <span class="flex items-center gap-1">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> System Ready
                    </span>
                    <span>State Machine • Deterministic ETA</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillCredentials(email, password, role) {
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');

            emailInput.value = email;
            passInput.value = password;

            // Highlight inputs subtly
            emailInput.classList.add('ring-2', 'ring-[#0F172A]');
            passInput.classList.add('ring-2', 'ring-[#0F172A]');

            setTimeout(() => {
                emailInput.classList.remove('ring-2', 'ring-[#0F172A]');
                passInput.classList.remove('ring-2', 'ring-[#0F172A]');
            }, 600);

            // Highlight active button
            document.querySelectorAll('.role-selector-btn').forEach(btn => {
                btn.classList.remove('border-slate-900', 'bg-slate-100');
            });
            const activeBtn = document.getElementById('btn-role-' + role);
            if (activeBtn) {
                activeBtn.classList.add('border-slate-900', 'bg-slate-100');
            }
        }

        function togglePasswordVisibility() {
            const passInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            } else {
                passInput.type = 'password';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
            }
        }
    </script>
</body>
</html>
