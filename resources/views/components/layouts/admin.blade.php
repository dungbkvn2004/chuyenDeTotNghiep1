@props([
    'title' => 'StationeryAdmin',
    'searchPlaceholder' => 'Tìm sản phẩm, đơn hàng, người dùng...',
    'searchAction' => null,
    'searchPreserve' => [],
    'showSearch' => true,
])

@php
    $searchAction = $searchAction ?? route('admin.search');
@endphp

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
            .tonal-shifting-surface-low { border-bottom-width: 0 !important; background-color: #ffffff !important; }
        </style>
    </head>
    <body class="bg-[#f8f9fa] text-[#191c1d] antialiased">
        <x-admin.sidebar />

        <main class="ml-64 min-h-screen">
            <x-admin.topbar
                :searchPlaceholder="$searchPlaceholder"
                :searchAction="$searchAction"
                :searchPreserve="$searchPreserve"
                :showSearch="$showSearch"
            />

            <div class="space-y-8 p-6 md:p-8">
                @if (session('status'))
                    <div class="rounded-2xl border border-[#6ee7b7] bg-[#a7f3d0]/50 p-4 text-[#00513a] animate-fade-in-up">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </body>
</html>
