@extends('admin.layouts.app')

@section('title', 'Data Pembayaran')

@section('content')
<main class="page-content">

    <h5>Data Pembayaran</h5>
    <hr>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Metode</th>
                            <th>Total Pembayaran</th>
                            <th>Bukti Transfer</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayaran ?? [] as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->pesanan->kode_pesanan ?? '-' }}</td>
                                <td>{{ $item->pesanan->user->name ?? '-' }}</td>
                                <td>{{ $item->metode_pembayaran }}</td>

                                <td>
                                    Rp{{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($item->bukti_transfer)
                                        <a href="{{ asset('storage/bukti-transfer/' . $item->bukti_transfer) }}"
                                           target="_blank">
                                            Lihat Bukti
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $item->status_pembayaran }}</td>

                                <td>
                                    <form action="{{ url('/admin/pembayaran/' . $item->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="status_pembayaran"
                                               value="Diverifikasi">

                                        <button type="submit" class="btn btn-success btn-sm">
                                            Verifikasi
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada data pembayaran.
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