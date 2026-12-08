@extends('landing.layouts.app')
@section('content')
<main><div class="breacrumb-section"><div class="container"><div class="breadcrumb-text"><a href="{{ route('foodzy.index') }}">Beranda</a><a href="{{ route('keranjang.index') }}">Keranjang</a><span>Checkout</span></div></div></div>
<section class="checkout-section spad"><div class="container"><form id="checkout-form" class="checkout-form"><div class="row"><div class="col-lg-6"><h4>Alamat Pengantaran</h4>
<label>Nama Lengkap *</label><input name="name" required>
<label>No. HP *</label><input name="phone" required>
<label>Email</label><input name="email" type="email">
<label>Alamat Lengkap *</label><textarea name="address" rows="4" required></textarea>
<label>Kota / Kecamatan *</label><input name="district" required>
<label>Catatan Pesanan</label><textarea name="notes" rows="2"></textarea>
</div><div class="col-lg-6"><div class="place-order"><h4>Ringkasan Pesanan</h4><div id="checkout-summary"></div><div class="payment-check"><h5>Metode Pembayaran</h5><div class="pc-item"><label><input type="radio" name="payment" value="COD" checked> Bayar di Tempat (COD)</label></div><div class="pc-item"><label><input type="radio" name="payment" value="Transfer"> Transfer Bank</label></div><p class="mt-3">* Tidak menggunakan kurir. Pengantaran dikelola langsung oleh penjual.</p></div><button type="submit" class="site-btn place-btn">Buat Pesanan</button></div></div></div></form></div></section></main>
@endsection



