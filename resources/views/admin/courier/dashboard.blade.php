@extends('landing.layouts.app')

@section('title', 'Dashboard Kurir | Foodzy')

@section('content')
<style>
    .courier-dashboard { padding: 55px 0 80px; background: #fafafa; }
    .courier-heading { display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:28px; }
    .courier-heading h2 { color:#171717; font-weight:800; margin-bottom:6px; }
    .courier-stat { background:#fff; border:1px solid #eee; border-radius:14px; padding:22px; height:100%; box-shadow:0 5px 22px rgba(0,0,0,.035); }
    .courier-stat span { color:#777; font-size:14px; }
    .courier-stat strong { display:block; font-size:30px; color:#ff5e00; margin-top:5px; }
    .courier-panel { background:#fff; border:1px solid #eee; border-radius:14px; padding:22px; box-shadow:0 5px 22px rgba(0,0,0,.035); }
    .courier-table th { white-space:nowrap; color:#555; font-size:13px; }
    .courier-table td { vertical-align:middle; min-width:110px; }
    .courier-status { display:inline-block; padding:6px 10px; border-radius:30px; background:#fff1e8; color:#d94d00; font-size:12px; font-weight:700; }
    @media(max-width:767px){ .courier-panel{padding:14px;} }
</style>

<section class="breadcrumb-section position-relative fix bg-cover" style="background-image:url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }}')">
    <div class="container"><div class="breadcrumb-content">
        <h2 class="white-clr text-center">Dashboard Kurir</h2>
        <ul class="breadcrumb justify-content-center"><li><a href="{{ route('home') }}">Beranda</a></li><li>Dashboard Kurir</li></ul>
    </div></div>
</section>

<section class="courier-dashboard">
    <div class="container">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

        <div class="courier-heading">
            <div><h2>Halo, {{ Auth::user()->name }}!</h2><p class="mb-0 text-muted">Berikut daftar tugas pengantaran kamu.</p></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="theme-btn" type="submit">Logout</button></form>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3"><div class="courier-stat"><span>Total Tugas</span><strong>{{ $totalOrders }}</strong></div></div>
            <div class="col-6 col-lg-3"><div class="courier-stat"><span>Perlu Diantar</span><strong>{{ $readyOrders }}</strong></div></div>
            <div class="col-6 col-lg-3"><div class="courier-stat"><span>Dalam Perjalanan</span><strong>{{ $deliveryOrders }}</strong></div></div>
            <div class="col-6 col-lg-3"><div class="courier-stat"><span>Selesai</span><strong>{{ $completedOrders }}</strong></div></div>
        </div>

        <div class="courier-panel">
            <h4 class="mb-3">Daftar Pesanan Saya</h4>
            <div class="table-responsive">
                <table class="table courier-table align-middle">
                    <thead><tr><th>Kode</th><th>Penerima</th><th>Kontak</th><th>Alamat</th><th>Pesanan</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_code }}</strong><br><small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small></td>
                            <td>{{ $order->customer_name }}</td>
                            <td><a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a></td>
                            <td style="min-width:190px">{{ $order->customer_address }}</td>
                            <td style="min-width:160px">{{ $order->items_summary }}</td>
                            <td><span class="courier-status">{{ $order->status }}</span></td>
                            <td style="min-width:150px">
                                @if(in_array($order->status, ['Diproses', 'Sedang Disiapkan'], true))
                                    <form method="POST" action="{{ route('courier.orders.status', $order) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Dalam Perjalanan"><button class="btn btn-primary btn-sm" type="submit">Mulai Antar</button></form>
                                @elseif($order->status === 'Dalam Perjalanan')
                                    <form method="POST" action="{{ route('courier.orders.status', $order) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Pesanan Diterima"><button class="btn btn-success btn-sm" type="submit" onclick="return confirm('Konfirmasi bahwa pesanan sudah diterima pelanggan?')">Tandai Diterima</button></form>
                                @elseif($order->status === 'Pesanan Diterima')
                                    <span class="text-success fw-bold">Pengantaran selesai</span>
                                @else
                                    <span class="text-muted">Menunggu diproses admin</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4">Belum ada pesanan yang ditugaskan kepada kamu.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $orders->links() }}</div>
        </div>
    </div>
</section>
@endsection
