@php
    $registerHero = 'https://lh3.googleusercontent.com/aida-public/AB6AXuBtjjuJjFdk_tRKEVEnvhDgf7KJEfLHK35vZRpuDG3voJbUbT9MYukaLdui9K7LQOcCtknG5rTreD9wI-oYIqQJnpnWagZCAH5A2fszyFnBbqzWZVUUy40_pwz2NjQNOr14XJHyFBCG31SqOPriogYJ9RZxqRWCMPpSrNJnEXsPhDsJnleV_yAhIj8lf5KPuTUOb5FeP93iQTwfxNzXDIA3KF2PE6S0OtvuuIMkWdP2wsUV6dcCnX9BrCWtjKHdscKKGoFzeyOCFV4';
@endphp

<x-guest-layout
    :hero-image="$registerHero"
    hero-subtitle="Nâng tầm hành trình sáng tạo cùng cộng đồng yêu trải nghiệm viết và những lựa chọn tinh tuyển."
    journal-line="The Curator's Journal • Vol 02"
    document-title="Đăng ký"
>
    <div class="mb-8 text-center sm:mb-10 md:text-left">
        <h2 class="font-headline text-2xl font-bold tracking-tight text-[#191c1d] sm:text-3xl">Tạo tài khoản</h2>
        <p class="mt-2 text-sm text-[#3f4943] sm:text-base">Hành trình sáng tạo bắt đầu từ một trang giấy.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5 sm:space-y-6">
        @csrf

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="name">Họ và tên</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">person</span>
                </div>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] placeholder:text-[#6f7973] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4 sm:text-base"
                       placeholder="Evelyn Harper">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="email">Email</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">alternate_email</span>
                </div>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] placeholder:text-[#6f7973] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4 sm:text-base"
                       placeholder="hello@curator.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="password">Mật khẩu</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">lock</span>
                </div>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] placeholder:text-[#6f7973] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4 sm:text-base"
                       placeholder="••••••••">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="password_confirmation">Xác nhận mật khẩu</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">lock</span>
                </div>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] placeholder:text-[#6f7973] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4 sm:text-base"
                       placeholder="••••••••">
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-start gap-3 pt-1">
            <input
                id="terms"
                name="terms"
                type="checkbox"
                value="1"
                class="mt-1 rounded border-[#bec9c2] text-[#1b6b4f] focus:ring-[#1b6b4f]/25"
                @checked(old('terms'))
                required
            >
            <label for="terms" class="text-sm leading-relaxed text-[#3f4943]">
                Tôi đồng ý với
                <a href="#" class="font-semibold text-[#1b6b4f] hover:underline">Điều khoản dịch vụ</a>
                và
                <a href="#" class="font-semibold text-[#1b6b4f] hover:underline">Chính sách bảo mật</a>.
            </label>
        </div>
        <x-input-error :messages="$errors->get('terms')" class="-mt-2" />

        <button
            type="submit"
            class="w-full rounded-full bg-gradient-to-r from-[#a7f3d0] to-[#1b6b4f] py-3.5 px-6 text-sm font-bold text-[#247156] shadow-[0px_4px_12px_rgba(27,107,79,0.15)] transition-all duration-300 hover:shadow-[0px_8px_20px_rgba(27,107,79,0.22)] active:scale-[0.98] sm:py-4 sm:text-base"
        >
            Tạo tài khoản
        </button>
    </form>

    <x-auth.social-divider label="Hoặc đăng ký với" />

    <p class="mt-8 text-center text-sm text-[#3f4943] sm:mt-10">
        Đã có tài khoản?
        <a class="font-bold text-[#1b6b4f] transition-colors hover:underline" href="{{ route('login') }}">Đăng nhập</a>
    </p>
</x-guest-layout>
