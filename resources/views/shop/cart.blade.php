<x-layouts.shop title="Giỏ hàng">
    {{-- Không nhúng JSON trực tiếp trong x-data="..." (dấu " trong JSON làm vỡ thuộc tính HTML → Alpine không có items). --}}
    <script type="application/json" id="shop-cart-initial" class="hidden">@json($initialCart)</script>
    <div
        class="max-w-screen-2xl mx-auto px-4 sm:px-8 pt-10 pb-20 md:pt-12 md:pb-24 motion-safe:animate-shop-fade-up"
        x-data="cartState(JSON.parse(document.getElementById('shop-cart-initial').textContent.trim()))"
    >
        <header class="mb-10 md:mb-16">
            <h1 class="text-4xl font-headline font-extrabold tracking-tight text-[#191c1d] sm:text-5xl md:text-6xl mb-3 md:mb-4">
                Bộ sưu tập của bạn
            </h1>
            <p class="text-[#3f4943] text-base sm:text-lg max-w-xl leading-relaxed">
                Xem lại những món bạn đã chọn trước khi chúng lên đường đến góc làm việc của bạn.
            </p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            {{-- Cột sản phẩm --}}
            <div class="lg:col-span-8 space-y-6 md:space-y-8">
                {{-- Trống --}}
                <div
                    x-show="isEmpty"
                    x-cloak
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="rounded-2xl bg-white p-10 text-center shadow-[0px_20px_40px_rgba(27,107,79,0.06)]"
                >
                    <span class="material-symbols-outlined mb-4 text-5xl text-[#1b6b4f]/40">shopping_bag</span>
                    <p class="text-lg font-semibold text-[#191c1d]">Giỏ hàng đang trống</p>
                    <p class="mt-2 text-sm text-[#3f4943]">Khám phá bộ sưu tập và thêm sản phẩm yêu thích.</p>
                    <a
                        href="{{ route('home', ['sort' => 'newest']) }}"
                        class="mt-8 inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#a7f3d0] to-[#1b6b4f] px-8 py-3.5 font-headline text-sm font-bold text-white shadow-[0px_16px_32px_rgba(27,107,79,0.15)] transition hover:opacity-95 active:scale-[0.98]"
                    >
                        Tiếp tục mua sắm
                    </a>
                </div>

                {{-- Danh sách dòng --}}
                <template x-for="item in items" :key="item.id">
                    <div
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 translate-x-0"
                        x-transition:leave-end="opacity-0 -translate-x-8 scale-[0.96]"
                        class="group flex flex-col items-center gap-6 rounded-2xl bg-white p-5 shadow-sm transition-all duration-300 hover:shadow-[0px_20px_40px_rgba(27,107,79,0.06)] md:flex-row md:gap-8 md:p-6"
                    >
                        <a :href="item.product.url" class="h-28 w-28 shrink-0 overflow-hidden rounded-xl bg-[#a6f2cf]/30 md:h-32 md:w-32">
                            <img
                                :src="item.product.image_url"
                                :alt="item.product.name"
                                class="h-full w-full object-cover mix-blend-multiply opacity-95 transition-transform duration-500 motion-safe:group-hover:scale-105"
                                loading="lazy"
                            />
                        </a>
                        <div class="min-w-0 flex-1 text-center md:text-left">
                            <span class="mb-1 block text-[10px] font-bold uppercase tracking-[0.05em] text-[#1b6b4f]" x-text="item.product.category_name"></span>
                            <a
                                :href="item.product.url"
                                class="text-lg font-bold text-[#191c1d] transition hover:text-[#1b6b4f] md:text-xl"
                                x-text="item.product.name"
                            ></a>
                            <p class="mb-3 mt-1 text-sm text-[#3f4943]" x-text="item.product.subtitle"></p>
                            <div class="flex flex-wrap items-center justify-center gap-3 md:justify-start">
                                <span class="text-lg font-bold text-[#1b6b4f]" x-text="item.product.price_formatted"></span>
                                <span class="text-xs text-[#3f4943]/70" x-show="item.quantity > 1">
                                    · <span x-text="'Thành tiền ' + item.line_total_formatted"></span>
                                </span>
                            </div>
                        </div>
                        <div class="flex shrink-0 flex-col items-center gap-4">
                            <div class="flex items-center rounded-full bg-[#e7e8e9] px-3 py-2">
                                <button
                                    type="button"
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-[#3f4943] transition hover:bg-white hover:text-[#1b6b4f] disabled:opacity-30"
                                    @click="bump(item, -1)"
                                    :disabled="item.quantity <= 1 || itemBusy[item.id] || summaryLoading"
                                >
                                    <span class="material-symbols-outlined text-sm">remove</span>
                                </button>
                                <span class="min-w-[2rem] text-center font-bold text-[#191c1d]" x-text="item.quantity"></span>
                                <button
                                    type="button"
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-[#3f4943] transition hover:bg-white hover:text-[#1b6b4f] disabled:opacity-30"
                                    @click="bump(item, 1)"
                                    :disabled="item.quantity >= item.max_quantity || itemBusy[item.id] || summaryLoading"
                                >
                                    <span class="material-symbols-outlined text-sm">add</span>
                                </button>
                            </div>
                            <button
                                type="button"
                                class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-[#3f4943] transition hover:text-[#8f4a4b] disabled:opacity-40"
                                @click="removeItem(item)"
                                :disabled="itemBusy[item.id] || summaryLoading"
                            >
                                <span class="material-symbols-outlined text-lg">delete</span>
                                Xóa
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Tóm tắt đơn --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-28">
                <div
                    class="rounded-2xl bg-[#f3f4f5] p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.06)] sm:p-8"
                    :class="{ 'motion-safe:animate-pulse': summaryLoading }"
                >
                    <h2 class="mb-6 text-2xl font-bold tracking-tight text-[#191c1d] md:mb-8">Tóm tắt đơn hàng</h2>

                    <div class="mb-6 space-y-4 md:mb-8" x-show="!isEmpty" x-cloak>
                        <div class="flex items-center justify-between text-[#3f4943]">
                            <span class="font-medium">
                                Tạm tính (<span x-text="total_item_quantity"></span> món)
                            </span>
                            <span class="font-bold text-[#191c1d]" x-text="subtotal_formatted"></span>
                        </div>
                        <div class="flex items-center justify-between text-[#3f4943]">
                            <span class="font-medium">Vận chuyển</span>
                            <span class="font-bold text-[#1b6b4f]" x-text="shipping_label"></span>
                        </div>
                        <div class="flex items-center justify-between text-[#3f4943]">
                            <span class="font-medium">Gói quà tặng</span>
                            <span class="font-bold text-[#191c1d]" x-text="gift_wrap_formatted"></span>
                        </div>
                        <div class="flex items-center justify-between text-[#3f4943]">
                            <span class="font-medium">Thuế GTGT (ước tính)</span>
                            <span class="font-bold text-[#191c1d]" x-text="tax_formatted"></span>
                        </div>
                    </div>

                    <div x-show="isEmpty" class="mb-6 space-y-2 text-sm text-[#3f4943]" x-cloak>
                        <p>Chưa có sản phẩm trong giỏ.</p>
                    </div>

                    <div class="mb-6 h-px bg-[#bec9c2]/30 md:mb-8"></div>

                    <div class="mb-8 flex flex-wrap items-end justify-between gap-4 md:mb-10">
                        <div>
                            <p class="mb-1 text-xs font-bold uppercase tracking-[0.1em] text-[#3f4943]">Tổng thanh toán</p>
                            <p class="text-3xl font-extrabold text-[#1b6b4f] sm:text-4xl" x-text="total_formatted"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] italic text-[#3f4943]">Đã gồm VAT</p>
                        </div>
                    </div>

                    <a
                        :href="checkout_url"
                        @click="if (isEmpty) $event.preventDefault()"
                        :class="isEmpty ? 'pointer-events-none opacity-40' : 'hover:scale-[1.02] active:scale-[0.98]'"
                        class="flex w-full items-center justify-center gap-3 rounded-full bg-gradient-to-r from-[#1b6b4f] to-emerald-700 py-4 text-lg font-bold text-white shadow-lg transition-all duration-300 sm:py-5"
                    >
                        Tiến hành thanh toán
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>

                    <div class="mt-8 flex items-center justify-center gap-6 text-[#3f4943]/40">
                        <span class="material-symbols-outlined text-[2rem]">verified_user</span>
                        <span class="material-symbols-outlined text-[2rem]">local_shipping</span>
                        <span class="material-symbols-outlined text-[2rem]">eco</span>
                    </div>
                </div>

                <div
                    x-show="!isEmpty && credits > 0"
                    x-cloak
                    x-transition
                    class="mt-6 rounded-xl bg-[#f6df84]/40 p-6 text-center"
                >
                    <p class="text-sm font-medium leading-relaxed text-[#534600]">
                        Tham gia <span class="font-bold">The Curator's Circle</span> và nhận
                        <span class="font-bold" x-text="credits"></span> điểm thưởng với đơn hàng này.
                    </p>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.shop>
