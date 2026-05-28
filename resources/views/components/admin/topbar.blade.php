@props([
    'searchPlaceholder' => 'Tìm sản phẩm, đơn hàng, người dùng...',
    'searchAction' => null,
    'searchPreserve' => [],
    'showSearch' => true,
])

@php
    $searchAction = $searchAction ?? route('admin.search');
    $searchPreserve = is_array($searchPreserve) ? $searchPreserve : [];
    $pendingOrdersCount = \App\Models\Order::query()->where('status', 'pending')->count();
    $outOfStockCount = \App\Models\Product::query()->where('quantity', '<=', 0)->count();
    $jobsCount = (int) (\Illuminate\Support\Facades\DB::table('jobs')->count() ?? 0);
    $hasAlerts = $pendingOrdersCount > 0 || $outOfStockCount > 0 || $jobsCount > 0;
@endphp

<header class="tonal-shifting-surface-low sticky top-0 z-40 flex h-16 w-full items-center justify-between border-b border-[#191c1d]/15 bg-white/80 px-6 backdrop-blur-xl md:px-8">
    <div class="flex flex-1 items-center gap-4">
        @if ($showSearch)
            <form method="GET" action="{{ $searchAction }}" class="relative w-full max-w-md md:max-w-[24rem]">
                @foreach ($searchPreserve as $key => $value)
                    @if ($value !== null && $value !== '')
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-base text-[#3d4a43]/55">search</span>
                <input name="q"
                       value="{{ request('q') }}"
                       class="w-full rounded-lg border-none bg-[#e1e3e4] py-2 pl-10 pr-4 text-sm text-[#191c1d] shadow-inner shadow-black/5 transition-all placeholder:text-[#3d4a43]/45 focus:outline-none focus:ring-2 focus:ring-[#6ee7b7]"
                       placeholder="{{ $searchPlaceholder }}"
                       autocomplete="off" />
            </form>
        @endif
    </div>

    <div class="flex items-center gap-6 pl-2">
        <a href="{{ route('admin.notifications.index') }}"
           class="relative rounded-lg p-2 text-[#3d4a43]/80 transition-colors hover:bg-[#f3f4f5] hover:text-[#006c4e]"
           title="Thông báo hệ thống">
            <span class="material-symbols-outlined text-[22px]">notifications</span>
            @if ($hasAlerts)
                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full border-2 border-white bg-[#ba1a1a]"></span>
            @endif
        </a>

        <div class="hidden h-8 w-px bg-[#bccac1]/40 sm:block"></div>

        <a href="{{ route('profile.edit') }}" class="group flex cursor-pointer items-center gap-3">
            <span class="hidden text-sm font-semibold text-[#3d4a43]/85 transition-colors group-hover:text-[#006c4e] sm:inline">Hồ sơ</span>
            <div class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-lg bg-gradient-to-br from-[#006c4e] to-[#62dcad] text-[10px] font-extrabold text-white shadow-sm ring-1 ring-black/5">
                {{ admin_user_initials(auth()->user()->name) }}
            </div>
        </a>
    </div>
</header>
