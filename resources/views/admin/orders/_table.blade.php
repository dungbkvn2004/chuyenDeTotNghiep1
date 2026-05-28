<div id="admin-orders-table">
    <div class="bg-white rounded-2xl shadow-[32px_32px_64px_rgba(25,28,29,0.04)] overflow-x-hidden overflow-y-visible">
        <div class="px-8 py-6 flex items-center justify-between border-b border-[#bccac1]/20">
            <div class="flex items-center gap-4 flex-wrap">
                <h4 class="text-lg font-bold">Đơn hàng gần đây</h4>
                <form method="GET" action="{{ route('admin.orders.index') }}" class="flex bg-[#f3f4f5] rounded-lg p-1">
                    @if (request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    <button type="submit" name="status" value="" class="px-3 py-1 text-xs font-bold {{ request('status') === '' || request('status') === null ? 'bg-white rounded-md shadow-sm' : 'text-[#3d4a43]' }}">Tất cả</button>
                    <button type="submit" name="status" value="confirmed" class="px-3 py-1 text-xs font-bold {{ request('status') === 'confirmed' ? 'bg-white rounded-md shadow-sm' : 'text-[#3d4a43]' }}">Đang xử lý</button>
                    <button type="submit" name="status" value="shipping" class="px-3 py-1 text-xs font-bold {{ request('status') === 'shipping' ? 'bg-white rounded-md shadow-sm' : 'text-[#3d4a43]' }}">Đang giao</button>
                </form>
            </div>
            <a class="text-[#006c4e] text-sm font-bold flex items-center gap-1 hover:underline" href="{{ route('admin.orders.index') }}">
                Xem tất cả
                <span class="material-symbols-outlined text-lg">arrow_right_alt</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f3f4f5]/70">
                        <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-[#3d4a43]">Mã đơn</th>
                        <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-[#3d4a43]">Khách hàng</th>
                        <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-[#3d4a43]">Tổng tiền</th>
                        <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-[#3d4a43]">Ngày</th>
                        <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-[#3d4a43]">Trạng thái</th>
                        <th class="px-8 py-4 text-[11px] font-extrabold uppercase tracking-widest text-[#3d4a43] text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#bccac1]/20">
                    @foreach ($orders as $o)
                        @php
                            $badge = match ($o->status) {
                                'completed' => ['bg' => 'bg-[#a6f2cf]/40', 'text' => 'text-[#002115]', 'dot' => 'bg-[#006c4e]'],
                                'shipping' => ['bg' => 'bg-[#d0e4ff]/40', 'text' => 'text-[#001d35]', 'dot' => 'bg-[#2b6193]'],
                                'confirmed' => ['bg' => 'bg-[#f9e287]/60', 'text' => 'text-[#221b00]', 'dot' => 'bg-[#6e5e0d]'],
                                'cancelled' => ['bg' => 'bg-[#ffdad6]/60', 'text' => 'text-[#93000a]', 'dot' => 'bg-[#ba1a1a]'],
                                default => ['bg' => 'bg-[#e1e3e4]', 'text' => 'text-[#3d4a43]', 'dot' => 'bg-[#3d4a43]'],
                            };
                            $customer = $o->user?->name ?? $o->receiver_name ?? ($o->user?->email ?? '—');
                        @endphp
                        <tr class="hover:bg-[#f3f4f5]/40 transition-colors group">
                            <td class="px-8 py-5">
                                <span class="text-sm font-bold text-[#006c4e]">#ORD-{{ $o->id }}</span>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#e1e3e4] flex items-center justify-center text-[#3d4a43] text-[10px] font-bold">
                                        {{ admin_user_initials($customer) }}
                                    </div>
                                    <span class="text-sm font-semibold text-[#191c1d]">{{ $customer }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5"><span class="text-sm font-bold text-[#191c1d]">{{ format_vnd($o->total_price) }}</span></td>
                            <td class="px-8 py-5"><span class="text-sm text-[#3d4a43]">{{ $o->created_at->format('d/m/Y') }}</span></td>
                            <td class="px-8 py-5">
                                <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <x-admin.order-status-select name="status" :value="(string) $o->status" />
                                </form>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <a class="text-[#006c4e] font-bold text-xs hover:bg-[#a7f3d0]/30 px-3 py-1.5 rounded-lg transition-all" href="{{ route('admin.orders.show', $o) }}">Xem chi tiết</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-8 py-5 bg-[#f3f4f5]/40 flex items-center justify-between">
            @php
                $from = method_exists($orders, 'firstItem') ? ($orders->firstItem() ?? 0) : 0;
                $to = method_exists($orders, 'lastItem') ? ($orders->lastItem() ?? 0) : 0;
                $total = method_exists($orders, 'total') ? ($orders->total() ?? 0) : ($orders->count() ?? 0);
            @endphp
            <p class="text-xs font-medium text-[#3d4a43]">Hiển thị {{ $from }}–{{ $to }} / {{ $total }} đơn</p>
            {{ $orders->links('vendor.pagination.admin-curator') }}
        </div>
    </div>
</div>

