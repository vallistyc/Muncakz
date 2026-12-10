<nav class="bg-forest-700 text-white shadow-md" x-data="{ open: false }">
    <div class="container mx-auto px-4 flex items-center justify-between h-16">
        <a href="{{ route('home') }}" class="font-bold text-lg tracking-tight">🏔 Open Trip Mendaki</a>

        {{-- Desktop menu --}}
        <div class="hidden md:flex items-center gap-4 text-sm font-medium">
            @guest
                <a href="{{ route('trips') }}" class="hover:text-forest-50">Trip</a>
                <a href="{{ route('mountains') }}" class="hover:text-forest-50">Gunung</a>
                <a href="{{ route('gears') }}" class="hover:text-forest-50">Alat</a>
                <a href="{{ route('login') }}" class="hover:text-forest-50">Masuk</a>
                <a href="{{ route('register') }}" class="bg-summit text-white px-3 py-1 rounded-lg hover:opacity-90">Daftar</a>
            @else
                @if(auth()->user()->hasRole('pengelola'))
                    <a href="{{ route('pengelola.dashboard') }}" class="hover:text-forest-50">Dashboard</a>
                    <a href="{{ route('pengelola.mountains.index') }}" class="hover:text-forest-50">Gunung</a>
                    <a href="{{ route('pengelola.trips.index') }}" class="hover:text-forest-50">Trip</a>
                    <a href="{{ route('pengelola.gears.index') }}" class="hover:text-forest-50">Alat</a>
                    <a href="{{ route('pengelola.bookings.index') }}" class="hover:text-forest-50">Booking</a>
                    <a href="{{ route('pengelola.payments.index') }}" class="hover:text-forest-50">Pembayaran</a>
                    <a href="{{ route('pengelola.rentals.index') }}" class="hover:text-forest-50">Sewa</a>
                    <a href="{{ route('pengelola.cancellations.index') }}" class="hover:text-forest-50">Pembatalan</a>
                    <a href="{{ route('pengelola.reports.index') }}" class="hover:text-forest-50">Laporan</a>
                @else
                    <a href="{{ route('pendaki.dashboard') }}" class="hover:text-forest-50">Dashboard</a>
                    <a href="{{ route('pendaki.bookings.index') }}" class="hover:text-forest-50">Booking Saya</a>
                    <a href="{{ route('pendaki.rentals.index') }}" class="hover:text-forest-50">Sewa Saya</a>
                    <a href="{{ route('trips') }}" class="hover:text-forest-50">Trip</a>
                    <a href="{{ route('gears') }}" class="hover:text-forest-50">Alat</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:text-forest-50">Keluar</button>
                </form>
            @endguest
        </div>

        {{-- Hamburger --}}
        <button class="md:hidden focus:outline-none" @click="open = !open" aria-label="Menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"/>
                <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-transition class="md:hidden px-4 pb-4 flex flex-col gap-2 text-sm font-medium">
        @guest
            <a href="{{ route('trips') }}" class="hover:text-forest-50">Trip</a>
            <a href="{{ route('mountains') }}" class="hover:text-forest-50">Gunung</a>
            <a href="{{ route('gears') }}" class="hover:text-forest-50">Alat</a>
            <a href="{{ route('login') }}" class="hover:text-forest-50">Masuk</a>
            <a href="{{ route('register') }}" class="hover:text-forest-50">Daftar</a>
        @else
            @if(auth()->user()->hasRole('pengelola'))
                <a href="{{ route('pengelola.dashboard') }}" class="hover:text-forest-50">Dashboard</a>
                <a href="{{ route('pengelola.mountains.index') }}" class="hover:text-forest-50">Gunung</a>
                <a href="{{ route('pengelola.trips.index') }}" class="hover:text-forest-50">Trip</a>
                <a href="{{ route('pengelola.gears.index') }}" class="hover:text-forest-50">Alat</a>
                <a href="{{ route('pengelola.bookings.index') }}" class="hover:text-forest-50">Booking</a>
                <a href="{{ route('pengelola.payments.index') }}" class="hover:text-forest-50">Pembayaran</a>
                <a href="{{ route('pengelola.rentals.index') }}" class="hover:text-forest-50">Sewa</a>
                <a href="{{ route('pengelola.cancellations.index') }}" class="hover:text-forest-50">Pembatalan</a>
                <a href="{{ route('pengelola.reports.index') }}" class="hover:text-forest-50">Laporan</a>
            @else
                <a href="{{ route('pendaki.dashboard') }}" class="hover:text-forest-50">Dashboard</a>
                <a href="{{ route('pendaki.bookings.index') }}" class="hover:text-forest-50">Booking Saya</a>
                <a href="{{ route('pendaki.rentals.index') }}" class="hover:text-forest-50">Sewa Saya</a>
                <a href="{{ route('trips') }}" class="hover:text-forest-50">Trip</a>
                <a href="{{ route('gears') }}" class="hover:text-forest-50">Alat</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="hover:text-forest-50">Keluar</button>
            </form>
        @endguest
    </div>
</nav>
