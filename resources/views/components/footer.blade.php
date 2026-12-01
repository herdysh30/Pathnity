<footer class="bg-brand-navy text-white mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
            <div>
                <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-3">
                    <img class="h-10 w-10 object-contain rounded bg-white/10 p-1" src="{{ asset('img/logo/logo.png') }}" alt="Pathnity Logo">
                    <span class="text-xl font-bold tracking-tight">Pathnity</span>
                </a>
                <p class="text-sm text-brand-sky/90 leading-relaxed max-w-xs">
                    Platform penghubung talenta profesional dan relawan dengan perusahaan maupun instansi terpercaya di seluruh Indonesia.
                </p>
            </div>

            <div class="flex flex-col space-y-2 text-sm">
                <h3 class="font-semibold text-white uppercase tracking-wider text-xs mb-1">Navigasi</h3>
                <a href="{{ route('search.vacancies') }}" class="text-brand-sky/80 hover:text-brand-orange transition">Cari Lowongan & Volunteer</a>
                <a href="{{ route('blogs.indexMainPage') }}" class="text-brand-sky/80 hover:text-brand-orange transition">Artikel & Tips Karier</a>
                <a href="{{ route('about') }}" class="text-brand-sky/80 hover:text-brand-orange transition">Tentang Kami</a>
                <a href="{{ route('terms') }}" class="text-brand-sky/80 hover:text-brand-orange transition">Syarat & Privasi</a>
            </div>

            <div>
                <h3 class="font-semibold text-white uppercase tracking-wider text-xs mb-3">Ikuti Kami</h3>
                <div class="flex items-center space-x-3">
                    <a href="#" class="p-2 rounded-lg bg-white/10 hover:bg-brand-orange transition" aria-label="Twitter">
                        <img src="{{ asset('img/medsos/twitter.png') }}" alt="Twitter" class="w-5 h-5">
                    </a>
                    <a href="#" class="p-2 rounded-lg bg-white/10 hover:bg-brand-orange transition" aria-label="Instagram">
                        <img src="{{ asset('img/medsos/ig.png') }}" alt="Instagram" class="w-5 h-5">
                    </a>
                    <a href="#" class="p-2 rounded-lg bg-white/10 hover:bg-brand-orange transition" aria-label="LinkedIn">
                        <img src="{{ asset('img/medsos/linkedin.png') }}" alt="LinkedIn" class="w-5 h-5">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-brand-orange text-white text-center py-3 text-sm font-medium">
        <p>&copy; {{ date('Y') }} Pathnity. All rights reserved.</p>
    </div>
</footer>
