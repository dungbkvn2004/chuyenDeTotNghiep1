<x-guest-layout document-title="{{ __('Đặt lại mật khẩu') }}">
    <div class="mb-8 text-center md:text-left">
        <h2 class="font-headline text-2xl font-bold tracking-tight text-[#191c1d] sm:text-3xl">{{ __('Đặt lại mật khẩu') }}</h2>
        <p class="mt-2 text-sm text-[#3f4943]">{{ __('Nhập mật khẩu mới cho tài khoản của bạn.') }}</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="email">{{ __('Email') }}</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">alternate_email</span>
                </div>
                <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="password">{{ __('Password') }}</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">lock</span>
                </div>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="password_confirmation">{{ __('Confirm Password') }}</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">lock</span>
                </div>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4">
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full rounded-full bg-gradient-to-r from-[#a7f3d0] to-[#1b6b4f] py-3.5 px-6 text-sm font-bold text-[#247156] shadow-[0px_4px_12px_rgba(27,107,79,0.15)] transition-all hover:shadow-[0px_8px_20px_rgba(27,107,79,0.2)] active:scale-[0.98] sm:py-4">
            {{ __('Reset Password') }}
        </button>
    </form>
</x-guest-layout>
