@php $admin = auth('web')->user(); @endphp
<nav class="fixed top-0 z-50 w-full bg-brand-navy border-b border-white/10">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
                        type="button"
                        class="inline-flex items-center p-2 text-sm text-white rounded-lg sm:hidden hover:bg-white/10 focus:outline-none">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"/>
                    </svg>
                </button>
                <a href="{{ route('home') }}" class="flex items-center space-x-2.5 ml-2">
                    <img src="{{ asset('img/logo/logo.png') }}" class="h-8 w-8 object-contain rounded" alt="Pathnity Logo" />
                    <span class="text-xl font-bold text-white">Pathnity <span class="text-xs font-medium text-brand-orange">Admin</span></span>
                </a>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="text-xs font-medium text-brand-sky hover:text-white hidden sm:inline">Lihat Situs &rarr;</a>
                <button type="button" class="flex text-sm rounded-full focus:ring-2 focus:ring-brand-orange"
                        aria-expanded="false" data-dropdown-toggle="dropdown-admin" data-dropdown-placement="bottom-end">
                    <img class="w-8 h-8 rounded-full object-cover border border-white/30" src="{{ $admin->avatar_url }}" alt="Admin">
                </button>
                <div class="z-50 hidden my-2 w-52 bg-white divide-y divide-slate-100 rounded-xl shadow-xl border border-slate-100" id="dropdown-admin">
                    <div class="px-4 py-3">
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $admin->full_name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $admin->email }}</p>
                    </div>
                    <ul class="py-1 text-sm text-slate-700">
                        <li><a href="{{ route('user.setting') }}" class="block px-4 py-2 hover:bg-slate-50">Pengaturan</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 font-medium">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<aside id="logo-sidebar"
       class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-brand-navy border-r border-white/10 sm:translate-x-0"
       aria-label="Sidebar">
    <div class="h-full px-3 pb-4 overflow-y-auto bg-brand-navy">
        <ul class="space-y-1.5 text-sm font-medium">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-orange text-white' : 'text-white/85 hover:bg-white/10' }}">
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.user.dashboard') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.user.*') || request()->routeIs('users.*') ? 'bg-brand-orange text-white' : 'text-white/85 hover:bg-white/10' }}">
                    <span>Users</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dashboard.organizer.organizer') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard.organizer.*') || request()->routeIs('organizer.*') ? 'bg-brand-orange text-white' : 'text-white/85 hover:bg-white/10' }}">
                    <span>Organizers</span>
                </a>
            </li>
            <li>
                <a href="{{ route('dashboard.vacancies') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard.vacancies*') || request()->routeIs('dashboard.detail-vacancy') || request()->routeIs('admin.vacancies.*') ? 'bg-brand-orange text-white' : 'text-white/85 hover:bg-white/10' }}">
                    <span>Vacancies</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-brand-orange text-white' : 'text-white/85 hover:bg-white/10' }}">
                    <span>Categories</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.types.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.types.*') ? 'bg-brand-orange text-white' : 'text-white/85 hover:bg-white/10' }}">
                    <span>Job Types</span>
                </a>
            </li>
            <li>
                <a href="{{ route('blogs.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('blogs.*') || request()->routeIs('dashboard.blog.*') ? 'bg-brand-orange text-white' : 'text-white/85 hover:bg-white/10' }}">
                    <span>Blogs</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
