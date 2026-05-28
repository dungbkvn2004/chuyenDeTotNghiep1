<x-layouts.admin title="Thêm người dùng" :searchAction="route('admin.users.index')" searchPlaceholder="Tìm người dùng...">
    <div class="animate-fade-in-up opacity-0 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between" style="animation-delay: 0.05s;">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight">Thêm người dùng</h2>
            <p class="mt-1 font-medium text-[#3d4a43]">Tạo tài khoản và phân quyền.</p>
        </div>
        <a class="inline-flex items-center gap-2 rounded-xl bg-[#e1e3e4]/80 px-5 py-2.5 text-sm font-bold text-[#3d4a43] transition-colors hover:bg-[#e1e3e4]" href="{{ route('admin.users.index') }}">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Quay lại danh sách
        </a>
    </div>

    <div class="animate-fade-in-up opacity-0 mx-auto mt-6 max-w-3xl rounded-3xl border border-[#bccac1]/20 bg-white p-8 shadow-[0_32px_64px_rgba(25,28,29,0.04)]" style="animation-delay: 0.10s;">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
            @csrf

            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Họ tên</label>
                    <input name="name" value="{{ old('name') }}" required
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('name')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" required
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('email')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Role</label>
                    <x-admin.dropdown-select
                        name="role"
                        :value="(string) old('role', 'user')"
                        placeholder="Chọn role"
                        :options="[
                            ['value' => 'user', 'label' => 'Khách hàng'],
                            ['value' => 'admin', 'label' => 'Admin'],
                        ]"
                        buttonClass="w-full"
                        menuClass="rounded-xl"
                    />
                    @error('role')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Mật khẩu</label>
                    <input name="password" type="password" value="{{ old('password') }}" required
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    <p class="mt-1 text-xs text-[#3d4a43]/70">Tối thiểu 6 ký tự.</p>
                    @error('password')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">SĐT (tuỳ chọn)</label>
                    <input name="phone" value="{{ old('phone') }}"
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('phone')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-xs font-extrabold uppercase tracking-widest text-[#3d4a43]">Địa chỉ (tuỳ chọn)</label>
                    <input name="address" value="{{ old('address') }}"
                           class="w-full rounded-xl border-none bg-[#e1e3e4]/80 px-4 py-3 text-sm focus:ring-2 focus:ring-[#6ee7b7]" />
                    @error('address')
                        <p class="mt-2 text-sm font-semibold text-[#ba1a1a]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-[#f3f4f5] px-6 py-3 text-sm font-extrabold text-[#3d4a43] transition hover:bg-[#e1e3e4]">
                    Hủy
                </a>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-[#006c4e] to-[#6ee7b7] px-6 py-3 text-sm font-extrabold text-white shadow-lg shadow-[#006c4e]/15 transition hover:shadow-[#006c4e]/25">
                    Tạo người dùng
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>

