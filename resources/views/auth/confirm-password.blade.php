<x-guest-layout document-title="{{ __('Xác nhận mật khẩu') }}">
    <div class="mb-6 text-center md:text-left">
        <h2 class="font-headline text-2xl font-bold tracking-tight text-[#191c1d] sm:text-3xl">{{ __('Xác nhận mật khẩu') }}</h2>
        <p class="mt-2 text-sm text-[#3f4943]">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <div class="space-y-2">
            <label class="ml-1 text-xs font-bold uppercase tracking-[0.05em] text-[#3f4943]" for="password">{{ __('Password') }}</label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#6f7973]">
                    <span class="material-symbols-outlined text-[20px]">lock</span>
                </div>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="block w-full rounded-full border-none bg-[#e7e8e9] py-3.5 pl-11 pr-4 text-sm text-[#191c1d] transition-all focus:bg-[#e1e3e4] focus:outline-none focus:ring-0 focus:shadow-[0_0_0_2px_rgba(27,107,79,0.12)] sm:py-4">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="w-full rounded-full bg-gradient-to-r from-[#a7f3d0] to-[#1b6b4f] py-3.5 px-6 text-sm font-bold text-[#247156] shadow-[0px_4px_12px_rgba(27,107,79,0.15)] transition-all hover:shadow-[0px_8px_20px_rgba(27,107,79,0.2)] active:scale-[0.98] sm:py-4">
            {{ __('Confirm') }}
        </button>
    </form>
</x-guest-layout>
