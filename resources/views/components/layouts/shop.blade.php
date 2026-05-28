<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? "The Curator's Desk" }} - {{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,500;1,600&family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @php
            $shopRoutesPayload = [
                'cartAdd' => Route::has('cart.add') ? route('cart.add') : '',
                'cartUpdate' => Route::has('cart.update') ? route('cart.update') : '',
                'cartRemove' => Route::has('cart.remove') ? route('cart.remove') : '',
                'wishlistToggle' => Route::has('wishlist.toggle') ? route('wishlist.toggle') : '',
                'register' => Route::has('register') ? route('register') : '',
                'login' => Route::has('login') ? route('login') : '',
            ];
        @endphp
        <script>
            window.shopRoutes = @json($shopRoutesPayload);
        </script>
        <style>
            body { font-family: 'Be Vietnam Pro', sans-serif; background-color: #f8f9fa; }
            .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
            .font-display-italic { font-family: 'Playfair Display', Georgia, serif; }
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }
        </style>
    </head>
    <body class="text-[#191c1d] selection:bg-[#a7f3d0] selection:text-[#247156]">
        <div
            class="pointer-events-none fixed bottom-6 right-6 z-[100] flex max-w-sm flex-col items-end"
            x-data="{ open: false, text: '', level: 'success', timer: null }"
            @shop-toast.window="
                text = $event.detail.message || '';
                level = $event.detail.level || 'success';
                if (timer) clearTimeout(timer);
                open = true;
                timer = setTimeout(() => { open = false }, 3200);
            "
        >
            <div
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="pointer-events-auto rounded-2xl px-5 py-3 text-sm font-medium text-white shadow-lg"
                :class="level === 'error' ? 'bg-[#ba1a1a]' : 'bg-[#1b6b4f]'"
                x-text="text"
            ></div>
        </div>

        <x-shop.header />

        {{-- x-data: scope cho mọi @click (Quick Add home/listing, v.v.) trong slot --}}
        <main x-data="{}">
            @if (session('status'))
                <div class="mx-auto max-w-screen-2xl px-4 pt-6 sm:px-8">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 motion-safe:animate-shop-fade-up">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>

        <x-shop.footer />
    </body>
</html>
