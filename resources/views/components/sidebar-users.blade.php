<nav class="bg-dark navbar navbar-expand-lg navbar-dark">
    <div class="container">
        {{-- Logo --}}
        {{-- <a class="navbar-brand fs-4" wire:navigate href="{{ route('users.beranda') }}">ST Dharma
            Kahuripan</a> --}}
        <a class="navbar-brand" wire:navigate href="{{ route('users.beranda') }}">
            <img src="{{ asset('/img/stdk-logo-2.png') }}" alt="" width="50" height="45"
                class="align-text-top d-inline-block">
        </a>
        {{-- Toogle --}}
        <button class="border-0 shadow-none navbar-toggler" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>

            {{-- sidebar --}}
        </button>
        <div class="sidebar bg-dark offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
            aria-labelledby="offcanvasNavbarLabel">
            {{-- sidebar header --}}
            <div class="text-white bg-dark offcanvas-header border-bottom">
                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">STDK</h5>
                <button type="button" class="shadow-none btn-close btn-close-white" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>
            {{-- sidebar body --}}
            <div class="p-4 p-lg-0 offcanvas-body flex-lg-row d-flex flex-column">
                <ul class="navbar-nav justify-content-center fs-5 flex-grow-1 pe-3">
                    <li class="mx-2 nav-item">
                        <a class="nav-link {{ request()->routeIs('users.beranda') ? 'active' : '' }}"
                            aria-current="page" wire:navigate href="{{ route('users.beranda') }}">Home</a>
                    </li>
                    <li class="mx-2 nav-item">
                        <a class="nav-link {{ request()->routeIs('users.kegiatan') ? 'active' : '' }}"
                            aria-current="page" wire:navigate href="{{ route('users.kegiatan') }}">Pengumuman</a>
                    </li>
                    <li class="mx-2 nav-item">
                        <a class="nav-link {{ request()->routeIs('users.keuangan') ? 'active' : '' }}" wire:navigate
                            href="{{ route('users.keuangan') }}">Keuangan</a>
                    </li>
                    <li class="mx-2 nav-item">
                        <a class="nav-link {{ request()->routeIs('users.galeri') ? 'active' : '' }}" wire:navigate
                            href="{{ route('users.galeri') }}">Galeri</a>
                    </li>
                    <li class="mx-2 nav-item">
                        <a class="nav-link {{ request()->routeIs('beritastt.*') ? 'active' : '' }}" wire:navigate
                            href="{{ route('beritastt.index') }}">Berita</a>
                    </li>
                    @if (Auth::check() && Auth::user()->hasManagementRoleForSTT())
                        <li class="mx-2 nav-item">
                            <a class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}" wire:navigate
                                href="{{ route('profil.index') }}">Profil</a>
                        </li>
                    @endif
                </ul>
                {{-- Login / Sign Up --}}
                <div class="gap-3 d-flex flex-column flex-lg-row justify-content-center align-items-center">
                    @auth
                        {{-- Foto Profil --}}

                        @can('akses-admin')
                            <div style="background-color: #3cc930 "class="px-3 py-1 text-white rounded-4">
                                <a class="text-dark text-decoration-none fw-semibold"
                                    href="{{ route('dashboard.index') }}">Dashboard</a>
                            </div>
                        @endcan
                        <div style="background-color:#f73434; " class="px-3 py-1 text-decoration-none rounded-4">
                            @livewire('auth.logout')
                        </div>
                        <div class="d-flex align-items-center">
                            <img src="{{ optional(Auth::user())->foto ? asset(optional(Auth::user())->foto) : asset('img/default-avatar.jpg') }}"
                                alt="Profile" class="profile-img rounded-circle me-2" style="object-fit: cover;">
                        </div>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}" class="px-3 py-1 text-white text-decoration-none rounded-4">Sign
                            In</a>
                        <a href="{{ route('register') }}" class="px-3 py-1 text-white text-decoration-none rounded-4"
                            style="background-color: #f94ca4 ">Sign
                            Up</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="bg-transparent border-0 shadow-none modal-content">
                <div class="text-center modal-body">
                    <img src="{{ optional(Auth::user())->foto ? asset(optional(Auth::user())->foto) : asset('img/default-avatar.jpg') }}"
                        alt="Profile Zoom" class="shadow img-fluid rounded-circle"
                        style="max-height: 80vh; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</nav>
