<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Cargo Go</title>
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
        .bg-grid-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
        }
    </style>
</head>
<body class="h-full bg-[#0B1120] text-slate-100 font-sans antialiased flex items-center justify-center min-h-screen py-10 px-4">
    <div class="w-full max-w-md">
        {{-- Branding Header --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center h-12 w-12 rounded-xl bg-gradient-to-br from-slate-800 to-[#0F172A] border border-slate-700/80 mb-4 shadow-lg shadow-black/40">
                <span class="text-white text-sm font-bold tracking-widest" style="font-family:'Inter',sans-serif;letter-spacing:.12em">CG</span>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Cargo Go</h1>
            <p class="mt-1 text-xs text-slate-400">Customer Consignment & Freight Registration</p>
        </div>

        {{-- Registration Card --}}
        <div class="bg-white text-slate-900 rounded-2xl border border-slate-200 p-8 shadow-xl">
            <div class="mb-6 pb-4 border-b border-slate-100">
                <h2 class="text-lg font-bold tracking-tight text-slate-900">Create customer account</h2>
                <p class="text-xs text-slate-500 mt-1">Register as a cargo stakeholder to track and manage shipments.</p>
            </div>

            @if($errors->any())
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-3.5">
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
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Company / Stakeholder Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="Acme Global Logistics">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Corporate Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="logistics@company.com">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="Minimum 8 characters">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="Re-enter password">
                </div>

                <div class="p-3 rounded-lg bg-indigo-50/60 border border-indigo-100 text-xs text-indigo-900 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-indigo-600 shrink-0"></span>
                    <span>Self-registered accounts automatically receive the <strong>Customer</strong> role with strict tenant isolation.</span>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full rounded-lg bg-[#0F172A] hover:bg-slate-800 text-white py-2.5 px-4 text-sm font-semibold shadow-sm hover:shadow transition-all duration-200">
                        Create Customer Account
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-slate-400">
            Already registered? <a href="{{ route('login') }}" class="font-semibold text-white hover:underline">Sign in to your account</a>
        </p>
    </div>
</body>
</html>
