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
</head>
<body class="h-full bg-[#F8FAFC] font-sans antialiased flex items-center justify-center min-h-screen">
    <div class="w-full max-w-sm px-6 py-12">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center h-11 w-11 rounded-xl bg-[#0F172A] mb-5 shadow-sm">
                <span class="text-white text-xs font-bold" style="letter-spacing:.12em">CG</span>
            </div>
            <h1 class="text-2xl font-bold text-[#0F172A] tracking-tight">Cargo Go</h1>
            <p class="mt-1.5 text-sm text-slate-500">Shipment Management Platform</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-8 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900 mb-6">Sign in to your account</h2>

            @if(session('status'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-3">
                <p class="text-sm text-emerald-800">{{ session('status') }}</p>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 p-3">
                <ul class="text-sm text-rose-800 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="name@company.com">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    </div>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="••••••••">
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember" class="rounded border-slate-300 text-[#0F172A] focus:ring-[#0F172A]">
                        <label for="remember" class="text-sm text-slate-600 cursor-pointer">Remember me</label>
                    </div>
                </div>
                <button type="submit" class="w-full rounded-lg bg-[#0F172A] px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition focus:ring-2 focus:ring-[#0F172A] focus:ring-offset-2">
                    Sign in
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-slate-500">
            Don't have an account? <a href="{{ route('register') }}" class="font-medium text-[#0F172A] hover:underline">Register</a>
        </p>
    </div>
</body>
</html>
