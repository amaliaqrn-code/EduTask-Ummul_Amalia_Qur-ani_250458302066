<nav class="navbar navbar-expand-lg shadow-sm mahasiswa-navbar">
    <div class="container-fluid d-flex align-items-center justify-content-between">

        <div class="d-flex align-items-center gap-2">
            @auth
            @if(auth()->user()->role === 'mahasiswa')
                <button class="btn text-white d-md-none" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-3"></i>
                </button>
            @endif
            @endauth

            {{-- BRAND --}}
            <a class="navbar-brand nav-brand text-white mb-0" href="{{ route('home') }}">
                <h1 class="mb-0 fs-4">EduTask</h1>
            </a>
        </div>

        {{-- GUEST MENU --}}
        @guest
        <button class="navbar-toggler nav-toggle" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('home') }}#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('home') }}#fitur">Fitur</a>
                </li>

                {{-- LOGIN --}}
                <li class="nav-item ms-md-3">
                    <a class="btn btn-login" href="{{ route('login') }}">
                        Login
                    </a>
                </li>
            </ul>
        </div>
        @endguest

        {{-- AUTH RIGHT --}}
        @auth
        @php
            $user = auth()->user();
            $photo = $user->photo
                ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name);

            $dashboardUrl = match ($user->role) {
                'mahasiswa' => route('mahasiswa.dashboard'),
                'admin' => url('/admin'),
                'dosen' => url('/dosen'),
                default => route('home'),
            };

            $dashboardLabel = match ($user->role) {
                'mahasiswa' => 'Portal Mahasiswa',
                'dosen'     => 'Beranda',
                'admin'     => 'Dashboard',
                default     => 'Beranda',
            };

            $unreadNotifications = $user->role === 'mahasiswa'
                ? \App\Models\Notification::where('user_id', $user->id)
                    ->where('is_read', 0)->count()
                : 0;
        @endphp

        <div class="d-flex align-items-center gap-3">

            {{-- NOTIFICATION --}}
            @if($user->role === 'mahasiswa')
                <a href="{{ route('mahasiswa.notifications') }}"
                   class="nav-link position-relative text-white p-0">
                    <i class="bi bi-bell fs-4"></i>

                    @if($unreadNotifications > 0)
                        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                            {{ $unreadNotifications }}
                        </span>
                    @endif
                </a>
            @endif

            {{-- AVATAR --}}
            <div class="dropdown">
                <a class="nav-link dropdown-toggle p-0"
                   href="#"
                   data-bs-toggle="dropdown">
                    <img src="{{ $photo }}" class="rounded-circle" width="36" height="36">
                </a>

                <ul class="dropdown-menu dropdown-menu-end mt-2">
                    <li>
                        <a class="dropdown-item" href="{{ $dashboardUrl }}">
                            {{ $dashboardLabel }}
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        @endauth
    </div>
</nav>
