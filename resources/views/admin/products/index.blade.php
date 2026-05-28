<x-layouts.admin
    title="Sản phẩm"
    searchPlaceholder="Tìm sản phẩm..."
    :searchAction="route('admin.products.index')"
    :searchPreserve="request()->only(['category_id', 'visibility', 'stock'])"
>
    <div class="animate-fade-in-up opacity-0 flex flex-col md:flex-row md:items-end justify-between gap-6" style="animation-delay: 0.05s;">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight">Sản phẩm</h2>
            <p class="text-[#3d4a43] mt-1">Quản lý tồn kho và danh mục sản phẩm.</p>
        </div>
        <a class="flex items-center gap-2 px-6 py-3.5 bg-gradient-to-r from-[#006c4e] to-[#6ee7b7] text-white rounded-xl font-bold shadow-lg shadow-[#006c4e]/10 hover:shadow-[#006c4e]/20 hover:scale-[1.02] active:scale-95 transition-all"
           href="{{ route('admin.products.create') }}">
            <span class="material-symbols-outlined">add_circle</span>
            Thêm sản phẩm
        </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}"
          class="animate-fade-in-up opacity-0 rounded-2xl bg-[#f3f4f5] p-4"
          x-data="{ advanced: false }"
          style="animation-delay: 0.10s;"
    >
        <div class="flex flex-wrap items-center gap-4">
            <div class="relative min-w-[240px] flex-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#3d4a43]/60 text-lg">filter_list</span>
                <input name="q" value="{{ request('q') }}"
                       class="w-full rounded-xl border-none bg-white px-4 py-2.5 pl-10 text-sm focus:ring-2 focus:ring-[#006c4e]/10"
                       placeholder="Tìm nhanh sản phẩm..." />
            </div>
            <div class="flex items-center gap-3">
                <x-admin.dropdown-select
                    name="stock"
                    :value="(string) request('stock')"
                    placeholder="Tất cả trạng thái"
                    :submitOnChange="true"
                    :options="[
                        ['value' => '', 'label' => 'Tất cả'],
                        ['value' => 'in', 'label' => 'Còn hàng'],
                        ['value' => 'low', 'label' => 'Tồn kho thấp'],
                        ['value' => 'out', 'label' => 'Hết hàng'],
                    ]"
                    buttonClass="min-w-[170px]"
                />

                <x-admin.dropdown-select
                    name="category_id"
                    :value="(string) request('category_id')"
                    placeholder="Danh mục: Tất cả"
                    :submitOnChange="true"
                    :options="collect([['value' => '', 'label' => 'Danh mục: Tất cả']])->merge($categories->map(fn($c) => ['value' => (string) $c->id, 'label' => (string) $c->name]))->all()"
                    buttonClass="min-w-[220px]"
                />
                <button type="button"
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-[#3d4a43]/70 transition-all hover:shadow-sm hover:text-[#006c4e]"
                        title="Bộ lọc nâng cao"
                        @click="advanced = !advanced"
                >
                    <span class="material-symbols-outlined">tune</span>
                </button>
                <button type="submit" class="hidden"></button>
            </div>
        </div>

        <div x-show="advanced" x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="mt-4 grid gap-4 md:grid-cols-3"
        >
            <div>
                <label class="mb-1 block text-[10px] font-extrabold uppercase tracking-widest text-[#3d4a43]/70">Hiển thị</label>
                <x-admin.dropdown-select
                    name="visibility"
                    :value="(string) request('visibility')"
                    placeholder="Tất cả"
                    :submitOnChange="true"
                    :options="[
                        ['value' => '', 'label' => 'Tất cả'],
                        ['value' => '1', 'label' => 'Công khai'],
                        ['value' => '0', 'label' => 'Nháp'],
                    ]"
                />
            </div>
            <div class="md:col-span-2 flex items-end justify-between gap-3">
                <p class="text-xs font-medium text-[#3d4a43]/70">
                    Ngưỡng tồn kho thấp: <span class="font-bold text-[#191c1d]">{{ $lowThreshold }}</span>
                </p>
                @if (request()->anyFilled(['q', 'category_id', 'visibility', 'stock']))
                    <a href="{{ route('admin.products.index') }}"
                       class="rounded-xl px-4 py-2.5 text-sm font-bold text-[#3d4a43] hover:bg-white/60"
                    >Đặt lại</a>
                @endif
            </div>
        </div>
    </form>

    <div class="animate-fade-in-up opacity-0 bg-white rounded-3xl shadow-[0_32px_64px_-12px_rgba(25,28,29,0.04)] overflow-hidden" style="animation-delay: 0.16s;">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#edeeef]/60 border-b border-[#bccac1]/10">
                    <th class="px-6 py-5 w-12">
                        <input class="h-5 w-5 rounded-md border-[#bccac1] text-[#006c4e] focus:ring-[#006c4e]/20" type="checkbox" />
                    </th>
                    <th class="px-4 py-5 text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/80">Ảnh</th>
                    <th class="px-4 py-5 text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/80">Tên</th>
                    <th class="px-4 py-5 text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/80">Giá</th>
                    <th class="px-4 py-5 text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/80">Tồn</th>
                    <th class="px-4 py-5 text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/80">Trạng thái</th>
                    <th class="px-6 py-5 text-right text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/80">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#bccac1]/10">
                @foreach ($products as $p)
                    @php
                        $stockUi = $p->quantity <= 0
                            ? ['bg' => 'bg-[#ffdad6]', 'text' => 'text-[#93000a]', 'label' => 'Hết hàng']
                            : ($p->quantity < $lowThreshold
                                ? ['bg' => 'bg-[#f9e287]/55', 'text' => 'text-[#221b00]', 'label' => 'Tồn kho thấp']
                                : ['bg' => 'bg-[#a7f3d0]/55', 'text' => 'text-[#00513a]', 'label' => 'Còn hàng']);
                    @endphp
                    <tr class="animate-fade-in-up opacity-0 hover:bg-[#f3f4f5]/35 transition-colors group"
                        style="animation-delay: {{ min(0.18 + $loop->index * 0.03, 0.55) }}s;">
                        <td class="px-6 py-4">
                            <input class="h-5 w-5 rounded-md border-[#bccac1] text-[#006c4e] focus:ring-[#006c4e]/20" type="checkbox" />
                        </td>
                        <td class="px-4 py-4">
                            <div class="h-12 w-12 overflow-hidden rounded-xl bg-[#e7e8e9] shadow-sm">
                                <img src="{{ $p->image_url }}" alt="" class="h-full w-full object-cover" />
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <p class="font-bold text-[#191c1d]">{{ $p->name }}</p>
                            <p class="text-xs text-[#3d4a43]">{{ $p->category?->name ?? '—' }}</p>
                        </td>
                        <td class="px-4 py-4 text-sm font-semibold">{{ format_vnd($p->price) }}</td>
                        <td class="px-4 py-4 text-sm font-medium">{{ $p->quantity }}</td>
                        <td class="px-4 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-tight {{ $stockUi['bg'] }} {{ $stockUi['text'] }}">
                                {{ $stockUi['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a class="p-2 hover:bg-[#006c4e]/10 rounded-lg text-[#006c4e] transition-colors" href="{{ route('admin.products.edit', $p) }}" title="Sửa">
                                    <span class="material-symbols-outlined text-xl">edit</span>
                                </a>
                                <x-admin.delete-modal
                                    :action="route('admin.products.destroy', $p)"
                                    title="Xóa sản phẩm?"
                                    :message="'Sản phẩm «' . e($p->name) . '» sẽ bị xóa vĩnh viễn cùng file ảnh (nếu có).'"
                                >
                                    <x-slot name="trigger">
                                        <button type="button" class="p-2 hover:bg-[#ba1a1a]/10 rounded-lg text-[#ba1a1a] transition-colors" title="Xóa">
                                            <span class="material-symbols-outlined text-xl">delete</span>
                                        </button>
                                    </x-slot>
                                </x-admin.delete-modal>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-6 flex items-center justify-between border-t border-[#bccac1]/10 bg-[#edeeef]/30">
            <p class="text-xs font-medium text-[#3d4a43]">
                Hiển thị {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} / {{ $products->total() }} sản phẩm
            </p>
            <div class="shrink-0">{{ $products->links('vendor.pagination.admin-curator') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
        <div class="animate-fade-in-up opacity-0 md:col-span-1 bg-[#6ee7b7]/20 p-6 rounded-3xl border border-[#006c4e]/5" style="animation-delay: 0.32s;">
            <div class="w-12 h-12 bg-[#006c4e] rounded-2xl flex items-center justify-center text-white mb-4">
                <span class="material-symbols-outlined">trending_up</span>
            </div>
            <h3 class="text-lg font-extrabold text-[#191c1d] mb-1">Sức khỏe tồn kho</h3>
            <p class="text-sm text-[#3d4a43] mb-4">{{ $stockHealthPct }}% sản phẩm đang còn hàng.</p>
            <div class="flex items-center gap-2">
                <span class="text-2xl font-black text-[#006c4e]">{{ $stockHealthPct }}%</span>
                <span class="text-xs font-bold text-[#006c4e] px-2 py-0.5 bg-white rounded-full">thực tế</span>
            </div>
        </div>
        <div class="animate-fade-in-up opacity-0 md:col-span-2 bg-[#d0e4ff]/30 p-6 rounded-3xl border border-[#2b6193]/5 flex flex-col md:flex-row items-center gap-6" style="animation-delay: 0.38s;">
            <div class="flex-1">
                <h3 class="text-lg font-extrabold text-[#191c1d] mb-2">Danh mục bán chạy</h3>
                @if ($topCategory)
                    <p class="text-sm text-[#3d4a43] mb-4">
                        “{{ $topCategory->name }}” đang dẫn đầu bán ra, theo sau là
                        “{{ $secondCategory?->name ?? '—' }}”.
                    </p>
                @else
                    <p class="text-sm text-[#3d4a43] mb-4">Chưa có đủ dữ liệu đơn hoàn thành để thống kê.</p>
                @endif
                <div class="flex flex-wrap gap-2">
                    @foreach ($tagCategories as $t)
                        <span class="px-4 py-2 bg-white rounded-xl text-xs font-bold text-[#2b6193] shadow-sm">{{ $t->name }}</span>
                    @endforeach
                </div>
            </div>
            <div class="w-full md:w-32 h-32 rounded-2xl overflow-hidden shrink-0 bg-[#191c1d]/5"></div>
        </div>
    </div>
</x-layouts.admin>
