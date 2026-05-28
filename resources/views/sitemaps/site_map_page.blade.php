@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\Category> $categories */
@endphp

<x-layouts.sitemap title="Sơ đồ website">
    <section class="mx-auto max-w-screen-2xl px-4 pb-10 pt-10 sm:px-6 sm:pb-14 sm:pt-12 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#a7f3d0] via-white to-[#f6df84] p-8 shadow-[0_24px_56px_-24px_rgba(27,107,79,0.35)] sm:p-10">
            <div class="pointer-events-none absolute inset-0 opacity-40 [background:radial-gradient(circle_at_20%_0%,rgba(27,107,79,0.14),transparent_50%),radial-gradient(circle_at_80%_20%,rgba(246,223,132,0.35),transparent_55%)]"></div>
            <div class="relative z-10 max-w-3xl">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/70 px-4 py-2 text-xs font-bold uppercase tracking-[0.25em] text-[#1b6b4f] shadow-sm">
                    <span class="material-symbols-outlined text-base" style="font-variation-settings:'FILL' 1;">map</span>
                    Sitemap
                </div>
                <h1 class="font-headline text-4xl font-extrabold tracking-tight text-[#191c1d] sm:text-5xl">
                    Sơ đồ website
                    <span class="font-display-italic text-[#1b6b4f]">The Curator's Desk</span>
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-[#3f4943] sm:text-lg">
                    Trang này giúp bạn đi nhanh đến các khu vực quan trọng: danh mục sản phẩm, giỏ hàng, thanh toán và trang tài khoản.
                </p>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-[#1b6b4f] px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#1b6b4f]/20 transition-colors hover:bg-[#14503a] active:scale-[0.99]"
                    >
                        <span class="material-symbols-outlined text-base">storefront</span>
                        Vào cửa hàng
                    </a>
                    <a
                        href="{{ route('sitemap.xml') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-[#1b6b4f]/25 bg-white px-7 py-3.5 text-sm font-semibold text-[#1b6b4f] shadow-sm transition-colors hover:bg-[#f4f9f6] active:scale-[0.99]"
                    >
                        <span class="material-symbols-outlined text-base">code</span>
                        Xem `site_map.xml`
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-4 pb-24 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-10">
            <div class="lg:col-span-5">
                <div class="rounded-3xl border border-[#e7e8e9] bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="font-headline flex items-center gap-2 text-2xl font-bold text-[#191c1d]">
                        <span class="material-symbols-outlined text-[#1b6b4f]" style="font-variation-settings:'FILL' 1;">category</span>
                        Danh mục
                    </h2>
                    <p class="mt-2 text-sm text-[#3f4943]">Đi thẳng đến trang lọc theo danh mục.</p>

                    <div class="mt-6 grid grid-cols-1 gap-3">
                        <a
                            class="group flex items-center justify-between rounded-2xl bg-[#f3f4f5] px-5 py-4 transition-colors hover:bg-[#e7f7f0]"
                            href="{{ route('home') }}"
                        >
                            <span class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-[#1b6b4f] shadow-sm">
                                    <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">apps</span>
                                </span>
                                <span>
                                    <span class="block font-semibold text-[#191c1d]">Tất cả sản phẩm</span>
                                    <span class="block text-xs text-[#3f4943]">Xem toàn bộ catalog</span>
                                </span>
                            </span>
                            <span class="material-symbols-outlined text-[#1b6b4f] transition-transform group-hover:translate-x-0.5">arrow_forward</span>
                        </a>

                        @foreach ($categories as $c)
                            <a
                                class="group flex items-center justify-between rounded-2xl border border-[#e7e8e9] bg-white px-5 py-4 transition-all hover:border-[#1b6b4f]/25 hover:bg-[#f4f9f6]"
                                href="{{ route('home', ['category_id' => $c->id]) }}"
                            >
                                <span class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#a7f3d0]/55 text-[#0f3d2c] shadow-sm">
                                        <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">{{ $c->icon ?: 'category' }}</span>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate font-semibold text-[#191c1d]">{{ $c->name }}</span>
                                        <span class="block text-xs text-[#3f4943]">
                                            {{ number_format((int) ($c->products_count ?? 0)) }} sản phẩm
                                        </span>
                                    </span>
                                </span>
                                <span class="material-symbols-outlined text-[#3f4943] transition-all group-hover:text-[#1b6b4f] group-hover:translate-x-0.5">arrow_forward</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-3xl border border-[#e7e8e9] bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="font-headline flex items-center gap-2 text-2xl font-bold text-[#191c1d]">
                        <span class="material-symbols-outlined text-[#1b6b4f]" style="font-variation-settings:'FILL' 1;">link</span>
                        Liên kết nhanh
                    </h2>
                    <p class="mt-2 text-sm text-[#3f4943]">Các trang quan trọng trong trải nghiệm mua sắm.</p>

                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @php
                            $cards = [
                                ['label' => 'Cửa hàng', 'desc' => 'Trang listing & lọc sản phẩm', 'href' => route('home'), 'icon' => 'storefront'],
                                ['label' => 'Giỏ hàng', 'desc' => 'Xem/cập nhật sản phẩm', 'href' => route('cart.show'), 'icon' => 'shopping_cart', 'auth' => true],
                                ['label' => 'Thanh toán', 'desc' => 'Thông tin nhận hàng & đặt đơn', 'href' => route('checkout.create'), 'icon' => 'payments', 'auth' => true],
                                ['label' => 'Đơn hàng', 'desc' => 'Lịch sử mua hàng', 'href' => route('orders.index'), 'icon' => 'receipt_long', 'auth' => true],
                                ['label' => 'Tài khoản', 'desc' => 'Hồ sơ & bảo mật', 'href' => route('profile.edit'), 'icon' => 'person', 'auth' => true],
                                ['label' => 'Đăng nhập', 'desc' => 'Dành cho khách', 'href' => route('login'), 'icon' => 'login'],
                                ['label' => 'Đăng ký', 'desc' => 'Tạo tài khoản mới', 'href' => route('register'), 'icon' => 'person_add'],
                                ['label' => 'Admin', 'desc' => 'Dashboard quản trị', 'href' => url('/admin'), 'icon' => 'dashboard', 'auth' => true],
                            ];
                        @endphp

                        @foreach ($cards as $card)
                            @php
                                $requiresAuth = (bool) ($card['auth'] ?? false);
                                $locked = $requiresAuth && ! auth()->check();
                            @endphp
                            <a
                                href="{{ $locked ? route('login') : $card['href'] }}"
                                class="group relative overflow-hidden rounded-2xl border border-[#e7e8e9] bg-white p-5 transition-all hover:border-[#1b6b4f]/25 hover:bg-[#f4f9f6]"
                            >
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#1b6b4f]/10 text-[#1b6b4f]">
                                                <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">{{ $card['icon'] }}</span>
                                            </span>
                                            <h3 class="font-headline truncate text-lg font-bold text-[#191c1d]">{{ $card['label'] }}</h3>
                                        </div>
                                        <p class="mt-2 text-sm text-[#3f4943]">{{ $card['desc'] }}</p>
                                    </div>

                                    <span class="material-symbols-outlined mt-1 text-[#3f4943] transition-all group-hover:text-[#1b6b4f] group-hover:translate-x-0.5">arrow_forward</span>
                                </div>

                                @if ($locked)
                                    <div class="mt-4 inline-flex items-center gap-1 rounded-full bg-[#ffdbda] px-3 py-1 text-xs font-semibold text-[#975052]">
                                        <span class="material-symbols-outlined text-sm">lock</span>
                                        Cần đăng nhập
                                    </div>
                                @endif
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-8 rounded-2xl bg-[#f3f4f5] p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-semibold text-[#191c1d]">Dành cho công cụ tìm kiếm</p>
                                <p class="mt-0.5 text-sm text-[#3f4943]">Bạn có thể submit sitemap XML này lên Google Search Console.</p>
                            </div>
                            <a
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-[#1b6b4f] shadow-sm transition-colors hover:bg-[#e7f7f0]"
                                href="{{ route('sitemap.xml') }}"
                            >
                                <span class="material-symbols-outlined text-base">open_in_new</span>
                                Mở XML
                            </a>
                        </div>
                        <p class="mt-3 text-xs text-[#3f4943]/80">
                            Gợi ý: chỉnh đúng `APP_URL` trong file `.env` để URL trong sitemap chính xác.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.sitemap>

