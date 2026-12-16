<div class="deznav">
    <div class="deznav-scroll dz-scroll">
        <ul class="metismenu" id="menu">
            <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-networking"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
                <ul aria-expanded="false">
                    <li>
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                </ul>
            </li>
            <li class="{{ request()->routeIs('admin.menu.*', 'admin.kategori.*') ? 'mm-active' : '' }}">
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-controls-3"></i>
                    <span class="nav-text">Katalog Makanan</span>
                </a>
                <ul aria-expanded="false">
                    <li>
                        <a href="{{ route('admin.menu.index') }}">Katalog Makanan</a>
                    </li>
                </ul>
            </li>
            <li class="{{ request()->routeIs('admin.pesanan.*') ? 'mm-active' : '' }}">
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-notepad"></i>
                    <span class="nav-text">Transaksi Pesanan</span>
                </a>
                <ul aria-expanded="false">
                    <li>
                        <a href="{{ route('admin.pesanan.index') }}">Semua Pesanan</a>
                    </li>
                </ul>
            </li>
            <li class="{{ request()->routeIs('admin.pelanggan.*') ? 'mm-active' : '' }}">
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-user-7"></i>
                    <span class="nav-text">Data Pelanggan</span>
                </a>
                <ul aria-expanded="false">
                    <li>
                        <a href="{{ route('admin.pelanggan.index') }}">Data Pelanggan</a>
                    </li>
                </ul>
            </li>
            <li class="{{ request()->routeIs('admin.laporan.*') ? 'mm-active' : '' }}">
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-file-1"></i>
                    <span class="nav-text">Laporan Penjualan</span>
                </a>
                <ul aria-expanded="false">
                    <li>
                        <a href="{{ route('admin.laporan.index') }}">Laporan Penjualan</a>
                    </li>
                </ul>
            </li>
        </ul>
        <div class="add-menu-sidebar">
            <img src="{{ asset('assets/admin/images/food-serving.png') }}" alt="/">
            <p class="mb-3">Tambah menu makanan baru dengan cepat</p>
            <a href="{{ route('admin.menu.index') }}#tambahMenu" class="btn btn-secondary btn-rounded">
                + Tambah Menu
            </a>
        </div>
        <div class="copyright">
            <p><strong>Admin Food Delivery</strong> © {{ date('Y') }}</p>
        </div>
    </div>
</div>
