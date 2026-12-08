<nav>
    <div class="brand">📚 Perpustakaan Digital Kampus</div>

    @auth
        <ul>
            {{-- SEMUA ROLE --}}
            <li>
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>

            {{-- ADMIN DAN PETUGAS --}}
            @if (in_array(auth()->user()->role, ['admin', 'petugas']))
                <li>
                    <a href="{{ route('books.index') }}"
                       class="{{ request()->routeIs('books.*') ? 'active' : '' }}">
                        Buku
                    </a>
                </li>

                <li>
                    <a href="{{ route('members.index') }}"
                       class="{{ request()->routeIs('members.*') ? 'active' : '' }}">
                        Anggota
                    </a>
                </li>
            @endif

            {{-- KHUSUS ADMIN --}}
            @if (auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('categories.index') }}"
                       class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        Kategori
                    </a>
                </li>
            @endif

            {{-- ADMIN, PETUGAS, DAN USER --}}
            <li>
                <a href="{{ route('loans.index') }}"
                   class="{{ request()->routeIs('loans.*') && !request()->routeIs('loans.report') ? 'active' : '' }}">
                    Peminjaman
                </a>
            </li>

            {{-- KHUSUS ADMIN --}}
            @if (auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('loans.report') }}"
                       class="{{ request()->routeIs('loans.report') ? 'active' : '' }}">
                        Laporan
                    </a>
                </li>
            @endif

            {{-- SEMUA ROLE --}}
            <li>
                <a href="{{ route('profil') }}"
                   class="{{ request()->routeIs('profil') ? 'active' : '' }}">
                    Profil
                </a>
            </li>
        </ul>

        <div class="navbar-user">
            <span>
                {{ auth()->user()->name }}
                ({{ ucfirst(auth()->user()->role) }})
            </span>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>
        </div>
    @endauth

    @guest
        <a href="{{ route('login') }}"
           class="{{ request()->routeIs('login') ? 'active' : '' }}">
            Login
        </a>
    @endguest
</nav>