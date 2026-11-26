@extends('admin.layouts.app')

@section('title', 'Foodzy - Kelola Menu')
@section('page_title', 'Manajemen Daftar Menu')

@section('content')
<div class="row g-4">
    <!-- Form Tambah Menu Baru -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3">Tambah Menu Baru</h6>
            <form action="{{ route('menu.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Makanan / Minuman</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: Nasi Goreng Spesial" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <select name="category" class="form-select form-select-sm" required>
                        <option value="Burger">Burger</option>
                        <option value="Nasi & Ayam">Nasi & Ayam</option>
                        <option value="Pizza">Pizza</option>
                        <option value="Minuman">Minuman</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control form-control-sm" placeholder="25000" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">URL Gambar</label>
                    <input type="url" name="image" class="form-control form-control-sm" placeholder="https://..." value="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&q=80">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Penjelasan menu..."></textarea>
                </div>
                <button type="submit" class="btn btn-foodzy w-100 fw-semibold">Simpan Menu</button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Menu -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3">Daftar Menu Tersedia</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                            <tr>
                                <td>
                                    <img src="{{ $menu->image }}" alt="{{ $menu->name }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px;">
                                </td>
                                <td>
                                    <strong>{{ $menu->name }}</strong><br>
                                    <span class="text-muted">{{ Str::limit($menu->description, 40) }}</span>
                                </td>
                                <td><span class="badge bg-light text-dark">{{ $menu->category }}</span></td>
                                <td class="fw-bold brand-accent">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('menu.destroy') }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $menu->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data menu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection