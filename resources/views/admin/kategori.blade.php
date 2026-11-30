@extends('admin.layouts.app')

@section('title', 'Kategori Makanan')

@section('content')
<main class="page-content">

    <h5>Kategori Makanan</h5>
    <hr>

    <div class="card">
        <div class="card-body">

            <a href="{{ url('/admin/kategori/create') }}" class="btn btn-success mb-3">
                Tambah Kategori
            </a>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kategori ?? [] as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_kategori }}</td>
                                <td>{{ $item->deskripsi ?? '-' }}</td>

                                <td>
                                    <a href="{{ url('/admin/kategori/' . $item->id . '/edit') }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ url('/admin/kategori/' . $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus kategori ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada kategori makanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</main>
@endsection