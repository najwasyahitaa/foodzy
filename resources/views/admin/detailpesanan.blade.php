@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<main class="page-content">

    <h5>Detail Pesanan</h5>
    <hr>

    <div class="card">
        <div class="card-body">

            <h6>Informasi Pelanggan</h6>

            <p>Nama: {{ $pesanan->user->name ?? '-' }}</p>
            <p>Alamat: {{ $pesanan->alamat_pengiriman }}</p>
            <p>No. Telepon: {{ $pesanan->no_telepon }}</p>
            <p>Catatan: {{ $pesanan->catatan ?? '-' }}</p>

            <hr>

            <h6>Daftar Makanan</h6>

            <div class="table-responsive">
                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Makanan</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($pesanan->detailPesanan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->makanan->nama_makanan ?? '-' }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <h6>Total Harga:
                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </h6>

            <hr>

            <form action="{{ url('/admin/pesanan/' . $pesanan->id . '/status') }}"
                  method="POST">

                @csrf
                @method('PATCH')

                <label class="form-label">Status Pesanan</label>

                <select name="status" class="form-select mb-3" required>
                    <option value="Menunggu Konfirmasi"
                        {{ $pesanan->status == 'Menunggu Konfirmasi' ? 'selected' : '' }}>
                        Menunggu Konfirmasi
                    </option>

                    <option value="Diproses"
                        {{ $pesanan->status == 'Diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="Siap Dikirim"
                        {{ $pesanan->status == 'Siap Dikirim' ? 'selected' : '' }}>
                        Siap Dikirim
                    </option>

                    <option value="Sedang Diantar"
                        {{ $pesanan->status == 'Sedang Diantar' ? 'selected' : '' }}>
                        Sedang Diantar
                    </option>

                    <option value="Selesai"
                        {{ $pesanan->status == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="Dibatalkan"
                        {{ $pesanan->status == 'Dibatalkan' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>

                <button type="submit" class="btn btn-success">
                    Simpan Status
                </button>

                <a href="{{ url('/admin/pesanan') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</main>
@endsection