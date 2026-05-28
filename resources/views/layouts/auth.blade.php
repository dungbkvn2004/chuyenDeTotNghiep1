<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Linen & Mint' }} - {{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Be Vietnam Pro', sans-serif; background-color:#f8f9fa; }
            .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
            .material-symbols-outlined { font-variation-settings:'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        </style>
    </head>
    <body class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden text-[#191c1d] selection:bg-[#a7f3d0] selection:text-[#247156]">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-[#a6f2cf]/20 blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-[#f9e287]/20 blur-[120px] pointer-events-none"></div>

        <main class="w-full max-w-[1100px] grid md:grid-cols-2 bg-white rounded-xl shadow-[0px_20px_40px_rgba(27,107,79,0.06)] overflow-hidden relative z-10">
            <section class="hidden md:flex flex-col justify-between p-12 bg-[#a7f3d0]/30 relative overflow-hidden">
                <div class="relative z-10">
                    <h1 class="text-3xl font-headline font-bold text-emerald-900 tracking-tighter mb-4">Linen &amp; Mint</h1>
                    <p class="text-[#3f4943] font-medium max-w-xs leading-relaxed">
                        {{ $subtitle ?? 'Curating your digital desk with the finest paper goods and creative essentials.' }}
                    </p>
                </div>
                <div class="relative mt-12 mb-8">
                    <div class="w-full aspect-[4/5] rounded-xl overflow-hidden shadow-sm rotate-[-2deg] transition-transform hover:rotate-0 duration-500">
                        <img class="w-full h-full object-cover" src="{{ $image ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuDmNEU5XmoNkHnTW9SMNry2g0QH17uVerlQXbX26X4HsAZVO7unaTRYh6J3yVEv7-JlCP8oL8WK4c7cGrTz4Kb0muXiWiG28G3-ubgKAQ8EfbvX2mh7I78OQvsbpisrtIc6vIumuesFeg2Ko9Yu92Iz2Smd_tI-D-h0DXqhzv2QU_L64i_sWFmq0tEtfSWcPIg85l_b6h5K2Qk2YUnRGgUR1KDU_ziNiP5aiXx5r-vjHwMQoDB5aOzPoy5de9vSDTIRuyP3oTfTLp0' }}" alt="">
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-[#f6df84] rounded-lg -rotate-12 z-[-1] opacity-50"></div>
                </div>
                <div class="relative z-10">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-900/60">The Curator's Journal</span>
                </div>
            </section>

            <section class="flex flex-col justify-center p-8 md:p-16 bg-white">
                {{ $slot }}
            </section>
        </main>
    </body>
</html>

