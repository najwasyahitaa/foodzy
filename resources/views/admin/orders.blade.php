@extends('admin.layouts.app')

@section('title', 'Foodzy - Riwayat Pesanan')
@section('page_title', 'Riwayat Pesanan Masuk')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Nama & Alamat</th>
                    <th>Detail Menu</th>
                    <th>Pembayaran</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->order_code }}</td>
                        <td>
                            <strong>{{ $order->customer_name }}</strong> ({{ $order->customer_phone }})<br>
                            <span class="text-muted">{{ $order->customer_address }}</span>
                        </td>
                        <td>{{ $order->items_summary }}</td>
                        <td>{{ $order->payment_method }}</td>
                        <td class="fw-bold brand-accent">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('orders.status') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $order->id }}">
                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm {{ $order->status == 'Selesai' ? 'bg-success text-white' : ($order->status == 'Dibatalkan' ? 'bg-danger text-white' : 'bg-warning text-dark') }}" style="width: 155px; font-weight: 600;">
                                    <option value="Sedang Diantar" {{ $order->status == 'Sedang Diantar' ? 'selected' : '' }}>Sedang Diantar</option>
                                    <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="Dibatalkan" {{ $order->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection