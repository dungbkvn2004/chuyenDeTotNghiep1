<x-layouts.admin title="Đơn hàng #{{ $order->id }}" :searchAction="route('admin.orders.index')" searchPlaceholder="Tìm đơn hàng...">
    <div class="animate-fade-in-up opacity-0 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" style="animation-delay: 0.05s;">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]/60">Chi tiết đơn</p>
            <h2 class="mt-1 text-3xl font-extrabold tracking-tight">Đơn hàng #{{ $order->id }}</h2>
            <p class="mt-1 text-sm font-medium text-[#3d4a43]">{{ $order->created_at?->format('d/m/Y H:i') }}</p>
        </div>
        <a class="inline-flex items-center gap-2 rounded-xl bg-[#e1e3e4]/80 px-5 py-2.5 text-sm font-bold text-[#3d4a43] transition-colors hover:bg-[#e1e3e4]" href="{{ route('admin.orders.index') }}">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Quay lại danh sách
        </a>
    </div>

    <div class="animate-fade-in-up opacity-0 grid gap-6 lg:grid-cols-3" style="animation-delay: 0.10s;">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-3xl border border-[#bccac1]/20 bg-white p-8 shadow-[0_32px_64px_rgba(25,28,29,0.04)]">
                <h3 class="text-lg font-extrabold">Sản phẩm</h3>
                <ul class="mt-4 divide-y divide-[#bccac1]/15">
                    @foreach ($order->items as $i)
                        @php
                            $p = $i->product;
                            $img = $p?->image_url ?? product_placeholder_image_url();
                        @endphp
                        <li class="flex items-center justify-between gap-5 py-4 first:pt-0">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="h-14 w-14 shrink-0 overflow-hidden rounded-2xl bg-[#f3f4f5] ring-1 ring-black/5">
                                    <img src="{{ $img }}" alt="{{ $p?->name ?? 'Sản phẩm' }}" class="h-full w-full object-cover" loading="lazy">
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate font-extrabold text-[#191c1d]">{{ $p?->name ?? '—' }}</p>
                                    <p class="mt-1 text-sm font-semibold text-[#3d4a43]">
                                        SL: {{ $i->quantity }} × {{ format_vnd($i->price) }}
                                    </p>
                                </div>
                            </div>
                            <p class="shrink-0 font-extrabold text-[#006c4e]">{{ format_vnd((int) $i->price * $i->quantity) }}</p>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-6 flex items-center justify-between border-t border-[#bccac1]/25 pt-6">
                    <span class="text-sm font-extrabold uppercase tracking-widest text-[#3d4a43]">Tổng cộng</span>
                    <span class="text-2xl font-extrabold text-[#006c4e]">{{ format_vnd($order->total_price) }}</span>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-3xl border border-[#bccac1]/20 bg-white p-8 shadow-[0_32px_64px_rgba(25,28,29,0.04)]">
                <h3 class="text-lg font-extrabold">Khách hàng</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-[10px] font-extrabold uppercase tracking-widest text-[#3d4a43]/60">Email</dt>
                        <dd class="mt-1 font-semibold">{{ $order->user?->email ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-extrabold uppercase tracking-widest text-[#3d4a43]/60">Tên</dt>
                        <dd class="mt-1 font-semibold">{{ $order->user?->name ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-3xl border border-[#bccac1]/20 bg-white p-8 shadow-[0_32px_64px_rgba(25,28,29,0.04)]">
                <h3 class="text-lg font-extrabold">Giao hàng</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-[10px] font-extrabold uppercase tracking-widest text-[#3d4a43]/60">Người nhận</dt>
                        <dd class="mt-1 font-semibold">{{ $order->receiver_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-extrabold uppercase tracking-widest text-[#3d4a43]/60">SĐT</dt>
                        <dd class="mt-1 font-semibold">{{ $order->phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-extrabold uppercase tracking-widest text-[#3d4a43]/60">Địa chỉ</dt>
                        <dd class="mt-1 font-medium leading-relaxed text-[#3d4a43]">{{ $order->address }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-3xl border border-[#bccac1]/20 bg-white p-8 shadow-[0_32px_64px_rgba(25,28,29,0.04)]">
                <h3 class="mb-4 text-lg font-extrabold">Trạng thái</h3>
                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <x-admin.dropdown-select
                        name="status"
                        :value="(string) old('status', $order->status)"
                        placeholder="Chọn trạng thái"
                        :options="collect($statuses)->map(fn($st) => ['value' => (string) $st, 'label' => match ((string) $st) {
                            'awaiting_payment' => 'Chờ thanh toán',
                            'pending' => 'Chờ xác nhận',
                            'confirmed' => 'Đang xử lý',
                            'shipping' => 'Đang giao',
                            'completed' => 'Hoàn thành',
                            'cancelled' => 'Đã hủy',
                            default => (string) $st,
                        }])->all()"
                        buttonClass="w-full"
                        menuClass="rounded-xl"
                    />
                    <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-[#006c4e] to-[#6ee7b7] py-3 text-sm font-bold text-white shadow-lg shadow-[#006c4e]/15 transition-all hover:shadow-[#006c4e]/25">
                        Cập nhật trạng thái
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
