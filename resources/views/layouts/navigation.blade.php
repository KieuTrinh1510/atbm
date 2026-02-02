<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="/">
                    <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                </a>
            </div>


            <!-- ===== MENU ===== -->
            <div class="hidden sm:flex space-x-8">

                @auth

                    {{-- ================= USER ================= --}}
                    @if(auth()->user()->role === 'user')

                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                            Profile
                        </x-nav-link>

                    @endif


                    {{-- ================= ADMIN ================= --}}
                    @if(auth()->user()->role === 'admin')

                        {{-- 1 Dashboard --}}
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            Dashboard
                        </x-nav-link>

                        {{-- 2 Manage Users --}}
                        <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                            Manage Users
                        </x-nav-link>

                        {{-- 3 Total Accounts --}}
                        <x-nav-link :href="route('admin.stats')" :active="request()->routeIs('admin.stats')">
                            Total Accounts
                        </x-nav-link>

                    @endif

                @endauth

            </div>


            <!-- USER DROPDOWN -->
            @auth
            <div class="hidden sm:flex items-center">
                <x-dropdown align="right">

                    <x-slot name="trigger">
                        <button class="px-3 py-2 text-sm text-gray-600">
                            {{ Auth::user()->name }}
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        @if(auth()->user()->role === 'user')
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>

                    </x-slot>

                </x-dropdown>
            </div>
            @endauth

        </div>
    </div>
</nav>
