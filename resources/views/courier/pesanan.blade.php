@extends('admin.layouts.app')

@section('title', 'Pesanan Kurir | Foodzy')

@section('content')

{{-- BREADCRUMB --}}
<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">

    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr text-center">
                Pesanan Pengantaran
            </h2>

            <ul class="breadcrumb justify-content-center">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li>Pesanan Kurir</li>
            </ul>
        </div>
    </div>
</section>

{{-- DAFTAR TUGAS KURIR --}}
<section class="shop-section section-padding">
    <div class="container">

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

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h3>Daftar Tugas Pengantaran</h3>
                <p class="text-clr mb-0">
                    Kelola pesanan yang ditugaskan kepada kamu.
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="theme-btn">
                    Logout
                </button>
            </form>
        </div>

        <div class="table-responsive border rounded-3 p-3">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Penerima</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Pesanan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_code }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->customer_phone }}</td>
                            <td>{{ $order->customer_address }}</td>
                            <td>{{ $order->items_summary }}</td>
                            <td>{{ $order->status }}</td>

                            <td>
                                @if($order->status === 'Sedang Disiapkan')
                                    <form method="POST"
                                        action="{{ route('courier.orders.status', $order) }}">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                            name="status"
                                            value="Dalam Perjalanan">

                                        <button type="submit"
                                            class="btn btn-primary btn-sm">
                                            Mulai Antar
                                        </button>
                                    </form>

                                @elseif($order->status === 'Dalam Perjalanan')
                                    <form method="POST"
                                        action="{{ route('courier.orders.status', $order) }}">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                            name="status"
                                            value="Pesanan Diterima">

                                        <button type="submit"
                                            class="btn btn-success btn-sm">
                                            Tandai Diterima
                                        </button>
                                    </form>

                                @else
                                    <span class="text-clr">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Belum ada pesanan yang ditugaskan.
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
</section>

@endsection
