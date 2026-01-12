<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="flex items-center space-x-3">
                    <!-- Logo Image -->
                    <img src="{{ asset('images/1.png') }}" alt="Levictas" class="h-10 w-10 rounded-md">

                    <!-- Text -->
                    <div class="flex flex-col">
                        <span class="text-xl font-light text-[#2D3748]"
                            style="font-family: 'Playfair Display', serif;">Levictas</span>
                        <span class="text-xs text-gray-500">Spa & Wellness</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">

                @auth
                    <a href="{{ route('dashboard') }}"
                        class="text-sm font-medium text-gray-700 hover:text-[#8B7355]">
                        Dashboard
                    </a>
                    <a href="{{ route('staff.index') }}" class="text-sm font-medium text-gray-700 hover:text-[#8B7355]">Staff</a>
                    <a href="{{ route('profile.edit') }}"
               class="text-gray-600 dark:text-gray-300 hover:text-[#8B7355] dark:hover:text-white transition">
                <!-- User Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5.121 17.804A8 8 0 0112 15a8 8 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="text-sm font-medium text-gray-700 hover:text-red-600">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="text-sm font-medium text-gray-700 hover:text-[#8B7355]">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="px-4 py-2 text-sm font-medium text-white bg-[#8B7355] rounded-lg hover:bg-[#6F5430]">
                        Register
                    </a>
                @endauth
            </div>

            <!-- Mobile Button -->
            <div class="flex items-center md:hidden">
                <button id="mobile-menu-button"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-[#8B7355]">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden px-4 pb-4">
        <a href="/" class="block py-2 text-gray-700">Home</a>
        <a href="{{ route('staff.index') }}" class="block py-2 text-gray-700">Staff</a>
        <a href="{{ route('profile.edit') }}"
               class="text-gray-600 dark:text-gray-300 hover:text-gray-700 dark:hover:text-white transition">
                <!-- User Icon -->
                Profile
            </a>
        @auth
            <a href="{{ route('dashboard') }}"
                class="block py-2 text-gray-700">
                Dashboard
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="block w-full text-left py-2 text-red-600">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}"
                class="block py-2 text-gray-700">
                Login
            </a>

            <a href="{{ route('register') }}"
                class="block py-2 text-[#8B7355] font-semibold">
                Register
            </a>
        @endauth
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-button')
        .addEventListener('click', () => {
            document.getElementById('mobile-menu')
                .classList.toggle('hidden');
        });
</script>
