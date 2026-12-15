
@extends('admin.layouts.app')

@section('title', 'Data Pesanan')
@section('page_title', 'Data Pesanan')
@section('page_subtitle', 'Kelola pesanan pelanggan')

@section('content')

<style>
    /* Mengubah warna tombol primary menjadi pink */
    .container-fluid .btn-primary {
        background-color: #EA7A9A !important;
        border-color: #EA7A9A !important;
        color: #ffffff !important;
    }

    .container-fluid .btn-primary:hover,
    .container-fluid .btn-primary:focus,
    .container-fluid .btn-primary:active {
        background-color: #ed8ea9 !important;
        border-color: #ed8ea9 !important;
        color: #ffffff !important;
    }
</style>

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header"><h4 class="card-title mb-0">Tambah Akun Kurir</h4></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.kurir.store') }}" class="row g-3">
                @csrf
                <div class="col-md-3"><input class="form-control" name="name" placeholder="Nama kurir" value="{{ old('name') }}" required></div>
                <div class="col-md-3"><input class="form-control" type="email" name="email" placeholder="Email kurir" value="{{ old('email') }}" required></div>
                <div class="col-md-2"><input class="form-control" type="password" name="password" placeholder="Password (min. 8)" required></div>
                <div class="col-md-2"><input class="form-control" type="password" name="password_confirmation" placeholder="Ulangi password" required></div>
                <div class="col-md-2"><button type="submit" class="btn btn-success w-100">Buat Akun</button></div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.pesanan.index') }}" class="row mb-4">

                <div class="col-md-5 mb-2">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari kode atau nama pelanggan"
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-4 mb-2">
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach(['Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Sedang Disiapkan', 'Diproses', 'Dalam Perjalanan', 'Pesanan Diterima', 'Dibatalkan'] as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary">
                        Cari Pesanan
                    </button>
                    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-light">
                        Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table border-no order-table mb-4 table-responsive-lg">
                    <thead class="thead-white">
                        <tr>
                            <th>Nomor Pesanan</th>
                            <th>Tanggal</th>
                            <th>Nama Pembeli</th>
                            <th>Menu Pesanan</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Kurir</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->order_code }}</td>

                                <td>
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </td>

                                <td>
                                    {{ $order->customer_name }}
                                    <br>
                                    <small>{{ $order->customer_phone }}</small>
                                </td>

                                <td>
                                    {{ $order->items_summary }}
                                </td>

                                <td>
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $order->status }}
                                </td>

                                <td>
                                    <form method="POST"
                                        action="{{ route('admin.pesanan.assign-courier', $order->id) }}">

                                        @csrf

                                        <select name="courier_id" class="form-control mb-2" required>
                                            <option value="">Pilih Kurir</option>

                                            @foreach($couriers as $courier)
                                                <option value="{{ $courier->id }}"
                                                    {{ $order->courier_id == $courier->id ? 'selected' : '' }}>
                                                    {{ $courier->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="btn btn-primary btn-sm">
                                            Tugaskan
                                        </button>
                                    </form>

                                    @if($order->courier)
                                        <small class="text-success">
                                            Kurir: {{ $order->courier->name }}
                                        </small>
                                    @else
                                        <small class="text-danger">
                                            Belum ditugaskan
                                        </small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $orders->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
