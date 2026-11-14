<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CargoTrace</title>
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
<body class="h-full bg-[#F8FAFC] font-sans antialiased flex items-center justify-center">
    <div class="w-full max-w-md px-6 py-12">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center h-12 w-12 rounded-xl bg-[#0F172A] mb-4 shadow-sm">
                <svg class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-[#0F172A]">CargoTrace</h1>
            <p class="mt-1 text-sm text-slate-500">Global Shipment Tracking Platform</p>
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
