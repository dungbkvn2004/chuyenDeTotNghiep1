@props([
    'action',
    'title' => 'Xóa mục này?',
    'message' => 'Thao tác này không thể hoàn tác.',
    'confirm' => 'Xóa',
    'cancel' => 'Hủy',
    'block' => false,
])

<div class="{{ $block ? 'block w-full' : 'inline-flex' }}" x-data="{ open: false }" @keydown.escape.window="open = false">
    <span @click.stop="open = true" class="{{ $block ? 'block w-full' : 'inline-flex' }}">
        {{ $trigger }}
    </span>

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[1000] flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
        >
            <div class="absolute inset-0 bg-[#191c1d]/35 backdrop-blur-sm" @click="open = false"></div>
            <div
                class="relative w-full max-w-md overflow-hidden rounded-3xl border border-[#191c1d]/10 bg-white shadow-[0_32px_64px_rgba(25,28,29,0.16)]"
                @click.stop
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
            >
            <div class="flex items-start justify-between gap-4 border-b border-[#bccac1]/20 bg-[#f8f9fa] px-7 py-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#ffdad6]/70 ring-1 ring-[#ba1a1a]/15">
                        <span class="material-symbols-outlined text-[28px] text-[#ba1a1a]" style="font-variation-settings:'FILL' 1;">delete</span>
                    </div>
                    <div class="min-w-0">
                        <h3 class="truncate text-lg font-extrabold tracking-tight text-[#191c1d]">{{ $title }}</h3>
                        <p class="mt-0.5 text-xs font-medium tracking-wide text-[#3d4a43]/70">Không thể hoàn tác</p>
                    </div>
                </div>

                <button type="button"
                        class="rounded-xl p-2 text-[#3d4a43]/70 transition-colors hover:bg-white hover:text-[#191c1d] focus:outline-none focus:ring-2 focus:ring-[#006c4e]/10"
                        @click="open = false"
                        aria-label="Close"
                >
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="px-7 py-6">
                <p class="text-sm font-medium leading-relaxed text-[#3d4a43]">{{ $message }}</p>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-[#bccac1]/20 bg-white px-7 py-5 sm:flex-row sm:items-center sm:justify-end">
                <button
                    type="button"
                    class="w-full rounded-xl bg-[#f3f4f5] px-5 py-2.5 text-sm font-bold text-[#3d4a43] transition-colors hover:bg-[#e7e8e9] focus:outline-none focus:ring-2 focus:ring-[#006c4e]/10 sm:w-auto"
                    @click="open = false"
                >
                    {{ $cancel }}
                </button>
                <form method="POST" action="{{ $action }}" class="w-full sm:w-auto">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-gradient-to-r from-[#ba1a1a] to-[#93000a] px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-[#ba1a1a]/15 transition-all hover:opacity-95 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-[#ba1a1a]/30 sm:w-auto"
                    >
                        {{ $confirm }}
                    </button>
                </form>
            </div>
            </div>
        </div>
    </template>
</div>
