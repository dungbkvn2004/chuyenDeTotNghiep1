<x-layouts.shop title="Thanh toán đơn hàng">
    <div class="mx-auto max-w-screen-xl px-4 py-10 motion-safe:animate-shop-fade-up sm:px-6 md:px-12 md:py-16 lg:py-20">
        <div class="mb-8">
            <a
                href="{{ route('checkout.create') }}"
                class="inline-flex items-center gap-1 text-sm font-semibold text-[#1b6b4f] transition hover:gap-2 hover:underline"
            >
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                Quay lại giỏ hàng
            </a>
        </div>

        <header class="mb-10 text-center md:mb-12">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#1b6b4f]">Bước 2 / 2</p>
            <h1 class="text-4xl font-headline font-extrabold tracking-tight text-[#1b6b4f] md:text-5xl">
                Thanh toán chuyển khoản
            </h1>
            <p class="mx-auto mt-3 max-w-xl text-[#3f4943]">
                Đơn <span class="font-mono font-bold text-[#191c1d]">{{ $order->curatorOrderCode() }}</span> —
                quét mã QR, chuyển đúng số tiền và nội dung, rồi xác nhận bên dưới.
            </p>
        </header>

        <div class="mx-auto grid max-w-4xl grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-10">
            <div class="lg:col-span-7">
                <x-shop.vietqr-panel
                    :amount="$order->total_price"
                    :transfer-note="$transferNote"
                    :qr-url="$vietqrUrl"
                    :configured="$vietqrConfigured"
                    context="payment"
                />

                @if ($errors->has('payment'))
                    <p class="mt-4 rounded-xl border border-[#ffdad6] bg-[#ffdad6]/40 p-4 text-sm font-medium text-[#ba1a1a]">
                        {{ $errors->first('payment') }}
                    </p>
                @endif
                @error('payment_confirmed')
                    <p class="mt-4 rounded-xl border border-[#ffdad6] bg-[#ffdad6]/40 p-4 text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                @enderror

                @if ($vietqrConfigured)
                    <form
                        method="POST"
                        action="{{ route('orders.payment.confirm', $order) }}"
                        class="mt-8"
                        x-data="{ agreed: false, submitting: false }"
                        @submit="submitting = true"
                    >
                        @csrf
                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border-2 border-[#bec9c2]/40 bg-white p-5 transition has-[:checked]:border-[#1b6b4f]/40 has-[:checked]:bg-[#ecfdf5]/40">
                            <input
                                type="checkbox"
                                name="payment_confirmed"
                                value="1"
                                class="mt-1 h-5 w-5 rounded border-[#bec9c2] text-[#1b6b4f] focus:ring-[#1b6b4f]/30"
                                x-model="agreed"
                                required
                            />
                            <span class="text-sm leading-relaxed text-[#3f4943]">
                                Tôi đã chuyển khoản <strong class="text-[#191c1d]">{{ format_vnd($order->total_price) }}</strong>
                                với nội dung <strong class="font-mono text-[#1b6b4f]">{{ $transferNote }}</strong> vào tài khoản trên.
                            </span>
                        </label>

                        <button
                            type="submit"
                            class="mt-6 flex w-full items-center justify-center gap-2 rounded-full bg-[#1b6b4f] py-4 text-lg font-bold text-white shadow-[0px_8px_20px_rgba(27,107,79,0.25)] transition enabled:motion-safe:hover:scale-[1.01] enabled:active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-50"
                            :disabled="!agreed || submitting"
                        >
                            <span x-show="!submitting" class="inline-flex items-center gap-2">
                                <span class="material-symbols-outlined">check_circle</span>
                                Tôi đã chuyển khoản — hoàn tất thanh toán
                            </span>
                            <span x-cloak x-show="submitting" class="inline-flex items-center gap-2">
                                <svg class="h-5 w-5 motion-safe:animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Đang ghi nhận…
                            </span>
                        </button>
                    </form>
                @endif
            </div>

            <aside class="lg:col-span-5">
                <div class="rounded-2xl bg-[#f3f4f5] p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.06)] md:p-8 lg:sticky lg:top-28">
                    <h2 class="mb-4 text-lg font-bold text-[#1b6b4f]">Tóm tắt đơn</h2>
                    <ul class="mb-6 max-h-48 space-y-3 overflow-y-auto text-sm">
                        @foreach ($order->items as $i)
                            <li class="flex justify-between gap-2 border-b border-[#bec9c2]/20 pb-2">
                                <span class="min-w-0 truncate text-[#191c1d]">{{ $i->product?->name ?? 'Sản phẩm' }} ×{{ $i->quantity }}</span>
                                <span class="shrink-0 font-semibold text-[#1b6b4f]">{{ format_vnd((int) $i->price * (int) $i->quantity) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="flex justify-between border-t border-[#bec9c2]/40 pt-4 text-xl font-extrabold text-[#1b6b4f]">
                        <span>Tổng thanh toán</span>
                        <span>{{ format_vnd($order->total_price) }}</span>
                    </div>
                    <dl class="mt-6 space-y-2 text-sm text-[#3f4943]">
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-widest">Người nhận</dt>
                            <dd class="font-medium text-[#191c1d]">{{ $order->receiver_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-widest">Giao đến</dt>
                            <dd class="text-[#191c1d]">{{ $order->address }}</dd>
                        </div>
                    </dl>
                </div>
                <p class="mt-4 text-center text-xs text-stone-400">
                    Đơn chưa thanh toán sẽ không được xử lý. Cửa hàng đối soát sau khi bạn xác nhận.
                </p>
            </aside>
        </div>
    </div>
</x-layouts.shop>
