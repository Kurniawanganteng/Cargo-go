<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cargo Go') — Shipment Management</title>

    {{-- Inter + JetBrains Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f4ff',
                            100: '#dbe4ff',
                            500: '#334155',
                            600: '#1e293b',
                            700: '#0f172a',
                            800: '#0c1322',
                            900: '#080e1a',
                        }
                    }
                }
            }
        }
    </script>

    {{-- Leaflet CSS --}}
    @stack('styles')

    <style>
        [x-cloak] { display: none !important; }
        .font-mono { font-family: 'JetBrains Mono', monospace !important; }
    </style>
</head>
<body class="h-full bg-[#F8FAFC] font-sans text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        {{-- Sidebar --}}
        @auth
        <aside id="sidebar" class="hidden lg:flex lg:flex-shrink-0">
            <div class="flex w-64 flex-col">
                <div class="flex min-h-0 flex-1 flex-col border-r border-slate-200 bg-white">
                    {{-- Logo --}}
                    <div class="flex h-16 items-center px-5 border-b border-slate-200">
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group" title="Cargo Go Home">
                            <div class="h-8 w-8 rounded-lg bg-[#0F172A] flex items-center justify-center flex-shrink-0 transition-transform group-hover:scale-105">
                                <span class="text-white text-xs font-bold tracking-widest" style="font-family:'Inter',sans-serif;letter-spacing:.12em">CG</span>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-[15px] font-semibold text-[#0F172A] tracking-tight leading-none">Cargo Go</span>
                                <span class="block text-[10px] text-slate-400 font-medium tracking-wide uppercase leading-none mt-0.5">Logistics</span>
                            </div>
                        </a>
                    </div>

                    {{-- Navigation --}}
                    <nav class="flex-1 overflow-y-auto py-5 px-3 space-y-1">
                        @php $role = auth()->user()->role->value; @endphp

                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('dashboard') ? 'bg-[#0F172A] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('shipments.index') }}"
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('shipments.*') ? 'bg-[#0F172A] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                            <span>Shipments</span>
                        </a>

                        @if($role === 'admin' || $role === 'operator')
                        <a href="{{ route('exceptions.index') }}"
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('exceptions.*') ? 'bg-[#0F172A] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                            <span>Exceptions</span>
                        </a>
                        @endif

                        <a href="{{ route('notifications.index') }}"
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('notifications.*') ? 'bg-[#0F172A] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                            <span>Notifications</span>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="ml-auto inline-flex items-center justify-center h-5 min-w-[1.25rem] px-1.5 rounded-full bg-rose-500 text-white text-xs font-semibold">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                            @endif
                        </a>

                        @if($role === 'admin')
                        <div class="pt-5 pb-1">
                            <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-slate-400">Administration</p>
                        </div>

                        <a href="{{ route('carriers.index') }}"
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('carriers.*') ? 'bg-[#0F172A] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                            <span>Carriers</span>
                        </a>

                        <a href="{{ route('locations.index') }}"
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('locations.*') ? 'bg-[#0F172A] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                            <span>Locations</span>
                        </a>

                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('users.*') ? 'bg-[#0F172A] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                            <span>Users</span>
                        </a>

                        <a href="{{ route('audit-logs.index') }}"
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('audit-logs.*') ? 'bg-[#0F172A] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                            <span>Audit Logs</span>
                        </a>

                        <a href="{{ route('settings.index') }}"
                           class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('settings.*') ? 'bg-[#0F172A] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.869a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span>Logistics Rules</span>
                        </a>
                        @endif
                    </nav>

                    {{-- User Info --}}
                    <div class="flex-shrink-0 border-t border-slate-200 p-4 bg-slate-50/50 space-y-3">
                        <a href="{{ route('home') }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:border-[#0F172A] hover:text-[#0F172A] transition">
                            <span class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582" /></svg>
                                <span>3D Network Globe</span>
                            </span>
                            <span>&nearr;</span>
                        </a>
                        <div class="flex items-center gap-3">
                            <div class="relative shrink-0">
                                <div class="h-9 w-9 rounded-full bg-[#0F172A] flex items-center justify-center text-xs font-bold text-white shadow-xs">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                                @php
                                    $dotColor = match(auth()->user()->role->value) {
                                        'admin' => 'bg-emerald-500',
                                        'operator' => 'bg-blue-500',
                                        default => 'bg-indigo-500'
                                    };
                                @endphp
                                <span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-white {{ $dotColor }}"></span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate leading-tight">{{ auth()->user()->name }}</p>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    @if(auth()->user()->role->value === 'admin')
                                        <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Admin</span>
                                    @elseif(auth()->user()->role->value === 'operator')
                                        <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">Operator</span>
                                    @else
                                        <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">Customer</span>
                                    @endif
                                </div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                                @csrf
                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Sign out">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
        @endauth

        {{-- Main Content --}}
        <div class="flex flex-1 flex-col overflow-hidden">
            {{-- Top Bar (mobile) --}}
            @auth
            <header class="lg:hidden flex items-center justify-between h-16 px-4 border-b border-slate-200 bg-white print:hidden">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="h-8 w-8 rounded-lg bg-[#0F172A] flex items-center justify-center shrink-0">
                        <span class="text-white text-xs font-bold tracking-widest" style="font-family:'Inter',sans-serif;letter-spacing:.12em">CG</span>
                    </div>
                    <span class="text-[15px] font-semibold text-[#0F172A] tracking-tight">Cargo Go</span>
                </a>
                <button onclick="document.getElementById('mobileSidebar').classList.toggle('hidden')" class="p-2 text-slate-500 hover:text-slate-700" aria-label="Toggle Menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                </button>
            </header>

            {{-- Mobile Drawer --}}
            <div id="mobileSidebar" class="hidden lg:hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm" onclick="if(event.target === this) this.classList.add('hidden')">
                <div class="fixed inset-y-0 left-0 w-64 bg-white shadow-xl flex flex-col p-4">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                            <div class="h-8 w-8 rounded-lg bg-[#0F172A] flex items-center justify-center shrink-0">
                                <span class="text-white text-xs font-bold tracking-widest" style="font-family:'Inter',sans-serif;letter-spacing:.12em">CG</span>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-[15px] font-semibold text-[#0F172A] tracking-tight leading-none">Cargo Go</span>
                                <span class="block text-[10px] text-slate-400 font-medium tracking-wide uppercase leading-none mt-0.5">Logistics</span>
                            </div>
                        </a>
                        <button onclick="document.getElementById('mobileSidebar').classList.add('hidden')" class="text-slate-400 hover:text-slate-600" aria-label="Close Menu">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <nav class="flex-1 overflow-y-auto py-4 space-y-1 text-sm">
                        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg font-medium {{ request()->routeIs('dashboard') ? 'bg-[#0F172A] text-white' : 'text-slate-700 hover:bg-slate-100' }}">Dashboard</a>
                        <a href="{{ route('shipments.index') }}" class="block px-3 py-2 rounded-lg font-medium {{ request()->routeIs('shipments.*') ? 'bg-[#0F172A] text-white' : 'text-slate-700 hover:bg-slate-100' }}">Shipments</a>
                        @if($role === 'admin' || $role === 'operator')
                        <a href="{{ route('exceptions.index') }}" class="block px-3 py-2 rounded-lg font-medium {{ request()->routeIs('exceptions.*') ? 'bg-[#0F172A] text-white' : 'text-slate-700 hover:bg-slate-100' }}">Exceptions</a>
                        @endif
                        <a href="{{ route('notifications.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg font-medium {{ request()->routeIs('notifications.*') ? 'bg-[#0F172A] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <span>Notifications</span>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="inline-flex items-center justify-center h-5 min-w-[1.25rem] px-1.5 rounded-full bg-rose-500 text-white text-xs font-semibold">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                            @endif
                        </a>

                        @if($role === 'admin')
                        <div class="pt-3">
                            <p class="px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Admin</p>
                        </div>
                        <a href="{{ route('carriers.index') }}" class="block px-3 py-2 rounded-lg font-medium {{ request()->routeIs('carriers.*') ? 'bg-[#0F172A] text-white' : 'text-slate-700 hover:bg-slate-100' }}">Carriers</a>
                        <a href="{{ route('locations.index') }}" class="block px-3 py-2 rounded-lg font-medium {{ request()->routeIs('locations.*') ? 'bg-[#0F172A] text-white' : 'text-slate-700 hover:bg-slate-100' }}">Locations</a>
                        <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-lg font-medium {{ request()->routeIs('users.*') ? 'bg-[#0F172A] text-white' : 'text-slate-700 hover:bg-slate-100' }}">Users</a>
                        <a href="{{ route('audit-logs.index') }}" class="block px-3 py-2 rounded-lg font-medium {{ request()->routeIs('audit-logs.*') ? 'bg-[#0F172A] text-white' : 'text-slate-700 hover:bg-slate-100' }}">Audit Logs</a>
                        <a href="{{ route('settings.index') }}" class="block px-3 py-2 rounded-lg font-medium {{ request()->routeIs('settings.*') ? 'bg-[#0F172A] text-white' : 'text-slate-700 hover:bg-slate-100' }}">Logistics Rules</a>
                        @endif
                    </nav>

                    <div class="pt-4 border-t border-slate-200 space-y-2">
                        <div class="px-3 py-1">
                            <p class="text-xs font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] font-mono text-slate-400 uppercase">{{ $role }}</p>
                        </div>
                        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100">3D Network Globe &nearr;</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 rounded-lg">Sign Out</button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth

            <main class="flex-1 overflow-y-auto">
                {{-- Flash Messages --}}
                @if(session('success'))
                <div class="mx-4 mt-4 sm:mx-6 lg:mx-8">
                    <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-4">
                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <p class="text-sm text-emerald-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="mx-4 mt-4 sm:mx-6 lg:mx-8">
                    <div class="rounded-lg bg-rose-50 border border-rose-200 p-4">
                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
                            <p class="text-sm text-rose-800">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
                @endif

                @if($errors->any())
                <div class="mx-4 mt-4 sm:mx-6 lg:mx-8">
                    <div class="rounded-lg bg-rose-50 border border-rose-200 p-4">
                        <ul class="list-disc list-inside text-sm text-rose-800 space-y-1">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
