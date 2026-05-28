<div id="admin-categories-table">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-[#f3f4f5] text-xs uppercase tracking-widest text-[#3d4a43] font-bold">
                <tr>
                    <th class="px-6 py-4">Danh mục</th>
                    <th class="px-6 py-4">Hiển thị</th>
                    <th class="px-6 py-4">Mức độ</th>
                    <th class="px-6 py-4 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#bccac1]/15">
                @foreach ($categories as $c)
                    @php
                        $icon = category_resolved_icon($c->name, $c->icon);
                        $pct = min(100, (int) (($c->products_count ?? 0) * 4));
                        $isPublic = (bool) $c->status;
                    @endphp
                    <tr class="hover:bg-[#f3f4f5]/40 transition-colors">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 min-w-10 shrink-0 rounded-xl bg-[#e1e3e4]/70 flex items-center justify-center text-[#3d4a43] ring-1 ring-black/5">
                                    <span class="material-symbols-outlined admin-ms admin-ms-24" style="font-variation-settings:'FILL' 1;">{{ $icon }}</span>
                                </div>
                                <div>
                                    <div class="font-bold">{{ $c->name }}</div>
                                    <div class="text-xs text-[#3d4a43] line-clamp-1">{{ $c->description ?: '—' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            @if ($isPublic)
                                <span class="inline-flex items-center gap-2 text-sm font-semibold text-[#006c4e]">
                                    <span class="inline-block h-2 w-2 rounded-full bg-[#006c4e]/70"></span>
                                    Công khai
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 text-sm font-semibold text-[#3d4a43]">
                                    <span class="inline-block h-2 w-2 rounded-full bg-[#3d4a43]/60"></span>
                                    Nháp
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-5">
                            <div class="h-2 w-40 bg-[#edeeef] rounded-full overflow-hidden">
                                <div class="h-full bg-[#6ee7b7] rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="relative inline-flex items-center" x-data="{ open: false }">
                                <button type="button"
                                        class="rounded-lg p-2 text-[#3d4a43] transition-colors hover:bg-[#f3f4f5] hover:text-[#006c4e]"
                                        @click="open = !open" :aria-expanded="open"
                                        title="Thao tác"
                                >
                                    <span class="material-symbols-outlined">more_horiz</span>
                                </button>
                                <div x-show="open"
                                     x-cloak
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 translate-y-1"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     @click.outside="open = false"
                                     class="absolute right-0 z-[300] mt-2 min-w-[13rem] overflow-hidden rounded-2xl border border-[#191c1d]/10 bg-white py-2 shadow-xl"
                                >
                                    <a class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-[#191c1d] transition-colors hover:bg-[#f3f4f5]"
                                       href="{{ route('admin.categories.edit', $c) }}">
                                        <span class="material-symbols-outlined admin-ms admin-ms-20 text-[#006c4e]">edit</span>
                                        <span>Sửa</span>
                                    </a>

                                    <form method="POST" action="{{ route('admin.categories.status', $c) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm font-semibold text-[#191c1d] transition-colors hover:bg-[#f3f4f5]">
                                            <span class="material-symbols-outlined admin-ms admin-ms-20 text-[#3d4a43]">
                                                {{ $isPublic ? 'lock' : 'lock_open' }}
                                            </span>
                                            <span>{{ $isPublic ? 'Khóa (Nháp)' : 'Mở (Công khai)' }}</span>
                                        </button>
                                    </form>

                                    <div class="my-1 h-px bg-[#bccac1]/20"></div>
                                    <x-admin.delete-modal
                                        :action="route('admin.categories.destroy', $c)"
                                        title="Xóa danh mục?"
                                        :message="'Danh mục: «' . e($c->name) . '». Các sản phẩm thuộc danh mục có thể bị ảnh hưởng nếu ràng buộc DB không cho phép xóa.'"
                                        block
                                    >
                                        <x-slot name="trigger">
                                            <button type="button" class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm font-semibold text-[#ba1a1a] transition-colors hover:bg-[#ffdad6]/40">
                                                <span class="material-symbols-outlined admin-ms admin-ms-20">delete</span>
                                                <span>Xóa</span>
                                            </button>
                                        </x-slot>
                                    </x-admin.delete-modal>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="p-6 bg-[#f3f4f5]/30 border-t border-[#bccac1]/15 flex items-center justify-end">
        {{ $categories->links('vendor.pagination.admin-curator') }}
    </div>
</div>

