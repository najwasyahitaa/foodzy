@extends('admin.layouts.app')

@section('title', 'Ulasan Pelanggan')

@section('content')
<main class="page-content">

    <h5>Ulasan Pelanggan</h5>
    <hr>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Nama Makanan</th>
                            <th>Rating</th>
                            <th>Ulasan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($ulasan ?? [] as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>{{ $item->makanan->nama_makanan ?? '-' }}</td>
                                <td>{{ $item->rating }} / 5</td>
                                <td>{{ $item->komentar }}</td>
                                <td>{{ $item->created_at->format('d-m-Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada ulasan pelanggan.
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