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
</head>
<body class="h-full bg-[#F8FAFC] font-sans text-slate-800 antialiased flex items-center justify-center min-h-screen p-4 sm:p-6">
    <div class="w-full max-w-md">
        {{-- Branding Header --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center h-11 w-11 rounded-xl bg-[#0F172A] mb-3 shadow-md">
                <span class="text-white text-xs font-bold tracking-wider" style="font-family:'Inter',sans-serif;letter-spacing:.12em">CG</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Cargo Go</h1>
            <p class="mt-1 text-xs text-slate-500">Registrasi Akun Pelanggan (Customer Portal)</p>
        </div>

        {{-- Registration Card --}}
        <div class="bg-white rounded-2xl border border-slate-200/90 p-7 sm:p-8 shadow-xl">
            <div class="mb-5 pb-4 border-b border-slate-100">
                <h2 class="text-base font-bold tracking-tight text-slate-900">Daftar Akun Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Akun otomatis terdaftar sebagai <strong>Customer</strong> sesuai panduan UAS.</p>
            </div>

            @if($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 p-3.5">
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
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan / Stakeholder</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="PT Mitra Logistik Nusantara">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="nama@perusahaan.com">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="Minimal 8 karakter">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition"
                        placeholder="Ulangi kata sandi">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full rounded-lg bg-[#0F172A] hover:bg-slate-800 text-white py-2.5 px-4 text-sm font-semibold shadow-sm transition">
                        Daftar Akun Customer
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            Sudah memiliki akun? <a href="{{ route('login') }}" class="font-semibold text-[#0F172A] hover:underline">Masuk di sini</a>
        </p>
    </div>
</body>
</html>
