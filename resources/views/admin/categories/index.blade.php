<x-layouts.admin title="Danh mục" searchPlaceholder="Tìm danh mục..." :searchAction="route('admin.categories.index')">
    <div class="animate-fade-in-up opacity-0 flex items-end justify-between" style="animation-delay: 0.05s;">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight">Danh mục</h2>
            <p class="text-[#3d4a43] mt-1">Tổ chức và quản lý cấu trúc danh mục sản phẩm.</p>
        </div>
        <a class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-[#006c4e] to-[#6ee7b7] text-white font-bold rounded-xl shadow-lg shadow-[#006c4e]/10 hover:shadow-[#006c4e]/25 transition-all active:scale-95"
           href="{{ route('admin.categories.create') }}">
            <span class="material-symbols-outlined">add_circle</span>
            Thêm danh mục
        </a>
    </div>

    <div class="animate-fade-in-up opacity-0 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" style="animation-delay: 0.10s;">
        @foreach ($topCards as $card)
            @php
                $icon = category_resolved_icon($card->name, $card->icon);
                $palette = [
                    ['wrap' => 'bg-[#80f9c8]/30 text-[#006c4e]', 'wm' => 'text-[#006c4e]'],
                    ['wrap' => 'bg-[#f9e287]/30 text-[#6e5e0d]', 'wm' => 'text-[#6e5e0d]'],
                    ['wrap' => 'bg-[#d0e4ff]/40 text-[#2b6193]', 'wm' => 'text-[#2b6193]'],
                    ['wrap' => 'bg-[#ffdad6]/50 text-[#ba1a1a]', 'wm' => 'text-[#ba1a1a]'],
                ][$loop->index % 4];
            @endphp
            <div class="group relative overflow-hidden rounded-[24px] bg-white p-6 shadow-[0_32px_64px_rgba(25,28,29,0.04)] transition-all duration-300 hover:shadow-[0_48px_80px_rgba(25,28,29,0.08)]">
                <div class="absolute top-0 right-0 p-6 opacity-5 group-hover:opacity-10 transition-opacity">
                    <span class="material-symbols-outlined admin-ms admin-ms-96 {{ $palette['wm'] }}" style="font-variation-settings:'FILL' 1;">{{ $icon }}</span>
                </div>
                <div class="relative z-10">
                    <div class="w-12 h-12 rounded-2xl {{ $palette['wrap'] }} flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined admin-ms admin-ms-24" style="font-variation-settings:'FILL' 1;">{{ $icon }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-[#191c1d] mb-1">{{ $card->name }}</h3>
                    <p class="text-sm text-[#3d4a43] mb-6 leading-relaxed line-clamp-2">{{ $card->description ?: '—' }}</p>
                    <div class="flex items-center justify-between">
                        <div class="px-3 py-1 bg-[#d0e4ff] text-[#001d35] rounded-full text-xs font-bold">
                            {{ $card->products_count }} sản phẩm
                        </div>
                        <div class="flex items-center gap-2">
                            <a class="p-2 hover:bg-[#edeeef] text-[#3d4a43] rounded-lg transition-colors" href="{{ route('admin.categories.edit', $card) }}">
                                <span class="material-symbols-outlined text-xl">edit</span>
                            </a>
                            <x-admin.delete-modal
                                :action="route('admin.categories.destroy', $card)"
                                title="Xóa danh mục?"
                                :message="'Danh mục: «' . e($card->name) . '». Các sản phẩm thuộc danh mục có thể bị ảnh hưởng nếu ràng buộc DB không cho phép xóa.'"
                            >
                                <x-slot name="trigger">
                                    <button type="button" class="p-2 hover:bg-[#ffdad6] text-[#ba1a1a] rounded-lg transition-colors">
                                        <span class="material-symbols-outlined text-xl">delete</span>
                                    </button>
                                </x-slot>
                            </x-admin.delete-modal>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <a href="{{ route('admin.categories.create') }}"
           class="animate-fade-in-up opacity-0 flex flex-col items-center justify-center rounded-[24px] border-2 border-dashed border-[#bccac1]/50 bg-white/40 p-8 text-center transition hover:bg-white"
           style="animation-delay: 0.14s;"
        >
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#e1e3e4]/70">
                <span class="material-symbols-outlined admin-ms admin-ms-28 text-[#3d4a43]">add</span>
            </div>
            <h4 class="mt-4 text-lg font-extrabold text-[#191c1d]">Danh mục mới</h4>
            <p class="mt-1 text-sm text-[#3d4a43]">Tạo nhóm mới cho cửa hàng</p>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-10">
        <div class="animate-fade-in-up opacity-0 lg:col-span-1 space-y-6" style="animation-delay: 0.18s;">
            <div class="rounded-3xl bg-white p-6 shadow-[0_32px_64px_rgba(25,28,29,0.04)]">
                <h3 class="text-lg font-extrabold mb-4">Thống kê danh mục</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between rounded-2xl bg-[#ffdad6]/35 p-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-[#ffdad6]/70 flex items-center justify-center text-[#ba1a1a]">
                                <span class="material-symbols-outlined">trending_down</span>
                            </div>
                            <div>
                                <div class="text-[10px] font-extrabold uppercase tracking-widest text-[#3d4a43]/70">Ít sản phẩm nhất</div>
                                <div class="font-bold">{{ $lowest?->name ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="text-xs font-bold text-[#ba1a1a]">{{ $lowest?->products_count ?? 0 }} sản phẩm</div>
                    </div>

                    <div class="flex items-center justify-between rounded-2xl bg-[#a7f3d0]/25 p-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-[#a7f3d0]/60 flex items-center justify-center text-[#006c4e]">
                                <span class="material-symbols-outlined">trending_up</span>
                            </div>
                            <div>
                                <div class="text-[10px] font-extrabold uppercase tracking-widest text-[#3d4a43]/70">Bán chạy nhất</div>
                                <div class="font-bold">{{ $topSold?->name ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="text-xs font-bold text-[#006c4e]">{{ (int) ($topSold?->sold_qty ?? 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-[0_32px_64px_rgba(25,28,29,0.04)] min-h-[180px] flex items-center justify-center overflow-hidden relative">
                <div class="absolute inset-0 bg-gradient-to-br from-[#f3f4f5] via-white to-[#d0e4ff]/30"></div>
                <div class="relative z-10 h-28 w-28 rounded-3xl bg-[#e1e3e4]/60 flex items-center justify-center ring-1 ring-black/5">
                    <span class="material-symbols-outlined admin-ms admin-ms-28 text-[#3d4a43]/70">bar_chart</span>
                </div>
            </div>
        </div>

        <div class="animate-fade-in-up opacity-0 lg:col-span-2 bg-white rounded-3xl shadow-[0_32px_64px_rgba(25,28,29,0.04)] overflow-hidden" style="animation-delay: 0.22s;"
             data-admin-categories-partial-url="{{ route('admin.categories.index', array_merge(request()->query(), ['partial' => 1])) }}"
        >
            <div class="p-6 border-b border-[#bccac1]/20 flex items-center justify-between">
                <h4 class="text-xl font-bold">Tất cả danh mục</h4>
                <a class="text-sm font-bold text-[#006c4e] hover:underline inline-flex items-center gap-1"
                   href="{{ route('admin.exports.categories', request()->only(['q'])) }}">
                    Xuất CSV
                </a>
            </div>
            @include('admin.categories._table', ['categories' => $categories])
        </div>
    </div>
</x-layouts.admin>
