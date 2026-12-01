<nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-colors duration-200 {{ request()->is('/') ? 'bg-transparent' : 'bg-brand-navy shadow-lg' }}">
    <div class="max-w-7xl flex flex-wrap items-center justify-between mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
            <img src="{{ asset('img/logo/logo.png') }}" class="h-8 w-8 object-contain rounded" alt="Pathnity Logo" />
            <span class="self-center text-xl font-bold tracking-tight text-white">Pathnity</span>
        </a>

        <!-- Right Controls (Notifications + Avatar Dropdown + Mobile Hamburger) -->
        <div class="flex items-center md:order-2 gap-3">
            @auth('web')
                @php $webUser = auth('web')->user(); @endphp
                <a href="{{ route('notifications.index') }}"
                   class="relative p-2 text-white/90 hover:text-brand-orange rounded-lg hover:bg-white/10 transition"
                   title="Notifications">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if(($unreadNotificationsCount ?? 0) > 0)
                        <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-brand-orange rounded-full">
                            {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>

                <button type="button"
                    class="flex items-center gap-2 text-sm rounded-full focus:ring-2 focus:ring-brand-orange"
                    id="user-menu-button" aria-expanded="false" data-dropdown-toggle="user-dropdown"
                    data-dropdown-placement="bottom-end">
                    <span class="sr-only">Open user menu</span>
                    <img class="w-8 h-8 rounded-full object-cover border border-white/40" src="{{ $webUser->avatar_url }}" alt="user photo">
                </button>

                <div class="z-50 hidden my-2 w-56 text-base list-none bg-white divide-y divide-slate-100 rounded-xl shadow-xl border border-slate-100" id="user-dropdown">
                    <div class="px-4 py-3">
                        <span class="block text-sm font-semibold text-slate-900 truncate">{{ $webUser->full_name }}</span>
                        <span class="block text-xs text-slate-500 truncate">{{ $webUser->email }}</span>
                    </div>
                    <ul class="py-1.5 text-sm text-slate-700">
                        <li>
                            <a href="{{ route('profile.show', $webUser->id) }}" class="block px-4 py-2 hover:bg-brand-sky/40 hover:text-brand-navy">Profil Saya</a>
                        </li>
                        @if ((int) $webUser->role === 0)
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 font-medium text-brand-blue hover:bg-brand-sky/40">Admin Dashboard</a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('career.index') }}" class="block px-4 py-2 hover:bg-brand-sky/40 hover:text-brand-navy">Karier Saya</a>
                        </li>
                        <li>
                            <a href="{{ route('user.setting') }}" class="block px-4 py-2 hover:bg-brand-sky/40 hover:text-brand-navy">Pengaturan & Privasi</a>
                        </li>
                        <li class="border-t border-slate-100 mt-1 pt-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 font-medium">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @elseif(auth('organizer')->check())
                @php $org = auth('organizer')->user(); @endphp
                <a href="{{ route('notifications.index') }}"
                   class="relative p-2 text-white/90 hover:text-brand-orange rounded-lg hover:bg-white/10 transition"
                   title="Notifications">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if(($unreadNotificationsCount ?? 0) > 0)
                        <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-brand-orange rounded-full">
                            {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>

                <button type="button"
                    class="flex items-center gap-2 text-sm rounded-full focus:ring-2 focus:ring-brand-orange"
                    id="organizer-menu-button" aria-expanded="false" data-dropdown-toggle="organizer-dropdown"
                    data-dropdown-placement="bottom-end">
                    <span class="sr-only">Open organizer menu</span>
                    <img class="w-8 h-8 rounded-full object-cover border border-white/40" src="{{ $org->avatar_url }}" alt="organizer logo">
                </button>

                <div class="z-50 hidden my-2 w-56 text-base list-none bg-white divide-y divide-slate-100 rounded-xl shadow-xl border border-slate-100" id="organizer-dropdown">
                    <div class="px-4 py-3">
                        <span class="block text-sm font-semibold text-slate-900 truncate">{{ $org->organization_name }}</span>
                        <span class="block text-xs text-slate-500 truncate">{{ $org->email }}</span>
                    </div>
                    <ul class="py-1.5 text-sm text-slate-700">
                        <li>
                            <a href="{{ route('dashorg.index') }}" class="block px-4 py-2 font-medium text-brand-blue hover:bg-brand-sky/40">Dashboard Organizer</a>
                        </li>
                        <li>
                            <a href="{{ route('vacancies.create') }}" class="block px-4 py-2 hover:bg-brand-sky/40 hover:text-brand-navy">Buat Lowongan</a>
                        </li>
                        <li>
                            <a href="{{ route('organizer.setting') }}" class="block px-4 py-2 hover:bg-brand-sky/40 hover:text-brand-navy">Pengaturan & Privasi</a>
                        </li>
                        <li class="border-t border-slate-100 mt-1 pt-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 font-medium">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}"
                   class="px-4 py-2 text-sm font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark rounded-lg transition shadow-sm">
                    Login / Register
                </a>
            @endauth

            <button data-collapse-toggle="navbar-main-menu" type="button"
                class="inline-flex items-center p-2 w-9 h-9 justify-center text-sm text-white rounded-lg md:hidden hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/30"
                aria-controls="navbar-main-menu" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" fill="none" viewBox="0 0 17 14" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
        </div>

        <!-- Primary Navigation Links -->
        <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-main-menu">
            <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 rounded-lg bg-brand-navy/95 md:bg-transparent md:space-x-6 md:flex-row md:mt-0">
                <li>
                    <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">Home</x-nav-link>
                </li>
                <li>
                    <x-nav-link href="{{ route('search.vacancies') }}" :active="request()->routeIs('search*')">Search</x-nav-link>
                </li>
                @auth('web')
                    <li>
                        <x-nav-link href="{{ route('career.index') }}" :active="request()->routeIs('career.*')">Career</x-nav-link>
                    </li>
                @endauth
                @auth('organizer')
                    <li>
                        <x-nav-link href="{{ route('dashorg.index') }}" :active="request()->routeIs('dashorg.*') || request()->routeIs('vacancies.*')">Career</x-nav-link>
                    </li>
                @endauth
                @guest('web')
                    @guest('organizer')
                        <li>
                            <x-nav-link href="{{ route('login') }}" :active="false">Career</x-nav-link>
                        </li>
                    @endguest
                @endguest
                <li>
                    <x-nav-link href="{{ route('blogs.indexMainPage') }}" :active="request()->routeIs('blogs.*') || request()->routeIs('blog.*')">Blog</x-nav-link>
                </li>
                <li>
                    <x-nav-link href="{{ route('about') }}" :active="request()->routeIs('about')">About</x-nav-link>
                </li>
            </ul>
        </div>
    </div>
</nav>
