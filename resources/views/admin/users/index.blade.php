<x-layouts.admin title="Người dùng" searchPlaceholder="Tìm người dùng..." :searchAction="route('admin.users.index')">
    <div class="animate-fade-in-up opacity-0 flex flex-col md:flex-row md:items-end justify-between gap-4" style="animation-delay: 0.05s;">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight mb-1">Quản lý người dùng</h2>
            <p class="text-[#3d4a43] font-medium">Quản lý phân quyền và xem hồ sơ.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="px-6 py-3 rounded-xl font-bold flex items-center gap-2 shadow-lg shadow-[#006c4e]/10 bg-gradient-to-r from-[#006c4e] to-[#6ee7b7] text-white hover:shadow-[#006c4e]/20 transition-all">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">person_add</span>
            Thêm người dùng
        </a>
    </div>

    <div class="animate-fade-in-up opacity-0 grid grid-cols-1 md:grid-cols-4 gap-6" style="animation-delay: 0.10s;">
        <div class="bg-white p-6 rounded-2xl shadow-[32px_0_64px_rgba(25,28,29,0.02)]">
            <p class="text-sm font-bold text-[#3d4a43]/70 mb-2">Tổng người dùng</p>
            <div class="flex items-end justify-between">
                <h3 class="text-4xl font-extrabold">{{ number_format((int) $totalUsers) }}</h3>
                <span class="text-[#006c4e] font-bold text-sm bg-[#a6f2cf] px-2 py-1 rounded-lg">{{ $totalGrowthLabel ?? '+0%' }}</span>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-[32px_0_64px_rgba(25,28,29,0.02)]">
            <p class="text-sm font-bold text-[#3d4a43]/70 mb-2">Admin đang hoạt động</p>
            <div class="flex items-end justify-between">
                <h3 class="text-4xl font-extrabold">{{ number_format((int) $activeAdmins) }}</h3>
                <span class="material-symbols-outlined text-[#006c4e]">shield_person</span>
            </div>
        </div>
        <div class="md:col-span-2 bg-gradient-to-br from-[#a6f2cf] to-[#6ee7b7]/30 p-6 rounded-2xl relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-sm font-bold text-[#00513a]/80 mb-2">Khách hàng mới</p>
                <h3 class="text-4xl font-extrabold text-[#00513a]">{{ number_format((int) ($newCustomerSignups ?? 0)) }}</h3>
                <p class="text-sm text-[#00513a]/60 mt-1">Đỉnh tăng trưởng 7 ngày: {{ (int) ($peakIn7 ?? 0) }}</p>
            </div>
            <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl opacity-10 rotate-12">trending_up</span>
        </div>
    </div>

    <div
        class="animate-fade-in-up opacity-0"
        style="animation-delay: 0.14s;"
        data-admin-users-partial-url="{{ route('admin.users.index') }}"
    >
        @include('admin.users._table', ['users' => $users])
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="animate-fade-in-up opacity-0 lg:col-span-2 bg-white p-8 rounded-2xl shadow-[32px_0_64px_rgba(25,28,29,0.02)] border border-[#bccac1]/15" style="animation-delay: 0.18s;">
            <h4 class="text-lg font-bold mb-6">Tổng quan tăng trưởng người dùng</h4>
            <div class="h-64 flex items-end justify-between gap-3">
                @php
                    $counts = $monthCounts ?? [];
                    $max = (int) ($monthMax ?? 1);
                @endphp
                @foreach (($counts ?: array_fill(0, 12, 0)) as $idx => $c)
                    @php
                        $pct = $max > 0 ? max(8, (int) round(((int) $c / $max) * 100)) : 8;
                        $isPeak = $c === $max && $max > 0;
                    @endphp
                    <div class="flex-1 rounded-t-lg transition-all hover:brightness-95 {{ $isPeak ? 'bg-[#6ee7b7]' : 'bg-[#006c4e]/15 hover:bg-[#006c4e]/30' }}"
                         style="height: {{ $pct }}%;"></div>
                @endforeach
            </div>
            <div class="flex justify-between mt-4 text-[10px] font-bold text-[#3d4a43]/40 uppercase tracking-widest px-2">
                @foreach (($monthLabels ?? ['T1','T2','T3','T4','T5','T6','T7','T8','T9','T10','T11','T12']) as $m)
                    <span>{{ $m }}</span>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">
            <div class="animate-fade-in-up opacity-0 bg-[#e7d177]/20 p-6 rounded-2xl border border-[#e7d177]/10" style="animation-delay: 0.20s;">
                <div class="flex items-center gap-3 mb-4">
                    <span class="material-symbols-outlined text-[#6e5e0d]">lock_open</span>
                    <h5 class="font-bold text-[#695907]">Cảnh báo bảo mật</h5>
                </div>
                <p class="text-sm font-semibold text-[#695907]/80 mb-4">
                    {{ number_format((int) ($securityAlertCount ?? 0)) }} hoạt động gần đây:
                    {{ number_format((int) ($recentPwReset ?? 0)) }} đăng nhập quản trị, {{ number_format((int) ($recentRoleMod ?? 0)) }} thay đổi vai trò.
                </p>
                <a href="{{ route('admin.search', ['q' => 'vai trò']) }}"
                   class="block w-full text-center py-2 bg-[#e7d177]/60 text-[#221b00] text-xs font-extrabold rounded-lg hover:brightness-95 transition-all">
                    Xem chi tiết
                </a>
            </div>

            <div class="animate-fade-in-up opacity-0 bg-white p-6 rounded-2xl shadow-[32px_0_64px_rgba(25,28,29,0.02)] border border-[#bccac1]/15" style="animation-delay: 0.22s;">
                <h5 class="font-bold mb-4">Phân bổ vai trò</h5>
                <div class="space-y-4">
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-extrabold">
                            <span>Khách hàng</span>
                            <span>{{ (int) ($pctCustomers ?? 0) }}%</span>
                        </div>
                        <div class="w-full h-1.5 bg-[#f3f4f5] rounded-full overflow-hidden">
                            <div class="h-full bg-[#2b6193]" style="width: {{ (int) ($pctCustomers ?? 0) }}%"></div>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <div class="flex justify-between text-xs font-extrabold">
                            <span>Admin</span>
                            <span>{{ (int) ($pctAdmins ?? 0) }}%</span>
                        </div>
                        <div class="w-full h-1.5 bg-[#f3f4f5] rounded-full overflow-hidden">
                            <div class="h-full bg-[#006c4e]" style="width: {{ (int) ($pctAdmins ?? 0) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>

