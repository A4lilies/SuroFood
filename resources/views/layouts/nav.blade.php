<nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand fw-bold">
            <img src={{ Vite::asset('resources/images/LOGO-SuroFood.png') }} alt="SuroFood" width="32" class="rounded me-2">
            SuroFood
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            @auth
                <ul class="navbar-nav me-auto">
                    @if(Auth::user()->role === 'mitra')
                        <li class="nav-item"><a href="{{ route('mitra.foods.index') }}" class="nav-link {{ request()->routeIs('mitra.foods.*') ? 'active' : '' }}">Daftar Unggahan</a></li>
                        <li class="nav-item"><a href="{{ route('mitra.claims.index') }}" class="nav-link {{ request()->routeIs('mitra.claims.*') ? 'active' : '' }}">Klaim Masuk</a></li>
                        <li class="nav-item"><a href="{{ route('mitra.verify.form') }}" class="nav-link {{ request()->routeIs('mitra.verify.*') ? 'active' : '' }}">Verifikasi Kode</a></li>
                    @elseif(Auth::user()->role === 'umum')
                        <li class="nav-item"><a href="{{ route('umum.index') }}" class="nav-link {{ request()->routeIs('umum.index') ? 'active' : '' }}">Jelajah Paket</a></li>
                        <li class="nav-item"><a href="{{ route('claims.my') }}" class="nav-link {{ request()->routeIs('claims.my') ? 'active' : '' }}">Bukti Pengambilan</a></li>
                    @else
                        <li class="nav-item"><a href="{{ route('komunitas.index') }}" class="nav-link {{ request()->routeIs('komunitas.index') ? 'active' : '' }}">Donasi Tersedia</a></li>
                        <li class="nav-item"><a href="{{ route('claims.my') }}" class="nav-link {{ request()->routeIs('claims.my') ? 'active' : '' }}">Bukti Klaim</a></li>
                    @endif
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-white-50 small"><i class="bi-person-circle me-1"></i>{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </div>
            @endauth
        </div>


