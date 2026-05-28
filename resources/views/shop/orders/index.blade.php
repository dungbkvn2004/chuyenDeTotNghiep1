<x-layouts.shop title="Lịch sử đơn hàng">
    <div class="mx-auto max-w-screen-xl px-4 pb-16 pt-10 motion-safe:animate-shop-fade-up sm:px-6 md:px-12 md:pt-14 md:pb-20">
        <section class="mb-10 md:mb-16">
            <h1 class="mb-3 text-4xl font-headline font-extrabold tracking-tight text-[#191c1d] md:mb-4 md:text-5xl lg:text-6xl">
                Lưu trữ của bạn
            </h1>
            <p class="max-w-2xl text-base leading-relaxed text-[#3f4943] md:text-lg">
                Xem lại những món bạn đã chọn — mỗi đơn hàng là một dấu mốc nhỏ trên hành trình sáng tạo của bạn.
            </p>
        </section>

        <div class="rounded-3xl bg-[#f4f9f6]/70 px-3 py-8 sm:px-6 md:px-8 md:py-10">
            <div class="space-y-6 md:space-y-8">
                @forelse ($orders as $o)
                    @php
                        $badge = match ($o->status) {
                            'awaiting_payment' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-800', 'label' => 'Chờ thanh toán'],
                            'completed' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Hoàn thành'],
                            'shipping' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'label' => 'Đang giao'],
                            'confirmed' => ['bg' => 'bg-[#f6df84]/60', 'text' => 'text-[#534600]', 'label' => 'Đang xử lý'],
                            'cancelled' => ['bg' => 'bg-[#ffdbda]', 'text' => 'text-[#975052]', 'label' => 'Đã hủy'],
                            default => ['bg' => 'bg-[#f6df84]/40', 'text' => 'text-[#726212]', 'label' => 'Chờ xác nhận'],
                        };
                        $thumb = $o->items->first()?->product;
                        $thumbUrl = $thumb?->image_url ?? product_placeholder_image_url();
                    @endphp
                    <article
                        class="group rounded-2xl border border-transparent bg-white p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.04)] transition-all duration-500 motion-safe:animate-shop-listing-card motion-safe:hover:-translate-y-0.5 motion-safe:hover:border-[#8bd6b4]/40 motion-safe:hover:shadow-[0px_24px_48px_rgba(27,107,79,0.1)] md:p-8 {{ $o->isCancelled() ? 'opacity-80' : '' }}"
                        style="animation-delay: {{ min($loop->index * 70, 420) }}ms"
                    >
                        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                            <div class="flex items-start gap-5 md:gap-6">
                                <div
                                    class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-[#a6f2cf]/35 {{ $o->isCancelled() ? 'grayscale' : '' }}"
                                >
                                    <img
                                        src="{{ $thumbUrl }}"
                                        alt=""
                                        class="h-full w-full object-cover mix-blend-multiply opacity-95 transition-transform duration-500 motion-safe:group-hover:scale-105 {{ $o->isCancelled() ? 'opacity-70' : '' }}"
                                        loading="lazy"
                                    />
                                </div>
                                <div class="min-w-0 space-y-1">
                                    <div class="mb-1 flex flex-wrap items-center gap-2 md:gap-3">
                                        <span
                                            class="{{ $badge['bg'] }} {{ $badge['text'] }} rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wider motion-safe:animate-shop-fade-in"
                                            style="animation-delay: {{ 100 + $loop->index * 40 }}ms"
                                        >{{ $badge['label'] }}</span>
                                        <span class="text-sm font-medium text-[#3f4943]">Đơn #{{ $o->curatorOrderCode() }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold tracking-tight text-[#191c1d] md:text-xl">
                                        {{ $o->listPrimaryTitle() }}
                                    </h3>
                                    <p class="text-sm text-[#3f4943]">
                                        Đặt ngày {{ $o->created_at->format('d/m/Y') }}
                                    </p>
                                </div>
                            </div>
                            <div
                                class="flex items-center justify-between gap-3 border-t border-[#e7e8e9] pt-4 md:flex-col md:items-end md:border-t-0 md:pt-0"
                            >
                                <span
                                    class="text-xl font-bold text-[#1b6b4f] md:text-2xl {{ $o->isCancelled() ? 'text-[#3f4943] line-through decoration-2' : '' }}"
                                >{{ format_vnd($o->total_price) }}</span>
                                <a
                                    href="{{ $o->isAwaitingPayment() ? route('orders.payment', $o) : route('orders.show', $o) }}"
                                    class="group/link flex items-center gap-2 rounded-full {{ $o->isAwaitingPayment() ? 'bg-[#1b6b4f] text-white hover:opacity-95' : 'bg-[#e7e8e9] text-[#191c1d] motion-safe:hover:bg-[#a7f3d0] motion-safe:hover:text-[#247156]' }} px-5 py-2.5 text-sm font-semibold transition-all duration-300 motion-safe:hover:gap-3 motion-safe:active:scale-95"
                                >
                                    {{ $o->isAwaitingPayment() ? 'Thanh toán' : 'Xem chi tiết' }}
                                    <span class="material-symbols-outlined text-base motion-safe:transition-transform motion-safe:group-hover/link:translate-x-1">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div
                        class="rounded-2xl bg-white px-6 py-16 text-center shadow-[0px_20px_40px_rgba(27,107,79,0.04)] motion-safe:animate-shop-fade-up"
                    >
                        <span class="material-symbols-outlined mb-4 text-5xl text-[#1b6b4f]/30">inventory_2</span>
                        <p class="text-lg font-semibold text-[#191c1d]">Chưa có đơn hàng nào</p>
                        <p class="mt-2 text-sm text-[#3f4943]">Khám phá cửa hàng và lưu những món đầu tiên vào kho lưu trữ của bạn.</p>
                        <a
                            href="{{ route('home', ['sort' => 'newest']) }}"
                            class="mt-8 inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#a7f3d0] to-[#1b6b4f] px-8 py-3.5 font-headline text-sm font-bold text-white shadow-[0px_16px_32px_rgba(27,107,79,0.15)] transition hover:opacity-95 motion-safe:hover:scale-[1.02] motion-safe:active:scale-[0.98]"
                        >
                            Mua sắm ngay
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        @if ($orders->count() > 0)
            <div class="mt-12 flex flex-col items-center gap-10 md:mt-16">
                @if ($orders->hasPages())
                    {{ $orders->links('vendor.pagination.shop-curator') }}
                @endif

                <a
                    href="{{ route('home', ['sort' => 'newest']) }}"
                    class="group inline-flex items-center gap-3 text-lg font-bold text-[#14503a] transition-all duration-300 motion-safe:hover:gap-5"
                >
                    Khám phá thêm kỷ niệm
                    <span class="material-symbols-outlined motion-safe:transition motion-safe:group-hover:rotate-12">history</span>
                </a>
            </div>
        @endif
    </div>
</x-layouts.shop>
