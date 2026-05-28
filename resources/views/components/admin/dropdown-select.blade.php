@props([
    'name',
    'value' => null,
    'options' => [],
    'placeholder' => 'Select...',
    'submitOnChange' => false,
    'size' => 'md', // md|sm
    'buttonClass' => '',
    'menuClass' => '',
])

@php
    $val = $value ?? request($name);
    $opts = is_array($options) ? $options : [];
    $btnPad = $size === 'sm' ? 'px-3 py-2 text-xs rounded-xl' : 'px-4 py-2.5 text-sm rounded-xl';
    $menuPad = $size === 'sm' ? 'py-1' : 'py-1.5';

    $selected = null;
    foreach ($opts as $o) {
        $ov = (string) ($o['value'] ?? '');
        if ((string) $val === $ov) {
            $selected = $o;
            break;
        }
    }

    $label = $selected['label'] ?? $placeholder;
@endphp

<div
    class="relative"
    x-data="{
        open: false,
        value: @js((string) ($val ?? '')),
        label: @js((string) $label),
        submitOnChange: @js((bool) $submitOnChange),
        pick(v, l) {
            this.value = String(v ?? '');
            this.label = String(l ?? '');
            this.open = false;
            this.$refs.hidden.value = this.value;
            if (this.submitOnChange) {
                const form = this.$el.closest('form');
                if (form) {
                    // Use a custom event so JS can reliably AJAX-submit.
                    form.dispatchEvent(new CustomEvent('admin-autosubmit', { bubbles: true }));
                }
            }
        }
    }"
    @keydown.escape.window="open = false"
>
    <input type="hidden" name="{{ $name }}" x-ref="hidden" value="{{ (string) ($val ?? '') }}">

    <button
        type="button"
        class="flex w-full min-w-[180px] items-center justify-between gap-3 border-2 border-[#6ee7b7] bg-white shadow-sm transition hover:border-[#34d399] hover:bg-[#f8faf9] focus:outline-none focus:ring-2 focus:ring-[#6ee7b7]/40 {{ $btnPad }} {{ $buttonClass }}"
        x-ref="btn"
        @click="open = !open"
        :aria-expanded="open"
    >
        <span class="truncate font-bold text-[#191c1d]" x-text="label"></span>
        <span class="material-symbols-outlined text-[20px] text-[#6d7a72] transition-transform duration-200" :class="open ? 'rotate-180' : ''">expand_more</span>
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
        class="absolute left-0 right-0 mt-2 z-[1100] overflow-auto [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden rounded-lg border border-[#191c1d]/20 bg-white shadow-lg shadow-black/10 ring-1 ring-black/5 {{ $menuPad }} {{ $menuClass }}"
        style="max-height: 320px;"
        role="listbox"
    >
        @foreach ($opts as $o)
            @php
                $ov = (string) ($o['value'] ?? '');
                $ol = (string) ($o['label'] ?? '');
                $isSel = (string) ($val ?? '') === $ov;
            @endphp
            <button
                type="button"
                class="block w-full px-4 py-3 text-left text-sm font-bold transition-colors {{ $isSel ? 'bg-[#a7f3d0] text-[#00513a]' : 'text-[#191c1d] hover:bg-[#ecfdf5]' }}"
                @click="pick(@js($ov), @js($ol))"
                role="option"
                aria-selected="{{ $isSel ? 'true' : 'false' }}"
            >
                {{ $ol }}
            </button>
        @endforeach
    </div>
</div>

