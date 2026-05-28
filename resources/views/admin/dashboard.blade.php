@php
    $orderStatusUi = static function (string $status): array {
        return match ($status) {
            'completed' => ['label' => 'Hoàn thành', 'class' => 'bg-[#a6f2cf] text-[#002115]'],
            'confirmed', 'shipping' => ['label' => 'Đang xử lý', 'class' => 'bg-[#d0e4ff] text-[#001d35]'],
            'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-[#ffdad6] text-[#93000a]'],
            default => ['label' => 'Chờ xử lý', 'class' => 'bg-[#e1e3e4] text-[#3d4a43]'],
        };
    };
@endphp

<x-layouts.admin
    title="Tổng quan"
    searchPlaceholder="Tìm sản phẩm, đơn hàng, người dùng..."
    :searchAction="route('admin.search')"
>
    <section class="animate-fade-in-up flex flex-col gap-1 opacity-0" style="animation-delay: 0.05s;">
        <h2 class="text-3xl font-extrabold tracking-tight text-[#191c1d]">Tổng quan</h2>
        <p class="font-medium text-[#3d4a43]">Chào mừng trở lại — đây là tình hình cửa hàng văn phòng phẩm hôm nay.</p>
    </section>

    <section class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        @foreach ($statCards as $i => $c)
            <div
                class="animate-fade-in-up rounded-xl bg-white p-6 opacity-0 shadow-[32px_32px_64px_rgba(25,28,29,0.02)] transition-transform duration-300 hover:-translate-y-1"
                style="animation-delay: {{ 0.08 + $i * 0.05 }}s;"
            >
                <div class="flex items-start justify-between">
                    <div class="rounded-xl p-3 {{ $c['iconWrap'] }}">
                        <span class="material-symbols-outlined {{ $c['iconText'] }}">{{ $c['icon'] }}</span>
                    </div>
                    <span class="rounded-full px-2 py-1 text-xs font-bold {{ $c['pillBg'] }} {{ $c['pillText'] }}">{{ $c['pill'] }}</span>
                </div>
                <div class="mt-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#3d4a43]">{{ $c['label'] }}</p>
                    <h3 class="mt-1 text-2xl font-extrabold text-[#191c1d]">{{ $c['value'] }}</h3>
                </div>
            </div>
        @endforeach
    </section>

    <section class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <div class="animate-fade-in-up rounded-2xl bg-white p-6 shadow-[32px_32px_64px_rgba(25,28,29,0.02)] lg:col-span-2 lg:p-8" style="animation-delay: 0.2s;">
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h4 class="text-lg font-bold tracking-tight text-[#191c1d]">Xu hướng doanh thu</h4>
                    <p class="text-sm text-[#3d4a43]">Đơn hoàn thành theo ngày</p>
                </div>
                <div class="flex flex-wrap items-center justify-start gap-3 sm:justify-end">
                    <div class="inline-flex shrink-0 rounded-xl border border-[#bccac1]/30 bg-[#f8faf9] p-1 shadow-sm" role="group" aria-label="Loại biểu đồ">
                        <button type="button" id="adminChartTypeBar" class="admin-chart-type-btn is-active inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-bold transition" onclick="window.adminSetRevenueChartType('bar')">
                            <span class="material-symbols-outlined text-[16px]">bar_chart</span>
                            Cột
                        </button>
                        <button type="button" id="adminChartTypeLine" class="admin-chart-type-btn inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-bold text-[#3d4a43] transition hover:bg-white/90" onclick="window.adminSetRevenueChartType('line')">
                            <span class="material-symbols-outlined text-[16px]">show_chart</span>
                            Đường
                        </button>
                    </div>
                    <div class="relative shrink-0" x-data="{ open: false }" @keydown.escape.window="open = false">
                        <button type="button" @click="open = !open" class="flex min-w-[220px] items-center justify-between gap-3 rounded-[10px] border-2 border-[#6ee7b7] bg-white px-4 py-2.5 text-left text-sm font-bold text-[#191c1d] shadow-sm transition hover:border-[#34d399] hover:bg-[#f8faf9] focus:outline-none focus:ring-2 focus:ring-[#6ee7b7]/40" :aria-expanded="open">
                            <span id="adminRevenueDaysLabel">{{ $revenueDays === 30 ? '30 ngày gần nhất' : '90 ngày gần nhất' }}</span>
                            <span class="material-symbols-outlined text-[20px] text-[#6d7a72] transition-transform duration-200" :class="open ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" @click.outside="open = false" class="absolute right-0 z-50 mt-1.5 w-full min-w-[220px] overflow-hidden rounded-lg border border-[#191c1d]/20 bg-white py-0.5 shadow-lg shadow-black/10 ring-1 ring-black/5">
                            <button type="button" data-days="30" @click="open = false; window.adminUpdateRevenueChart(30)" class="admin-days-option block w-full px-4 py-3 text-left text-sm font-bold transition-colors {{ $revenueDays === 30 ? 'bg-[#a7f3d0] text-[#00513a]' : 'text-[#191c1d] hover:bg-[#ecfdf5]' }}">30 ngày gần nhất</button>
                            <button type="button" data-days="90" @click="open = false; window.adminUpdateRevenueChart(90)" class="admin-days-option block w-full px-4 py-3 text-left text-sm font-bold transition-colors {{ $revenueDays === 90 ? 'bg-[#a7f3d0] text-[#00513a]' : 'text-[#191c1d] hover:bg-[#ecfdf5]' }}">90 ngày gần nhất</button>
                        </div>
                    </div>
                </div>
            </div>
            @php $yMax = max(1, (int) ($revenueMax ?? 1)); $yMid = (int) round($yMax / 2); @endphp
            <div
                id="adminRevenueChartHost"
                class="relative h-72 w-full pb-6"
                data-revenue-url="{{ route('admin.dashboard.revenue') }}"
                data-revenue-max="{{ $yMax }}"
                data-chart-type="bar"
            >
                <script type="application/json" id="adminRevenueChartData">
                    {!! json_encode([
                        'labels' => $revenueLabels ?? [],
                        'totals' => $revenueTotals ?? [],
                        'points' => $revenuePoints ?? [],
                        'max' => $yMax,
                    ], JSON_THROW_ON_ERROR) !!}
                </script>
                @include('admin.partials.dashboard-chart-body')
            </div>
        </div>

        @include('admin.partials.dashboard-sidebar-orders')
</x-layouts.admin>