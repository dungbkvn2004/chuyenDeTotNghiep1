        <div class="animate-fade-in-up flex flex-col rounded-2xl bg-white p-6 shadow-[32px_32px_64px_rgba(25,28,29,0.02)] lg:p-8" style="animation-delay: 0.28s;">
            <div class="mb-8">
                <h4 class="text-lg font-bold tracking-tight text-[#191c1d]">Doanh số theo danh mục</h4>
                <p class="text-sm text-[#3d4a43]">Tỷ trọng theo danh mục</p>
            </div>
            @if ($categoryBars->isEmpty())
                <p class="text-sm text-[#3d4a43]">Chưa có dữ liệu đủ để thống kê.</p>
            @else
                <div class="space-y-6">
                    @foreach ($categoryBars as $bar)
                        <div class="space-y-2">
                            <div class="flex justify-between text-xs font-bold text-[#191c1d]">
                                <span class="line-clamp-1 pr-2">{{ $bar['name'] }}</span>
                                <span class="{{ $bar['text'] }} shrink-0">{{ $bar['pct'] }}%</span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-[#edeeef]">
                                <div class="h-full rounded-full {{ $bar['bg'] }} transition-all duration-700 ease-out" style="width: {{ $bar['pct'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            <a href="{{ route('admin.orders.index') }}" class="mt-8 w-full rounded-xl bg-[#edeeef] py-3 text-center text-sm font-bold text-[#191c1d] transition-colors hover:bg-[#e1e3e4]">
                Xem báo cáo chi tiết
            </a>
        </div>
    </section>

    <section class="animate-fade-in-up overflow-hidden rounded-2xl bg-white opacity-0 shadow-[32px_32px_64px_rgba(25,28,29,0.02)]" style="animation-delay: 0.34s;">
        <div class="flex flex-col gap-3 border-b border-[#bccac1]/15 p-6 sm:flex-row sm:items-center sm:justify-between md:px-8">
            <h4 class="text-xl font-extrabold tracking-tight text-[#191c1d]">Đơn hàng gần đây</h4>
            <a class="text-sm font-bold text-[#006c4e] hover:underline" href="{{ route('admin.exports.orders') }}">Tải CSV</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#f3f4f5]/70">
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-[#3d4a43] md:px-8">Mã đơn</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-[#3d4a43] md:px-8">Khách</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-[#3d4a43] md:px-8">Ngày</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-[#3d4a43] md:px-8">Trạng thái</th>
                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-widest text-[#3d4a43] md:px-8">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#bccac1]/10">
                    @foreach ($recentOrders as $o)
                        @php
                            $ui = match ($o->status) {
                                'completed' => ['label' => 'Hoàn thành', 'class' => 'bg-[#a6f2cf] text-[#002115]'],
                                'confirmed', 'shipping' => ['label' => 'Đang xử lý', 'class' => 'bg-[#d0e4ff] text-[#001d35]'],
                                'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-[#ffdad6] text-[#93000a]'],
                                default => ['label' => 'Chờ xử lý', 'class' => 'bg-[#e1e3e4] text-[#3d4a43]'],
                            };
                        @endphp
                        <tr class="transition-colors hover:bg-[#f3f4f5]/40">
                            <td class="px-6 py-5 text-sm font-bold text-[#191c1d] md:px-8">#ORD-{{ $o->id }}</td>
                            <td class="px-6 py-5 md:px-8">
                                <div class="flex items-center gap-3">
                                    @php
                                        $cust = $o->user?->name ?? $o->receiver_name;
                                        $avatarBg = ['bg-[#93c5fd]/40', 'bg-[#e7d177]/50', 'bg-[#e1e3e4]', 'bg-[#a6f2cf]/80'][$loop->index % 4];
                                    @endphp
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $avatarBg }} text-[10px] font-bold text-[#191c1d]">
                                        {{ admin_user_initials($cust) }}
                                    </div>
                                    <span class="text-sm font-semibold text-[#191c1d]">{{ $cust }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-sm text-[#3d4a43] md:px-8">{{ $o->created_at?->format('d/m/Y') }}</td>
                            <td class="px-6 py-5 md:px-8">
                                <span class="rounded-full px-3 py-1 text-[10px] font-extrabold uppercase {{ $ui['class'] }}">{{ $ui['label'] }}</span>
                            </td>
                            <td class="px-6 py-5 text-right md:px-8">
                                <div class="relative inline-block text-left" x-data="{ open: false }">
                                    <button type="button" class="rounded-lg p-1 text-[#3d4a43] transition-colors hover:bg-[#f3f4f5] hover:text-[#006c4e]" @click="open = !open" :aria-expanded="open">
                                        <span class="material-symbols-outlined text-xl">more_horiz</span>
                                    </button>
                                    <div x-show="open" x-cloak @click.outside="open = false" class="absolute right-0 z-50 mt-1 min-w-[11rem] rounded-xl border border-[#191c1d]/10 bg-white py-1 shadow-xl">
                                        <a href="{{ route('admin.orders.show', $o) }}" class="block px-4 py-2 text-sm font-semibold text-[#191c1d] hover:bg-[#f3f4f5]">Chi tiết đơn</a>
                                        @if ($o->user)
                                            <a href="{{ route('admin.users.index', ['q' => $o->user->email]) }}" class="block px-4 py-2 text-sm text-[#3d4a43] hover:bg-[#f3f4f5]">Tìm khách hàng</a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <a href="{{ route('admin.products.create') }}" class="animate-fade-in-up fixed bottom-8 right-8 z-30 flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-[#006c4e] to-[#6ee7b7] text-white shadow-xl transition-transform hover:scale-105 active:scale-95 group" style="animation-delay: 0.4s;" title="Thêm sản phẩm">
        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add</span>
        <span class="pointer-events-none absolute right-full mr-3 whitespace-nowrap rounded bg-[#191c1d] px-3 py-1 text-[10px] font-bold text-white opacity-0 transition-opacity group-hover:opacity-100">Thêm sản phẩm</span>
    </a>