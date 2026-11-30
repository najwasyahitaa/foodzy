@extends('admin.layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<main class="page-content">

    <h5>Laporan Penjualan</h5>
    <hr>

    <div class="card">
        <div class="card-body">

            <h6>Total Pendapatan</h6>

            <h3 class="text-success">
                Rp{{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
            </h3>

            <hr>

            <h6>Riwayat Penjualan</h6>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporan ?? [] as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kode_pesanan }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                <td>
                                    Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>
                                <td>{{ $item->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data penjualan.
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