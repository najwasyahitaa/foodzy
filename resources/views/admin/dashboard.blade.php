@extends('admin.layouts.app')

@section('title', 'Foodzy - Daftar Menu')
@section('page_title', 'Eksplorasi Menu Foodzy')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Daftar Menu -->
    <div class="col-lg-8">
        <!-- Filter Kategori -->
        <div class="d-flex gap-2 mb-4 flex-wrap">
            @foreach(['Semua', 'Burger', 'Nasi & Ayam', 'Pizza', 'Minuman'] as $cat)
                <a href="{{ route('foodzy.index', ['category' => $cat]) }}"
                   class="btn btn-sm {{ (request('category', 'Semua') == $cat) ? 'btn-foodzy' : 'btn-outline-secondary' }} rounded-pill px-3">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <!-- Grid Menu -->
        <div class="row g-3">
            @forelse($menus as $menu)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <img src="{{ $menu->image }}" alt="{{ $menu->name }}" class="card-img-top" style="height: 160px; object-fit: cover; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-dark align-self-start mb-2">{{ $menu->category }}</span>
                            <h6 class="fw-bold">{{ $menu->name }}</h6>
                            <p class="text-muted small flex-grow-1">{{ $menu->description }}</p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="fw-bold brand-accent">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $menu->id }}">
                                    <button type="submit" class="btn btn-sm btn-foodzy rounded-3">
                                        <i class="fas fa-plus me-1"></i> Tambah
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">Menu tidak ditemukan.</div>
            @endforelse
        </div>
    </div>

    <!-- Kolom Kanan: Keranjang & Form Checkout -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 85px;">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <h6 class="fw-bold mb-0">Keranjang Pesanan</h6>
                @if(!empty($cart))
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger btn-sm p-0 text-decoration-none">Kosongkan</button>
                    </form>
                @endif
            </div>

            @php $subtotal = 0; @endphp

            @if(empty($cart))
                <p class="text-center text-muted my-4 small">Keranjang masih kosong.</p>
            @else
                @foreach($cart as $id => $item)
                    @php $subtotal += $item['price'] * $item['qty']; @endphp
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <div class="fw-semibold small">{{ $item['name'] }}</div>
                            <div class="brand-accent small fw-bold">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <form action="{{ route('cart.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <input type="hidden" name="action" value="minus">
                                <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2">-</button>
                            </form>
                            <span class="small fw-bold">{{ $item['qty'] }}</span>
                            <form action="{{ route('cart.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <input type="hidden" name="action" value="plus">
                                <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2">+</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                @php
                    $delivery = $subtotal >= 50000 ? 0 : 10000;
                    $total = $subtotal + $delivery;
                @endphp

                <div class="small text-muted d-flex justify-content-between mb-1">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="small text-muted d-flex justify-content-between mb-2">
                    <span>Ongkir (Gratis min. 50rb)</span>
                    <span>{{ $delivery == 0 ? 'GRATIS' : 'Rp ' . number_format($delivery, 0, ',', '.') }}</span>
                </div>
                <div class="fw-bold d-flex justify-content-between border-top pt-2 mb-3">
                    <span>Total Bayar</span>
                    <span class="brand-accent">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <form action="{{ route('foodzy.checkout') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <input type="text" name="customer_name" class="form-control form-control-sm" placeholder="Nama Penerima" required>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="customer_phone" class="form-control form-control-sm" placeholder="No. WhatsApp" required>
                    </div>
                    <div class="mb-2">
                        <textarea name="customer_address" class="form-control form-control-sm" rows="2" placeholder="Alamat Lengkap Pengantaran" required></textarea>
                    </div>
                    <div class="mb-3">
                        <select name="payment_method" class="form-select form-select-sm">
                            <option value="COD">COD (Bayar di Tempat)</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-foodzy w-100 fw-semibold">Pesan Sekarang</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection