<x-layouts.admin
    title="Đơn hàng"
    searchPlaceholder="Tìm đơn hàng..."
    :searchAction="route('admin.orders.index')"
    :searchPreserve="request()->only(['status'])"
>
    <div class="animate-fade-in-up opacity-0 flex flex-col md:flex-row md:items-end justify-between gap-4" style="animation-delay: 0.05s;">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight mb-1">Quản lý đơn hàng</h2>
            <p class="text-[#3d4a43] font-medium">Theo dõi và xử lý đơn hàng theo thời gian thực.</p>
        </div>
        <div class="flex gap-3">
            <a class="px-5 py-2.5 bg-white text-[#191c1d] font-semibold text-sm rounded-xl shadow-sm hover:shadow-md transition-all flex items-center gap-2 border border-[#bccac1]/20"
               href="{{ route('admin.exports.orders', request()->only(['q', 'status'])) }}">
                <span class="material-symbols-outlined text-lg">file_download</span>
                Xuất CSV
            </a>
        </div>
    </div>

    <div class="animate-fade-in-up opacity-0 grid grid-cols-1 md:grid-cols-4 gap-4" style="animation-delay: 0.10s;">
        <div class="bg-white p-6 rounded-2xl shadow-[32px_32px_64px_rgba(25,28,29,0.02)]">
            <p class="text-[#3d4a43] text-xs font-bold uppercase tracking-widest mb-2">Tổng doanh thu</p>
            <h3 class="text-2xl font-extrabold text-[#191c1d]">{{ format_vnd($totalRevenue ?? 0) }}</h3>
            <div class="mt-2 flex items-center gap-1 text-[#006c4e] text-xs font-bold">
                <span class="material-symbols-outlined text-sm">trending_up</span>
                {{ $revenueGrowthLabel ?? '+0%' }} so với tuần trước
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-[32px_32px_64px_rgba(25,28,29,0.02)]">
            <p class="text-[#3d4a43] text-xs font-bold uppercase tracking-widest mb-2">Đơn đang hoạt động</p>
            <h3 class="text-2xl font-extrabold text-[#191c1d]">{{ number_format((int) ($activeOrders ?? 0)) }}</h3>
            <div class="mt-2 flex items-center gap-1 text-[#3d4a43] text-xs font-bold">
                <span class="material-symbols-outlined text-sm">schedule</span>
                {{ number_format((int) ($awaitingShipment ?? 0)) }} chờ giao
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-[32px_32px_64px_rgba(25,28,29,0.02)]">
            <p class="text-[#3d4a43] text-xs font-bold uppercase tracking-widest mb-2">Giá trị trung bình</p>
            <h3 class="text-2xl font-extrabold text-[#191c1d]">{{ format_vnd($avgValue ?? 0) }}</h3>
            <div class="mt-2 flex items-center gap-1 text-[#006c4e] text-xs font-bold">
                <span class="material-symbols-outlined text-sm">check_circle</span>
                Đạt mục tiêu
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-[32px_32px_64px_rgba(25,28,29,0.02)]">
            <p class="text-[#3d4a43] text-xs font-bold uppercase tracking-widest mb-2">Cần xử lý</p>
            <h3 class="text-2xl font-extrabold text-[#191c1d]">{{ number_format((int) ($pendingAction ?? 0)) }}</h3>
            <div class="mt-2 flex items-center gap-1 text-[#ba1a1a] text-xs font-bold">
                <span class="material-symbols-outlined text-sm">priority_high</span>
                {{ number_format((int) ($returnCount ?? 0)) }} đơn hủy
            </div>
        </div>
    </div>

    <div
        class="animate-fade-in-up opacity-0"
        style="animation-delay: 0.16s;"
        data-admin-orders-partial-url="{{ route('admin.orders.index') }}"
    >
        @include('admin.orders._table', ['orders' => $orders])
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="animate-fade-in-up opacity-0 lg:col-span-2 rounded-3xl bg-gradient-to-br from-[#006c4e] to-[#6ee7b7] p-8 text-white shadow-[0_32px_64px_rgba(0,108,78,0.20)]"
             style="animation-delay: 0.20s;">
            <div class="flex items-start justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 text-white/90 text-xs font-extrabold uppercase tracking-widest">
                        <span class="material-symbols-outlined text-base">auto_graph</span>
                        Vận hành tự động
                    </div>
                    <h3 class="mt-3 text-2xl font-extrabold tracking-tight">Tối ưu quy trình xử lý đơn</h3>
                    <p class="mt-2 text-sm font-medium text-white/90 max-w-[60ch]">
                        Theo dõi luồng xử lý và cập nhật trạng thái theo thời gian thực để giảm sai sót và tăng tốc độ giao hàng.
                    </p>
                </div>
                <div class="hidden sm:flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15">
                    <span class="material-symbols-outlined text-2xl" style="font-variation-settings:'FILL' 1;">shopping_cart</span>
                </div>
            </div>
            <div class="mt-6">
                <a href="{{ route('admin.orders.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-5 py-2.5 text-sm font-extrabold shadow-sm transition hover:bg-white/20">
                    Xem danh sách
                </a>
            </div>
        </div>

        <div class="animate-fade-in-up opacity-0 rounded-3xl bg-white p-8 shadow-[0_32px_64px_rgba(25,28,29,0.04)] border border-[#bccac1]/15"
             style="animation-delay: 0.24s;">
            <div class="flex items-start gap-3">
                <div class="h-10 w-10 rounded-2xl bg-[#f3f4f5] flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl text-[#006c4e]">help</span>
                </div>
                <div>
                    <h3 class="text-lg font-extrabold tracking-tight text-[#191c1d]">Cần hỗ trợ xử lý?</h3>
                    <p class="mt-1 text-sm font-medium text-[#3d4a43]">
                        Hướng dẫn vận hành đã được cập nhật theo chính sách đổi trả và trạng thái đơn hàng.
                    </p>
                    <a href="{{ route('admin.orders.index') }}"
                       class="mt-4 inline-flex items-center gap-2 text-sm font-extrabold text-[#006c4e] hover:underline">
                        Xem hướng dẫn
                        <span class="material-symbols-outlined text-lg">arrow_right_alt</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
