
@extends('admin.layouts.app')

@section('title', 'Edit Menu')
@section('page_title', 'Edit Menu')
@section('page_subtitle', 'Perbarui informasi dan stok menu makanan')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-xl-12">
            <div class="filter cm-content-box box-primary">
                <div class="content-title SlideToolHeader">
                    <div class="cpa">
                        <i class="fa fa-pencil me-1"></i>
                        Form Edit Menu
                    </div>
                </div>

                <div class="cm-content-body form excerpt">
                    <div class="card-body">

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.menu.update', $menu->id) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-xl-6 mb-3">
                                    <label class="form-label">Nama Menu</label>
                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           value="{{ old('name', $menu->name) }}"
                                           required>
                                </div>

                                <div class="col-xl-6 mb-3">
                                    <label class="form-label">Kategori</label>
                                    <select name="category" class="form-control" required>
                                        <option value="" disabled {{ old('category', $menu->category) == '' ? 'selected' : '' }}>Pilih Kategori</option>
                                        <option value="Makanan" {{ old('category', $menu->category) == 'makanan' ? 'selected' : '' }}>Makanan</option>
                                        <option value="Minuman" {{ old('category', $menu->category) == 'minuman' ? 'selected' : '' }}>Minuman</option>
                                        <option value="Cemilan & Dessert" {{ old('category', $menu->category) == 'Cemilan & Dessert' ? 'selected' : '' }}>Cemilan & Dessert</option>
                                    </select>
                                </div>

                                <div class="col-xl-6 mb-3">
                                    <label class="form-label">Harga (Rp)</label>
                                    <input type="number"
                                           name="price"
                                           class="form-control"
                                           value="{{ old('price', $menu->price) }}"
                                           min="0"
                                           required>
                                </div>

                                <div class="col-xl-6 mb-3">
                                    <label class="form-label">Stok</label>
                                    <input type="number"
                                           name="stock"
                                           class="form-control"
                                           value="{{ old('stock', $menu->stock) }}"
                                           min="0"
                                           required>
                                </div>

                                <div class="col-xl-12 mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="description"
                                              class="form-control"
                                              rows="3">{{ old('description', $menu->description) }}</textarea>
                                </div>

                                <div class="col-xl-12 mb-3">
                                    <label class="form-label">Gambar Menu</label>

                                    @if($menu->image)
                                        <div class="mb-3">
                                            <img src="{{ str_starts_with($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image) }}"
                                                 alt="{{ $menu->name }}"
                                                 style="width:120px;height:120px;object-fit:cover;border-radius:8px;">
                                        </div>
                                    @endif

                                    <input type="file"
                                           name="image"
                                           class="form-control"
                                           accept=".jpg,.jpeg,.png,.webp">

                                    <small class="text-muted">
                                        Kosongkan jika tidak ingin mengganti gambar.
                                    </small>
                                </div>

                                <div class="col-xl-12 mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save me-1"></i>
                                        Simpan Perubahan
                                    </button>

                                    <a href="{{ route('admin.menu.index') }}"
                                       class="btn btn-light ms-2">
                                        Kembali
                                    </a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection