<x-layouts.admin title="Sửa sản phẩm" :searchAction="route('admin.products.index')" searchPlaceholder="Tìm sản phẩm...">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight">Sửa sản phẩm</h2>
            <p class="mt-1 font-medium text-[#3d4a43]">#{{ $product->id }} — {{ $product->name }}</p>
        </div>
        <a class="inline-flex items-center gap-2 rounded-xl bg-[#e1e3e4]/80 px-5 py-2.5 text-sm font-bold text-[#3d4a43] transition-colors hover:bg-[#e1e3e4]" href="{{ route('admin.products.index') }}">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Quay lại danh sách
        </a>
    </div>

    <div class="mx-auto max-w-3xl rounded-3xl border border-[#bccac1]/20 bg-white p-8 shadow-[0_32px_64px_rgba(25,28,29,0.04)]">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6" x-data="{ preview: null }">
            @csrf
            @method('PATCH')
            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Danh mục</label>
                    <x-admin.dropdown-select
                        name="category_id"
                        :value="(string) old('category_id', $product->category_id)"
                        placeholder="Chọn danh mục"
                        :options="$categories->map(fn($c) => ['value' => (string) $c->id, 'label' => (string) $c->name])->all()"
                        buttonClass="w-full"
                        menuClass="max-h-72 overflow-auto"
                    />
                    @error('category_id')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Tên sản phẩm</label>
                    <input name="name" value="{{ old('name', $product->name) }}" required
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('name')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Mô tả</label>
                    <textarea name="description" rows="4" class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Nhãn (badge)</label>
                    <input name="badge_label" value="{{ old('badge_label', $product->badge_label) }}"
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('badge_label')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Điểm đánh giá TB (0–5)</label>
                    <input name="rating_average" type="number" step="0.1" min="0" max="5" value="{{ old('rating_average', $product->rating_average) }}"
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('rating_average')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Số lượt đánh giá</label>
                    <input name="reviews_count" type="number" min="0" value="{{ old('reviews_count', $product->reviews_count) }}"
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('reviews_count')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Điểm nổi bật (mỗi dòng một ý)</label>
                    <textarea name="highlights_text" rows="4" class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]">{{ old('highlights_text', implode("\n", $product->highlights ?? [])) }}</textarea>
                    @error('highlights_text')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Ảnh gallery thêm (mỗi dòng một đường dẫn hoặc URL)</label>
                    <textarea name="gallery_text" rows="3" class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]">{{ old('gallery_text', implode("\n", $product->gallery ?? [])) }}</textarea>
                    @error('gallery_text')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Giá (VND)</label>
                    <input name="price" type="number" step="1" min="0" value="{{ old('price', $product->price) }}" required
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('price')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Giá gốc (VND, sale)</label>
                    <input name="compare_at_price" type="number" step="1" min="0" value="{{ old('compare_at_price', $product->compare_at_price) }}"
                           placeholder="Để trống nếu không giảm giá"
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    <p class="mt-1 text-xs text-[#3d4a43]/70">Phải lớn hơn giá bán để hiển thị nhãn Sale.</p>
                    @error('compare_at_price')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Tồn kho</label>
                    <input name="quantity" type="number" min="0" value="{{ old('quantity', $product->quantity) }}" required
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('quantity')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Ảnh sản phẩm</label>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                        <div class="relative h-36 w-36 flex-shrink-0 overflow-hidden rounded-2xl border border-[#bccac1]/30 bg-[#f3f4f5]">
                            <template x-if="preview">
                                <img :src="preview" alt="" class="h-full w-full object-cover" />
                            </template>
                            <div x-show="!preview" class="absolute inset-0">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="" class="h-full w-full object-cover" />
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[#3d4a43]/40">
                                        <span class="material-symbols-outlined text-5xl">image</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="flex-1 space-y-3">
                            <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp"
                                   class="block w-full text-sm font-medium text-[#3d4a43] file:mr-4 file:rounded-xl file:border-0 file:bg-[#a6f2cf] file:px-4 file:py-2 file:text-sm file:font-bold file:text-[#002115]"
                                   @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null" />
                            @if ($product->isStoredImage())
                                <label class="flex cursor-pointer items-center gap-2 text-sm font-bold text-[#ba1a1a]">
                                    <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-[#bccac1]">
                                    Xóa ảnh hiện tại
                                </label>
                            @endif
                            <p class="text-xs text-[#3d4a43]/70">Để trống nếu giữ ảnh cũ. Định dạng: JPEG, PNG, GIF, Webp — tối đa 4MB.</p>
                            @error('image')
                                <p class="text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3 md:col-span-2">
                    <input id="status" name="status" type="checkbox" value="1" class="h-5 w-5 rounded border-[#bccac1] text-[#006c4e] focus:ring-[#6ee7b7]" @checked((bool) old('status', $product->status))>
                    <label for="status" class="text-sm font-bold text-[#3d4a43]">Hiển thị trên cửa hàng</label>
                </div>
            </div>
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#bccac1]/20 pt-6">
                <a class="rounded-xl px-6 py-3 text-sm font-bold text-[#3d4a43] hover:bg-[#f3f4f5]" href="{{ route('admin.products.index') }}">Hủy</a>
                <button type="submit" class="rounded-xl bg-gradient-to-r from-[#006c4e] to-[#6ee7b7] px-8 py-3 text-sm font-bold text-white shadow-lg shadow-[#006c4e]/15 transition-all hover:shadow-[#006c4e]/25 active:scale-[0.98]">
                    Cập nhật
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
