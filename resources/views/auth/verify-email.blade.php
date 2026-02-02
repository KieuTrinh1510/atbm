<x-guest-layout>
    <div class="max-w-md mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-block p-3 bg-[#fff2f2] dark:bg-[#1D0002] rounded-full mb-4">
                <svg class="w-8 h-8 text-[#F53003] dark:text-[#FF4433]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-[#1b1b18] dark:text-[#EDEDEC] mb-2">
                {{ __('Verify Your Email') }}
            </h2>
            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                {{ __('Secure your account') }}
            </p>
        </div>

        <!-- Message -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
            <p class="text-sm text-blue-800 dark:text-blue-300">
                {{ __('Thanks for signing up! We\'ve sent a verification link to your email address. Click the link to verify your account and unlock all features.') }}
            </p>
        </div>

        <!-- Success Message -->
        @if (session('status') == 'verification-link-sent')
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 mb-6">
                <p class="text-sm text-green-700 dark:text-green-400 font-medium">
                    ✓ {{ __('A new verification link has been sent to your email address.') }}
                </p>
            </div>
        @endif

        <!-- Actions -->
        <div class="space-y-3 mb-6">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="w-full px-4 py-3 bg-[#F53003] dark:bg-[#FF4433] text-white rounded-lg font-semibold hover:bg-[#d42801] dark:hover:bg-[#ff3311] transition-colors">
                    {{ __('Resend Verification Email') }}
                </button>
            </form>

            <a href="{{ url('/dashboard') }}" class="block w-full px-4 py-3 border-2 border-[#1b1b18] dark:border-white text-[#1b1b18] dark:text-white text-center rounded-lg font-semibold hover:bg-[#1b1b18] dark:hover:bg-white hover:text-white dark:hover:text-[#1b1b18] transition-colors">
                {{ __('Skip for Now') }}
            </a>
        </div>

        <!-- Divider -->
        <div class="relative mb-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-[#e3e3e0] dark:border-[#3E3E3A]"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-white dark:bg-[#161615] text-[#706f6c] dark:text-[#A1A09A]">{{ __('or') }}</span>
            </div>
        </div>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full px-4 py-3 text-[#706f6c] dark:text-[#A1A09A] text-sm font-semibold hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">
                {{ __('Log Out') }}
            </button>
        </form>

        <!-- Footer Info -->
        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] text-center mt-6">
            {{ __('You can verify your email anytime in your profile settings.') }}
        </p>
    </div>
</x-guest-layout>
