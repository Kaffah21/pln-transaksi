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
    height: 100vh;
    background: #0f172a;
    color: #e2e8f0;
    padding: 20px;
    overflow-y: auto;
    transition: transform 0.3s ease;
    z-index: 1000;
}

/* Hidden sidebar */
.sidebar.hide {
    transform: translateX(-100%);
}

/* Logo */
/* .sidebar img {
    margin-bottom: 25px;
} */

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
    /* background: #1e293b; */
    color: #fff;
}

.sidebar a.active {
    background: #2563eb;
    color: #fff;
}

/* Section */
.sidebar .section-title {
    font-size: 11px;
    text-transform: uppercase;
    margin: 20px 0 10px;
    color: #64748b;
    letter-spacing: 1px;
}

.content {
    flex: 1;
    margin-left: 260px;
    transition: margin 0.3s ease;
    display: flex;
    flex-direction: column;
}

/* Full width saat sidebar ditutup */
.content.full {
    margin-left: 0;
}

.navbar {
    background: #f8fafc;
    padding: 12px 20px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.main {
    padding: 20px;
}

button {
    cursor: pointer;
    padding: 6px 10px;
    border: none;
    background: none;
}

.dropdown {
    position: relative;
}

.dropdown-menu {
    position: absolute;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    display: none;
    min-width: 150px;
    border-radius: 6px;
    overflow: hidden;
}

.dropdown:hover .dropdown-menu {
    display: block;
}

.dropdown-menu a {
    display: block;
    padding: 10px;
    text-decoration: none;
    color: black;
}

.dropdown-menu a:hover {
    background: #f1f5f9;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
    .content {
        margin-left: 0;
    }
}
</style>

<div x-data="{ open: true }" class="container">

    <!-- Sidebar -->
    <div :class="open ? 'sidebar' : 'sidebar hide'">
        <a href="{{ route('dashboard') }}">
            <img src="{{ asset('asset/icon.png') }}" width="100">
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

    <!-- Main Content -->
    <div :class="open ? 'content' : 'content full'">

     <div class="navbar relative z-[9999] flex justify-between items-center">

    <!-- Sidebar toggle -->
    <button @click="open = !open" class="text-xl">
        ☰
    </button>

    <div class="relative" x-data="{ dropdown: false }">

        <button @click="dropdown = !dropdown"
                class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-600 text-white font-bold">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </button>

        <!-- Dropdown -->
        <div x-show="dropdown"
             @click.away="dropdown = false"
             class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-xl z-[99999] overflow-hidden">

            <!-- Info Role -->
            <!-- <div class="px-4 py-2 text-sm text-gray-600 border-b">
                Role: {{ Auth::user()->role }}
            </div> -->

            <!-- Profile -->
            <a href="{{ route('profile.edit') }}"
               class="block px-4 py-2 text-sm hover:bg-gray-100">
                Profile
            </a>

            <!-- Logout -->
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

        <!-- Content -->
        <div class="main">
            @yield('content')
        </div>

    </div>
</div>