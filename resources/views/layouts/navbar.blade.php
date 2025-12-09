<nav class="bg-white shadow sticky top-0 z-50" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600 hover:text-indigo-500">
                    RentalApp
                </a>
            </div>

            <!-- Desktop Links -->
            <div class="hidden sm:flex sm:items-center sm:space-x-6">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 transition">Home</a>
                <a href="{{ route('properties.index') }}" class="text-gray-700 hover:text-indigo-600 transition">Properties</a>
                <a href="{{ route('landlords.index') }}" class="text-gray-700 hover:text-indigo-600 transition">Landlords</a>
                <a href="{{ route('tenants.index') }}" class="text-gray-700 hover:text-indigo-600 transition">Tenants</a>
                <a href="{{ route('payments.index') }}" class="text-gray-700 hover:text-indigo-600 transition">Payments</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-indigo-600 transition">About</a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-indigo-600 transition">Contact</a>
            </div>

            <!-- Auth Links / Profile -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4" x-data="{ open: false }">
                @guest
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600 transition">Login</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-500 transition">Register</a>
                @else
                    <div class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                            <span>{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="open" @click.away="open = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white shadow rounded-lg py-1"
                             style="display: none;">
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Dashboard</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>

            <!-- Mobile menu button -->
            <div class="sm:hidden flex items-center">
                <button @click="mobileOpen = !mobileOpen" class="text-gray-700 focus:outline-none">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileOpen" x-transition class="sm:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1 bg-white shadow-md">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Home</a>
            <a href="{{ route('properties.index') }}" class="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Properties</a>
            <a href="{{ route('landlords.index') }}" class="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Landlords</a>
            <a href="{{ route('tenants.index') }}" class="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Tenants</a>
            <a href="{{ route('payments.index') }}" class="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Payments</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">About</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Contact</a>

            @auth
            <div class="border-t border-gray-200 mt-2 pt-2">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-gray-700 hover:bg-gray-100">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </div>
</nav>
