<nav class="sticky top-0 z-40 border-b border-forest-100/80 bg-white/90 text-gray-700 shadow-sm backdrop-blur-xl" x-data="{ open: false }">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-forest-700 text-white shadow-sm">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m3 19 6.2-10 3.1 4.7 2.2-3.1L21 19H3Z" fill="currentColor" opacity=".92"/>
                    <path d="m6.6 19 4.1-6.5 2.1 3.2 1.4-2 3.6 5.3H6.6Z" fill="white" opacity=".42"/>
                </svg>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-base font-extrabold tracking-tight text-forest-800 sm:text-lg">Open Trip Mendaki</span>
                <span class="hidden text-[0.68rem] font-semibold tracking-wide text-gray-500 sm:block">TEMUKAN LANGKAH BERIKUTNYA</span>
            </span>
        </a>

        <div class="ml-auto hidden items-center gap-1 md:flex">
            @guest
                <a href="{{ route('trips.index') }}" class="app-nav-link {{ request()->routeIs('trips.*') ? 'is-active' : '' }}">Trip</a>
                <a href="{{ route('mountains.index') }}" class="app-nav-link {{ request()->routeIs('mountains.*') ? 'is-active' : '' }}">Gunung</a>
                <a href="{{ route('gears.index') }}" class="app-nav-link {{ request()->routeIs('gears.*') ? 'is-active' : '' }}">Alat</a>
                <a href="{{ route('login') }}" class="app-nav-link">Masuk</a>
                <a href="{{ route('register') }}" class="ml-1 inline-flex min-h-10 items-center rounded-xl bg-summit px-4 text-sm font-bold text-white shadow-sm transition hover:bg-orange-700">Daftar</a>
            @else
                @if(auth()->user()->hasRole('pengelola'))
                    <a href="{{ route('pengelola.dashboard') }}" class="app-nav-link {{ request()->routeIs('pengelola.dashboard') ? 'is-active' : '' }}">Dashboard</a>
                    <div class="relative" x-data="{ menuOpen: false }" @click.outside="menuOpen = false">
                        <button type="button" class="app-nav-link" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen.toString()">Data master <span aria-hidden="true">⌄</span></button>
                        <div x-show="menuOpen" x-cloak x-transition class="absolute right-0 mt-2 w-52 rounded-2xl border border-forest-100 bg-white p-2 shadow-xl">
                            <a href="{{ route('pengelola.mountains.index') }}" class="app-dropdown-link">Gunung</a>
                            <a href="{{ route('pengelola.trips.index') }}" class="app-dropdown-link">Trip</a>
                            <a href="{{ route('pengelola.gears.index') }}" class="app-dropdown-link">Alat</a>
                        </div>
                    </div>
                    <div class="relative" x-data="{ menuOpen: false }" @click.outside="menuOpen = false">
                        <button type="button" class="app-nav-link" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen.toString()">Transaksi <span aria-hidden="true">⌄</span></button>
                        <div x-show="menuOpen" x-cloak x-transition class="absolute right-0 mt-2 w-56 rounded-2xl border border-forest-100 bg-white p-2 shadow-xl">
                            <a href="{{ route('pengelola.bookings.index') }}" class="app-dropdown-link">Booking</a>
                            <a href="{{ route('pengelola.payments.index') }}" class="app-dropdown-link">Pembayaran</a>
                            <a href="{{ route('pengelola.rentals.index') }}" class="app-dropdown-link">Sewa</a>
                            <a href="{{ route('pengelola.cancellations.index') }}" class="app-dropdown-link">Pembatalan</a>
                        </div>
                    </div>
                    <a href="{{ route('pengelola.reports.index') }}" class="app-nav-link {{ request()->routeIs('pengelola.reports.*') ? 'is-active' : '' }}">Laporan</a>
                @else
                    <a href="{{ route('pendaki.dashboard') }}" class="app-nav-link {{ request()->routeIs('pendaki.dashboard') ? 'is-active' : '' }}">Dashboard</a>
                    <a href="{{ route('trips.index') }}" class="app-nav-link {{ request()->routeIs('trips.*') ? 'is-active' : '' }}">Trip</a>
                    <a href="{{ route('pendaki.bookings.index') }}" class="app-nav-link {{ request()->routeIs('pendaki.bookings.*') ? 'is-active' : '' }}">Booking Saya</a>
                    <a href="{{ route('pendaki.rentals.index') }}" class="app-nav-link {{ request()->routeIs('pendaki.rentals.*') ? 'is-active' : '' }}">Sewa Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="ml-1">@csrf
                    <button type="submit" class="inline-flex min-h-10 items-center rounded-xl border border-gray-200 px-3 text-sm font-semibold text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">Keluar</button>
                </form>
            @endguest
        </div>

        <button type="button" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-forest-100 text-forest-800 transition hover:bg-forest-50 md:hidden" @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka atau tutup menu">
            <svg x-show="!open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/>
            </svg>
            <svg x-show="open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>

    <div x-show="open" x-cloak x-transition class="border-t border-forest-100/80 bg-white px-4 pb-4 pt-3 md:hidden">
        <div class="mx-auto flex max-w-7xl flex-col gap-1">
            @guest
                <a href="{{ route('trips.index') }}" class="app-mobile-link">Trip</a>
                <a href="{{ route('mountains.index') }}" class="app-mobile-link">Gunung</a>
                <a href="{{ route('gears.index') }}" class="app-mobile-link">Alat</a>
                <div class="my-2 border-t border-gray-100"></div>
                <a href="{{ route('login') }}" class="app-mobile-link">Masuk</a>
                <a href="{{ route('register') }}" class="app-mobile-link font-bold text-summit">Daftar akun</a>
            @else
                @if(auth()->user()->hasRole('pengelola'))
                    <a href="{{ route('pengelola.dashboard') }}" class="app-mobile-link">Dashboard</a>
                    <p class="px-3 pb-1 pt-3 text-xs font-bold uppercase tracking-wider text-gray-400">Data master</p>
                    <a href="{{ route('pengelola.mountains.index') }}" class="app-mobile-link">Gunung</a>
                    <a href="{{ route('pengelola.trips.index') }}" class="app-mobile-link">Trip</a>
                    <a href="{{ route('pengelola.gears.index') }}" class="app-mobile-link">Alat</a>
                    <p class="px-3 pb-1 pt-3 text-xs font-bold uppercase tracking-wider text-gray-400">Transaksi</p>
                    <a href="{{ route('pengelola.bookings.index') }}" class="app-mobile-link">Booking</a>
                    <a href="{{ route('pengelola.payments.index') }}" class="app-mobile-link">Pembayaran</a>
                    <a href="{{ route('pengelola.rentals.index') }}" class="app-mobile-link">Sewa</a>
                    <a href="{{ route('pengelola.cancellations.index') }}" class="app-mobile-link">Pembatalan</a>
                    <a href="{{ route('pengelola.reports.index') }}" class="app-mobile-link">Laporan</a>
                @else
                    <a href="{{ route('pendaki.dashboard') }}" class="app-mobile-link">Dashboard</a>
                    <a href="{{ route('trips.index') }}" class="app-mobile-link">Trip</a>
                    <a href="{{ route('pendaki.bookings.index') }}" class="app-mobile-link">Booking Saya</a>
                    <a href="{{ route('pendaki.rentals.index') }}" class="app-mobile-link">Sewa Saya</a>
                    <a href="{{ route('gears.index') }}" class="app-mobile-link">Alat</a>
                @endif
                <div class="my-2 border-t border-gray-100"></div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="app-mobile-link w-full justify-start text-red-700 hover:bg-red-50">Keluar</button>
                </form>
            @endguest
        </div>
    </div>
</nav>
