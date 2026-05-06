<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

body {
    margin: 0;
    font-family: 'Inter', sans-serif;
}

/* Layout */
.container {
    display: flex;
}

/* ================= SIDEBAR ================= */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    max-width: 80%;
    height: 100vh;
    background: #0f172a;
    color: #e2e8f0;
    padding: 16px;
    overflow-y: auto;
    transform: translateX(0);
    transition: transform 0.3s ease;
    z-index: 1000;
}

/* Hidden state */
.sidebar.hide {
    transform: translateX(-100%);
}

/* Show (mobile) */
.sidebar.show {
    transform: translateX(0);
}

/* Overlay (mobile only) */
.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    z-index: 900;
}

/* Menu */
.sidebar a {
    display: block;
    color: #cbd5e1;
    text-decoration: none;
    padding: 10px 14px;
    margin-bottom: 6px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.sidebar a:hover {
    background: #1e293b;
    color: #fff;
}

.sidebar a.active {
    background: #2563eb;
    color: #fff;
}

.sidebar .section-title {
    font-size: 11px;
    text-transform: uppercase;
    margin: 16px 0 8px;
    color: #64748b;
    letter-spacing: 1px;
}

/* ================= CONTENT ================= */
.content {
    flex: 1;
    margin-left: 260px;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

/* Full width saat sidebar hidden */
.content.full {
    margin-left: 0;
}

/* ================= NAVBAR ================= */
.navbar {
    background: #f8fafc;
    padding: 10px 14px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* ================= MAIN ================= */
.main {
    padding: 14px;
}

/* ================= DROPDOWN ================= */
.dropdown-menu {
    position: absolute;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    display: none;
    min-width: 150px;
    border-radius: 8px;
    overflow: hidden;
}

.dropdown:hover .dropdown-menu {
    display: block;
}

/* ================= MOBILE ================= */
@media (max-width: 768px) {

    .sidebar {
        width: 240px;
        transform: translateX(-100%);
    }

    .sidebar.show {
        transform: translateX(0);
    }

    .content {
        margin-left: 0;
    }

    .main {
        padding: 12px;
    }

    .navbar {
        padding: 10px 12px;
    }
}
</style>


<div 
    x-data="{ open: window.innerWidth >= 768 }"
    x-init="
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                open = true
            } else {
                open = false
            }
        })
    "
    class="container"
>

    <!-- OVERLAY (ONLY MOBILE) -->
    <div x-show="open && window.innerWidth < 768"
         @click="open = false"
         class="overlay"
         x-transition>
    </div>

    <!-- SIDEBAR -->
    <div :class="[
        'sidebar',
        open ? 'show' : 'hide'
    ]">

        <a href="{{ route('dashboard') }}">
            <img src="{{ asset('asset/pln.png') }}" width="90">
        </a>

        <div class="section-title">Menu</div>
        <a href="{{ route('dashboard') }}">Dashboard</a>

        @if(Auth::user()->role === 'admin')
            <div class="section-title">Admin</div>
            <a href="{{ route('admin.petugas.index') }}">Petugas</a>
            <a href="{{ route('tarif.index') }}">Jenis Tarif</a>
        @endif

        <div class="section-title">Data</div>
        <a href="{{ route('pelanggan.index') }}">Pelanggan</a>
        <a href="{{ route('pemakaian.index')}}">Pemakaian</a>
        <a href="{{ route('laporan.list')}}">Laporan</a>

    </div>

    <!-- CONTENT -->
    <div :class="[
        'content',
        open ? '' : 'full'
    ]">

        <!-- NAVBAR -->
        <div class="navbar">

            <!-- TOGGLE BUTTON -->
            <button @click="open = !open" class="text-xl">
                <span x-show="!open">☰</span>
                <span x-show="open">✖</span>
            </button>

            <!-- USER DROPDOWN -->
            <div class="relative" x-data="{ dropdown: false }">

                <button @click="dropdown = !dropdown"
                    class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-600 text-white font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </button>

                <div x-show="dropdown"
                    @click.away="dropdown = false"
                    class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-xl z-[99999]">

                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-2 text-sm hover:bg-gray-100">
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                            Logout
                        </button>
                    </form>

                </div>
            </div>

        </div>

        <!-- MAIN CONTENT -->
        <div class="main">
            @yield('content')
        </div>

    </div>
</div>