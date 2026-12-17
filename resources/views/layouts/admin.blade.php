<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel • E-Theap')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,300..700;1,300..700&family=Moul&family=Playfair+Display:ital,wght@0,500..700;1,500..700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-khmer bg-slate-50 text-slate-900 min-h-screen flex flex-col">
    <header x-data="{ adminMobileMenu: false }" class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl khmer-gold-gradient flex items-center justify-center text-white font-moul text-sm shadow-sm">ធ</span>
                    <div>
                        <span class="font-bold text-slate-900 tracking-tight">E-Theap</span>
                        <span class="hidden sm:inline text-xs text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full ml-1.5 font-medium">Admin</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ __('admin.dashboard') }}
                    </a>
                    <a href="{{ route('admin.events.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.events.index') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ __('admin.events') }}
                    </a>
                    <a href="{{ route('admin.events.create') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.events.create') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-slate-100' }}">
                        + {{ __('admin.new_event') }}
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <div class="inline-flex rounded-lg border border-slate-200 bg-slate-100 p-0.5 text-xs font-semibold">
                    <a href="{{ route('locale.switch', 'km') }}"
                       class="px-2.5 py-1 rounded-md {{ app()->getLocale() === 'km' ? 'bg-white text-amber-800 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">KM</a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="px-2.5 py-1 rounded-md {{ app()->getLocale() === 'en' ? 'bg-white text-amber-800 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">EN</a>
                </div>

                <a href="{{ route('home') }}" target="_blank"
                   class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-amber-700 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white">
                    View Site ↗
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-xs font-medium text-rose-700 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg border border-rose-200 transition">
                        {{ __('admin.logout') }}
                    </button>
                </form>

                <button type="button" @click="adminMobileMenu = !adminMobileMenu" aria-label="Toggle Admin Menu"
                        class="md:hidden w-9 h-9 rounded-lg border border-slate-200 flex items-center justify-center text-slate-700">
                    ☰
                </button>
            </div>
        </div>

        <div x-show="adminMobileMenu" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1.5">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-amber-50 text-amber-900' : 'text-slate-600' }}">{{ __('admin.dashboard') }}</a>
            <a href="{{ route('admin.events.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.events.index') ? 'bg-amber-50 text-amber-900' : 'text-slate-600' }}">{{ __('admin.events') }}</a>
            <a href="{{ route('admin.events.create') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.events.create') ? 'bg-amber-50 text-amber-900' : 'text-slate-600' }}">+ {{ __('admin.new_event') }}</a>
            <a href="{{ route('home') }}" target="_blank" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600">View Site ↗</a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold mb-1">Please fix the following errors:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
