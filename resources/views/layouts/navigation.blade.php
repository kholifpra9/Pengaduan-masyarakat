<nav x-data="{ open:false, ddPengaduan:false }" @keydown.escape="open=false; ddPengaduan=false"
     class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-3">
                        <img src="{{ asset('storage/asset/images/logo-cianjur.png') }}" alt="Logo Kabupaten Cianjur" class="h-10 w-auto">
                        <span class="hidden sm:block text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Pengaduan Cianjur
                        </span>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <div class="hidden sm:-my-px sm:ms-10 sm:flex sm:items-stretch sm:gap-1">
                    {{-- Dashboard --}}
                    @php
                        $isDash = request()->routeIs('dashboard');
                    @endphp
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-3 border-b-2 transition
                              {{ $isDash
                                  ? 'border-blue-600 text-gray-900 dark:text-gray-100'
                                  : 'border-transparent text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 hover:border-gray-300' }}">
                        Dashboard
                    </a>

                    {{-- Pengaduan (dropdown) --}}
                    @php
                        $isPengaduanAny = request()->routeIs('pengaduans.*');
                        $isBelum   = request()->routeIs('pengaduans.belum');
                        $isTinjau  = request()->routeIs('pengaduans.ditinjau');
                        $isSelesai = request()->routeIs('pengaduans.selesai');
                    @endphp

                    <div class="relative" x-data="{ open:false }" @mouseenter="open=true" @mouseleave="open=false">
                        <button type="button" @click="open=!open"
                                class="inline-flex items-center gap-1 h-full px-3 border-b-2 transition
                                       {{ $isPengaduanAny ? 'border-blue-600 text-gray-900 dark:text-gray-100'
                                                          : 'border-transparent text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 hover:border-gray-300' }}">
                            Pengaduan
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown Panel -->
                        <div x-cloak x-show="open"
                             x-transition
                             class="absolute z-40 mt-2 w-56 rounded-lg border border-gray-100 dark:border-gray-700
                                    bg-white dark:bg-gray-800 shadow-lg overflow-hidden">
                            <div class="py-1">
                                <a href="{{ route('pengaduans.index') }}"
                                   class="flex items-center justify-between px-4 py-2 text-sm
                                          {{ request()->routeIs('pengaduans.index')
                                                ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300'
                                                : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/60' }}">
                                    Semua
                                    @if (request()->routeIs('pengaduans.index'))
                                        <span class="inline-block w-2 h-2 rounded-full bg-blue-600"></span>
                                    @endif
                                </a>
                                <a href="{{ route('pengaduans.belum') }}"
                                   class="flex items-center justify-between px-4 py-2 text-sm
                                          {{ $isBelum
                                                ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300'
                                                : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/60' }}">
                                    Belum ditinjau
                                    @if ($isBelum)
                                        <span class="inline-block w-2 h-2 rounded-full bg-blue-600"></span>
                                    @endif
                                </a>
                                <a href="{{ route('pengaduans.ditinjau') }}"
                                   class="flex items-center justify-between px-4 py-2 text-sm
                                          {{ $isTinjau
                                                ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300'
                                                : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/60' }}">
                                    Ditinjau
                                    @if ($isTinjau)
                                        <span class="inline-block w-2 h-2 rounded-full bg-blue-600"></span>
                                    @endif
                                </a>
                                <a href="{{ route('pengaduans.selesai') }}"
                                   class="flex items-center justify-between px-4 py-2 text-sm
                                          {{ $isSelesai
                                                ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300'
                                                : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/60' }}">
                                    Selesai
                                    @if ($isSelesai)
                                        <span class="inline-block w-2 h-2 rounded-full bg-blue-600"></span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md
                                       text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800
                                       hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md
                               text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400
                               hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- Pengaduan (accordion) --}}
            @php
                $isPengaduanAny = request()->routeIs('pengaduans.*');
            @endphp
            <div x-data="{ openSub: {{ $isPengaduanAny ? 'true' : 'false' }} }" class="border-t border-gray-200 dark:border-gray-700">
                <button @click="openSub = !openSub"
                        class="w-full flex items-center justify-between px-4 py-3 text-left text-gray-700 dark:text-gray-200">
                    <span class="font-medium">Pengaduan</span>
                    <svg :class="{ 'rotate-180': openSub }" class="w-4 h-4 transition-transform" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="openSub" x-collapse>
                    <x-responsive-nav-link :href="route('pengaduans.index')" :active="request()->routeIs('pengaduans.index')">
                        Semua
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('pengaduans.belum')" :active="request()->routeIs('pengaduans.belum')">
                        Belum ditinjau
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('pengaduans.ditinjau')" :active="request()->routeIs('pengaduans.ditinjau')">
                        Ditinjau
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('pengaduans.selesai')" :active="request()->routeIs('pengaduans.selesai')">
                        Selesai
                    </x-responsive-nav-link>
                </div>
            </div>
        </div>

        <!-- Responsive Settings -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
