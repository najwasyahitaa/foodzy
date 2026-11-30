@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<main class="page-content">

    <div class="page-breadcrumb mb-3">
        <h5>Dashboard</h5>
        <p>Selamat datang di halaman admin sistem pesan antar makanan.</p>
    </div>

    <hr>

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6>Total Menu</h6>
                    <h3>{{ $totalMenu ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6>Total Pesanan</h6>
                    <h3>{{ $totalPesanan ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6>Total Pelanggan</h6>
                    <h3>{{ $totalPelanggan ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6>Pesanan Baru</h6>
                    <h3>{{ $pesananBaru ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card mt-3">
        <div class="card-body">

            <h5 class="mb-3">Pesanan Terbaru</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pesananTerbaru ?? [] as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kode_pesanan }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                <td>{{ $item->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada pesanan.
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