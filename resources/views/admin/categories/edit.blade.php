<x-layouts.admin title="Sửa danh mục" :searchAction="route('admin.categories.index')" searchPlaceholder="Tìm danh mục...">
    <div class="animate-fade-in-up opacity-0 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between" style="animation-delay: 0.05s;">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight">Sửa danh mục</h2>
            <p class="mt-1 font-medium text-[#3d4a43]">#{{ $category->id }} — {{ $category->name }}</p>
        </div>
        <a class="inline-flex items-center gap-2 rounded-xl bg-[#e1e3e4]/80 px-5 py-2.5 text-sm font-bold text-[#3d4a43] transition-colors hover:bg-[#e1e3e4]" href="{{ route('admin.categories.index') }}">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Quay lại danh sách
        </a>
    </div>

    <div class="animate-fade-in-up opacity-0 mx-auto max-w-2xl rounded-3xl border border-[#bccac1]/20 bg-white p-8 shadow-[0_32px_64px_rgba(25,28,29,0.04)]" style="animation-delay: 0.10s;">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-6">
            @csrf
            @method('PATCH')
            <div>
                <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Biểu tượng</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach ($iconOptions as $icon => $label)
                        @php $checked = (string) old('icon', category_resolved_icon($category->name, $category->icon)) === (string) $icon; @endphp
                        <label class="cursor-pointer rounded-2xl border border-[#bccac1]/25 bg-[#f8faf9] p-4 transition hover:bg-white hover:shadow-sm">
                            <input type="radio" name="icon" value="{{ $icon }}" class="sr-only" @checked($checked) />
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-xl bg-[#a7f3d0]/60 flex items-center justify-center text-[#006c4e]">
                                    <span class="material-symbols-outlined admin-ms admin-ms-24" style="font-variation-settings:'FILL' 1;">{{ $icon }}</span>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-[#191c1d] truncate">{{ $label }}</div>
                                    <div class="text-[10px] text-[#3d4a43]/70 truncate">{{ $icon }}</div>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('icon')
                    <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Tên danh mục</label>
                <input name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm transition-all focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#6ee7b7]" />
                @error('name')
                    <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Mô tả</label>
                <input name="description" value="{{ old('description', $category->description) }}"
                       class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm transition-all focus:bg-[#e1e3e4] focus:ring-2 focus:ring-[#6ee7b7]" />
                @error('description')
                    <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Trạng thái</label>
            <div class="flex items-center justify-between rounded-2xl bg-[#f3f4f5] p-4">
                <div class="text-xs font-medium text-[#3d4a43]">Khi tắt công khai, danh mục bị ẩn và sản phẩm thuộc danh mục cũng bị ẩn.</div>
                <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="status" value="1"
                           class="h-5 w-5 rounded border-[#bccac1] text-[#006c4e] focus:ring-[#6ee7b7]"
                           @checked((bool) old('status', (bool) $category->status))>
                    <span class="text-sm font-bold text-[#3d4a43]">Công khai</span>
                </label>
            </div>
            </div>
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#bccac1]/20 pt-6">
                <a class="rounded-xl px-6 py-3 text-sm font-bold text-[#3d4a43] hover:bg-[#f3f4f5]" href="{{ route('admin.categories.index') }}">Hủy</a>
                <button type="submit" class="rounded-xl bg-gradient-to-r from-[#006c4e] to-[#6ee7b7] px-8 py-3 text-sm font-bold text-white shadow-lg shadow-[#006c4e]/15 transition-all hover:shadow-[#006c4e]/25 active:scale-[0.98]">
                    Cập nhật
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
