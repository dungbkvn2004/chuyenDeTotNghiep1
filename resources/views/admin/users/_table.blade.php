<div id="admin-users-table">
    <div class="bg-white rounded-2xl shadow-[32px_0_64px_rgba(25,28,29,0.04)] overflow-x-hidden overflow-y-visible">
        <div class="px-8 py-6 border-b border-[#bccac1]/20 flex items-center justify-between flex-wrap gap-3">
            <h4 class="text-lg font-bold">Danh sách người dùng</h4>
            <div class="flex items-center gap-4">
                <a class="text-sm font-bold text-[#006c4e] hover:underline inline-flex items-center gap-1"
                   href="{{ route('admin.exports.users', request()->only(['q'])) }}">
                    <span class="material-symbols-outlined text-lg">file_download</span>
                    Xuất CSV
                </a>
                <span class="text-xs font-bold text-[#3d4a43]/60">Hiển thị {{ $users->count() }} / {{ $users->total() }}</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-[#f3f4f5]/70 text-[11px] uppercase tracking-[0.15em] font-bold text-[#3d4a43]/70">
                        <th class="px-8 py-4">Thông tin</th>
                        <th class="px-8 py-4">Ngày tham gia</th>
                        <th class="px-8 py-4">Vai trò</th>
                        <th class="px-8 py-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#bccac1]/20">
                    @foreach ($users as $u)
                        <tr class="hover:bg-[#f3f4f5]/60 transition-colors group">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-[#e1e3e4] flex items-center justify-center font-extrabold text-[#3d4a43]">
                                        {{ admin_user_initials($u->name) }}
                                    </div>
                                    <div>
                                        <div class="font-bold">{{ $u->name }}</div>
                                        <div class="text-sm text-[#3d4a43]">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="text-sm font-medium text-[#3d4a43]">{{ optional($u->created_at)->format('d/m/Y') }}</div>
                                <div class="text-[10px] text-[#3d4a43]/50">{{ optional($u->created_at)->format('H:i') }}</div>
                            </td>
                            <td class="px-8 py-5">
                                @php $isAdmin = $u->role === 'admin'; @endphp
                                <span class="px-3 py-1 {{ $isAdmin ? 'bg-[#a6f2cf] text-[#002115]' : 'bg-[#d0e4ff] text-[#001d35]' }} text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    {{ $isAdmin ? 'Admin' : 'Khách hàng' }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="inline-flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <form method="POST" action="{{ route('admin.users.update', $u) }}" class="inline-flex items-center">
                                        @csrf
                                        @method('PATCH')
                                        <x-admin.dropdown-select
                                            name="role"
                                            :value="(string) $u->role"
                                            :options="[
                                                ['value' => 'user', 'label' => 'Khách hàng'],
                                                ['value' => 'admin', 'label' => 'Admin'],
                                            ]"
                                            submitOnChange
                                            size="sm"
                                            buttonClass="min-w-[132px] !border !border-[#bccac1]/50 !bg-[#f8faf9]"
                                            menuClass="min-w-[132px]"
                                        />
                                    </form>

                                    <a href="{{ route('admin.users.edit', $u) }}"
                                       class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white ring-1 ring-black/5 text-[#3d4a43] transition hover:bg-[#f3f4f5] hover:text-[#191c1d]"
                                       aria-label="Sửa"
                                       title="Sửa"
                                    >
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </a>

                                    <x-admin.delete-modal
                                        :action="route('admin.users.destroy', $u)"
                                        title="Xóa người dùng?"
                                        message="Bạn chắc chắn muốn xóa {{ $u->email }}? Thao tác này không thể hoàn tác."
                                    >
                                        <x-slot:trigger>
                                            <button
                                                type="button"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#ffdad6]/50 ring-1 ring-[#ba1a1a]/10 text-[#ba1a1a] transition hover:bg-[#ffdad6]/70"
                                                aria-label="Xóa"
                                                title="Xóa"
                                            >
                                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings:'FILL' 1;">delete</span>
                                            </button>
                                        </x-slot:trigger>
                                    </x-admin.delete-modal>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-8 py-6 bg-[#f3f4f5]/50 border-t border-[#bccac1]/20 flex items-center justify-between">
            <span class="text-xs font-bold text-[#3d4a43]/60">
                Hiển thị {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} / {{ $users->total() ?? $users->count() }} người dùng
            </span>
            <div class="ml-auto">
                {{ $users->links('vendor.pagination.admin-curator') }}
            </div>
        </div>
    </div>
</div>

