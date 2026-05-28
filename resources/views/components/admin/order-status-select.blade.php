@props([
    'name',
    'value' => null,
    'submitOnChange' => true,
    'buttonClass' => '',
    'menuClass' => '',
])

@php
    $val = (string) ($value ?? request($name) ?? '');

    $map = [
        'completed' => [
            'label' => 'Hoàn thành',
            'btn' => 'bg-[#a6f2cf]/40 text-[#002115] border-[#a6f2cf]/30 hover:bg-[#a6f2cf]/55',
            'dot' => 'bg-[#006c4e]',
        ],
        'shipping' => [
            'label' => 'Đang giao',
            'btn' => 'bg-[#d0e4ff]/40 text-[#001d35] border-[#d0e4ff]/30 hover:bg-[#d0e4ff]/55',
            'dot' => 'bg-[#2b6193]',
        ],
        'confirmed' => [
            'label' => 'Đang xử lý',
            'btn' => 'bg-[#f9e287]/60 text-[#221b00] border-[#f9e287]/40 hover:bg-[#f9e287]/70',
            'dot' => 'bg-[#6e5e0d]',
        ],
        'cancelled' => [
            'label' => 'Đã hủy',
            'btn' => 'bg-[#ffdad6]/60 text-[#93000a] border-[#ffdad6]/40 hover:bg-[#ffdad6]/70',
            'dot' => 'bg-[#ba1a1a]',
        ],
        'pending' => [
            'label' => 'Chờ xác nhận',
            'btn' => 'bg-[#e1e3e4] text-[#3d4a43] border-[#bccac1]/40 hover:bg-[#e7e8e9]',
            'dot' => 'bg-[#3d4a43]',
        ],
    ];

    $cur = $map[$val] ?? $map['pending'];
    $options = ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'];
@endphp

<div
    class="relative inline-block"
    x-data="{
        open: false,
        value: @js($val),
        submitOnChange: @js((bool) $submitOnChange),
        pick(v) {
            this.value = String(v ?? '');
            this.open = false;
            this.$refs.hidden.value = this.value;
            if (this.submitOnChange) {
                const form = this.$el.closest('form');
                if (form) {
                    form.dispatchEvent(new CustomEvent('admin-autosubmit', { bubbles: true }));
                }
            }
        }
    }"
    @keydown.escape.window="open = false"
>
    <input type="hidden" name="{{ $name }}" x-ref="hidden" value="{{ $val }}">

    <button
        type="button"
        x-ref="btn"
        @click="open = !open"
        class="flex items-center gap-2 px-3 py-1.5 rounded-full border text-xs font-bold transition-all {{ $cur['btn'] }} {{ $buttonClass }}"
        :aria-expanded="open"
    >
        <span class="w-1.5 h-1.5 rounded-full {{ $cur['dot'] }} {{ $val === 'completed' ? 'motion-safe:animate-pulse' : '' }}"></span>
        <span>{{ $cur['label'] }}</span>
        <span class="material-symbols-outlined text-sm text-[#6d7a72]">expand_more</span>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-120"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        @click.outside="open = false"
        class="absolute left-0 mt-2 z-[1100] min-w-[160px] overflow-auto [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden rounded-xl border border-[#191c1d]/15 bg-white shadow-xl shadow-black/10 ring-1 ring-black/5 py-2 {{ $menuClass }}"
        style="max-height: 260px;"
        role="listbox"
    >
        @foreach ($options as $opt)
            @php
                $info = $map[$opt] ?? $map['pending'];
                $isSel = $opt === $val;
            @endphp
            <button
                type="button"
                role="option"
                aria-selected="{{ $isSel ? 'true' : 'false' }}"
                @click="pick(@js($opt))"
                class="w-full flex items-center gap-3 px-4 py-2 text-left text-xs font-extrabold transition-colors {{ $isSel ? 'bg-[#f3f4f5]' : 'hover:bg-[#f3f4f5]/70' }}"
            >
                <span class="w-2 h-2 rounded-full {{ $info['dot'] }}"></span>
                <span class="text-[#191c1d]">{{ $info['label'] }}</span>
            </button>
        @endforeach
    </div>
</div>

