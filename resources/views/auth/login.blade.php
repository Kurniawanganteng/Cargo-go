<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Cargo Go</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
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
            50% { transform: scale(1.06) translate3d(-0.8%, -0.5%, 0); }
            100% { transform: scale(1) translate3d(0, 0, 0); }
        }
        .anim-ken-burns {
            animation: ken-burns 26s ease-in-out infinite;
            will-change: transform;
        }

        @keyframes fade-in-up {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .anim-enter {
            animation: fade-in-up 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-enter-delay {
            animation: fade-in-up 0.65s cubic-bezier(0.16, 1, 0.3, 1) 0.12s both;
        }
    </style>
</head>
<body class="h-full bg-white font-sans text-slate-800 antialiased selection:bg-[#0F172A] selection:text-white">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        {{-- Left Pane: Clean Enterprise Sign-In Form --}}
        <div class="lg:col-span-5 flex flex-col justify-between px-6 py-8 sm:px-12 lg:px-14 xl:px-16 bg-white">

            {{-- Brand Header --}}
            <div class="flex items-center justify-between anim-enter">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="h-9 w-9 rounded-lg bg-[#0F172A] flex items-center justify-center shadow-sm transition-transform duration-200 group-hover:scale-105">
                        <span class="text-white text-xs font-bold tracking-widest" style="letter-spacing:.12em">CG</span>
                    </div>
                    <div class="leading-tight">
                        <span class="block text-[15px] font-bold text-[#0F172A] tracking-tight leading-none">Cargo Go</span>
                        <span class="block text-[10px] text-slate-400 font-medium tracking-wider uppercase leading-none mt-1">Global Logistics</span>
                    </div>
                </a>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-[#0F172A] transition inline-flex items-center gap-1">
                    &larr; Home
                </a>
            </div>

            {{-- Center Form --}}
            <div class="w-full max-w-sm mx-auto my-auto py-10 anim-enter-delay">
                {{-- Mobile Compact HD Banner --}}
                <div class="lg:hidden mb-6 relative h-32 rounded-xl overflow-hidden shadow-sm border border-slate-200">
                    <img src="{{ asset('images/cargo-hero.jpg') }}" alt="Cargo Go Maritime Terminal" class="h-full w-full object-cover anim-ken-burns">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent flex items-end p-3.5">
                        <p class="text-xs font-medium text-white">Real-time ocean, air, and overland cargo tracking.</p>
                    </div>
                </div>

                <div class="mb-7">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Sign in</h1>
                    <p class="mt-1.5 text-sm text-slate-500">Enter your credentials to access your logistics workspace.</p>
                </div>

                @if(session('status'))
                <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 p-3.5">
                    <p class="text-xs font-medium text-emerald-800">{{ session('status') }}</p>
                </div>
                @endif

                @if($errors->any())
                <div class="mb-5 rounded-lg bg-rose-50 border border-rose-200 p-3.5">
                    <ul class="text-xs text-rose-800 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4" onsubmit="setLoadingState()">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email address</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-[#0F172A] focus:ring-2 focus:ring-[#0F172A]/10 outline-none transition"
                            placeholder="name@company.com">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                        </div>
                        <div class="relative">
                            <input type="password" name="password" id="password" required autocomplete="current-password"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 pr-10 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-[#0F172A] focus:ring-2 focus:ring-[#0F172A]/10 outline-none transition"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePassword()" aria-label="Toggle password visibility"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition">
                                <svg id="eyeIcon" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded border-slate-300 text-[#0F172A] focus:ring-[#0F172A]">
                            <span class="text-xs text-slate-600">Keep me signed in</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" id="submitBtn"
                            class="w-full rounded-lg bg-[#0F172A] hover:bg-slate-800 active:scale-[0.99] text-white py-2.5 px-4 text-sm font-semibold shadow-sm transition-all duration-150 flex items-center justify-center gap-2 group">
                            <span id="submitText">Sign in</span>
                            <svg id="submitArrow" class="h-4 w-4 transition-transform duration-150 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </div>
                </form>

                <p class="mt-7 text-center text-xs text-slate-500">
                    New customer?
                    <a href="{{ route('register') }}" class="font-semibold text-[#0F172A] hover:underline ml-0.5">Create an account</a>
                </p>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-4 border-t border-slate-100">
                <span>&copy; {{ date('Y') }} Cargo Go Logistics</span>
                <span class="font-mono">Global Shipment Visibility</span>
            </div>
        </div>

        {{-- Right Pane: HD Maritime Container Port Photography with Subtle Motion --}}
        <div class="hidden lg:block lg:col-span-7 relative overflow-hidden bg-slate-900">
            <img src="{{ asset('images/cargo-hero.jpg') }}"
                 alt="Cargo Go Maritime Container Terminal"
                 class="absolute inset-0 h-full w-full object-cover object-center anim-ken-burns">

            {{-- Subtle Natural Gradient Scrim for Text Contrast --}}
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-slate-950/10"></div>

            {{-- Editorial Caption Overlay --}}
            <div class="relative z-10 h-full flex flex-col justify-end p-12 xl:p-16 text-white">
                <div class="max-w-lg space-y-3 anim-enter-delay">
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-medium text-white/90">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        <span>Maritime, Air &amp; Overland Freight</span>
                    </div>
                    <h2 class="text-2xl xl:text-3xl font-semibold tracking-tight leading-snug text-white">
                        End-to-end freight visibility from port departure to final delivery.
                    </h2>
                    <p class="text-xs font-mono text-slate-300 tracking-wide">
                        SINGAPORE &bull; TANJUNG PRIOK &bull; SHANGHAI &bull; ROTTERDAM &bull; LOS ANGELES
                    </p>
                </div>
            </div>
        </div>

    </div>

    <script>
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

        function setLoadingState() {
            const btn = document.getElementById('submitBtn');
            const text = document.getElementById('submitText');
            const arrow = document.getElementById('submitArrow');
            btn.disabled = true;
            btn.classList.add('opacity-80', 'cursor-wait');
            text.textContent = 'Signing in...';
            arrow.classList.add('hidden');
        }
    </script>
</body>
</html>
