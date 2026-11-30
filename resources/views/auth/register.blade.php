<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Cargo Go</title>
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

        {{-- Left Pane: Clean Customer Registration Form --}}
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
            <div class="w-full max-w-sm mx-auto my-auto py-8 anim-enter-delay">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Create account</h1>
                    <p class="mt-1.5 text-sm text-slate-500">Register your customer organization to track consignments.</p>
                </div>

                @if($errors->any())
                <div class="mb-5 rounded-lg bg-rose-50 border border-rose-200 p-3.5">
                    <ul class="text-xs text-rose-800 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Organization or Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-[#0F172A] focus:ring-2 focus:ring-[#0F172A]/10 outline-none transition"
                            placeholder="Acme Global Imports">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Work Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-[#0F172A] focus:ring-2 focus:ring-[#0F172A]/10 outline-none transition"
                            placeholder="logistics@company.com">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                        <input type="password" name="password" id="password" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-[#0F172A] focus:ring-2 focus:ring-[#0F172A]/10 outline-none transition"
                            placeholder="At least 8 characters">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-[#0F172A] focus:ring-2 focus:ring-[#0F172A]/10 outline-none transition"
                            placeholder="Re-enter password">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full rounded-lg bg-[#0F172A] hover:bg-slate-800 active:scale-[0.99] text-white py-2.5 px-4 text-sm font-semibold shadow-sm transition-all duration-150">
                            Create Account
                        </button>
                    </div>
                </form>

                <p class="mt-6 text-center text-xs text-slate-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-[#0F172A] hover:underline ml-0.5">Sign in</a>
                </p>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-4 border-t border-slate-100">
                <span>&copy; {{ date('Y') }} Cargo Go Logistics</span>
                <span class="font-mono">Customer Onboarding</span>
            </div>
        </div>

        {{-- Right Pane: HD Maritime Container Port Photography --}}
        <div class="hidden lg:block lg:col-span-7 relative overflow-hidden bg-slate-900">
            <img src="{{ asset('images/cargo-hero.jpg') }}"
                 alt="Cargo Go Maritime Container Terminal"
                 class="absolute inset-0 h-full w-full object-cover object-center anim-ken-burns">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-slate-950/10"></div>
            <div class="relative z-10 h-full flex flex-col justify-end p-12 xl:p-16 text-white">
                <div class="max-w-lg space-y-3 anim-enter-delay">
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-medium text-white/90">
                        <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
                        <span>Customer Consignment Portal</span>
                    </div>
                    <h2 class="text-2xl xl:text-3xl font-semibold tracking-tight leading-snug text-white">
                        Monitor shipments, port weather, and arrival milestones in real time.
                    </h2>
                    <p class="text-xs font-mono text-slate-300 tracking-wide">
                        LIVE TELEMETRY &bull; WAYBILL PRINTING &bull; DELAY ALERTS
                    </p>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
