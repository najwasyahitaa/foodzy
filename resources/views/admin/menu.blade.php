@extends('admin.layouts.app')

@section('title', 'Katalog Makanan')
@section('page_title', 'Katalog Makanan')
@section('page_subtitle', 'Kelola menu, kategori, dan stok makanan')

@section('content')

<div class="container-fluid">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data yang dimasukkan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- FORM TAMBAH MENU --}}
    <div class="row" id="tambahMenu">
        <div class="col-xl-12">
            <div class="filter cm-content-box box-primary">

                <div class="content-title SlideToolHeader">
                    <div class="cpa">
                        <i class="fa fa-plus-circle me-1"></i>
                        Tambah Menu Makanan
                    </div>
                    <div class="tools">
                        <a class="expand handle" href="javascript:void(0);">
                            <i class="fa fa-angle-down"></i>
                        </a>
                    </div>
                </div>

                <div class="cm-content-body form excerpt">
                    <div class="card-body">

                        <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">

                            @csrf

                            <div class="row">

                                <div class="col-xl-6 mb-3">
                                    <label class="form-label">Nama Menu <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama menu" value="{{ old('name') }}" required>
                                </div>

                                <div class="col-xl-6 mb-3">
                                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select name="category" class="form-control default-select" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="makanan" {{ old('category') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                                        <option value="minuman" {{ old('category') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                                        <option value="dessert" {{ old('category') == 'dessert' ? 'selected' : '' }}>Dessert</option>
                                    </select>
                                </div>

                                <div class="col-xl-4 mb-3">
                                    <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" name="price" class="form-control" placeholder="Contoh: 18000" min="0" value="{{ old('price') }}" required>
                                </div>

                                <div class="col-xl-4 mb-3">
                                    <label class="form-label">Stok <span class="text-danger">*</span></label>
                                    <input type="number" name="stock" class="form-control" placeholder="Jumlah stok" min="0" value="{{ old('stock', 0) }}" required>
                                </div>

                                <div class="col-xl-4 mb-3">
                                    <label class="form-label">Gambar Menu</label>
                                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                </div>

                                <div class="col-xl-12 mb-3">
                                    <label class="form-label">Deskripsi Menu</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="Masukkan deskripsi menu">{{ old('description') }}</textarea>
                                </div>

                                <div class="col-xl-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save me-1"></i> Simpan Menu
                                    </button>
                                    <button type="reset" class="btn btn-light ms-2">
                                        Reset
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- FUNGSI UNTUK MENAMPILKAN TABEL MENU --}}
    @php
    $kategoriMenu = [
    [
    'judul' => 'Daftar Menu Makanan',
    'icon' => 'fa fa-cutlery',
    'data' => $menuMakanan,
    'warna' => 'primary'
    ],
    [
    'judul' => 'Daftar Menu Minuman',
    'icon' => 'fa fa-coffee',
    'data' => $menuMinuman,
    'warna' => 'info'
    ],
    [
    'judul' => 'Daftar Menu Dessert',
    'icon' => 'fa fa-birthday-cake',
    'data' => $menuDessert,
    'warna' => 'warning'
    ]
    ];
    @endphp


    {{-- TABEL SETIAP KATEGORI --}}
    @foreach($kategoriMenu as $kategori)

    <div class="row">
        <div class="col-xl-12">

            <div class="filter cm-content-box box-primary">

                <div class="content-title SlideToolHeader">
                    <div class="cpa">
                        <i class="{{ $kategori['icon'] }} me-1"></i>
                        {{ $kategori['judul'] }}
                        <span class="badge badge-primary ms-2">
                            {{ $kategori['data']->count() }} Menu
                        </span>
                    </div>

                    <div class="tools">
                        <a class="expand handle" href="javascript:void(0);">
                            <i class="fa fa-angle-down"></i>
                        </a>
                    </div>
                </div>

                <div class="cm-content-body form excerpt">
                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped verticle-middle">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Gambar</th>
                                        <th>Nama Menu</th>
                                        <th>Stok</th>
                                        <th>Harga</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($kategori['data'] as $index => $menu)

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            @if($menu->image)
                                            <img src="{{ str_starts_with($menu->image, 'http')
                                                        ? $menu->image
                                                        : asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" width="55" height="55" style="object-fit: cover; border-radius: 8px;">
                                            @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                                                <i class="fa fa-image text-muted"></i>
                                            </div>
                                            @endif
                                        </td>

                                        <td>
                                            <strong>{{ $menu->name }}</strong>
                                        </td>

                                        <td>{{ $menu->stock }} Pcs</td>

                                        <td>
                                            Rp{{ number_format($menu->price, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            @if($menu->stock <= 0) <span class="badge badge-danger">Stok Habis</span>
                                                @elseif($menu->stock <= 5) <span class="badge badge-warning">Stok Menipis</span>
                                                    @else
                                                    <span class="badge badge-success">Tersedia</span>
                                                    @endif
                                        </td>

                                        <td>
                                            @if($menu->stock <= 0) Stok sudah habis @elseif($menu->stock <= 5) Segera tambah stok @else Stok mencukupi @endif </td>

                                        <td>
                                            <div class="d-flex">

                                                <a href="{{ route('admin.menu.edit', $menu->id) }}" class="btn btn-primary shadow btn-xs sharp me-1" title="Edit">
                                                    <i class="fa fa-pencil"></i>
                                                </a>

                                                <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger shadow btn-xs sharp" title="Hapus">
                                                        <i class="fa fa-trash"></i>
                                                    </button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                    @empty

                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            Belum ada menu pada kategori ini.
                                        </td>
                                    </tr>

                                    @endforelse

                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

    @endforeach

</div>

@endsection
