<x-guest-layout document-title="{{ __('Quên mật khẩu') }}">
    <div class="mb-8 text-center md:text-left">
        <h2 class="font-headline text-2xl font-bold tracking-tight text-[#191c1d] sm:text-3xl">{{ __('Quên mật khẩu?') }}</h2>
        <p class="mt-2 text-sm leading-relaxed text-[#3f4943] sm:text-base">
            {{ __('Nhập email của bạn, chúng tôi sẽ gửi liên kết đặt lại mật khẩu.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="email">{{ __('Email') }}</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">alternate_email</span>
                </div>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4"
                >
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-center text-sm font-semibold text-[#1b6b4f] hover:underline sm:text-left" href="{{ route('login') }}">{{ __('Quay lại đăng nhập') }}</a>
            <button
                type="submit"
                class="w-full rounded-full bg-gradient-to-r from-[#a7f3d0] to-[#1b6b4f] py-3.5 px-6 text-sm font-bold text-[#247156] shadow-[0px_4px_12px_rgba(27,107,79,0.15)] transition-all hover:shadow-[0px_8px_20px_rgba(27,107,79,0.2)] active:scale-[0.98] sm:w-auto sm:min-w-[200px]"
            >
                {{ __('Gửi liên kết') }}
            </button>
        </div>
    </form>
</x-guest-layout>
