<!-- Nav header start -->
<div class="nav-header">
    <a href="{{ route('admin.dashboard') }}" class="brand-logo">
        <img class="logo-abbr" src="{{ asset('assets/admin/images/logo.png') }}" alt="Logo">
        <img class="logo-compact" src="{{ asset('assets/admin/images/logo-text.png') }}" alt="Logo Text">
        <img class="brand-title" src="{{ asset('assets/admin/images/logo-text.png') }}" alt="Brand">
    </a>

    <div class="nav-control">
        <div class="hamburger">
            <span class="line"></span><span class="line"></span><span class="line"></span>
        </div>
    </div>
</div>
<!-- Nav header end -->

<!-- Header start -->
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left">
                    <div class="dashboard_bar">
                        @yield('page_title', 'Dashboard')
                        <span>@yield('page_subtitle', 'Sistem Informasi Pesan Antar Makanan')</span>
                    </div>
                </div>
                <ul class="navbar-nav header-right">
                    <li class="nav-item">
                        <form action="#" method="GET">
                            <div class="input-group search-area d-xl-inline-flex d-none">
                                <input class="form-control" type="search" name="q" placeholder="Search here..." aria-label="Search">
                                <button class="input-group-text" type="submit" aria-label="Search">
                                    <i class="flaticon-381-search-2"></i>
                                </button>
                            </div>
                        </form>
                    </li>
                    <!-- Notifikasi Pesanan Baru -->
                    <li class="nav-item dropdown notification_dropdown">
                        <a class="nav-link ai-icon" href="javascript:void(0)" role="button" data-bs-toggle="dropdown">
                            <i class="flaticon-381-ring"></i>
                            <span class="badge light text-white bg-primary rounded-circle">3</span>
                        </a>
                        <div class="dropdown-menu rounded dropdown-menu-end">
                            <div id="DZ_W_Notification1" class="widget-media dz-scroll p-3 height380">
                                <ul class="timeline">
                                    <li>
                                        <div class="timeline-panel">
                                            <div class="media me-2 media-info">ORD</div>
                                            <div class="media-body">
                                                <h6 class="mb-1">Pesanan baru masuk</h6>
                                                <small class="d-block">Menunggu konfirmasi pembayaran</small>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <a class="all-notification" href="{{ route('admin.pesanan.index') }}">Lihat semua pesanan <i class="ti-arrow-right"></i></a>
                        </div>
                    </li>

                    <!-- Profil Admin -->
                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" href="javascript:void(0)" role="button" data-bs-toggle="dropdown">
                            <img src="{{ asset('assets/admin/images/profile/17.jpg') }}" width="20" alt="Admin">
                            <div class="header-info">
                                <span class="text-black"><strong>{{ auth()->user()->name ?? 'Admin' }}</strong></span>
                                <p class="fs-12 mb-0">Administrator</p>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item ai-icon">
                                    <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                    <span class="ms-2">Logout</span>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>
<!-- Header end -->