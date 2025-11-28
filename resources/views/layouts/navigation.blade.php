<nav x-data="{ open: false }" class="bg-white border-2 border-black shadow-[4px_4px_0_#000] transform transition-all duration-300 hover:shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-xl lg:text-2xl font-extrabold text-[#111] hover:text-blue-600 transition-colors duration-200 transform hover:scale-105">
                        📦 Inventaris Obat
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                        Dashboard
                    </x-nav-link>

                    @if(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                            Kelola User
                        </x-nav-link>

                        <x-nav-link :href="route('admin.kategoris.index')" :active="request()->routeIs('admin.kategoris.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                            Kelola Kategori
                        </x-nav-link>

                        <x-nav-link :href="route('admin.laporan.index')" :active="request()->routeIs('admin.laporan.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                            Laporan
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('petugas.items.index')" :active="request()->routeIs('petugas.items.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                        Data Item
                    </x-nav-link>

                    <x-nav-link :href="route('petugas.barang-masuk.index')" :active="request()->routeIs('petugas.barang-masuk.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                        Barang Masuk
                    </x-nav-link>

                    <x-nav-link :href="route('petugas.barang-keluar.index')" :active="request()->routeIs('petugas.barang-keluar.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                        Barang Keluar
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border-2 border-black rounded-lg text-sm leading-4 font-bold text-[#111] bg-white shadow-[2px_2px_0_#000] hover:text-blue-600 focus:outline-none transition ease-in-out duration-150 transform hover:scale-105">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 text-xs text-gray-400">
                            {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Petugas' }}
                        </div>
                        <x-dropdown-link :href="route('profile.edit')" class="transform transition-all duration-200 hover:scale-105">
                            Profile
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();" class="transform transition-all duration-200 hover:scale-105">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg border-2 border-black shadow-[2px_2px_0_#000] text-gray-800 hover:text-blue-600 hover:bg-blue-50 focus:outline-none transition duration-300 ease-in-out transform hover:scale-110 hover:rotate-6">
                    <svg class="h-6 w-6 transition-transform duration-300" :class="{'rotate-90': open}" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden transform transition-all duration-300 ease-in-out">
        <div class="pt-2 pb-3 space-y-1 bg-gradient-to-r from-blue-50 to-green-50 rounded-b-xl border-b-2 border-l-2 border-r-2 border-black shadow-[4px_4px_0_#000]">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                Dashboard
            </x-responsive-nav-link>

            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                    Kelola User
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('admin.kategoris.index')" :active="request()->routeIs('admin.kategoris.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                    Kelola Kategori
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('admin.laporan.index')" :active="request()->routeIs('admin.laporan.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                    Laporan
                </x-responsive-nav-link>
            @endif

            <x-responsive-nav-link :href="route('petugas.items.index')" :active="request()->routeIs('petugas.items.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                Data Item
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('petugas.barang-masuk.index')" :active="request()->routeIs('petugas.barang-masuk.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                Barang Masuk
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('petugas.barang-keluar.index')" :active="request()->routeIs('petugas.barang-keluar.*')" class="transform transition-all duration-200 hover:scale-105 hover:shadow-md">
                Barang Keluar
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 bg-indigo-100 shadow-inner">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="transform transition-all duration-200 hover:scale-105">
                    Profile
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="transform transition-all duration-200 hover:scale-105">
                        Logout
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
</nav>
