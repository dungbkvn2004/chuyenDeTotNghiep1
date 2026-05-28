@php
    $badge = match ($order->status) {
        'awaiting_payment' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-800', 'label' => 'Chờ thanh toán'],
        'completed' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Hoàn thành'],
        'shipping' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'label' => 'Đang giao'],
        'confirmed' => ['bg' => 'bg-[#f6df84]/60', 'text' => 'text-[#534600]', 'label' => 'Đang xử lý'],
        'cancelled' => ['bg' => 'bg-[#ffdbda]', 'text' => 'text-[#975052]', 'label' => 'Đã hủy'],
        default => ['bg' => 'bg-[#f6df84]/40', 'text' => 'text-[#726212]', 'label' => 'Chờ xác nhận'],
    };
    $paymentLabel = payment_method_label($order->payment_method);
@endphp

<x-layouts.shop :title="'Đơn '.$order->curatorOrderCode()">
    <div class="mx-auto max-w-screen-xl px-4 pb-16 pt-8 sm:px-6 md:px-12 md:pt-12 md:pb-20">
        <div class="mb-8">
            <a
                href="{{ route('orders.index') }}"
                class="inline-flex items-center gap-1 text-sm font-semibold text-[#1b6b4f] transition hover:gap-2 hover:underline"
            >
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                Quay lại lịch sử
            </a>
        </div>

        @if ($order->isAwaitingPayment())
            <div class="mb-10 rounded-2xl border-2 border-amber-200/80 bg-gradient-to-br from-amber-50 via-white to-[#fffbeb] p-6 shadow-[0px_20px_40px_rgba(180,120,0,0.08)] md:p-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-amber-900">Đơn chưa thanh toán</h2>
                        <p class="mt-2 text-sm text-[#3f4943]">Vui lòng chuyển khoản và xác nhận trên trang thanh toán để cửa hàng xử lý đơn.</p>
                    </div>
                    <a
                        href="{{ route('orders.payment', $order) }}"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#1b6b4f] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:opacity-95"
                    >
                        <span class="material-symbols-outlined text-lg">qr_code_2</span>
                        Thanh toán ngay
                    </a>
                </div>
            </div>
        @endif

        @if (session('status'))
            <div
                class="mb-10 overflow-hidden rounded-2xl border border-emerald-200/80 bg-gradient-to-br from-emerald-50 via-white to-[#a7f3d0]/30 p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.08)] motion-safe:animate-shop-fade-up md:p-8"
                role="status"
            >
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                    <div
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#1b6b4f] text-white shadow-lg motion-safe:animate-shop-detail-pop"
                    >
                        <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="text-2xl font-headline font-extrabold tracking-tight text-[#14503a] md:text-3xl">
                            Đã thanh toán thành công
                        </h2>
                        <p class="mt-2 text-[#3f4943]">{{ session('status') }}</p>
                        <p class="mt-3 text-sm font-semibold text-[#1b6b4f]">
                            Mã đơn: <span class="font-mono tracking-wide">{{ $order->curatorOrderCode() }}</span>
                        </p>
                        <p class="mt-4 text-sm text-[#3f4943]">
                            Chúng tôi đã ghi nhận đơn hàng. Bạn có thể theo dõi trạng thái bên dưới hoặc trong mục lịch sử đơn.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a
                                href="{{ route('orders.index') }}"
                                class="inline-flex items-center justify-center rounded-full bg-[#1b6b4f] px-6 py-2.5 text-sm font-bold text-white shadow-md transition hover:opacity-95 motion-safe:hover:scale-[1.02] motion-safe:active:scale-[0.98]"
                            >
                                Xem tất cả đơn
                            </a>
                            <a
                                href="{{ route('home', ['sort' => 'newest']) }}"
                                class="inline-flex items-center justify-center rounded-full border-2 border-[#1b6b4f]/30 bg-white px-6 py-2.5 text-sm font-bold text-[#1b6b4f] transition hover:bg-[#f3f4f5]"
                            >
                                Tiếp tục mua sắm
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <header class="mb-10 motion-safe:animate-shop-fade-up md:mb-12">
            <div class="flex flex-wrap items-center gap-3">
                <span class="{{ $badge['bg'] }} {{ $badge['text'] }} rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider">{{ $badge['label'] }}</span>
                <span class="text-sm text-[#3f4943]">Đơn #{{ $order->curatorOrderCode() }}</span>
            </div>
            <h1 class="mt-3 text-3xl font-headline font-extrabold tracking-tight text-[#191c1d] md:text-4xl">
                {{ $order->listPrimaryTitle() }}
            </h1>
            <p class="mt-2 text-[#3f4943]">Đặt ngày {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </header>

        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
            <section
                class="space-y-8 lg:col-span-7 motion-safe:animate-shop-fade-up"
                style="animation-delay: 80ms"
            >
                <div class="rounded-2xl bg-white p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.04)] md:p-8">
                    <div class="mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#a7f3d0]">
                            <span class="material-symbols-outlined text-[#247156]" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
                        </div>
                        <h2 class="text-xl font-bold text-[#191c1d]">Giao hàng</h2>
                    </div>
                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-widest text-[#3f4943]">Người nhận</dt>
                            <dd class="mt-1 font-semibold text-[#191c1d]">{{ $order->receiver_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-widest text-[#3f4943]">Số điện thoại</dt>
                            <dd class="mt-1 text-[#191c1d]">{{ $order->phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-widest text-[#3f4943]">Địa chỉ</dt>
                            <dd class="mt-1 leading-relaxed text-[#191c1d]">{{ $order->address }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.04)] md:p-8">
                    <div class="mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#f6df84]">
                            <span class="material-symbols-outlined text-[#534600]" style="font-variation-settings: 'FILL' 1;">payments</span>
                        </div>
                        <h2 class="text-xl font-bold text-[#191c1d]">Thanh toán</h2>
                    </div>
                    <p class="text-sm text-[#3f4943]">
                        Phương thức: <span class="font-semibold text-[#191c1d]">{{ $paymentLabel }}</span>
                    </p>
                    @if ($order->isAwaitingPayment())
                        <p class="mt-4 text-sm text-amber-800">
                            Thanh toán VietQR trên
                            <a href="{{ route('orders.payment', $order) }}" class="font-bold underline">trang thanh toán</a>.
                        </p>
                    @endif
                    <p class="mt-3 flex items-center gap-2 text-xs uppercase tracking-widest text-stone-400">
                        <span class="material-symbols-outlined text-sm">verified_user</span>
                        Giao dịch được ghi nhận an toàn
                    </p>
                </div>
            </section>

            <aside
                class="lg:col-span-5 lg:sticky lg:top-28 motion-safe:animate-shop-fade-up"
                style="animation-delay: 140ms"
            >
                <div class="rounded-2xl bg-[#f3f4f5] p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.06)] md:p-8">
                    <h2 class="mb-6 border-b border-[#bec9c2]/40 pb-4 text-xl font-bold tracking-tight text-[#1b6b4f]">
                        Chi tiết đơn
                    </h2>
                    <div class="mb-8 space-y-5">
                        @foreach ($order->items as $i)
                            @php $p = $i->product; @endphp
                            <div class="flex gap-4 rounded-xl bg-white/60 p-2 transition motion-safe:hover:bg-white motion-safe:hover:shadow-sm">
                                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-lg bg-[#a6f2cf]/30">
                                    @if ($p)
                                        <img
                                            src="{{ $p->image_url }}"
                                            alt=""
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                        />
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-[#191c1d]">{{ $p?->name ?? 'Sản phẩm' }}</p>
                                    <p class="mt-0.5 text-xs text-[#3f4943]">SL: {{ $i->quantity }}</p>
                                    <p class="mt-1 text-sm font-bold text-[#1b6b4f]">{{ format_vnd((int) $i->price * (int) $i->quantity) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-between border-t border-[#bec9c2]/40 pt-6 text-xl font-extrabold text-[#1b6b4f]">
                        <span>Tổng cộng</span>
                        <span>{{ format_vnd($order->total_price) }}</span>
                    </div>
                </div>

                <div
                    class="mt-6 ml-0 flex rotate-0 items-center gap-4 rounded-xl border border-[#ffdbda]/60 bg-[#ffdbda]/40 p-5 md:ml-4 md:rotate-1 motion-safe:transition motion-safe:hover:rotate-0"
                >
                    <span class="material-symbols-outlined text-3xl text-[#8f4a4b]">redeem</span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#8f4a4b]">Cảm ơn bạn</p>
                        <p class="text-sm text-[#975052]">Cảm ơn bạn đã tin chọn The Curator's Desk. Chúc bạn có những giây phút viết vẽ thật truyền cảm hứng.</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.shop>
