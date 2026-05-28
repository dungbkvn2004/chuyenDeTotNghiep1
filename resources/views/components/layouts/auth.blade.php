@props([
    'image' => null,
    'subtitle' => null,
    'journalLine' => null,
    'documentTitle' => null,
])

@php
    $defaultLoginImage = 'https://lh3.googleusercontent.com/aida-public/AB6AXuDmNEU5XmoNkHnTW9SMNry2g0QH17uVerlQXbX26X4HsAZVO7unaTRYh6J3yVEv7-JlCP8oL8WK4c7cGrTz4Kb0muXiWiG28G3-ubgKAQ8EfbvX2mh7I78OQvsbpisrtIc6vIumuesFeg2Ko9Yu92Iz2Smd_tI-D-h0DXqhzv2QU_L64i_sWFmq0tEtfSWcPIg85l_b6h5K2Qk2YUnRGgUR1KDU_ziNiP5aiXx5r-vjHwMQoDB5aOzPoy5de9vSDTIRuyP3oTfTLp0';
    $defaultSubtitle = 'Curating your digital desk with the finest paper goods and creative essentials.';
    $defaultJournal = "The Curator's Journal • Vol 01";
    $heroImg = $image ?? $defaultLoginImage;
    $heroSub = $subtitle ?? $defaultSubtitle;
    $heroJournal = $journalLine ?? $defaultJournal;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $documentTitle ? $documentTitle.' — ' : '' }}Linen &amp; Mint — {{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Be Vietnam Pro', sans-serif; background-color: #f8f9fa; }
            .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        </style>
    </head>
    <body class="min-h-screen min-h-[100dvh] overflow-x-hidden overflow-y-auto text-[#191c1d] selection:bg-[#a7f3d0] selection:text-[#247156]">
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -left-[10%] -top-[10%] h-[40%] w-[40%] rounded-full bg-[#a6f2cf]/20 blur-[120px] motion-safe:animate-auth-blob"></div>
            <div class="absolute -bottom-[10%] -right-[10%] h-[40%] w-[40%] rounded-full bg-[#f9e287]/20 blur-[120px] motion-safe:animate-auth-blob [animation-delay:-6s]"></div>
        </div>

        <div class="relative z-10 flex min-h-screen min-h-[100dvh] flex-col">
            <div class="flex w-full flex-1 flex-col items-center justify-start px-4 py-8 sm:px-6 sm:py-10 md:justify-center md:py-12">
                <main class="w-full max-w-[1100px] overflow-hidden rounded-2xl bg-white shadow-[0px_20px_40px_rgba(27,107,79,0.06)] motion-safe:animate-auth-card-enter md:rounded-3xl">
                    {{-- Mobile: hero + ảnh (stack), cuộn được --}}
                    <div class="border-b border-[#e1e3e4]/80 bg-[#a7f3d0]/30 px-5 pb-6 pt-5 md:hidden">
                        <h1 class="font-headline text-2xl font-bold tracking-tighter text-emerald-900 sm:text-3xl">Linen &amp; Mint</h1>
                        <p class="mt-2 max-w-md text-sm font-medium leading-relaxed text-[#3f4943]">{{ $heroSub }}</p>
                        <div class="relative mt-5">
                            <div class="aspect-[16/10] w-full overflow-hidden rounded-xl shadow-sm">
                                <img
                                    src="{{ $heroImg }}"
                                    alt=""
                                    class="h-full w-full object-cover"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>
                            <div class="absolute -bottom-3 -right-3 h-20 w-20 rounded-lg bg-[#f6df84] opacity-50 sm:h-24 sm:w-24 -rotate-12 -z-10" aria-hidden="true"></div>
                        </div>
                        <p class="mt-4 text-[10px] font-bold uppercase tracking-widest text-[#00513a]/60">{{ $heroJournal }}</p>
                    </div>

                    <div class="grid md:grid-cols-2 md:items-stretch">
                        {{-- Desktop: cột trái --}}
                        <section class="relative hidden flex-col justify-between overflow-hidden bg-[#a7f3d0]/30 p-8 lg:p-12 md:flex">
                            <div class="relative z-10">
                                <h1 class="font-headline text-3xl font-bold tracking-tighter text-emerald-900">Linen &amp; Mint</h1>
                                <p class="mt-4 max-w-xs font-medium leading-relaxed text-[#3f4943]">{{ $heroSub }}</p>
                            </div>
                            <div class="relative my-8 lg:my-10">
                                <div class="group relative w-full">
                                    <div class="aspect-[4/5] w-full rotate-[-2deg] overflow-hidden rounded-xl shadow-sm transition-transform duration-500 ease-out group-hover:rotate-0">
                                        <img
                                            src="{{ $heroImg }}"
                                            alt=""
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </div>
                                    <div class="absolute -bottom-6 -right-6 -z-10 h-32 w-32 rounded-lg bg-[#f6df84] opacity-50 -rotate-12" aria-hidden="true"></div>
                                </div>
                            </div>
                            <div class="relative z-10">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#00513a]/60">{{ $heroJournal }}</span>
                            </div>
                        </section>

                        {{-- Form --}}
                        <section class="flex flex-col justify-center bg-white px-5 py-8 sm:px-8 sm:py-10 md:px-10 md:py-12 lg:px-14 lg:py-16">
                            <div class="motion-safe:animate-auth-form-enter">
                                {{ $slot }}
                            </div>
                        </section>
                    </div>
                </main>
            </div>

            <footer class="relative z-10 shrink-0 px-4 pb-8 pt-2 text-center sm:pb-10">
                <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[10px] font-bold uppercase tracking-widest text-[#bec9c2]">
                    <a href="#" class="transition-colors hover:text-[#1b6b4f]">{{ __('Quyền riêng tư') }}</a>
                    <a href="#" class="transition-colors hover:text-[#1b6b4f]">{{ __('Điều khoản') }}</a>
                    <a href="#" class="transition-colors hover:text-[#1b6b4f]">{{ __('Hỗ trợ') }}</a>
                </div>
                <p class="mt-3 text-[8px] uppercase tracking-[0.2em] text-[#3f4943]/40">© {{ date('Y') }} Linen &amp; Mint Curator Collective</p>
            </footer>
        </div>
    </body>
</html>
