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

        @keyframes progress-live {
            0% { width: 35%; }
            50% { width: 68%; }
            100% { width: 35%; }
        }
        .anim-progress {
            animation: progress-live 6s ease-in-out infinite;
        }

        @keyframes pulse-subtle {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.04); opacity: 0.85; }
        }
        .anim-pulse-subtle {
            animation: pulse-subtle 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="h-full bg-[#F8FAFC] font-sans text-slate-800 antialiased flex items-center justify-center min-h-screen p-4 sm:p-6 lg:p-8">

    {{-- Main Container Card --}}
    <div class="w-full max-w-4xl bg-white rounded-2xl border border-slate-200/90 shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-12">

        {{-- Left Column: Live Logistics Tracker Preview (Natural & Real Logistics Context) --}}
        <div class="md:col-span-5 bg-gradient-to-br from-slate-900 via-slate-850 to-[#0F172A] text-white p-7 sm:p-8 flex flex-col justify-between border-b md:border-b-0 md:border-r border-slate-800">
            <div>
                {{-- Logo & App Identity --}}
                <div class="flex items-center gap-2.5 mb-6">
                    <div class="h-9 w-9 rounded-xl bg-white text-[#0F172A] flex items-center justify-center font-bold text-xs tracking-wider shadow-md shrink-0">
                        CG
                    </div>
                    <div>
                        <span class="block text-base font-bold tracking-tight text-white leading-none">Cargo Go</span>
                        <span class="block text-[10px] text-slate-400 font-medium tracking-wide uppercase mt-0.5">Sistem Informasi Logistik</span>
                    </div>
                </div>

                <div class="mb-5">
                    <h2 class="text-lg font-bold text-white tracking-tight">Pelacakan Kargo Real-Time</h2>
                    <p class="text-xs text-slate-400 mt-1">Platform manajemen status pengiriman, rute pelabuhan, dan pemantauan anomali perjalanan.</p>
                </div>

                {{-- Real-World Animated Tracking Waybill Preview Card --}}
                <div class="rounded-xl bg-slate-800/80 border border-slate-700/80 p-4 shadow-inner space-y-3">
                    <div class="flex items-center justify-between pb-2.5 border-b border-slate-700/70">
                        <div>
                            <span class="text-[10px] uppercase font-semibold text-slate-400 block">Nomor Resi / Waybill</span>
                            <span class="text-xs font-mono font-bold text-sky-400">CG-2024-9102</span>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            IN TRANSIT
                        </span>
                    </div>

                    {{-- Origin & Destination --}}
                    <div class="space-y-2 text-xs">
                        <div class="flex items-start gap-2.5">
                            <div class="h-5 w-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-[10px] font-bold mt-0.5 shrink-0">
                                A
                            </div>
                            <div>
                                <span class="font-semibold text-white block">Tanjung Priok, Jakarta</span>
                                <span class="text-[10px] text-slate-400 font-mono">Berangkat: 28 Nov 08:30 WIB</span>
                            </div>
                        </div>

                        {{-- Animated Progress Route --}}
                        <div class="pl-2.5 py-1">
                            <div class="w-full bg-slate-700 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-gradient-to-r from-sky-400 to-emerald-400 h-1.5 rounded-full anim-progress"></div>
                            </div>
                            <span class="text-[10px] text-slate-400 font-mono mt-1 block">Posisi: Selat Malaka (Kecepatan 18 knots)</span>
                        </div>

                        <div class="flex items-start gap-2.5">
                            <div class="h-5 w-5 rounded-full bg-sky-500/20 text-sky-400 flex items-center justify-center text-[10px] font-bold mt-0.5 shrink-0">
                                B
                            </div>
                            <div>
                                <span class="font-semibold text-white block">Tanjung Perak, Surabaya</span>
                                <span class="text-[10px] text-emerald-400 font-mono">Estimasi Tiba: Tepat Waktu</span>
                            </div>
                        </div>
                    </div>

                    {{-- Live Telemetry Status --}}
                    <div class="pt-2.5 border-t border-slate-700/70 flex items-center justify-between text-[10px] text-slate-400">
                        <span class="flex items-center gap-1">
                            <svg class="h-3.5 w-3.5 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z" />
                            </svg>
                            Cuaca Tujuan: 27°C Cerah
                        </span>
                        <span class="font-mono text-emerald-400">API Active</span>
                    </div>
                </div>
            </div>

            {{-- UAS Info Badge --}}
            <div class="mt-6 pt-4 border-t border-slate-800 text-[11px] text-slate-400 flex items-center justify-between">
                <span>Final Project UAS Web 2</span>
                <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 font-mono text-[10px]">Laravel 12</span>
            </div>
        </div>

        {{-- Right Column: Clean Form & UAS One-Click Role Switcher --}}
        <div class="md:col-span-7 p-7 sm:p-10 flex flex-col justify-center">

            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Sign in to your account</h1>
                <p class="text-xs text-slate-500 mt-1">Gunakan akun sesuai peran (Role) untuk melihat perbedaan fungsi pada sistem.</p>
            </div>

            {{-- TOMBOL CEPAT DEMO UAS (Sangat memudahkan saat presentasi di depan dosen!) --}}
            <div class="mb-6 p-3 rounded-xl bg-slate-50 border border-slate-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-600 flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        Pilih Akun Demo (Ujian UAS)
                    </span>
                    <span class="text-[10px] text-slate-400">Klik untuk isi otomatis</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="pilihAkun('admin@cargotrace.com', 'password', this)"
                        class="btn-demo py-2 px-2 rounded-lg border border-slate-300 bg-white hover:border-emerald-500 hover:bg-emerald-50/50 text-left transition">
                        <span class="block text-[11px] font-bold text-slate-800 flex items-center gap-1">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Admin
                        </span>
                        <span class="block text-[9px] text-slate-400 mt-0.5">Kelola Semua</span>
                    </button>

                    <button type="button" onclick="pilihAkun('operator@cargotrace.com', 'password', this)"
                        class="btn-demo py-2 px-2 rounded-lg border border-slate-300 bg-white hover:border-blue-500 hover:bg-blue-50/50 text-left transition">
                        <span class="block text-[11px] font-bold text-slate-800 flex items-center gap-1">
                            <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span> Operator
                        </span>
                        <span class="block text-[9px] text-slate-400 mt-0.5">Operasional</span>
                    </button>

                    <button type="button" onclick="pilihAkun('customer@cargotrace.com', 'password', this)"
                        class="btn-demo py-2 px-2 rounded-lg border border-slate-300 bg-white hover:border-indigo-500 hover:bg-indigo-50/50 text-left transition">
                        <span class="block text-[11px] font-bold text-slate-800 flex items-center gap-1">
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span> Customer
                        </span>
                        <span class="block text-[9px] text-slate-400 mt-0.5">Lacak Resi</span>
                    </button>
                </div>
            </div>

            {{-- Alert Messages --}}
            @if(session('status'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-3">
                <p class="text-xs text-emerald-800">{{ session('status') }}</p>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 p-3">
                <ul class="text-xs text-rose-800 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email address</label>
                    <input type="email" name="email" id="email" value="{{ old('email', 'admin@cargotrace.com') }}" required autofocus
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="name@company.com">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                    </div>
                    <div class="relative">
                        <input type="password" name="password" id="password" value="password" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 pr-10 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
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
                        <span class="text-xs text-slate-600">Ingat saya</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full rounded-lg bg-[#0F172A] hover:bg-slate-800 text-white py-2.5 px-4 text-sm font-semibold shadow-sm transition">
                        Sign in
                    </button>
                </div>
            </form>

            <p class="mt-6 text-center text-xs text-slate-500">
                Belum punya akun pelanggan? <a href="{{ route('register') }}" class="font-semibold text-[#0F172A] hover:underline">Daftar Akun Customer</a>
            </p>
        </div>
    </div>

    <script>
        function pilihAkun(email, password, element) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;

            document.querySelectorAll('.btn-demo').forEach(btn => {
                btn.classList.remove('border-[#0F172A]', 'bg-slate-100');
            });
            if (element) {
                element.classList.add('border-[#0F172A]', 'bg-slate-100');
            }
        }

        function togglePassword() {
            const pass = document.getElementById('password');
            const eye = document.getElementById('eyeIcon');
            if (pass.type === 'password') {
                pass.type = 'text';
                eye.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            } else {
                pass.type = 'password';
                eye.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
            }
        }
    </script>
</body>
</html>
