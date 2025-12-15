<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'EduTask' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    {{-- CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/trix@2.0.0/dist/trix.css">
    <script src="https://unpkg.com/trix@2.0.0/dist/trix.umd.min.js"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    @livewireStyles
</head>

<body>

{{-- OVERLAY --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebarDirect()"></div>

        {{-- NAVBAR --}}
        @livewire('partials.navbar')

        {{-- SIDEBAR --}}
<div class="container-fluid mahasiswa-layout">
    <div class="row g-0">

        @auth
            @if(auth()->user()->role === 'mahasiswa')
                @livewire('partials.sidebar')
            @endif
        @endauth

        {{-- CONTENT --}}
        <section class="col-md-9 col-lg-10 mahasiswa-content">
            {{ $slot }}
        </section>

    </div>
</div>

{{-- JS --}}
@livewireScripts
<script>
function refreshLucide() {
    if (window.lucide) {
        lucide.createIcons();
    }
}

document.addEventListener("DOMContentLoaded", refreshLucide);

/* Saat Livewire update */
document.addEventListener("livewire:init", () => {
    Livewire.hook('message.processed', () => {
        refreshLucide();
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openSidebarDirect() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (!sidebar || !overlay) return;

    sidebar.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeSidebarDirect() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (!sidebar || !overlay) return;

    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;

    sidebar.classList.contains('active')
        ? closeSidebarDirect()
        : openSidebarDirect();
}

/* Auto close ketika ke desktop */
window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        closeSidebarDirect();
    }
});
</script>
<script>
    function setVh() {
        document.documentElement.style.setProperty('--vh', `${window.innerHeight * 0.01}px`);
    }
    setVh();
    window.addEventListener('resize', setVh);
</script>
@stack('scripts')
</body>
</html>
