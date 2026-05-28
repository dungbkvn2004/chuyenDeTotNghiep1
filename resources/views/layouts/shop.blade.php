<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? "The Curator's Desk" }} - {{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Be Vietnam Pro', sans-serif; background-color:#f8f9fa; }
            .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }
        </style>
    </head>
    <body class="text-[#191c1d] selection:bg-[#a7f3d0] selection:text-[#247156]">
        <header class="bg-white/70 backdrop-blur-xl sticky top-0 z-50 shadow-[0px_20px_40px_rgba(27,107,79,0.06)]">
            <nav class="flex justify-between items-center w-full px-8 py-4 max-w-screen-2xl mx-auto font-headline tracking-tight">
                <div class="flex items-center gap-10">
                    <a class="text-2xl font-extrabold text-emerald-900" href="{{ route('home') }}">The Curator's Desk</a>
                    <div class="hidden md:flex items-center gap-8 text-sm">
                        <a class="{{ request()->routeIs('home') ? 'text-emerald-700 font-semibold border-b-2 border-emerald-500' : 'text-stone-600 hover:text-emerald-600' }} transition-all" href="{{ route('home') }}">Tất cả sản phẩm</a>
                        <a class="text-stone-600 hover:text-emerald-600 transition-all" href="{{ route('home', ['sort' => 'newest']) }}">Hàng mới về</a>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <form method="GET" action="{{ route('home') }}" class="relative hidden lg:block">
                        <input name="q" value="{{ request('q') }}" class="bg-[#e7e8e9] border-none rounded-full py-2 pl-12 pr-6 w-64 focus:ring-2 focus:ring-emerald-600/20 text-sm"
                               placeholder="Tìm sản phẩm..." />
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[#3f4943] text-lg">search</span>
                    </form>

                    <div class="flex items-center gap-2">
                        @auth
                            <a class="p-2 rounded-full hover:bg-[#f3f4f5] text-emerald-700" href="{{ route('cart.show') }}" title="Giỏ hàng">
                                <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">shopping_cart</span>
                            </a>
                            <a class="p-2 rounded-full hover:bg-[#f3f4f5] text-emerald-700" href="{{ route('orders.index') }}" title="Đơn hàng">
                                <span class="material-symbols-outlined">receipt_long</span>
                            </a>
                            <a class="p-2 rounded-full hover:bg-[#f3f4f5] text-emerald-700" href="{{ route('profile.edit') }}" title="Tài khoản">
                                <span class="material-symbols-outlined">person</span>
                            </a>
                        @else
                            <a class="px-4 py-2 rounded-full bg-emerald-900 text-white text-sm font-semibold" href="{{ route('login') }}">Đăng nhập</a>
                        @endauth
                    </div>
                </div>
            </nav>
        </header>

        <main>
            @if (session('status'))
                <div class="max-w-screen-2xl mx-auto px-8 pt-6">
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="bg-emerald-50 w-full rounded-t-[3rem] mt-20">
            <div class="flex flex-col md:flex-row justify-between items-center px-12 py-16 gap-8 w-full max-w-screen-2xl mx-auto text-sm tracking-wide">
                <div class="flex flex-col items-center md:items-start gap-4">
                    <span class="text-xl font-extrabold text-emerald-900 font-headline">The Curator's Desk</span>
                    <p class="text-stone-500 max-w-xs text-center md:text-left">© {{ date('Y') }} The Curator's Desk.</p>
                </div>
                <div class="flex flex-wrap justify-center gap-8">
                    <a class="text-stone-500 hover:text-emerald-600 transition-colors" href="#">Chính sách bảo mật</a>
                    <a class="text-stone-500 hover:text-emerald-600 transition-colors" href="#">Điều khoản dịch vụ</a>
                    <a class="text-stone-500 hover:text-emerald-600 transition-colors" href="#">Vận chuyển &amp; Đổi trả</a>
                    <a class="text-stone-500 hover:text-emerald-600 transition-colors" href="#">Liên hệ</a>
                </div>
            </div>
        </footer>
    </body>
</html>
