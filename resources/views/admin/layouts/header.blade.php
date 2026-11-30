<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-3">

        <a href="{{ url('/admin/dashboard') }}" class="navbar-brand">
            <strong>Pesan Antar Makanan</strong>
        </a>

        <div class="ms-auto d-flex align-items-center">

            <span class="me-3">
                Halo, {{ auth()->user()->name ?? 'Admin' }}
            </span>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>

        </div>

    </nav>
</header>