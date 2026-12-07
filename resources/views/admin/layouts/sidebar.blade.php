<div class="deznav">
    <div class="deznav-scroll dz-scroll">
        <ul class="metismenu" id="menu">
            <!-- 14. Dashboard Statistik -->
            <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                <a class="ai-icon" href="{{ route('admin.dashboard') }}" aria-expanded="false">
                    <i class="flaticon-381-networking"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <!-- 15, 16, 17. Master Makanan -->
            <li class="{{ request()->routeIs('admin.kategori.*', 'admin.menu.*') ? 'mm-active' : '' }}">
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-controls-3"></i>
                    <span class="nav-text">Katalog Makanan</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('admin.kategori.index') }}">Kategori Makanan</a></li>
                    <li><a href="{{ route('admin.menu.index') }}">Menu & Stok Makanan</a></li>
                </ul>
            </li>

            <!-- 18, 19, 20. Transaksi & Pesanan -->
            <li class="{{ request()->routeIs('admin.pesanan.*') ? 'mm-active' : '' }}">
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-notepad"></i>
                    <span class="nav-text">Transaksi Pesanan</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('admin.pesanan.index') }}">Semua Pesanan</a></li>
                    <li><a href="{{ route('admin.pesanan.index', ['status' => 'menunggu_konfirmasi']) }}">Konfirmasi Pembayaran</a></li>
                </ul>
            </li>

            <!-- 21. Data Pelanggan -->
            <li class="{{ request()->routeIs('admin.pelanggan.*') ? 'mm-active' : '' }}">
                <a class="ai-icon" href="{{ route('admin.pelanggan.index') }}" aria-expanded="false">
                    <i class="flaticon-381-user-7"></i>
                    <span class="nav-text">Data Pelanggan</span>
                </a>
            </li>

            <!-- 22. Laporan Penjualan -->
            <li class="{{ request()->routeIs('admin.laporan.*') ? 'mm-active' : '' }}">
                <a class="ai-icon" href="{{ route('admin.laporan.index') }}" aria-expanded="false">
                    <i class="flaticon-381-file-1"></i>
                    <span class="nav-text">Laporan Penjualan</span>
                </a>
            </li>
        </ul>

        <div class="add-menu-sidebar">
            <img src="{{ asset('assets/admin/images/food-serving.png') }}" alt="/">
            <p class="mb-3">Tambah menu makanan baru dengan cepat</p>
            <a href="{{ route('admin.menu.index') }}#tambahMenu" class="btn btn-secondary btn-rounded">+ Tambah Menu</a>
        </div>

        <div class="copyright">
            <p><strong>Admin Food Delivery</strong> © {{ date('Y') }}</p>
        </div>
    </div>
</div>