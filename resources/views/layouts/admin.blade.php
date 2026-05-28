<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'StationeryAdmin' }} - {{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        </style>
    </head>
    <body class="bg-[#f8f9fa] text-[#191c1d] antialiased">
        <aside class="fixed left-0 top-0 flex flex-col h-full py-6 px-4 bg-[#f3f4f5]/80 backdrop-blur-xl w-64 border-r border-[#191c1d]/15 shadow-[32px_0_64px_rgba(25,28,29,0.04)] z-50">
            <div class="mb-10 px-2 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#006c4e] to-[#6ee7b7] flex items-center justify-center text-white">
                    <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">architecture</span>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tighter">StationeryAdmin</h1>
                    <p class="text-[10px] uppercase tracking-widest text-[#3d4a43]/60 font-bold">Management System</p>
                </div>
            </div>

            <nav class="flex-1 space-y-2">
                @php
                    $nav = [
                        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard'],
                        ['label' => 'Products', 'icon' => 'inventory_2', 'route' => 'admin.products.index'],
                        ['label' => 'Categories', 'icon' => 'category', 'route' => 'admin.categories.index'],
                        ['label' => 'Orders', 'icon' => 'shopping_cart', 'route' => 'admin.orders.index'],
                        ['label' => 'Users', 'icon' => 'group', 'route' => 'admin.users.index'],
                    ];
                @endphp
                @foreach ($nav as $item)
                    @php $active = request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm tracking-tight transition-all duration-200 ease-in-out hover:translate-x-1
                              {{ $active ? 'bg-[#6ee7b7] text-[#006c4e] font-semibold' : 'text-[#3d4a43] hover:bg-[#e1e3e4] font-medium' }}">
                        <span class="material-symbols-outlined {{ $active ? '' : '' }}" style="{{ $active ? "font-variation-settings:'FILL' 1;" : '' }}">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto px-2">
                <div class="p-4 rounded-2xl bg-white/70 border border-[#191c1d]/10 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#6ee7b7] flex items-center justify-center text-[#006c4e] font-extrabold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-[#3d4a43] truncate">Admin</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="ml-64 min-h-screen">
            <header class="sticky top-0 z-40 flex items-center justify-between px-8 h-16 w-full bg-white/80 backdrop-blur-xl border-b border-[#191c1d]/15">
                <div class="flex items-center gap-4 flex-1">
                    <form method="GET" action="{{ $searchAction ?? url()->current() }}" class="relative w-full max-w-md">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#3d4a43]/60 text-lg">search</span>
                        <input name="q" value="{{ request('q') }}" class="w-full bg-[#e1e3e4] border-none rounded-xl pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-[#6ee7b7] transition-all"
                               placeholder="{{ $searchPlaceholder ?? 'Search...' }}" />
                    </form>
                </div>

                <div class="flex items-center gap-4">
                    <a class="w-10 h-10 flex items-center justify-center text-[#3d4a43] hover:text-[#006c4e] transition-colors" href="{{ route('profile.edit') }}" title="Profile">
                        <span class="material-symbols-outlined">account_circle</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-10 h-10 flex items-center justify-center text-[#3d4a43] hover:text-[#006c4e] transition-colors" title="Logout">
                            <span class="material-symbols-outlined">logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <div class="p-8 space-y-8">
                @if (session('status'))
                    <div class="bg-[#a7f3d0]/50 border border-[#6ee7b7] text-[#00513a] p-4 rounded-2xl">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </body>
</html>
