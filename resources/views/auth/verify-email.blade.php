<x-guest-layout document-title="{{ __('Xác minh email') }}">
    <div class="mb-6 text-center md:text-left">
        <h2 class="font-headline text-2xl font-bold tracking-tight text-[#191c1d] sm:text-3xl">{{ __('Xác minh email') }}</h2>
        <p class="mt-3 text-sm leading-relaxed text-[#3f4943]">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 rounded-2xl border border-[#a7f3d0] bg-[#a7f3d0]/25 px-4 py-3 text-sm font-medium text-[#00513a]">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full rounded-full bg-gradient-to-r from-[#a7f3d0] to-[#1b6b4f] py-3.5 px-6 text-sm font-bold text-[#247156] shadow-[0px_4px_12px_rgba(27,107,79,0.15)] transition-all hover:shadow-[0px_8px_20px_rgba(27,107,79,0.2)] active:scale-[0.98] sm:w-auto">
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-center text-sm font-semibold text-[#3f4943] underline decoration-[#bec9c2] underline-offset-2 transition-colors hover:text-[#1b6b4f] sm:w-auto">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
