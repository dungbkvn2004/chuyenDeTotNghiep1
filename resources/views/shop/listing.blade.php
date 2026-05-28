@php
    use Illuminate\Support\Str;

    $listingQuery = static function (array $replace = []) {
        $q = request()->query();
        unset($q['page']);
        foreach ($replace as $key => $value) {
            if ($value === null || $value === '') {
                unset($q[$key]);
            } else {
                $q[$key] = $value;
            }
        }

        return $q;
    };

    $step = $maxCatalogPrice >= 500_000 ? 10_000 : 1_000;
@endphp

<x-layouts.shop title="Cửa hàng">
    <main class="mx-auto max-w-screen-2xl px-4 pb-24 pt-10 sm:px-8 sm:pt-12">
        <header class="mb-12 motion-safe:animate-shop-fade-up sm:mb-16">
            <h1 class="font-headline mb-4 text-4xl font-extrabold tracking-tight text-[#191c1d] sm:text-5xl md:text-6xl">
                Curated Essentials
            </h1>
            <p class="max-w-2xl text-lg font-light text-[#3f4943]">
                Nâng tầm thói quen hằng ngày với bộ sưu tập được tuyển chọn: giấy tờ, dụng cụ ghi chép và đồ dùng bàn làm việc tinh tế.
            </p>
        </header>

        <div class="flex flex-col gap-10 overflow-visible lg:flex-row lg:gap-12">
            <aside class="w-full flex-shrink-0 space-y-10 lg:w-64">
                <section>
                    <h3 class="mb-6 text-sm font-bold uppercase tracking-[0.1em] text-[#191c1d]">Danh mục</h3>
                    <div class="flex flex-col gap-3">
                        <a
                            class="group flex items-center gap-3 transition-colors {{ (int) request('category_id') === 0 || ! request()->has('category_id') ? 'text-[#191c1d]' : 'text-[#3f4943] hover:text-[#1b6b4f]' }}"
                            href="{{ route('home', $listingQuery(['category_id' => null])) }}"
                        >
                            <span
                                class="flex h-5 w-5 items-center justify-center rounded {{ (int) request('category_id') === 0 || ! request()->has('category_id') ? 'bg-[#a7f3d0]' : 'bg-[#e7e8e9] transition-colors group-hover:bg-[#a7f3d0]/60' }}"
                            >
                                @if ((int) request('category_id') === 0 || ! request()->has('category_id'))
                                    <span class="material-symbols-outlined text-[16px] text-[#247156]" style="font-variation-settings:'FILL' 1;">check</span>
                                @endif
                            </span>
                            Tất cả
                        </a>
                        @foreach ($categories as $c)
                            @php $active = (int) request('category_id') === $c->id; @endphp
                            <a
                                class="group flex items-center gap-3 transition-colors {{ $active ? 'text-[#191c1d]' : 'text-[#3f4943] hover:text-[#1b6b4f]' }}"
                                href="{{ route('home', $listingQuery(['category_id' => $c->id])) }}"
                            >
                                <span
                                    class="h-5 w-5 rounded {{ $active ? 'bg-[#a7f3d0]' : 'bg-[#e7e8e9] transition-colors group-hover:bg-[#a7f3d0]/60' }}"
                                ></span>
                                {{ $c->name }}
                            </a>
                        @endforeach
                    </div>
                </section>

                <section>
                    <h3 class="mb-6 text-sm font-bold uppercase tracking-[0.1em] text-[#191c1d]">Khoảng giá</h3>
                    <form
                        method="GET"
                        action="{{ route('home') }}"
                        class="space-y-5"
                        x-data="{
                            minVal: {{ (int) $priceSliderMin }},
                            maxVal: {{ (int) $priceSliderMax }},
                            maxLimit: {{ (int) $maxCatalogPrice }},
                            step: {{ (int) $step }},
                            fmt(n) {
                                try {
                                    return new Intl.NumberFormat('vi-VN').format(Number(n)) + 'đ';
                                } catch (e) {
                                    return n + 'đ';
                                }
                            },
                            clampMin() {
                                let v = Math.min(Math.max(0, Number(this.minVal)), this.maxLimit);
                                if (v > this.maxVal) {
                                    v = this.maxVal;
                                }
                                this.minVal = v;
                            },
                            clampMax() {
                                let v = Math.min(Math.max(0, Number(this.maxVal)), this.maxLimit);
                                if (v < this.minVal) {
                                    v = this.minVal;
                                }
                                this.maxVal = v;
                            },
                            minPct() {
                                return this.maxLimit ? (this.minVal / this.maxLimit) * 100 : 0;
                            },
                            maxPct() {
                                return this.maxLimit ? (this.maxVal / this.maxLimit) * 100 : 0;
                            },
                        }"
                        x-init="clampMin(); clampMax();"
                    >
                        @if (request()->filled('q'))
                            <input type="hidden" name="q" value="{{ request('q') }}">
                        @endif
                        @if (request()->filled('category_id'))
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                        @endif
                        @if ($sort !== 'newest')
                            <input type="hidden" name="sort" value="{{ $sort }}">
                        @endif
                        @if (request()->filled('mood'))
                            <input type="hidden" name="mood" value="{{ request('mood') }}">
                        @endif

                        <input type="hidden" name="min_price" :value="minVal">
                        <input type="hidden" name="max_price" :value="maxVal">

                        <div class="space-y-4">
                            <div class="relative h-2 rounded-full bg-[#e7e8e9]">
                                <div
                                    class="absolute top-0 h-2 rounded-full bg-[#1b6b4f] motion-safe:transition-[left,width] motion-safe:duration-200"
                                    :style="'left:' + minPct() + '%;width:' + Math.max(0, maxPct() - minPct()) + '%'"
                                ></div>
                            </div>
                            <div class="flex flex-col gap-3">
                                <label class="block text-xs font-medium text-[#3f4943]">
                                    Từ
                                    <input
                                        type="range"
                                        class="mt-1 w-full accent-[#1b6b4f]"
                                        min="0"
                                        :max="maxLimit"
                                        :step="step"
                                        x-model.number="minVal"
                                        @input="clampMin()"
                                    />
                                </label>
                                <label class="block text-xs font-medium text-[#3f4943]">
                                    Đến
                                    <input
                                        type="range"
                                        class="mt-1 w-full accent-[#1b6b4f]"
                                        min="0"
                                        :max="maxLimit"
                                        :step="step"
                                        x-model.number="maxVal"
                                        @input="clampMax()"
                                    />
                                </label>
                            </div>
                            <div class="flex justify-between text-sm font-medium text-[#3f4943]" x-cloak>
                                <span x-text="fmt(minVal)"></span>
                                <span x-text="fmt(maxVal)"></span>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-full bg-[#1b6b4f] py-3 font-semibold text-white transition-colors hover:bg-[#155a42] motion-safe:transition-transform motion-safe:active:scale-[0.99]"
                        >
                            Áp dụng
                        </button>
                    </form>
                </section>

                <section>
                    <h3 class="mb-2 text-sm font-bold uppercase tracking-[0.1em] text-[#191c1d]">Mood</h3>
                    <p class="mb-4 text-xs text-[#3f4943]/80">Gợi ý bộ sưu tập theo tông (có thể kết hợp với danh mục).</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach (['bg-[#a7f3d0]', 'bg-[#f6df84]', 'bg-[#ffdbda]', 'bg-stone-200', 'bg-emerald-100'] as $idx => $bg)
                            @php $m = $idx + 1; $active = (int) request('mood') === $m; @endphp
                            <a
                                href="{{ route('home', $listingQuery(['mood' => $active ? null : $m])) }}"
                                class="{{ $bg }} motion-safe:transition motion-safe:duration-200 {{ $active ? 'scale-110 ring-2 ring-[#1b6b4f] ring-offset-2' : 'hover:scale-110' }} h-8 w-8 rounded-full"
                                title="Tông {{ $m }}"
                                aria-label="Lọc mood {{ $m }}"
                            ></a>
                        @endforeach
                    </div>
                </section>
            </aside>

            <div class="min-w-0 flex-1 overflow-visible">
                <div
                    class="relative z-30 mb-8 flex flex-col gap-4 overflow-visible sm:mb-10 sm:flex-row sm:items-center sm:justify-between motion-safe:animate-shop-fade-in"
                >
                    <p class="font-medium text-[#3f4943]">
                        @if ($products->total() === 0)
                            Không có sản phẩm phù hợp bộ lọc.
                        @else
                            Hiển thị
                            <span class="text-[#191c1d]">{{ $products->firstItem() }}–{{ $products->lastItem() }}</span>
                            trong tổng
                            <span class="text-[#191c1d]">{{ $products->total() }}</span>
                            sản phẩm
                        @endif
                    </p>

                    @php
                        $sortLabels = [
                            'newest' => 'Mới nhất',
                            'price_asc' => 'Giá: Thấp → cao',
                            'price_desc' => 'Giá: Cao → thấp',
                            'popular' => 'Bán chạy',
                        ];
                        $currentSortLabel = $sortLabels[$sort] ?? $sortLabels['newest'];
                    @endphp

                    <div class="flex w-full justify-end sm:w-auto">
                        <div class="relative z-[100] w-full max-w-[14rem] sm:max-w-none sm:w-52 sm:flex-none">
                            {{-- Dùng <details> + link GET: không phụ thuộc Alpine/bundle, luôn bấm được; giữ đủ query qua $listingQuery --}}
                            <details class="listing-sort-details relative">
                                <summary
                                    class="flex w-full cursor-pointer list-none items-center gap-2 rounded-full border border-[#bec9c2]/70 bg-[#e7e8e9] py-2.5 pl-4 pr-3 text-left text-sm font-medium text-[#191c1d] shadow-[0_2px_14px_rgba(25,28,29,0.05)] transition motion-safe:duration-200 hover:border-[#1b6b4f]/35 hover:bg-[#e1e3e4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1b6b4f]/35 [&::-webkit-details-marker]:hidden"
                                >
                                    <span class="min-w-0 flex-1 truncate">
                                        <span class="text-[#3f4943]">Sắp xếp:</span><span class="font-semibold text-[#191c1d]"> {{ $currentSortLabel }}</span>
                                    </span>
                                    <span
                                        class="listing-sort-details-chevron material-symbols-outlined pointer-events-none flex-shrink-0 text-xl text-[#3f4943] motion-safe:transition motion-safe:duration-200"
                                        aria-hidden="true"
                                    >expand_more</span>
                                </summary>
                                <div
                                    class="absolute right-0 top-[calc(100%+0.35rem)] z-[120] w-full overflow-hidden rounded-2xl border border-[#e7e8e9] bg-white py-1.5 shadow-[0_24px_56px_-8px_rgba(27,107,79,0.2)] ring-1 ring-[#1b6b4f]/[0.08]"
                                    role="listbox"
                                >
                                    @foreach ($sortLabels as $val => $label)
                                        <a
                                            href="{{ route('home', $listingQuery(['sort' => $val === 'newest' ? null : $val, 'page' => null])) }}"
                                            role="option"
                                            aria-selected="{{ $sort === $val ? 'true' : 'false' }}"
                                            class="flex w-full items-center gap-2 whitespace-normal px-4 py-2.5 text-left text-sm font-medium leading-snug motion-safe:transition motion-safe:duration-150 {{ $sort === $val ? 'bg-[#a7f3d0]/45 font-semibold text-[#0f3d2c]' : 'text-[#191c1d] hover:bg-[#f3f4f5] active:bg-[#e7e8e9]' }}"
                                        >
                                            @if ($sort === $val)
                                                <span class="material-symbols-outlined text-lg text-[#1b6b4f]" style="font-variation-settings:'FILL' 1;">check</span>
                                            @else
                                                <span class="w-6 flex-shrink-0" aria-hidden="true"></span>
                                            @endif
                                            <span>{{ $label }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </details>
                        </div>
                    </div>
                </div>

                <div
                    class="relative z-0 grid grid-cols-1 gap-x-8 gap-y-12 md:grid-cols-2 xl:grid-cols-3 motion-safe:animate-shop-fade-in"
                    style="animation-delay: 0.05s"
                >
                    @foreach ($products as $p)
                        @php
                            $detail =
                                Str::limit(trim(strip_tags((string) $p->description)), 72)
                                ?: ($p->category?->name . ' • Còn ' . $p->quantity . ' sản phẩm');
                            $isBestseller = $bestsellerProductIds->contains($p->id);
                        @endphp
                        <article
                            class="group relative motion-safe:animate-shop-listing-card"
                            style="animation-delay: {{ min(400, 40 * $loop->index) }}ms"
                        >
                            <div
                                class="relative mb-4 aspect-[4/5] overflow-hidden rounded-2xl bg-[#f3f4f5] motion-safe:transition motion-safe:duration-300 motion-safe:ease-out motion-safe:group-hover:-translate-y-1 motion-safe:group-hover:shadow-lg motion-reduce:transition-none"
                            >
                                <a href="{{ route('products.show', $p) }}" class="absolute inset-0 z-0 block" aria-label="Xem {{ $p->name }}">
                                    <img
                                        src="{{ $p->image_url }}"
                                        alt=""
                                        class="h-full w-full object-cover motion-safe:transition motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover:scale-[1.02] motion-reduce:group-hover:scale-100"
                                        loading="lazy"
                                    />
                                </a>

                                @if ($isBestseller)
                                    <span
                                        class="pointer-events-none absolute left-4 top-4 z-10 rounded-full bg-white/95 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-emerald-900 shadow-sm"
                                    >Bestseller</span>
                                @endif

                                @if ($p->isOnSale())
                                    <span
                                        class="pointer-events-none absolute right-4 top-4 z-10 rounded-full bg-[#ffdbda] px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-[#975052] shadow-sm"
                                    >Sale</span>
                                @endif

                                @auth
                                    <button
                                        type="button"
                                        @click.stop="window.shopAddToCart({{ $p->id }}, 1)"
                                        class="absolute bottom-4 right-4 z-20 flex h-12 w-12 items-center justify-center rounded-full bg-white/95 text-[#1b6b4f] shadow-md opacity-0 translate-y-3 transition-colors hover:bg-white motion-safe:transition motion-safe:duration-300 motion-safe:group-hover:translate-y-0 motion-safe:group-hover:opacity-100 motion-safe:active:scale-95 motion-reduce:opacity-100 motion-reduce:translate-y-0"
                                        @disabled($p->quantity === 0)
                                    >
                                        <span class="material-symbols-outlined">add_shopping_cart</span>
                                    </button>
                                @endauth
                            </div>

                            <h2 class="mb-1 text-lg font-bold text-[#191c1d] transition-colors group-hover:text-[#1b6b4f]">
                                <a href="{{ route('products.show', $p) }}">{{ $p->name }}</a>
                            </h2>
                            <p class="mb-2 text-sm text-[#3f4943]">{{ $detail }}</p>

                            @if ($p->isOnSale())
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-[#1b6b4f]">{{ format_vnd($p->price) }}</span>
                                    <span class="text-xs text-[#3f4943]/60 line-through">{{ format_vnd($p->compare_at_price) }}</span>
                                </div>
                            @else
                                <span class="font-bold text-[#1b6b4f]">{{ format_vnd($p->price) }}</span>
                            @endif
                        </article>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $products->links('vendor.pagination.shop-curator') }}
                </div>
            </div>
        </div>
    </main>
</x-layouts.shop>
