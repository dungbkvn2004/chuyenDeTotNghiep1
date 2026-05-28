@php
    $galleryUrls = $product->mediaUrlsForGallery();
    $highlights = $product->highlightLines();
    $listingUrl = $product->category_id
        ? route('home', ['category_id' => $product->category_id, 'sort' => 'newest'])
        : route('home', ['sort' => 'newest']);
@endphp

<x-layouts.shop :title="$product->name">
    <div
        class="max-w-screen-2xl mx-auto px-4 sm:px-8 py-10 md:py-16 motion-safe:animate-shop-fade-up"
        x-data="{
            active: 0,
            images: {{ \Illuminate\Support\Js::from($galleryUrls) }},
            qty: 1,
            maxQty: {{ (int) $product->quantity }},
            shareToast: false,
            inWishlist: {{ \Illuminate\Support\Js::from($inWishlist) }},
            setActive(i) { this.active = i },
            inc() {
                if (this.maxQty > 0 && this.qty < this.maxQty) this.qty++;
            },
            dec() {
                if (this.qty > 1) this.qty--;
            },
            async share() {
                const url = {{ \Illuminate\Support\Js::from(url()->current()) }};
                const title = {{ \Illuminate\Support\Js::from($product->name) }};
                if (navigator.share) {
                    try {
                        await navigator.share({ title, url, text: title });
                    } catch (e) {}
                } else {
                    try {
                        await navigator.clipboard.writeText(url);
                        this.shareToast = true;
                        setTimeout(() => (this.shareToast = false), 2500);
                    } catch (e) {}
                }
            },
            async addToCart() {
                if (typeof window.shopAddToCart !== 'function') return;
                await window.shopAddToCart({{ $product->id }}, this.qty);
            },
            async toggleWishlist() {
                if (typeof window.shopToggleWishlist !== 'function') return;
                await window.shopToggleWishlist({{ $product->id }}, (v) => { this.inWishlist = v; });
            },
        }"
        x-init="if (maxQty > 0 && qty > maxQty) qty = maxQty"
    >
        <main class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            {{-- Gallery --}}
            <div class="lg:col-span-7 grid grid-cols-12 gap-3 sm:gap-4">
                <div class="col-span-12 rounded-2xl overflow-hidden bg-[#a6f2cf]/25 relative aspect-[4/5] md:aspect-[16/10] shadow-[0px_20px_40px_rgba(27,107,79,0.08)]">
                    <template x-for="(url, idx) in images" :key="idx">
                        <img
                            x-show="active === idx"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-[1.02]"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="absolute inset-0 h-full w-full object-cover"
                            :src="url"
                            alt="{{ $product->name }}"
                        />
                    </template>
                    @if ($product->badge_label)
                        <div class="absolute top-4 left-4 sm:top-6 sm:left-6 z-10">
                            <span class="inline-flex items-center rounded-full bg-white/85 px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-emerald-900 shadow-sm backdrop-blur-md">
                                {{ $product->badge_label }}
                            </span>
                        </div>
                    @endif
                </div>

                @if (count($galleryUrls) > 1)
                    <div class="col-span-12 flex flex-wrap gap-2 sm:gap-3">
                        @foreach ($galleryUrls as $idx => $url)
                            <button
                                type="button"
                                @click="setActive({{ $idx }})"
                                class="relative h-20 w-20 sm:h-24 sm:w-24 shrink-0 overflow-hidden rounded-xl bg-[#e7e8e9] ring-2 ring-transparent transition-all duration-300 hover:ring-[#1b6b4f]/40 hover:shadow-md focus:outline-none focus-visible:ring-[#1b6b4f]"
                                :class="{ '!ring-[#1b6b4f] shadow-md scale-[1.02]': active === {{ $idx }} }"
                            >
                                <img src="{{ $url }}" alt="" class="h-full w-full object-cover transition-transform duration-500 hover:scale-105" />
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="space-y-8">
                    <div>
                        <nav class="mb-3 flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-widest text-stone-400">
                            <a href="{{ route('home', ['sort' => 'newest']) }}" class="transition-colors hover:text-[#1b6b4f]">Tất cả</a>
                            <span>/</span>
                            @if ($product->category)
                                <a href="{{ $listingUrl }}" class="transition-colors hover:text-[#1b6b4f]">{{ $product->category->name }}</a>
                            @else
                                <span class="text-[#1b6b4f]">Sản phẩm</span>
                            @endif
                        </nav>
                        <h1 class="text-3xl sm:text-4xl md:text-5xl font-headline font-bold tracking-tight text-[#191c1d] leading-tight">
                            {{ $product->name }}
                        </h1>
                        <div class="mt-4 flex flex-wrap items-center gap-3 sm:gap-4">
                            <div class="flex flex-wrap items-baseline gap-2">
                                <span class="text-2xl font-headline font-semibold text-[#1b6b4f]">{{ format_vnd($product->price) }}</span>
                                @if ($product->isOnSale())
                                    <span class="text-lg text-stone-400 line-through">{{ format_vnd($product->compare_at_price) }}</span>
                                @endif
                            </div>
                            @if ($product->rating_average !== null || ($product->reviews_count ?? 0) > 0)
                                <div class="flex items-center gap-1 text-[#6e5e0d]">
                                    <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">star</span>
                                    <span class="text-sm font-medium text-[#3f4943]">
                                        @if ($product->rating_average !== null)
                                            {{ number_format((float) $product->rating_average, 1) }}
                                        @endif
                                        @if (($product->reviews_count ?? 0) > 0)
                                            <span class="text-stone-500">({{ number_format($product->reviews_count) }} đánh giá)</span>
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>
                        <p class="mt-2 text-sm text-[#3f4943]/80">Còn lại: {{ $product->quantity }}</p>
                    </div>

                    <div class="space-y-4">
                        @if ($product->description)
                            <p class="text-base sm:text-lg leading-relaxed text-[#3f4943]">{{ $product->description }}</p>
                        @endif
                        @if (count($highlights) > 0)
                            <ul class="space-y-3">
                                @foreach ($highlights as $line)
                                    <li class="flex items-start gap-3 motion-safe:animate-shop-fade-up" style="animation-delay: {{ $loop->index * 60 }}ms">
                                        <span class="material-symbols-outlined mt-0.5 text-base text-[#1b6b4f]">check_circle</span>
                                        <span class="text-sm text-[#3f4943]">{{ $line }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="rounded-2xl bg-[#f3f4f5] p-5 sm:p-6 space-y-5 shadow-inner">
                        @auth
                            <div class="space-y-5">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-[#3f4943]">Số lượng</span>
                                    <div class="flex items-center gap-4 rounded-full bg-white px-3 py-2 shadow-sm">
                                        <button
                                            type="button"
                                            class="material-symbols-outlined rounded-full p-1 text-stone-400 transition hover:bg-[#1b6b4f]/10 hover:text-[#1b6b4f] disabled:opacity-30"
                                            @click="dec()"
                                            :disabled="qty <= 1"
                                        >remove</button>
                                        <span class="min-w-[1.5rem] text-center font-headline text-lg font-bold" x-text="qty"></span>
                                        <button
                                            type="button"
                                            class="material-symbols-outlined rounded-full p-1 text-stone-400 transition hover:bg-[#1b6b4f]/10 hover:text-[#1b6b4f] disabled:opacity-30"
                                            @click="inc()"
                                            :disabled="maxQty <= 0 || qty >= maxQty"
                                        >add</button>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    @click="addToCart()"
                                    class="flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#a7f3d0] to-[#1b6b4f] py-4 font-headline text-base font-bold text-white shadow-[0px_20px_40px_rgba(27,107,79,0.15)] transition hover:opacity-95 active:motion-safe:animate-shop-detail-cta disabled:cursor-not-allowed disabled:opacity-50"
                                    @disabled($product->quantity === 0)
                                >
                                    <span class="material-symbols-outlined">shopping_bag</span>
                                    Thêm vào giỏ
                                </button>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <button
                                    type="button"
                                    @click="toggleWishlist()"
                                    class="flex w-full items-center justify-center gap-2 rounded-full bg-[#f6df84] py-3.5 text-sm font-semibold text-[#534600] transition hover:opacity-90 active:scale-[0.98]"
                                >
                                    <span class="material-symbols-outlined text-[22px]" x-show="inWishlist" style="font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;">favorite</span>
                                    <span class="material-symbols-outlined text-[22px]" x-show="!inWishlist" style="font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;">favorite</span>
                                    <span x-text="inWishlist ? 'Đã yêu thích' : 'Yêu thích'"></span>
                                </button>

                                <button
                                    type="button"
                                    @click="share()"
                                    class="flex items-center justify-center gap-2 rounded-full bg-[#e1e3e4] py-3.5 text-sm font-semibold text-[#3f4943] transition hover:bg-[#d4d6d8] active:scale-[0.98]"
                                >
                                    <span class="material-symbols-outlined text-[22px]">share</span>
                                    Chia sẻ
                                </button>
                            </div>
                        @else
                            <div class="space-y-4">
                                <p class="text-sm text-[#3f4943]">Đăng nhập để chọn số lượng và thêm vào giỏ hàng.</p>
                                <div class="grid grid-cols-2 gap-3">
                                    <a
                                        href="{{ route('login') }}"
                                        class="col-span-2 flex items-center justify-center rounded-full bg-[#1b6b4f] py-4 font-headline font-bold text-white transition hover:opacity-95"
                                    >Đăng nhập</a>
                                    <button
                                        type="button"
                                        @click="toggleWishlist()"
                                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#f6df84] py-3.5 text-sm font-semibold text-[#534600] transition hover:opacity-90"
                                    >
                                        <span class="material-symbols-outlined text-[22px]" x-show="inWishlist" style="font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;">favorite</span>
                                        <span class="material-symbols-outlined text-[22px]" x-show="!inWishlist" style="font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;">favorite</span>
                                        <span x-text="inWishlist ? 'Đã yêu thích' : 'Yêu thích'"></span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="share()"
                                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#e1e3e4] py-3.5 text-sm font-semibold text-[#3f4943] transition hover:bg-[#d4d6d8]"
                                    >
                                        <span class="material-symbols-outlined">share</span>
                                        Chia sẻ
                                    </button>
                                </div>
                            </div>
                        @endauth

                        <div
                            x-show="shareToast"
                            x-transition
                            class="rounded-xl bg-[#1b6b4f] px-4 py-2 text-center text-sm font-medium text-white"
                            style="display: none;"
                        >
                            Đã sao chép liên kết sản phẩm.
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-6 border-t border-[#bec9c2]/40 pt-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50">
                                <span class="material-symbols-outlined text-[#1b6b4f]">local_shipping</span>
                            </div>
                            <span class="text-xs font-medium text-[#3f4943]">Miễn phí giao hàng (đơn đủ điều kiện)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50">
                                <span class="material-symbols-outlined text-[#1b6b4f]">verified</span>
                            </div>
                            <span class="text-xs font-medium text-[#3f4943]">Đóng gói thân thiện môi trường</span>
                        </div>
                    </div>

                    <a href="{{ route('home', ['sort' => 'newest']) }}" class="inline-flex text-sm font-semibold text-[#1b6b4f] transition hover:underline">
                        ← Quay lại cửa hàng
                    </a>
                </div>
            </div>
        </main>

        @if ($relatedProducts->isNotEmpty())
            <section class="mt-20 md:mt-28 border-t border-[#e1e3e4] pt-14 md:pt-16">
                <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <h2 class="text-2xl font-headline font-bold tracking-tight text-[#191c1d] md:text-3xl">Hoàn thiện bộ sưu tập</h2>
                        <p class="mt-2 text-[#3f4943]">Kết hợp cùng những món được chọn lọc cho góc làm việc của bạn.</p>
                    </div>
                    <a
                        href="{{ $listingUrl }}"
                        class="inline-flex items-center gap-2 font-semibold text-[#1b6b4f] transition-all hover:gap-3"
                    >
                        Xem thêm trong danh mục
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedProducts as $rel)
                        <div
                            class="motion-safe:animate-shop-listing-card group"
                            style="animation-delay: {{ min($loop->index * 80, 400) }}ms"
                        >
                            <div class="h-full rounded-2xl bg-white p-4 shadow-[0px_12px_32px_rgba(27,107,79,0.06)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0px_20px_40px_rgba(27,107,79,0.1)]">
                                <a href="{{ route('products.show', $rel) }}" class="block">
                                    <div class="mb-4 aspect-square overflow-hidden rounded-xl bg-[#a6f2cf]/30">
                                        <img
                                            src="{{ $rel->image_url }}"
                                            alt="{{ $rel->name }}"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        />
                                    </div>
                                    <h3 class="font-headline font-semibold text-[#191c1d] transition group-hover:text-[#1b6b4f]">{{ $rel->name }}</h3>
                                    @if ($rel->description)
                                        <p class="mt-1 line-clamp-2 text-sm text-stone-500">{{ $rel->description }}</p>
                                    @endif
                                </a>
                                <div class="mt-4 flex items-center justify-between">
                                    <span class="font-bold text-[#1b6b4f]">{{ format_vnd($rel->price) }}</span>
                                    @auth
                                        @if ($rel->quantity > 0)
                                            <button
                                                type="button"
                                                @click.stop="window.shopAddToCart({{ $rel->id }}, 1)"
                                                class="flex h-9 w-9 items-center justify-center rounded-full bg-[#e1e3e4] text-[#191c1d] transition hover:bg-[#1b6b4f] hover:text-white active:motion-safe:animate-shop-detail-pop"
                                            >
                                                <span class="material-symbols-outlined text-lg">add</span>
                                            </button>
                                        @else
                                            <span class="text-xs text-stone-400">Hết hàng</span>
                                        @endif
                                    @else
                                        <a
                                            href="{{ route('login') }}"
                                            class="flex h-9 w-9 items-center justify-center rounded-full bg-[#e1e3e4] text-[#191c1d] transition hover:bg-[#1b6b4f] hover:text-white"
                                            title="Đăng nhập để thêm nhanh"
                                        >
                                            <span class="material-symbols-outlined text-lg">add</span>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.shop>
