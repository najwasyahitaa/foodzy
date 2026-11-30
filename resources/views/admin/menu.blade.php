@extends('admin.layouts.app')

@section('title', 'Kelola Menu')

@section('content')
<main class="page-content">

    <h5>Kelola Menu Makanan</h5>
    <hr>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @elseif(session('error'))
        <script>
            Swal.fire({
                icon: "error",
                title: "GAGAL",
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif

    <div class="card">
        <div class="card-body">

            <a href="{{ url('/admin/menu/create') }}" class="btn btn-success mb-3">
                Tambah Menu
            </a>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Makanan</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($makanan ?? [] as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($item->foto)
                                        <img src="{{ asset('storage/makanan/' . $item->foto) }}"
                                             width="80"
                                             alt="{{ $item->nama_makanan }}">
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $item->nama_makanan }}</td>
                                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>{{ $item->stok }}</td>

                                <td>
                                    <a href="{{ url('/admin/menu/' . $item->id . '/edit') }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ url('/admin/menu/' . $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Data menu masih kosong.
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