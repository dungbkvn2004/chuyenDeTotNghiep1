@props([
    'amount',
    'transferNote',
    'qrUrl' => null,
    'configured' => true,
    'compact' => false,
    'context' => 'default',
])

@php
    $amount = (int) $amount;
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border-2 border-[#a7f3d0]/80 bg-gradient-to-br from-[#f8faf9] via-white to-[#ecfdf5] p-6 shadow-[0px_16px_40px_rgba(27,107,79,0.08)] md:p-8']) }}>
    <div class="mb-6 flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#1b6b4f] text-white shadow-md">
            <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">qr_code_2</span>
        </div>
        <div>
            <h3 class="text-lg font-bold text-[#191c1d]">Thanh toán VietQR</h3>
            <p class="text-sm text-[#3f4943]">Quét mã và chuyển khoản đúng số tiền</p>
        </div>
    </div>

    @if (! $configured || ! $qrUrl)
        <div class="rounded-xl border border-[#f6df84]/60 bg-[#fffbeb] p-4 text-sm text-[#534600]">
            <p class="font-semibold text-[#534600]">Chưa cấu hình VietQR</p>
            <p class="mt-2 leading-relaxed">
                Mở file <code class="rounded bg-white/80 px-1">.env</code> và điền đủ:
                <code class="rounded bg-white/80 px-1">VIETQR_BANK_ID</code>,
                <code class="rounded bg-white/80 px-1">VIETQR_ACCOUNT_NO</code>,
                <code class="rounded bg-white/80 px-1">VIETQR_ACCOUNT_NAME</code>
                (số tài khoản và tên chủ TK thật của cửa hàng).
            </p>
            <p class="mt-2">Sau đó chạy: <code class="rounded bg-white/80 px-1">php artisan config:clear</code></p>
        </div>
    @else
        <div class="{{ $compact ? 'flex flex-col items-center gap-4 sm:flex-row sm:items-start' : 'grid grid-cols-1 gap-6 md:grid-cols-2 md:items-center' }}">
            <div class="flex shrink-0 justify-center">
                <div class="overflow-hidden rounded-2xl border-4 border-white bg-white p-2 shadow-lg ring-2 ring-[#1b6b4f]/10">
                    <img
                        src="{{ $qrUrl }}"
                        alt="Mã QR thanh toán VietQR"
                        class="h-auto w-full max-w-[220px] rounded-xl"
                        width="280"
                        height="280"
                        loading="lazy"
                    />
                </div>
            </div>
            <div class="min-w-0 space-y-4 text-sm">
                <div class="rounded-xl bg-white/90 p-4 ring-1 ring-[#1b6b4f]/10">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#3f4943]">Số tiền</p>
                    <p class="mt-1 text-2xl font-extrabold text-[#1b6b4f]">{{ format_vnd($amount) }}</p>
                </div>
                <div class="rounded-xl bg-white/90 p-4 ring-1 ring-[#1b6b4f]/10">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#3f4943]">Nội dung chuyển khoản</p>
                    <p class="mt-1 font-mono text-base font-bold text-[#191c1d]">{{ $transferNote }}</p>
                    <button type="button" onclick="navigator.clipboard?.writeText(@js($transferNote))" class="mt-3 inline-flex items-center gap-1 rounded-lg bg-[#e7e8e9] px-3 py-1.5 text-xs font-bold text-[#1b6b4f] transition hover:bg-[#a7f3d0]/50">
                        <span class="material-symbols-outlined text-sm">content_copy</span>
                        Sao chép
                    </button>
                </div>
                @if (config('vietqr.account_no'))
                    <p class="text-[#3f4943]">
                        Số tài khoản: <span class="font-mono font-semibold text-[#191c1d]">{{ config('vietqr.account_no') }}</span>
                    </p>
                @endif
                @if (config('vietqr.account_name'))
                    <p class="text-[#3f4943]">
                        Tên tài khoản: <span class="font-semibold text-[#191c1d]">{{ config('vietqr.account_name') }}</span>
                    </p>
                @endif
                @if ($context === 'payment')
                    <p class="text-xs leading-relaxed text-[#3f4943]">
                        Sau khi chuyển khoản, tích xác nhận và nhấn <strong class="text-[#1b6b4f]">Tôi đã chuyển khoản</strong> bên dưới. Cửa hàng sẽ đối soát và xử lý đơn.
                    </p>
                @else
                    <p class="text-xs leading-relaxed text-[#3f4943]">
                        Quét mã và chuyển khoản đúng số tiền, nội dung CK như trên.
                    </p>
                @endif
            </div>
        </div>
    @endif
</div>