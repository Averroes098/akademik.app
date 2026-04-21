<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">SIAKAD Dashboard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('krs.index') }}">KRS</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">DHS</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('dhs.idn') }}">Indonesia</a></li>
                        <li><a class="dropdown-item" href="{{ route('dhs.eng') }}">English</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('khs.index') }}">KHS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('bebas-teori.create') }}">Bebas Teori (Pengajuan)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('laporan-kehadiran.index') }}">Laporan Kehadiran</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('daftar-yudisium.index') }}">Daftar Yudisium</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('e-layanan.index') }}">E-Layanan</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>