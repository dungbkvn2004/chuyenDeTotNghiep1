@props([])

@php
    /** @var list<array{label: string, href: string, active: bool}> $navLinks */
    $navLinks = $shopNavLinks ?? [];
@endphp

<header class="sticky top-0 z-50 bg-white/70 shadow-[0px_20px_40px_rgba(27,107,79,0.06)] backdrop-blur-xl">
    <nav class="mx-auto flex w-full max-w-screen-2xl items-center justify-between px-4 py-3 font-headline tracking-tight sm:px-6 lg:px-8 lg:py-4" x-data="{ open: false }">
        <div class="flex items-center gap-6 lg:gap-12">
            <a class="text-xl font-bold text-emerald-900 sm:text-2xl motion-safe:transition-transform motion-safe:hover:scale-[1.02]" href="{{ route('home') }}">The Curator's Desk</a>

            <div class="hidden items-center gap-6 text-sm font-medium md:flex lg:gap-8">
                @foreach ($navLinks as $nav)
                    <a
                        class="text-stone-600 transition-colors duration-300 hover:text-emerald-700 {{ ! empty($nav['active']) ? 'font-semibold text-emerald-800' : '' }}"
                        href="{{ $nav['href'] }}"
                    >{{ $nav['label'] }}</a>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-3 sm:gap-6">
            <form method="GET" action="{{ route('home') }}" class="relative hidden lg:block">
                <input
                    name="q"
                    value="{{ request('q') }}"
                    class="w-64 rounded-full border-none bg-[#e7e8e9] py-2 pl-12 pr-6 text-sm text-[#191c1d] transition-all duration-300 placeholder:text-[#6f7973] focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20"
                    placeholder="Tìm sản phẩm..."
                    type="search"
                >
                <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-[#3f4943]">search</span>
            </form>

            <div class="flex items-center gap-1 sm:gap-2">
                @auth
                    <a
                        class="relative rounded-full p-2 text-emerald-800 transition-all hover:bg-[#f3f4f5] active:scale-95 motion-safe:duration-200"
                        href="{{ route('cart.show') }}"
                        title="{{ __('Giỏ hàng') }}"
                        x-data="{ count: {{ (int) ($shopCartItemCount ?? 0) }} }"
                        @shop-cart-count.window="count = $event.detail.count"
                    >
                        <span class="material-symbols-outlined block" style="font-variation-settings:'FILL' 1;">shopping_cart</span>
                        <span
                            x-show="count > 0"
                            x-cloak
                            class="absolute -right-0.5 -top-0.5 flex h-[1.125rem] min-w-[1.125rem] items-center justify-center rounded-full bg-[#1b6b4f] px-1 text-[10px] font-bold leading-none text-white"
                            x-text="count > 99 ? '99+' : count"
                        ></span>
                    </a>
                    <a class="hidden rounded-full p-2 text-emerald-800 transition-all hover:bg-[#f3f4f5] active:scale-95 sm:block" href="{{ route('orders.index') }}" title="{{ __('Đơn hàng') }}">
                        <span class="material-symbols-outlined">receipt_long</span>
                    </a>
                    <a class="rounded-full p-2 text-emerald-800 transition-all hover:bg-[#f3f4f5] active:scale-95 motion-safe:duration-200" href="{{ route('profile.edit') }}" title="{{ __('Tài khoản') }}">
                        <span class="material-symbols-outlined">person</span>
                    </a>
                @else
                    <div class="flex items-center gap-2">
                        <a
                            class="rounded-full border-2 border-[#1b6b4f] px-3 py-2 text-xs font-semibold text-[#1b6b4f] transition-all hover:bg-[#f4f9f6] active:scale-[0.98] sm:px-4 sm:text-sm"
                            href="{{ route('register') }}"
                        >{{ __('Đăng ký') }}</a>
                        <a class="rounded-full bg-[#1b6b4f] px-3 py-2 text-xs font-semibold text-white shadow-md transition-all hover:bg-[#14503a] active:scale-[0.98] sm:px-4 sm:text-sm" href="{{ route('login') }}">{{ __('Đăng nhập') }}</a>
                    </div>
                @endauth

                <button type="button" class="rounded-full p-2 text-emerald-800 md:hidden" @click="open = !open" aria-expanded="false" :aria-expanded="open">
                    <span class="material-symbols-outlined" x-show="!open">menu</span>
                    <span class="material-symbols-outlined" x-show="open" x-cloak>close</span>
                </button>
            </div>
        </div>

        <div
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="absolute left-0 right-0 top-full border-t border-[#e1e3e4] bg-white/95 px-4 py-4 shadow-lg backdrop-blur-xl md:hidden"
        >
            <form method="GET" action="{{ route('home') }}" class="relative mb-4">
                <input name="q" value="{{ request('q') }}" class="w-full rounded-full border-none bg-[#e7e8e9] py-3 pl-11 pr-4 text-sm focus:ring-2 focus:ring-[#1b6b4f]/20" placeholder="Tìm sản phẩm..." type="search">
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[#3f4943]">search</span>
            </form>
            <div class="flex flex-col gap-3 text-sm font-semibold text-stone-700">
                @auth
                    <a class="py-1 hover:text-emerald-700" href="{{ route('cart.show') }}" @click="open=false">Giỏ hàng</a>
                    <a class="py-1 hover:text-emerald-700" href="{{ route('profile.edit') }}" @click="open=false">Tài khoản</a>
                    <a class="py-1 hover:text-emerald-700" href="{{ route('profile.edit', ['tab' => 'wishlist']) }}" @click="open=false">Yêu thích</a>
                    <a class="py-1 hover:text-emerald-700" href="{{ route('orders.index') }}" @click="open=false">Đơn hàng</a>
                @else
                    <a class="py-1 hover:text-emerald-700" href="{{ route('register') }}" @click="open=false">Đăng ký</a>
                    <a class="py-1 hover:text-emerald-700" href="{{ route('login') }}" @click="open=false">Đăng nhập</a>
                @endauth
                @foreach ($navLinks as $nav)
                    <a class="py-1 hover:text-emerald-700 {{ ! empty($nav['active']) ? 'text-emerald-800' : '' }}" href="{{ $nav['href'] }}" @click="open=false">{{ $nav['label'] }}</a>
                @endforeach
            </div>
        </div>
    </nav>
</header>
