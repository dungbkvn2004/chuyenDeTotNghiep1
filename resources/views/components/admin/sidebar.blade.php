@php
    $nav = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard'],
        ['label' => 'Sản phẩm', 'icon' => 'inventory_2', 'route' => 'admin.products.index'],
        ['label' => 'Danh mục', 'icon' => 'category', 'route' => 'admin.categories.index'],
        ['label' => 'Đơn hàng', 'icon' => 'shopping_cart', 'route' => 'admin.orders.index'],
        ['label' => 'Người dùng', 'icon' => 'group', 'route' => 'admin.users.index'],
    ];
@endphp

<aside class="fixed left-0 top-0 z-50 flex h-screen w-64 flex-col border-r border-[#191c1d]/15 bg-[#f3f4f5]/80 py-6 pl-4 pr-4 shadow-[32px_0_64px_rgba(25,28,29,0.04)] backdrop-blur-xl">
    <a href="{{ route('home') }}" class="mb-10 flex items-start gap-3 px-4 transition-opacity duration-200 hover:opacity-90">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#006c4e] to-[#6ee7b7] text-white shadow-sm ring-1 ring-[#006c4e]/10">
            <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">architecture</span>
        </div>
        <div class="min-w-0 pt-0.5">
            <h1 class="text-lg font-bold leading-tight tracking-tighter text-[#191c1d]">StationeryAdmin</h1>
            <p class="mt-0.5 text-xs font-medium tracking-tight text-[#3d4a43]/60">Hệ thống quản trị</p>
        </div>
    </a>

    <nav class="flex flex-1 flex-col space-y-2">
        @foreach ($nav as $item)
            @php
                $active = request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']);
            @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm tracking-tight transition-all duration-200 ease-in-out hover:translate-x-1
                      {{ $active ? 'bg-[#6ee7b7] font-semibold text-[#006c4e] shadow-sm shadow-[#006c4e]/10' : 'font-medium text-[#3d4a43] hover:bg-[#e1e3e4]' }}">
                <span class="material-symbols-outlined text-[22px] leading-none" style="{{ $active ? "font-variation-settings:'FILL' 1;" : '' }}">{{ $item['icon'] }}</span>
                <span class="font-medium">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="mt-auto px-4 pb-2 pt-2">
        <div class="flex items-center gap-3 rounded-xl bg-[#f3f4f5] px-3 py-3 shadow-[0_1px_0_rgba(25,28,29,0.06)] ring-1 ring-[#191c1d]/8">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#6ee7b7] text-xs font-bold text-[#006649] shadow-inner shadow-white/20">
                {{ admin_user_initials(auth()->user()->name) }}
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <p class="truncate text-xs font-bold text-[#191c1d]">{{ auth()->user()->name }}</p>
                <p class="text-[10px] font-medium text-[#3d4a43]/80">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Người dùng' }}</p>
            </div>
        </div>
    </div>
</aside>
