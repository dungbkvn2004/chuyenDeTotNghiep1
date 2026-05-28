@php
    $loginHero = 'https://lh3.googleusercontent.com/aida-public/AB6AXuDmNEU5XmoNkHnTW9SMNry2g0QH17uVerlQXbX26X4HsAZVO7unaTRYh6J3yVEv7-JlCP8oL8WK4c7cGrTz4Kb0muXiWiG28G3-ubgKAQ8EfbvX2mh7I78OQvsbpisrtIc6vIumuesFeg2Ko9Yu92Iz2Smd_tI-D-h0DXqhzv2QU_L64i_sWFmq0tEtfSWcPIg85l_b6h5K2Qk2YUnRGgUR1KDU_ziNiP5aiXx5r-vjHwMQoDB5aOzPoy5de9vSDTIRuyP3oTfTLp0';
@endphp

<x-guest-layout
    :hero-image="$loginHero"
    hero-subtitle="Chọn lựa những món đồ giấy và phụ kiện sáng tạo tinh tuyển cho góc làm việc của bạn."
    journal-line="The Curator's Journal • Vol 01"
    document-title="Đăng nhập"
>
    <div class="mb-8 text-center sm:mb-10 md:text-left">
        <h2 class="font-headline text-2xl font-bold tracking-tight text-[#191c1d] sm:text-3xl">Chào mừng quay lại</h2>
        <p class="mt-2 text-sm text-[#3f4943] sm:text-base">Đăng nhập để tiếp tục hành trình sáng tạo.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5 sm:space-y-6">
        @csrf

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="email">Email</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">alternate_email</span>
                </div>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] placeholder:text-[#6f7973] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4 sm:text-base"
                       placeholder="hello@curator.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <div class="flex items-center justify-between gap-2 px-1">
                <label class="text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="password">Mật khẩu</label>
                @if (Route::has('password.request'))
                    <a class="whitespace-nowrap text-[11px] font-semibold text-[#1b6b4f] transition-colors hover:underline" href="{{ route('password.request') }}">Quên mật khẩu?</a>
                @endif
            </div>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">lock</span>
                </div>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] placeholder:text-[#6f7973] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4 sm:text-base"
                       placeholder="••••••••">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center px-1">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 text-sm text-[#3f4943]">
                <input id="remember_me" type="checkbox" class="rounded border-[#bec9c2] text-[#1b6b4f] focus:ring-[#1b6b4f]/25" name="remember">
                Ghi nhớ đăng nhập
            </label>
        </div>

        <button
            type="submit"
            class="w-full rounded-full bg-gradient-to-r from-[#a7f3d0] to-[#1b6b4f] py-3.5 px-6 text-sm font-bold text-[#247156] shadow-[0px_4px_12px_rgba(27,107,79,0.15)] transition-all duration-300 hover:shadow-[0px_8px_20px_rgba(27,107,79,0.22)] active:scale-[0.98] sm:py-4 sm:text-base"
        >
            Đăng nhập
        </button>
    </form>

    <x-auth.social-divider label="Hoặc tiếp tục với" />

    <p class="mt-8 text-center text-sm text-[#3f4943] sm:mt-10">
        Chưa có tài khoản?
        <a class="font-bold text-[#1b6b4f] transition-colors hover:underline" href="{{ route('register') }}">Tạo tài khoản</a>
    </p>
</x-guest-layout>
