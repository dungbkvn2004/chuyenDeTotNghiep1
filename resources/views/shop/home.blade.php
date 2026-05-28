@php
    $heroImg = 'https://lh3.googleusercontent.com/aida-public/AB6AXuAJnsOEig_mXa3N1i41os5oARwS1IpBQju5Kwoo6VkJTEsIjAbtmcThkpRWOmRK4lW7c-dwMWdy_daSp6ykYNOqBRiu__ckfUeQ2zvVPKD9t7Qhr2OUYO5rTvsOfszU75JDdfU1oijiEGdT2o_SO-Kd6vtpo54JVmeBVMLbMLphoT-GRgKddablYgEBjYPksXRwNOgmnLfF_jo-y3ao7Fzs7jyweC1wDoWaHJiEQsCkbxnCrLtEHLxuio_eYWO5JWW6tp_wRJua2WI';
    $categoryTiles = [
        ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB28tjoYCDF52dGDmmn3j2IzCEmPsPcB0FE_3W9skQ_MAE33u8PTaM4HumKK5HEggv9siSWysPz67G_jhQYlzP2eaczysbcJf1_96edijcOpw7myB82SDqNC665Y4XuFxS834WrOHyGgC8AGbapvM8QMAirVfkczdydbDTlwqlsJv3VR3IWLvwpC3r2FsEhlnIl3CSt-eCnZEoXcOV3ACxoI1_LIn7f7P86YSTsIpft6hcZpSOwxa_dmvreA5sm4b-zzW8sbMCdgUI', 'icon' => 'menu_book', 'label' => 'Notebooks'],
        ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD6Ss7j5aBCslcZpIerCEPxfq7FZfmwCgvHbDxNeaSx1V0z9ggbEm28gkf--9mycE0SIqgy7avslkDHjJcQ70W11VIoHe1H1PyLHJTse-VXZUqtQZ6UKQvvJUu_BjwyIcgoVuTaZ5goMzfzG0yb1g640uiTqyAfo5UodOOsn8ZuXx5De9fKTxmg6MUjpjNH6Eb_2nOYiLePwPx5ltV5florWOEAPZk24oxqvTYA9ZXbB5NmJU3P29HLt-PoA_ksgIlWOmdxFHYGtOw', 'icon' => 'edit', 'label' => 'Fine Pens'],
        ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCzPYqaY_B2qUsHmem5L72u2aWSX4GcH8Vs8ZCU_GZLyw7Cn2PFaqK9l3PMMyr5XxeK_EzJnDRjyKFWpukilG9E2ZkcjRhVD0S_aixyv-Ar23ukAhAvRov7b1Ynxij-cFBE9ZpholMoLemZYS_p8D3JNeDxYAKLebo-ONf77Zw4cVYPdsKanOu2w0HP9_JNR07LmhZ8eHMGOy1ylVUEKfQAHz21asOO_h4ZbccXrgVCpVi4dPxNiJngtwSwEmQ7J_GM0qVLNCegvRc', 'icon' => 'event', 'label' => 'Planners'],
        ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB0Dc-YCsNTWl7dHwYzCVG9p_RrsXiMZ-i74ZzWcdz7-pyBijEAZCWmwYV-VUrGTuaxTB1Yu6MFkLfg-p_ZzTHmiDDorFC0d3yumvEUvkinmhrKnbMJgGi0Gl0uv-xTtkW6b97M8DaYhLH1w5_RjooSoeHfQcft2JKzF4DzpLExo-0TnH0wrSkth23jJGvW8KGOykIUsOfwtNSk4cRa9FDim-nlfqSTZ8Wps58o5n6D7PLREitFTPvflV_HB-XkKt2JrsDB4y1CZJk', 'icon' => 'palette', 'label' => 'Art Tools'],
    ];
    $newsletterBg = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBkokv_paf7AJkK9BivUcYblYWdo0Ik04LlHcgbJqBOEb92OIb8Ept54N_tKkPk3mLGLr4WiU9rhm3OC67mozf76PG9jm3iKhkkYUK-p5n1-hu0hRh204QNo-gtPfp_KCV1-FLn_fWXkcingnHBtT9nXLAT8-97QYyusUcAjzdBrzR5ZCHUZLDYiN41WmcLEWDOiTr3ezJFuGWVt_2T3fLgrh8II6h590XUT0KRrVfKc1-2C6k1gF1DgY8F0A53sAHLMHfawHiPJ9I';
    $cats = $categories->values();
@endphp

