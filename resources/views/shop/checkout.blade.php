@php
    use Illuminate\Support\Str;
@endphp

<x-layouts.shop title="Thanh toán">
    <div class="mx-auto max-w-screen-xl px-4 py-10 motion-safe:animate-shop-fade-up sm:px-6 md:px-12 md:py-16 lg:py-20">
        <div class="mb-10 md:mb-12">
            <h1 class="mb-2 text-4xl font-headline font-extrabold tracking-tight text-[#1b6b4f] md:text-5xl">
                Hoàn tất đơn hàng
            </h1>
            <p class="text-[#3f4943]">Xem lại sản phẩm và điền thông tin giao hàng.</p>
        </div>

        <form
            id="checkout-form"
            method="POST"
            action="{{ route('checkout.store') }}"
            class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12"
            x-data="{ submitting: false }"
            @submit="submitting = true"
        >
            @csrf
            <input type="hidden" name="payment_method" value="vietqr">

            {{-- Cột trái: địa chỉ + thanh toán --}}
            <div class="space-y-8 lg:col-span-7 lg:space-y-10">
                <section class="rounded-2xl bg-white p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.04)] md:p-8 lg:p-10">
                    <div class="mb-6 flex items-center gap-3 md:mb-8">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#a7f3d0]">
                            <span class="material-symbols-outlined text-xl text-[#247156]" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
                        </div>
                        <h2 class="text-2xl font-bold tracking-tight text-[#191c1d]">Địa chỉ giao hàng</h2>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="space-y-2">
                                <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]">Họ và tên</label>
                                <input
                                    name="receiver_name"
                                    value="{{ old('receiver_name', $user->name) }}"
                                    class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 outline-none transition-all duration-300 placeholder:text-stone-400 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('receiver_name') ring-2 ring-[#ba1a1a]/70 motion-safe:animate-shop-input-shake @enderror"
                                    placeholder="Họ và tên người nhận"
                                    required
                                />
                                @error('receiver_name')
                                    <p class="mt-1 text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]">Số điện thoại</label>
                                <input
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone', $user->phone) }}"
                                    class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 outline-none transition-all duration-300 placeholder:text-stone-400 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('phone') ring-2 ring-[#ba1a1a]/70 motion-safe:animate-shop-input-shake @enderror"
                                    placeholder="Số điện thoại"
                                    required
                                />
                                @error('phone')
                                    <p class="mt-1 text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]">Địa chỉ</label>
                            <input
                                name="street_address"
                                value="{{ old('street_address', $user->address) }}"
                                class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 outline-none transition-all duration-300 placeholder:text-stone-400 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('street_address') ring-2 ring-[#ba1a1a]/70 motion-safe:animate-shop-input-shake @enderror"
                                placeholder="Số nhà, đường, tòa nhà…"
                                required
                            />
                            @error('street_address')
                                <p class="mt-1 text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="space-y-2">
                                <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]">Quận / Huyện</label>
                                <input
                                    name="district"
                                    value="{{ old('district', old('city')) }}"
                                    class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 outline-none transition-all duration-300 placeholder:text-stone-400 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('district') ring-2 ring-[#ba1a1a]/70 motion-safe:animate-shop-input-shake @enderror"
                                    placeholder="Quận, huyện, thị xã…"
                                    required
                                />
                                @error('district')
                                    <p class="mt-1 text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="ml-1 text-xs font-bold uppercase tracking-widest text-[#3f4943]">Tỉnh / Thành phố</label>
                                <input
                                    name="province"
                                    value="{{ old('province', old('state')) }}"
                                    class="w-full rounded-xl border-none bg-[#e7e8e9] px-5 py-4 outline-none transition-all duration-300 placeholder:text-stone-400 focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#1b6b4f]/20 @error('province') ring-2 ring-[#ba1a1a]/70 motion-safe:animate-shop-input-shake @enderror"
                                    placeholder="Tỉnh hoặc thành phố"
                                    required
                                />
                                @error('province')
                                    <p class="mt-1 text-sm font-medium text-[#ba1a1a]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </section>

                <div class="rounded-2xl border border-[#a7f3d0]/50 bg-[#ecfdf5]/60 p-5 md:p-6">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined mt-0.5 text-2xl text-[#1b6b4f]" style="font-variation-settings: 'FILL' 1;">payments</span>
                        <div>
                            <p class="font-bold text-[#191c1d]">Bước tiếp theo: thanh toán VietQR</p>
                            <p class="mt-1 text-sm leading-relaxed text-[#3f4943]">
                                Sau khi xác nhận thông tin giao hàng, bạn sẽ được chuyển sang trang thanh toán riêng với mã QR. Đơn chỉ được ghi nhận sau khi bạn chuyển khoản và xác nhận đã thanh toán.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cột phải: tóm tắt --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="rounded-2xl bg-[#f3f4f5] p-6 shadow-[0px_20px_40px_rgba(27,107,79,0.06)] md:p-8">
                    <h2 class="mb-6 border-b border-[#bec9c2]/30 pb-4 text-xl font-bold tracking-tight text-[#1b6b4f] md:mb-8">
                        Tóm tắt đơn hàng
                    </h2>

                    <div class="mb-8 space-y-5 md:mb-10">
                        @foreach ($items as $i)
                            @php
                                $p = $i->product;
                                $hl = $p->highlightLines();
                                $variantRaw = $hl[0] ?? Str::limit(trim(strip_tags((string) $p->description)), 52);
                                $variant = $variantRaw !== '' ? mb_strtoupper($variantRaw) : '';
                            @endphp
                            <div class="flex gap-4 motion-safe:transition motion-safe:duration-300 motion-safe:hover:translate-x-0.5">
                                <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-[#a6f2cf]/40">
                                    <img
                                        src="{{ $p->image_url }}"
                                        alt="{{ $p->name }}"
                                        class="h-full w-full object-cover"
                                        loading="lazy"
                                    />
                                </div>
                                <div class="flex min-w-0 flex-1 flex-col justify-center">
                                    <p class="text-sm font-bold text-[#191c1d]">{{ $p->name }}</p>
                                    @if ($variant !== '')
                                        <p class="mt-0.5 text-xs uppercase tracking-wider text-[#3f4943]">{{ $variant }}</p>
                                    @endif
                                    <div class="mt-1 flex items-center justify-between gap-2">
                                        <span class="text-xs text-[#3f4943]">SL: {{ $i->quantity }}</span>
                                        <span class="font-bold text-[#1b6b4f]">{{ format_vnd((int) $p->price * (int) $i->quantity) }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-3 border-t border-[#bec9c2]/30 pt-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-[#3f4943]">Tạm tính</span>
                            <span class="font-medium text-[#191c1d]">{{ format_vnd($subtotal) }}</span>
                        </div>
                        @if ($giftWrap > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-[#3f4943]">Gói quà tặng</span>
                                <span class="font-medium text-[#191c1d]">{{ format_vnd($giftWrap) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-sm">
                            <span class="text-[#3f4943]">Vận chuyển</span>
                            <span class="font-medium text-[#191c1d]">{{ format_vnd($shipping) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-[#3f4943]">Thuế (ước tính)</span>
                            <span class="font-medium text-[#191c1d]">{{ format_vnd($taxAmount) }}</span>
                        </div>
                        <div class="flex justify-between pt-4 text-xl font-extrabold text-[#1b6b4f]">
                            <span>Tổng cộng</span>
                            <span>{{ format_vnd($total) }}</span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="mt-8 flex w-full items-center justify-center gap-2 rounded-full bg-[#1b6b4f] py-4 text-lg font-bold tracking-wide text-white shadow-[0px_8px_20px_rgba(27,107,79,0.25)] transition-all duration-300 hover:opacity-95 enabled:motion-safe:hover:scale-[1.01] enabled:active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-60 md:py-5"
                        :disabled="submitting"
                    >
                        <span x-show="!submitting" class="inline-flex items-center gap-2">
                            Tiếp tục thanh toán
                        </span>
                        <span x-cloak x-show="submitting" class="inline-flex items-center gap-2">
                            <svg class="h-5 w-5 motion-safe:animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Đang xử lý…
                        </span>
                    </button>

                    <p class="mt-6 flex items-center justify-center gap-1 text-center text-[10px] uppercase tracking-widest text-stone-400">
                        <span class="material-symbols-outlined text-sm">verified_user</span>
                        Giao dịch được mã hóa &amp; bảo mật
                    </p>
                </div>

                @if ($isFirstOrder)
                    <div
                        class="mt-6 ml-0 flex rotate-0 items-center gap-4 rounded-xl bg-[#ffdbda] p-5 motion-safe:transition hover:rotate-0 md:ml-6 md:rotate-1"
                    >
                        <span class="material-symbols-outlined text-3xl text-[#8f4a4b]">redeem</span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-[#8f4a4b]">Quà tặng</p>
                            <p class="text-sm text-[#975052]">Bộ washi tape thủ công kèm đơn hàng đầu tiên của bạn.</p>
                        </div>
                    </div>
                @endif
            </aside>
        </form>
    </div>
</x-layouts.shop>
