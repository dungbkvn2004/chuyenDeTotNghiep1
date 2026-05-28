<x-layouts.admin title="Thông báo hệ thống" :searchAction="route('admin.search')" searchPlaceholder="Tìm trong hệ thống...">
    <div class="animate-fade-in-up opacity-0 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between" style="animation-delay: 0.05s;">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight">Thông báo hệ thống</h2>
            <p class="mt-1 font-medium text-[#3d4a43]">Tổng quan hiện trạng và hoạt động gần đây (dữ liệu thật).</p>
        </div>
        <div class="text-right">
            <div class="text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/50">Cập nhật lúc</div>
            <div class="text-sm font-bold text-[#191c1d]">{{ now()->format('H:i d/m/Y') }}</div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-4 gap-6">
        @php
            $card = fn (string $label, string $value, string $icon, string $bg, string $text) => [
                'label' => $label,
                'value' => $value,
                'icon' => $icon,
                'bg' => $bg,
                'text' => $text,
            ];
            $cards = [
                $card('Đơn chờ xác nhận', number_format((int) ($orders['pending'] ?? 0)), 'pending_actions', 'bg-[#ffdad6]/70', 'text-[#93000a]'),
                $card('Hết hàng', number_format((int) ($inventory['out_of_stock'] ?? 0)), 'inventory_2', 'bg-[#e7d177]/25', 'text-[#6e5e0d]'),
                $card('Tồn kho thấp', number_format((int) ($inventory['low_stock'] ?? 0)), 'warning', 'bg-[#d0e4ff]/55', 'text-[#001d35]'),
                $card('Jobs trong queue', number_format((int) ($queue['jobs'] ?? 0)), 'hourglass_top', 'bg-[#a7f3d0]/55', 'text-[#00513a]'),
            ];
        @endphp

        @foreach ($cards as $i => $c)
            <div class="animate-fade-in-up opacity-0 rounded-2xl bg-white p-6 shadow-[32px_0_64px_rgba(25,28,29,0.02)] border border-[#bccac1]/15" style="animation-delay: {{ 0.08 + $i * 0.04 }}s;">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="text-sm font-bold text-[#3d4a43]/70">{{ $c['label'] }}</div>
                        <div class="mt-2 text-4xl font-extrabold tracking-tight">{{ $c['value'] }}</div>
                    </div>
                    <div class="h-11 w-11 rounded-2xl flex items-center justify-center {{ $c['bg'] }}">
                        <span class="material-symbols-outlined {{ $c['text'] }}" style="font-variation-settings:'FILL' 1;">{{ $c['icon'] }}</span>
                    </div>
                </div>
                <div class="mt-4 h-1.5 rounded-full bg-[#f3f4f5] overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#006c4e]/40 to-[#6ee7b7]/40 w-[65%] motion-safe:animate-pulse"></div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="animate-fade-in-up opacity-0 lg:col-span-2 rounded-2xl border border-[#bccac1]/15 bg-white p-8 shadow-[32px_0_64px_rgba(25,28,29,0.02)]" style="animation-delay: 0.26s;">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-extrabold tracking-tight">Cảnh báo ưu tiên</h3>
                    <p class="mt-1 text-sm font-medium text-[#3d4a43]/80">Những việc cần chú ý để hệ thống vận hành trơn tru.</p>
                </div>
                <span class="material-symbols-outlined text-[#006c4e]">shield</span>
            </div>

            <div class="mt-6 space-y-4">
                @foreach ($alerts as $idx => $a)
                    @php
                        $level = $a['level'] ?? 'ok';
                        $pill = match ($level) {
                            'danger' => ['bg' => 'bg-[#ffdad6]', 'text' => 'text-[#93000a]', 'dot' => 'bg-[#ba1a1a]'],
                            'warning' => ['bg' => 'bg-[#f9e287]/70', 'text' => 'text-[#221b00]', 'dot' => 'bg-[#6e5e0d]'],
                            default => ['bg' => 'bg-[#a7f3d0]/60', 'text' => 'text-[#00513a]', 'dot' => 'bg-[#006c4e]'],
                        };
                    @endphp

                    <a href="{{ $a['link'] ?? '#' }}"
                       class="group block rounded-2xl border border-[#bccac1]/15 bg-[#f8faf9] p-5 transition hover:bg-white hover:shadow-[0_20px_40px_rgba(25,28,29,0.06)]">
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-3">
                                    <span class="h-2.5 w-2.5 rounded-full {{ $pill['dot'] }} {{ $level !== 'ok' ? 'motion-safe:animate-pulse' : '' }}"></span>
                                    <div class="truncate text-sm font-extrabold text-[#191c1d]">{{ $a['label'] }}</div>
                                </div>
                                <div class="mt-2 text-sm font-semibold text-[#3d4a43]/80">{{ $a['hint'] }}</div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="px-3 py-1.5 rounded-full text-xs font-extrabold {{ $pill['bg'] }} {{ $pill['text'] }}">
                                    {{ number_format((int) ($a['value'] ?? 0)) }}
                                </div>
                                <span class="material-symbols-outlined text-[#3d4a43]/60 transition group-hover:translate-x-0.5">arrow_right_alt</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="animate-fade-in-up opacity-0 rounded-2xl border border-[#bccac1]/15 bg-white p-8 shadow-[32px_0_64px_rgba(25,28,29,0.02)]" style="animation-delay: 0.30s;">
            <h3 class="text-xl font-extrabold tracking-tight">Chỉ số nhanh</h3>
            <div class="mt-6 space-y-5">
                <div class="rounded-2xl bg-[#f3f4f5] p-5">
                    <div class="text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/55">Doanh thu hôm nay</div>
                    <div class="mt-2 text-2xl font-extrabold text-[#191c1d]">{{ format_vnd((int) ($revenue['today'] ?? 0)) }}</div>
                </div>
                <div class="rounded-2xl bg-[#f3f4f5] p-5">
                    <div class="text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/55">Doanh thu 7 ngày</div>
                    <div class="mt-2 text-2xl font-extrabold text-[#191c1d]">{{ format_vnd((int) ($revenue['last_7_days'] ?? 0)) }}</div>
                </div>
                <div class="rounded-2xl bg-[#f3f4f5] p-5">
                    <div class="text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/55">Người dùng mới (7 ngày)</div>
                    <div class="mt-2 text-2xl font-extrabold text-[#191c1d]">{{ number_format((int) ($users['new_last_7_days'] ?? 0)) }}</div>
                </div>
                <div class="text-xs font-bold text-[#3d4a43]/60">
                    Ngưỡng “tồn kho thấp”: <span class="text-[#191c1d]">{{ (int) ($lowThreshold ?? 10) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 animate-fade-in-up opacity-0 rounded-2xl border border-[#bccac1]/15 bg-white p-8 shadow-[32px_0_64px_rgba(25,28,29,0.02)]" style="animation-delay: 0.34s;">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h3 class="text-xl font-extrabold tracking-tight">Hoạt động gần đây</h3>
                <p class="mt-1 text-sm font-medium text-[#3d4a43]/80">Dựa trên bảng log của hệ thống.</p>
            </div>
            <span class="material-symbols-outlined text-[#3d4a43]/60">history</span>
        </div>

        <div class="mt-6 divide-y divide-[#bccac1]/20">
            @forelse ($recentLogs as $l)
                <div class="py-4 flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="text-sm font-extrabold text-[#191c1d] truncate">{{ $l->action }}</div>
                        <div class="mt-1 text-xs font-bold text-[#3d4a43]/60">
                            {{ $l->user?->email ?? 'Hệ thống' }} · {{ optional($l->created_at)->format('H:i d/m/Y') }}
                        </div>
                    </div>
                    <div class="h-9 w-9 shrink-0 rounded-2xl bg-[#f3f4f5] flex items-center justify-center ring-1 ring-black/5">
                        <span class="material-symbols-outlined text-[#006c4e] text-[18px]">bolt</span>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-sm font-bold text-[#3d4a43]/60">
                    Chưa có log để hiển thị.
                </div>
            @endforelse
        </div>
    </div>
</x-layouts.admin>

