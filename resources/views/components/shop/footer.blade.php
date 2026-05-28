@props([])

<footer class="mt-16 w-full rounded-t-[2.5rem] bg-emerald-50 sm:mt-20 sm:rounded-t-[3rem]">
    <div class="mx-auto flex w-full max-w-screen-2xl flex-col items-center gap-8 px-6 py-12 text-sm tracking-wide sm:px-12 sm:py-16 md:flex-row md:justify-between md:items-start">
        <div class="flex flex-col items-center gap-4 md:items-start">
            <span class="font-headline text-xl font-bold text-emerald-900">The Curator's Desk</span>
            <p class="max-w-xs text-center text-stone-500 md:text-left">© {{ date('Y') }} The Curator's Desk. Dành cho những tâm hồn sáng tạo.</p>
        </div>

        <div class="flex flex-wrap justify-center gap-x-8 gap-y-3">
            <a class="text-stone-500 transition-colors hover:text-emerald-700" href="#">Chính sách bảo mật</a>
            <a class="text-stone-500 transition-colors hover:text-emerald-700" href="#">Điều khoản dịch vụ</a>
            <a class="text-stone-500 transition-colors hover:text-emerald-700" href="#">Vận chuyển &amp; Đổi trả</a>
            <a class="text-stone-500 transition-colors hover:text-emerald-700" href="#">Liên hệ</a>
            <a class="text-stone-500 transition-colors hover:text-emerald-700" href="#">Bán sỉ</a>
            <a class="text-stone-500 transition-colors hover:text-emerald-700" href="{{ route('sitemap.page') }}">Sơ đồ website</a>
            <a class="text-stone-500 transition-colors hover:text-emerald-700" href="{{ route('sitemap.xml') }}">Sitemap XML</a>
        </div>

        <div class="flex gap-2">
            <a class="rounded-full p-2 text-emerald-800 transition-opacity hover:opacity-70" href="#" aria-label="Share">
                <span class="material-symbols-outlined">share</span>
            </a>
            <a class="rounded-full p-2 text-emerald-800 transition-opacity hover:opacity-70" href="#" aria-label="Favorite">
                <span class="material-symbols-outlined">favorite</span>
            </a>
        </div>
    </div>
</footer>
