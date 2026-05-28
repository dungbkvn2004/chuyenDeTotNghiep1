<x-layouts.admin
    title="Tìm kiếm"
    searchPlaceholder="Tìm sản phẩm, đơn hàng, người dùng..."
    :searchAction="route('admin.search')"
>
    <div class="max-w-5xl">
        <h2 class="text-3xl font-extrabold tracking-tight mb-2">Kết quả tìm kiếm</h2>
        @if ($q === '')
            <p class="text-[#3d4a43] font-medium">Nhập từ khóa vào ô tìm kiếm phía trên rồi nhấn Enter.</p>
        @else
            <p class="text-[#3d4a43] font-medium mb-8">Từ khóa: <span class="font-bold text-[#191c1d]">{{ $q }}</span></p>

            @if ($products->isEmpty() && $orders->isEmpty() && $users->isEmpty() && $categories->isEmpty())
                <p class="rounded-2xl bg-white p-8 shadow-sm border border-[#bccac1]/20">Không tìm thấy kết quả phù hợp.</p>
            @else
                @if ($categories->isNotEmpty())
                    <section class="mb-10">
                        <h3 class="text-lg font-bold mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#006c4e]">category</span>
                            Danh mục ({{ $categories->count() }})
                        </h3>
                        <ul class="space-y-2">
                            @foreach ($categories as $c)
                                <li>
                                    <a class="text-[#006c4e] font-semibold hover:underline" href="{{ route('admin.categories.edit', $c) }}">{{ $c->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($products->isNotEmpty())
                    <section class="mb-10">
                        <h3 class="text-lg font-bold mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#006c4e]">inventory_2</span>
                            Sản phẩm ({{ $products->count() }})
                        </h3>
                        <ul class="space-y-2">
                            @foreach ($products as $p)
                                <li>
                                    <a class="text-[#006c4e] font-semibold hover:underline" href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a>
                                    <span class="text-sm text-[#3d4a43]"> — {{ format_vnd((int) $p->price) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($orders->isNotEmpty())
                    <section class="mb-10">
                        <h3 class="text-lg font-bold mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#006c4e]">receipt_long</span>
                            Đơn hàng ({{ $orders->count() }})
                        </h3>
                        <ul class="space-y-2">
                            @foreach ($orders as $o)
                                <li>
                                    <a class="text-[#006c4e] font-semibold hover:underline" href="{{ route('admin.orders.show', $o) }}">#{{ $o->id }}</a>
                                    <span class="text-sm text-[#3d4a43]"> — {{ $o->receiver_name }} — {{ format_vnd((int) $o->total_price) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($users->isNotEmpty())
                    <section>
                        <h3 class="text-lg font-bold mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#006c4e]">group</span>
                            Người dùng ({{ $users->count() }})
                        </h3>
                        <ul class="space-y-2">
                            @foreach ($users as $u)
                                <li class="text-[#191c1d]">
                                    <span class="font-semibold">{{ $u->name }}</span>
                                    <span class="text-sm text-[#3d4a43]"> — {{ $u->email }} ({{ $u->role }})</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            @endif
        @endif
    </div>
</x-layouts.admin>
