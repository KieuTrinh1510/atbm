<section class="bg-white dark:bg-[#161615] p-6 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
    <header>
        <h2 class="text-2xl font-bold text-[#1b1b18] dark:text-[#EDEDEC]">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-[#706f6c] dark:text-[#A1A09A]">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="mb-6">
            <x-input-label for="name" :value="__('Name')" class="text-[#1b1b18] dark:text-[#EDEDEC]" />
            <x-text-input id="name" name="name" type="text" class="mt-2 block w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-lg bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC]" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="mb-6">
            <x-input-label for="email" :value="__('Email')" class="text-[#1b1b18] dark:text-[#EDEDEC]" />
            <div class="flex gap-2 items-center mt-2">
                <x-text-input id="email" name="email" type="email" class="flex-1 block px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-lg bg-white dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC]" :value="old('email', $user->email)" required autocomplete="username" data-current-email="{{ $user->email }}" />
                @if ($user->email_verified_at === null)
                    <span class="inline-block px-3 py-1 bg-[#fff2f2] dark:bg-[#1D0002] text-[#F53003] dark:text-[#FF4433] text-xs font-semibold rounded-lg whitespace-nowrap">Unverified</span>
                @else
                    <span class="inline-block px-3 py-1 bg-[#f0f9f0] dark:bg-[#0d2c0d] text-green-600 dark:text-green-400 text-xs font-semibold rounded-lg whitespace-nowrap">✓ Verified</span>
                @endif
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user->email_verified_at === null)
                <button type="button" id="verifyEmailBtn" class="mt-2 inline-block px-4 py-2 bg-[#1b1b18] dark:bg-white text-white dark:text-[#1b1b18] rounded-lg font-semibold hover:bg-[#333] dark:hover:bg-[#f0f0f0] transition-colors text-sm">
                    {{ __('Verify Email') }}
                </button>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-3 p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 text-sm rounded-lg font-medium">
                        ✓ {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif

                <!-- Verify Email Confirmation Modal -->
                <div id="verifyEmailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white dark:bg-[#161615] rounded-lg p-6 max-w-md w-full mx-4">
                        <h3 class="text-lg font-bold text-[#1b1b18] dark:text-[#EDEDEC] mb-3">
                            {{ __('Verify Your Email?') }}
                        </h3>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-6">
                            {{ __('We will send a verification link to:') }}
                        </p>
                        <p id="verifyEmailDisplay" class="text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] mb-6 p-3 bg-gray-50 dark:bg-[#0a0a0a] rounded-lg">{{ $user->email }}</p>
                        
                        <div class="flex gap-3">
                            <button type="button" id="cancelVerifyBtn" class="flex-1 px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] rounded-lg font-semibold hover:bg-gray-50 dark:hover:bg-[#0a0a0a] transition-colors">
                                {{ __('Cancel') }}
                            </button>
                            <button type="button" id="confirmVerifyBtn" class="flex-1 px-4 py-2 bg-[#1b1b18] dark:bg-white text-white dark:text-[#1b1b18] rounded-lg font-semibold hover:bg-[#333] dark:hover:bg-[#f0f0f0] transition-colors">
                                {{ __('Send Verification Link') }}
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Email Change Verification Modal -->
            <div id="emailChangeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-[#161615] rounded-lg p-6 max-w-md w-full mx-4">
                    <h3 class="text-lg font-bold text-[#1b1b18] dark:text-[#EDEDEC] mb-3">
                        {{ __('Verify New Email Address?') }}
                    </h3>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-6">
                        {{ __('We noticed you changed your email address. Would you like us to send a verification link to your new email?') }}
                    </p>
                    <p id="newEmailDisplay" class="text-sm font-semibold text-[#1b1b18] dark:text-[#EDEDEC] mb-6 p-3 bg-gray-50 dark:bg-[#0a0a0a] rounded-lg"></p>
                    
                    <div class="flex gap-3">
                        <button type="button" id="closeModalBtn" class="flex-1 px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] rounded-lg font-semibold hover:bg-gray-50 dark:hover:bg-[#0a0a0a] transition-colors">
                            {{ __('Skip') }}
                        </button>
                        <button type="button" id="confirmEmailBtn" class="flex-1 px-4 py-2 bg-[#F53003] dark:bg-[#FF4433] text-white rounded-lg font-semibold hover:bg-[#d42801] dark:hover:bg-[#ff3311] transition-colors">
                            {{ __('Send Verification') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button id="saveBtn">{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 dark:text-green-400 font-medium"
                >✓ {{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const currentEmail = emailInput.getAttribute('data-current-email');
            const emailChangeModal = document.getElementById('emailChangeModal');
            const verifyEmailModal = document.getElementById('verifyEmailModal');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const confirmEmailBtn = document.getElementById('confirmEmailBtn');
            const saveBtn = document.getElementById('saveBtn');
            const newEmailDisplay = document.getElementById('newEmailDisplay');
            const verifyEmailBtn = document.getElementById('verifyEmailBtn');
            const cancelVerifyBtn = document.getElementById('cancelVerifyBtn');
            const confirmVerifyBtn = document.getElementById('confirmVerifyBtn');
            let pendingEmail = null;

            // Email Change Modal
            closeModalBtn.addEventListener('click', function() {
                emailChangeModal.classList.add('hidden');
                pendingEmail = null;
            });

            saveBtn.addEventListener('click', function(e) {
                const newEmail = emailInput.value.trim();
                
                // Nếu email thay đổi và khác email hiện tại
                if (newEmail !== currentEmail && newEmail !== '') {
                    e.preventDefault();
                    pendingEmail = newEmail;
                    newEmailDisplay.textContent = newEmail;
                    emailChangeModal.classList.remove('hidden');
                    return false;
                }
            });

            confirmEmailBtn.addEventListener('click', function() {
                if (pendingEmail) {
                    // Gửi verification email tới email mới
                    fetch('{{ route("verification.send") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            'Content-Type': 'application/json',
                        }
                    }).then(() => {
                        emailChangeModal.classList.add('hidden');
                        // Submit form sau khi gửi verification
                        document.querySelector('form[method="post"][action="{{ route("profile.update") }}"]').submit();
                    }).catch(err => {
                        console.error('Error sending verification:', err);
                        // Vẫn submit form dù có lỗi
                        document.querySelector('form[method="post"][action="{{ route("profile.update") }}"]').submit();
                    });
                }
            });

            // Đóng modal khi click bên ngoài
            emailChangeModal.addEventListener('click', function(e) {
                if (e.target === emailChangeModal) {
                    emailChangeModal.classList.add('hidden');
                    pendingEmail = null;
                }
            });

            // Verify Email Modal
            if (verifyEmailBtn) {
                verifyEmailBtn.addEventListener('click', function() {
                    verifyEmailModal.classList.remove('hidden');
                });
            }

            if (cancelVerifyBtn) {
                cancelVerifyBtn.addEventListener('click', function() {
                    verifyEmailModal.classList.add('hidden');
                });
            }

            if (confirmVerifyBtn) {
                confirmVerifyBtn.addEventListener('click', function() {
                    // Submit send-verification form
                    document.getElementById('send-verification').submit();
                    verifyEmailModal.classList.add('hidden');
                });
            }

            // Đóng modal khi click bên ngoài
            if (verifyEmailModal) {
                verifyEmailModal.addEventListener('click', function(e) {
                    if (e.target === verifyEmailModal) {
                        verifyEmailModal.classList.add('hidden');
                    }
                });
            }
        });
    </script>

