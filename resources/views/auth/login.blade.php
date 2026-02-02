<x-guest-layout>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Countdown khi bị khóa --}}
    @if(session('seconds'))
        <div id="countdownBox" class="mb-4 text-red-600 font-bold">
            Thử lại sau:
            <span id="timer">{{ session('seconds') }}</span>s
        </div>
    @endif


    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required autofocus />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                type="password"
                name="password"
                required />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember -->
        <div class="block mt-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="remember"
                    class="rounded border-gray-300">
                <span class="ms-2 text-sm text-gray-600">Remember me</span>
            </label>
        </div>

        <!-- Button -->
        <!-- <div class="flex items-center justify-end mt-4">
            <x-primary-button id="loginBtn">
                Log in
            </x-primary-button>
        </div> -->
        <!-- Button + Forgot password -->
<div class="flex items-center justify-between mt-4">

    <a href="{{ route('password.request') }}"
       class="underline text-sm text-gray-600 hover:text-gray-900">
        Quên mật khẩu?
    </a>

    <x-primary-button id="loginBtn">
        Log in
    </x-primary-button>

</div>

    </form>


    {{-- 🔥 SCRIPT COUNTDOWN --}}
    @if(session('seconds'))
    <script>
        let time = {{ session('seconds') }};
        const timer = document.getElementById('timer');
        const btn = document.getElementById('loginBtn');

        btn.disabled = true;

        const interval = setInterval(() => {
            time--;
            timer.innerText = time;

            if (time <= 0) {
                clearInterval(interval);
                btn.disabled = false;
                document.getElementById('countdownBox').style.display = "none";
            }
        }, 1000);
    </script>
    @endif

</x-guest-layout>

