@extends('admin.layouts.app')

@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')
@section('page_subtitle', 'Informasi pelanggan Foodzy')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-responsive-lg mb-0 table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Pelanggan</th>
                                    <th>Nomor HP</th>
                                    <th class="ps-5 width200">Alamat</th>
                                    <th>Total Pesanan</th>
                                    <th>Total Belanja</th>
                                    <th>Pesanan Terakhir</th>
                                </tr>
                            </thead>

                            <tbody id="customers">
                                @forelse ($customers as $customer)
                                    <tr class="btn-reveal-trigger">
                                        <td class="py-3">
                                            <div class="media d-flex align-items-center">
                                                <div class="avatar avatar-xl me-2">
                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                        style="width: 35px; height: 35px;">
                                                        <i class="flaticon-381-user-7"></i>
                                                    </div>
                                                </div>

                                                <div class="media-body">
                                                    <h5 class="mb-0 fs--1">
                                                        {{ $customer->customer_name }}
                                                    </h5>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="py-2">
                                            {{ $customer->customer_phone ?: '-' }}
                                        </td>

                                        <td class="py-2 ps-5">
                                            {{ $customer->customer_address ?: '-' }}
                                        </td>

                                        <td class="py-2">
                                            {{ $customer->total_orders }} kali
                                        </td>

                                        <td class="py-2">
                                            Rp{{ number_format($customer->total_spent, 0, ',', '.') }}
                                        </td>

                                        <td class="py-2">
                                            {{ \Carbon\Carbon::parse($customer->last_order_at)->format('d/m/Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            Belum ada data pelanggan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        {{ $customers->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
