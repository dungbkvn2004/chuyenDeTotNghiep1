@php
    $navLink = fn (string $t, string $label, string $icon) => [
        'tab' => $t,
        'label' => $label,
        'icon' => $icon,
        'href' => $t === 'info' ? route('profile.edit') : route('profile.edit', ['tab' => $t]),
        'active' => $tab === $t,
    ];
    $navItems = [
        $navLink('info', 'Thông tin cá nhân', 'person'),
        $navLink('wishlist', 'Danh sách yêu thích', 'favorite'),
    ];
@endphp

<x-layouts.shop title="Tài khoản">
    <div class="mx-auto max-w-screen-xl px-4 pb-16 pt-8 motion-safe:animate-shop-fade-up sm:px-6 md:px-12 md:pt-12">
        <header class="mb-8 md:mb-10">
            <h1 class="mb-2 text-3xl font-headline font-extrabold tracking-tight text-[#191c1d] md:text-4xl lg:text-5xl">
                Không gian của bạn
            </h1>
            <p class="max-w-2xl text-base text-[#3f4943] md:text-lg">
                Quản lý hồ sơ, bảo mật và những món bạn đã lưu vào bộ sưu tập riêng.
            </p>
        </header>

        <div class="flex flex-col gap-8 lg:flex-row lg:items-start lg:gap-10">
            {{-- Menu trái (desktop) / cuộn ngang (mobile) --}}
            <aside class="lg:w-72 lg:shrink-0">
                <nav
                    class="flex gap-2 overflow-x-auto pb-1 lg:flex-col lg:overflow-visible lg:pb-0 motion-safe:animate-shop-fade-in"
                    style="animation-delay: 80ms"
                    aria-label="Menu tài khoản"
                >
                    @foreach ($navItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @class([
                                'flex min-w-[10.5rem] items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition-all duration-300 lg:min-w-0 lg:px-5 lg:py-3.5',
                                'bg-[#1b6b4f] text-white shadow-[0px_12px_28px_rgba(27,107,79,0.25)] motion-safe:scale-[1.02]' => $item['active'],
                                'border border-transparent bg-white text-[#3f4943] shadow-[0px_8px_24px_rgba(27,107,79,0.06)] motion-safe:hover:-translate-y-0.5 motion-safe:hover:border-[#8bd6b4]/50 motion-safe:hover:shadow-[0px_14px_32px_rgba(27,107,79,0.1)]' => ! $item['active'],
                            ])
                        >
                            <span
                                class="material-symbols-outlined text-xl {{ $item['active'] ? 'text-white' : 'text-[#1b6b4f]' }}"
                                style="font-variation-settings: 'FILL' {{ $item['tab'] === 'wishlist' && $item['active'] ? '1' : '0' }};"
                            >{{ $item['icon'] }}</span>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div
                    class="mt-6 hidden rounded-2xl border border-[#e1e3e4]/80 bg-white/90 p-5 shadow-[0px_12px_28px_rgba(27,107,79,0.05)] backdrop-blur-sm lg:block motion-safe:animate-shop-fade-in"
                    style="animation-delay: 140ms"
                >
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#3f4943]">Lối tắt</p>
                    <div class="mt-3 space-y-2">
                        <a
                            href="{{ route('orders.index') }}"
                            class="flex items-center gap-2 text-sm font-medium text-[#191c1d] transition-colors hover:text-[#1b6b4f]"
                        >
                            <span class="material-symbols-outlined text-lg text-[#1b6b4f]">receipt_long</span>
                            Lịch sử đơn hàng
                        </a>
                        <a
                            href="{{ route('home') }}"
                            class="flex items-center gap-2 text-sm font-medium text-[#191c1d] transition-colors hover:text-[#1b6b4f]"
                        >
                            <span class="material-symbols-outlined text-lg text-[#1b6b4f]">storefront</span>
                            Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </aside>

            {{-- Nội dung --}}
            <div class="min-w-0 flex-1 space-y-8">
                @if ($tab === 'info')
                    <div class="space-y-8 motion-safe:animate-shop-fade-up" style="animation-delay: 100ms">
                        {{-- Hồ sơ --}}
                        <section class="rounded-2xl bg-white p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.04)] md:p-8 lg:p-10">
                            <div class="mb-6 flex flex-wrap items-center gap-4">
                                <div
                                    class="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-[#a7f3d0] to-[#6ee7b7] text-[#14503a] shadow-inner"
                                >
                                    <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">person</span>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-[#191c1d] md:text-2xl">Thông tin cá nhân</h2>
                                    <p class="text-sm text-[#3f4943]">Cập nhật thông tin hiển thị khi đặt hàng và liên hệ.</p>
                                </div>
                            </div>

                            <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                                @csrf
                                @method('patch')

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2 md:col-span-2">
                                        <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]" for="profile_name">Họ và tên</label>
                                        <input
                                            id="profile_name"
                                            name="name"
                                            type="text"
                                            value="{{ old('name', $user->name) }}"
                                            required
                                            autocomplete="name"
                                            class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 text-[#191c1d] outline-none transition-all duration-300 placeholder:text-stone-400 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('name') ring-2 ring-[#ba1a1a]/70 motion-safe:animate-shop-input-shake @enderror"
                                        />
                                        @error('name')
                                            <p class="text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="space-y-2 md:col-span-2">
                                        <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]" for="profile_email">Email</label>
                                        <input
                                            id="profile_email"
                                            name="email"
                                            type="email"
                                            value="{{ old('email', $user->email) }}"
                                            required
                                            autocomplete="username"
                                            class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 text-[#191c1d] outline-none transition-all duration-300 placeholder:text-stone-400 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('email') ring-2 ring-[#ba1a1a]/70 motion-safe:animate-shop-input-shake @enderror"
                                        />
                                        @error('email')
                                            <p class="text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="space-y-2">
                                        <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]" for="profile_phone">Số điện thoại</label>
                                        <input
                                            id="profile_phone"
                                            name="phone"
                                            type="tel"
                                            value="{{ old('phone', $user->phone) }}"
                                            autocomplete="tel"
                                            class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 text-[#191c1d] outline-none transition-all duration-300 placeholder:text-stone-400 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('phone') ring-2 ring-[#ba1a1a]/70 motion-safe:animate-shop-input-shake @enderror"
                                            placeholder="Tuỳ chọn"
                                        />
                                        @error('phone')
                                            <p class="text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="space-y-2 md:col-span-2">
                                        <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]" for="profile_address">Địa chỉ</label>
                                        <textarea
                                            id="profile_address"
                                            name="address"
                                            rows="3"
                                            autocomplete="street-address"
                                            class="w-full resize-y rounded-xl border-none bg-[#e7e8e9] px-5 py-4 text-[#191c1d] outline-none transition-all duration-300 placeholder:text-stone-400 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('address') ring-2 ring-[#ba1a1a]/70 motion-safe:animate-shop-input-shake @enderror"
                                            placeholder="Địa chỉ nhận hàng (tuỳ chọn)"
                                        >{{ old('address', $user->address) }}</textarea>
                                        @error('address')
                                            <p class="text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-4">
                                    <button
                                        type="submit"
                                        class="inline-flex items-center justify-center rounded-full bg-[#1b6b4f] px-8 py-3 text-sm font-bold text-white shadow-[0px_12px_28px_rgba(27,107,79,0.28)] transition-all duration-300 motion-safe:hover:bg-[#14503a] motion-safe:active:scale-[0.98]"
                                    >
                                        Lưu thay đổi
                                    </button>
                                </div>
                            </form>
                        </section>

                        {{-- Mật khẩu --}}
                        <section class="rounded-2xl bg-white p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.04)] md:p-8 lg:p-10 motion-safe:animate-shop-fade-up" style="animation-delay: 60ms">
                            <div class="mb-6 flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#e7e8e9]">
                                    <span class="material-symbols-outlined text-[#1b6b4f]">lock</span>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-[#191c1d] md:text-xl">Đổi mật khẩu</h2>
                                    <p class="text-sm text-[#3f4943]">Dùng mật khẩu dài, khó đoán để bảo vệ tài khoản.</p>
                                </div>
                            </div>

                            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                                @csrf
                                @method('put')

                                <div class="space-y-2">
                                    <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]" for="current_password">Mật khẩu hiện tại</label>
                                    <input
                                        id="current_password"
                                        name="current_password"
                                        type="password"
                                        autocomplete="current-password"
                                        class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 outline-none transition-all duration-300 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('current_password', 'updatePassword') ring-2 ring-[#ba1a1a]/70 @enderror"
                                    />
                                    @error('current_password', 'updatePassword')
                                        <p class="text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="space-y-2">
                                        <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]" for="new_password">Mật khẩu mới</label>
                                        <input
                                            id="new_password"
                                            name="password"
                                            type="password"
                                            autocomplete="new-password"
                                            class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 outline-none transition-all duration-300 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('password', 'updatePassword') ring-2 ring-[#ba1a1a]/70 @enderror"
                                        />
                                        @error('password', 'updatePassword')
                                            <p class="text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="space-y-2">
                                        <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]" for="new_password_confirmation">Xác nhận mật khẩu</label>
                                        <input
                                            id="new_password_confirmation"
                                            name="password_confirmation"
                                            type="password"
                                            autocomplete="new-password"
                                            class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 outline-none transition-all duration-300 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20"
                                        />
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center rounded-full border-2 border-[#1b6b4f] bg-transparent px-8 py-3 text-sm font-bold text-[#1b6b4f] transition-all duration-300 motion-safe:hover:bg-[#1b6b4f] motion-safe:hover:text-white motion-safe:active:scale-[0.98]"
                                >
                                    Cập nhật mật khẩu
                                </button>
                            </form>
                        </section>

                        {{-- Hành động tài khoản --}}
                        <section
                            class="flex flex-col gap-4 rounded-2xl border border-[#e1e3e4] bg-[#f4f9f6]/60 p-6 md:flex-row md:flex-wrap md:items-center md:justify-between md:p-8 motion-safe:animate-shop-fade-up"
                            style="animation-delay: 120ms"
                        >
                            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                                @if ($user->isAdmin())
                                    <a
                                        href="{{ route('admin.dashboard') }}"
                                        class="inline-flex items-center justify-center gap-2 rounded-full bg-[#1b6b4f] px-6 py-3 text-sm font-bold text-white shadow-md transition-all duration-300 motion-safe:hover:bg-[#14503a] motion-safe:active:scale-[0.98]"
                                    >
                                        <span class="material-symbols-outlined text-lg">admin_panel_settings</span>
                                        Trang quản trị
                                    </a>
                                @endif

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#e7e8e9] px-6 py-3 text-sm font-bold text-[#191c1d] transition-all duration-300 motion-safe:hover:bg-[#d1d5d3] motion-safe:active:scale-[0.98] sm:w-auto"
                                    >
                                        <span class="material-symbols-outlined text-lg">logout</span>
                                        Đăng xuất
                                    </button>
                                </form>
                            </div>
                            <p class="text-xs text-[#3f4943] md:max-w-xs md:text-right">
                                Đăng xuất sẽ kết thúc phiên làm việc trên thiết bị này.
                            </p>
                        </section>

                        {{-- Xoá tài khoản (Breeze / test) --}}
                        <section class="rounded-2xl border border-red-100 bg-white p-6 shadow-sm md:p-8">
                            @include('profile.partials.delete-user-form')
                        </section>
                    </div>
                @elseif ($tab === 'wishlist')
                    <div class="motion-safe:animate-shop-fade-up" style="animation-delay: 100ms">
                        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-bold text-[#191c1d] md:text-2xl">Danh sách yêu thích</h2>
                                <p class="mt-1 text-sm text-[#3f4943]">Những sản phẩm bạn đã lưu — gỡ khỏi danh sách bất cứ lúc nào.</p>
                            </div>
                        </div>

                        <div class="rounded-3xl bg-[#f4f9f6]/70 px-3 py-6 sm:px-5 md:px-8 md:py-8">
                            @forelse ($wishlistProducts as $product)
                                <article
                                    class="{{ ! $loop->last ? 'mb-5 border-b border-[#e1e3e4]/80 pb-5 md:mb-6 md:pb-6' : '' }}"
                                    x-data="{ gone: false }"
                                    x-show="!gone"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100 translate-y-0"
                                    x-transition:leave-end="opacity-0 -translate-y-2"
                                >
                                    <div
                                        class="flex flex-col gap-5 rounded-2xl bg-white p-4 shadow-[0px_16px_36px_rgba(27,107,79,0.06)] motion-safe:animate-shop-listing-card motion-safe:hover:-translate-y-0.5 motion-safe:hover:shadow-[0px_22px_44px_rgba(27,107,79,0.1)] sm:flex-row sm:items-center sm:gap-6 sm:p-5"
                                        style="animation-delay: {{ min($loop->index * 60, 360) }}ms"
                                    >
                                        <a
                                            href="{{ $product->status ? route('products.show', $product) : '#' }}"
                                            @if (! $product->status) @click.prevent @endif
                                            class="relative shrink-0 overflow-hidden rounded-xl bg-[#a6f2cf]/35 sm:h-28 sm:w-28"
                                        >
                                            <img
                                                src="{{ $product->image_url }}"
                                                alt="{{ $product->name }}"
                                                class="h-40 w-full object-cover mix-blend-multiply motion-safe:transition-transform motion-safe:duration-500 motion-safe:hover:scale-105 sm:h-full sm:w-full {{ ! $product->status ? 'opacity-60 grayscale' : '' }}"
                                                loading="lazy"
                                            />
                                            @if (! $product->status)
                                                <span class="absolute inset-x-2 bottom-2 rounded-md bg-black/55 px-2 py-1 text-center text-[10px] font-bold uppercase tracking-wide text-white">
                                                    Ngừng bán
                                                </span>
                                            @endif
                                        </a>

                                        <div class="min-w-0 flex-1">
                                            @if ($product->category)
                                                <p class="text-xs font-semibold uppercase tracking-wider text-[#1b6b4f]/80">
                                                    {{ $product->category->name }}
                                                </p>
                                            @endif
                                            <h3 class="mt-1 text-lg font-bold text-[#191c1d]">
                                                <a
                                                    href="{{ $product->status ? route('products.show', $product) : '#' }}"
                                                    @if (! $product->status) @click.prevent @endif
                                                    class="transition-colors hover:text-[#1b6b4f]"
                                                >{{ $product->name }}</a>
                                            </h3>
                                            <p class="mt-2 text-lg font-bold text-[#1b6b4f]">{{ format_vnd($product->price) }}</p>
                                        </div>

                                        <div class="flex shrink-0 flex-row items-center gap-2 sm:flex-col sm:items-stretch">
                                            @if ($product->status)
                                                <button
                                                    type="button"
                                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-[#1b6b4f] px-4 py-2.5 text-sm font-semibold text-white transition-all motion-safe:hover:bg-[#14503a] motion-safe:active:scale-[0.97] sm:flex-none"
                                                    @click="typeof shopAddToCart === 'function' && shopAddToCart({{ $product->id }}, 1)"
                                                >
                                                    <span class="material-symbols-outlined text-lg">add_shopping_cart</span>
                                                    Thêm giỏ
                                                </button>
                                            @endif
                                            <button
                                                type="button"
                                                class="inline-flex flex-1 items-center justify-center gap-2 rounded-full border border-[#e7e8e9] bg-[#f8f9fa] px-4 py-2.5 text-sm font-semibold text-[#975052] transition-all motion-safe:hover:border-[#fecaca] motion-safe:hover:bg-[#fff1f2] motion-safe:active:scale-[0.97] sm:flex-none"
                                                @click="if (typeof shopToggleWishlist === 'function') { shopToggleWishlist({{ $product->id }}, (v) => { if (!v) gone = true }); }"
                                            >
                                                <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">favorite</span>
                                                Bỏ yêu thích
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div
                                    class="rounded-2xl bg-white px-6 py-16 text-center shadow-[0px_20px_40px_rgba(27,107,79,0.04)] motion-safe:animate-shop-fade-up"
                                >
                                    <span class="material-symbols-outlined mb-4 text-5xl text-[#1b6b4f]/25">favorite</span>
                                    <p class="text-lg font-semibold text-[#191c1d]">Chưa có món yêu thích</p>
                                    <p class="mt-2 text-sm text-[#3f4943]">Lướt cửa hàng và nhấn biểu tượng trái tim trên trang sản phẩm.</p>
                                    <a
                                        href="{{ route('home') }}"
                                        class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#1b6b4f] px-6 py-3 text-sm font-bold text-white shadow-md transition-all motion-safe:hover:bg-[#14503a]"
                                    >
                                        Khám phá cửa hàng
                                        <span class="material-symbols-outlined text-base">arrow_forward</span>
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.shop>