<x-layouts.shop title="Trang chủ">
    {{-- Hero --}}
    <section class="mx-auto max-w-screen-2xl px-4 pb-16 pt-8 sm:px-6 sm:pb-24 sm:pt-12 lg:px-8">
        <div class="relative flex min-h-[28rem] w-full flex-col overflow-hidden rounded-xl bg-gradient-to-br from-[#a7f3d0] via-[#f8f9fa] to-[#f6df84] lg:h-[36rem] lg:min-h-0 lg:flex-row lg:items-center">
            <div class="pointer-events-none absolute inset-0 bg-white/10 opacity-40 mix-blend-overlay"></div>

            <div class="relative z-10 max-w-2xl px-6 py-10 sm:px-10 lg:px-16 xl:px-20 motion-safe:animate-shop-fade-up">
                <span class="mb-4 block text-xs font-bold uppercase tracking-[0.2em] text-[#1b6b4f] sm:mb-6 sm:text-sm">Phiên bản giới hạn 2024</span>
                <h1 class="font-headline text-4xl font-extrabold leading-tight text-[#191c1d] sm:text-5xl lg:text-6xl">
                    Gói ghém suy nghĩ thành
                    <span class="font-display-italic text-[#1b6b4f]">Heirlooms.</span>
                </h1>
                <p class="mb-8 mt-6 max-w-xl text-base leading-relaxed text-[#3f4943] sm:mb-10 sm:text-lg">
                    Trải nghiệm cảm giác chạm của giấy Nhật cao cấp và chất liệu thủ công. Bộ sưu tập dành cho những người yêu sự tinh tế.
                </p>
                <div class="flex flex-col gap-3 sm:flex-row sm:gap-4">
                    <a href="{{ route('home', ['min_price' => 1]) }}" class="inline-flex items-center justify-center rounded-full bg-[#1b6b4f] px-8 py-3.5 text-center text-sm font-semibold text-white shadow-lg shadow-[#1b6b4f]/20 transition-all duration-300 hover:scale-[1.03] active:scale-[0.98] sm:px-10 sm:py-4">
                        Khám phá bộ sưu tập
                    </a>
                    <a href="{{ route('home', ['category_id' => $cats->first()?->id]) }}" class="inline-flex items-center justify-center rounded-full border border-[#1b6b4f]/20 bg-white px-8 py-3.5 text-center text-sm font-semibold text-[#1b6b4f] shadow-sm transition-all duration-300 hover:bg-[#a7f3d0]/40 sm:px-10 sm:py-4">
                        Câu chuyện của chúng tôi
                    </a>
                </div>
            </div>

            <div class="relative z-0 mt-4 h-64 w-full shrink-0 px-4 sm:h-80 lg:absolute lg:right-[-4%] lg:top-[8%] lg:mt-0 lg:h-[118%] lg:w-1/2 lg:max-w-none lg:px-0">
                <img
                    src="{{ $heroImg }}"
                    alt=""
                    class="h-full w-full rounded-xl object-cover shadow-2xl motion-safe:lg:animate-shop-hero-img"
                    loading="eager"
                    decoding="async"
                >
            </div>
        </div>
    </section>

    {{-- Curated Essentials --}}
    <section class="mx-auto max-w-screen-2xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="mx-auto mb-10 max-w-xl text-center sm:mb-12 motion-safe:animate-shop-fade-up motion-safe:[animation-delay:80ms]">
            <h2 class="font-headline text-3xl font-bold text-[#191c1d] sm:text-4xl">Tinh tuyển mỗi ngày</h2>
            <p class="mt-3 text-[#3f4943] sm:mt-4">Chọn lựa cân bằng giữa công năng, độ bền và vẻ đẹp tinh tế.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 sm:gap-8 lg:grid-cols-4">
            @foreach ($categoryTiles as $idx => $tile)
                @php
                    $cat = $cats->get($idx);
                    $href = $cat ? route('home', ['category_id' => $cat->id]) : route('home');
                @endphp
                <a
                    href="{{ $href }}"
                    class="group relative aspect-square overflow-hidden rounded-xl bg-[#f3f4f5] shadow-sm transition-all duration-500 motion-safe:hover:-translate-y-1 motion-safe:hover:shadow-2xl motion-safe:animate-shop-fade-up"
                    style="animation-delay: {{ 100 + $idx * 90 }}ms"
                >
                    <img
                        src="{{ $tile['img'] }}"
                        alt=""
                        class="h-full w-full object-cover opacity-90 transition-transform duration-700 motion-safe:group-hover:scale-110"
                        loading="lazy"
                        decoding="async"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 left-6 text-white sm:bottom-8 sm:left-8">
                        <span class="material-symbols-outlined mb-1 block text-2xl sm:mb-2 sm:text-3xl" style="font-variation-settings:'FILL' 1;">{{ $tile['icon'] }}</span>
                        <h3 class="text-lg font-bold sm:text-xl">{{ $cat->name ?? $tile['label'] }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Editor's Choice --}}
    <section class="bg-[#f3f4f5] px-4 py-20 sm:px-6 sm:py-28 lg:px-8">
        <div class="mx-auto max-w-screen-2xl">
            <div class="mb-10 flex flex-col justify-between gap-6 sm:mb-16 md:flex-row md:items-end">
                <div class="motion-safe:animate-shop-fade-up">
            <h2 class="font-headline text-3xl font-bold text-[#191c1d] sm:text-4xl">Gợi ý từ biên tập</h2>
            <p class="mt-2 text-[#3f4943]">Những món tụi mình đang dùng mỗi ngày.</p>
                </div>
                <a class="inline-flex items-center gap-2 font-bold text-[#1b6b4f] transition-all hover:gap-3 hover:underline motion-safe:animate-shop-fade-up" href="{{ $categories->isNotEmpty() ? route('home', ['category_id' => $categories->first()->id]) : route('home', ['min_price' => 1]) }}">
            Xem toàn bộ sản phẩm
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($editorChoice as $i => $p)
                    <article
                        class="group motion-safe:animate-shop-fade-up"
                        style="animation-delay: {{ 60 + $i * 70 }}ms"
                    >
                        <div class="relative mb-4 aspect-[4/5] overflow-hidden rounded-lg bg-white shadow-sm transition-all duration-500 motion-safe:group-hover:-translate-y-2 motion-safe:group-hover:shadow-[0px_20px_40px_rgba(27,107,79,0.06)]">
                            <img
                                src="{{ $p->image_url }}"
                                alt=""
                                class="h-full w-full object-cover mix-blend-multiply transition-transform duration-700 motion-safe:group-hover:scale-105"
                                loading="lazy"
                                decoding="async"
                            >
                            @auth
                                <div class="absolute bottom-4 left-4 right-4 translate-y-14 opacity-0 transition-all duration-300 motion-safe:group-hover:translate-y-0 motion-safe:group-hover:opacity-100">
                                    <button
                                        type="button"
                                        @click.stop="window.shopAddToCart({{ $p->id }}, 1)"
                                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#1b6b4f] py-3 text-sm font-semibold text-white transition-colors hover:bg-[#14503a]"
                                        @disabled($p->quantity === 0)
                                    >
                                        <span class="material-symbols-outlined text-base">add</span>
                                        Thêm nhanh
                                    </button>
                                </div>
                            @else
                                <div class="absolute bottom-4 left-4 right-4 translate-y-14 opacity-0 transition-all duration-300 motion-safe:group-hover:translate-y-0 motion-safe:group-hover:opacity-100">
                                    <a href="{{ route('login') }}" class="flex w-full items-center justify-center gap-2 rounded-full bg-[#1b6b4f] py-3 text-sm font-semibold text-white">Đăng nhập để mua</a>
                                </div>
                            @endauth
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('products.show', $p) }}" class="font-headline text-base font-bold text-[#191c1d] transition-colors hover:text-[#1b6b4f] sm:text-lg">{{ $p->name }}</a>
                                <p class="mt-1 line-clamp-2 text-sm text-[#3f4943]">{{ $p->category?->name }}{{ $p->description ? ' • ' . \Illuminate\Support\Str::limit(strip_tags($p->description), 42) : '' }}</p>
                            </div>
                            <span class="shrink-0 font-bold text-[#1b6b4f]">{{ format_vnd($p->price) }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Newsletter --}}
    <section class="mx-auto max-w-screen-2xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
        <div class="relative overflow-hidden rounded-xl bg-emerald-900 py-16 text-center sm:py-24">
            <img
                src="{{ $newsletterBg }}"
                alt=""
                class="absolute inset-0 h-full w-full object-cover opacity-20"
                loading="lazy"
                decoding="async"
            >
            <div class="relative z-10 mx-auto max-w-2xl px-4 motion-safe:animate-shop-fade-up">
                <h2 class="font-headline text-3xl font-bold text-white sm:text-4xl md:text-5xl">Tham gia Desk Society</h2>
                <p class="mb-8 mt-4 text-base text-emerald-100/85 sm:mb-10 sm:text-lg">
                    Nhận bản tin về nghệ thuật viết, quyền truy cập sớm sản phẩm giới hạn và cảm hứng setup góc làm việc.
                </p>
                <form method="POST" action="{{ route('newsletter.subscribe') }}" class="mx-auto flex max-w-md flex-col gap-3 sm:flex-row sm:gap-4">
                    @csrf
                    <input
                        name="email"
                        type="email"
                        required
                        placeholder="Nhập email của bạn"
                        class="min-h-[3rem] flex-1 rounded-full border border-white/25 bg-white/10 px-6 py-3 text-white placeholder:text-emerald-100/50 backdrop-blur-md focus:border-white/40 focus:outline-none focus:ring-2 focus:ring-[#a7f3d0]"
                    >
                    <button type="submit" class="rounded-full bg-[#f6df84] px-8 py-3 font-bold text-[#534600] transition-transform hover:scale-[1.03] active:scale-[0.98]">
                        Đăng ký
                    </button>
                </form>
                <p class="mt-6 text-[10px] font-bold uppercase tracking-widest text-emerald-200/60">Không spam, chỉ chia sẻ cảm hứng. Có thể hủy bất kỳ lúc nào.</p>
            </div>
        </div>
    </section>
</x-layouts.shop>
