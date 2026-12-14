<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChemTrack - Pendataan Bahan Kimia</title>
    <link rel="stylesheet" href="{{ asset('css/lab-theme.css') }}">
</head>

<body>

    <!-- Topbar Atas -->
    <div class="topbar">
        <div class="topbar-left">
            <button type="button" id="tombolSidebar" class="btn btn-outline">☰ Menu</button>
            <span class="brand-title">⚗️ ChemTrack Lab Inventory</span>
        </div>
        <div style="font-size: 13px; color: #64748b;">
            Sistem Pemantauan Bahan Kimia & Kadaluwarsa
        </div>
    </div>

    <!-- Kontainer Utama -->
    <div class="main-container">
        <!-- Sidebar Kiri -->
        <div id="sidebarMenu" class="sidebar">
            <!-- Bagian Atas: Menu Navigasi -->
            <div>
                <div class="menu-label">Navigasi Utama</div>
                <ul>
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            📊 Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.panel') }}"
                            class="{{ request()->routeIs('admin.panel') ? 'active' : '' }}">
                            👥 Admin & Pengguna
                        </a>
                    </li>
                    <li>
                        <div id="toggleReminder" class="submenu-toggle">
                            <span>🔔 Data Reminder</span>
                            <span id="panahReminder" style="font-size: 11px;">
                                {{ request()->routeIs('produk.*') ? '▲' : '▼' }}
                            </span>
                        </div>
                        <ul id="listReminder" class="submenu-list {{ request()->routeIs('produk.*') ? 'open' : '' }}">
                            <li>
                                <a href="{{ route('produk.index') }}"
                                    class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">
                                    🧪 Data Produk
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('menu.lain') }}"
                            class="{{ request()->routeIs('menu.lain') ? 'active' : '' }}">
                            📁 Menu
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('monitoring') }}"
                            class="{{ request()->routeIs('monitoring') ? 'active' : '' }}">
                            📈 Monitoring
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Bagian Pojok Kiri Bawah: Profil User & Tombol Keluar -->
            <div class="sidebar-footer">
                <div class="user-profile-box">
                    <div style="line-height: 1.3;">
                        <div style="font-size: 13px; font-weight: bold; color: #0f172a;">{{ Auth::user()->name }}</div>
                        <span class="badge badge-role"
                            style="font-size: 10px; margin-top: 2px;">{{ strtoupper(Auth::user()->role) }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger"
                            style="padding: 6px 10px; font-size: 12px;">Keluar</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Konten Kanan -->
        <div class="content-area">
            @if (session('success'))
                <div class="alert-success">✅ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-banner-danger">⚠️ {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

    <script>
        document.getElementById('tombolSidebar').addEventListener('click', function() {
            document.getElementById('sidebarMenu').classList.toggle('hidden');
        });

        document.getElementById('toggleReminder').addEventListener('click', function() {
            var list = document.getElementById('listReminder');
            var panah = document.getElementById('panahReminder');
            list.classList.toggle('open');

            if (list.classList.contains('open')) {
                panah.textContent = '▲';
            } else {
                panah.textContent = '▼';
            }
        });
    </script>

</body>

</html>
