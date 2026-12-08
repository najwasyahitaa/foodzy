@extends('landing.layouts.app')
@section('content')
<main><div class="breacrumb-section"><div class="container"><div class="breadcrumb-text"><a href="{{ route('foodzy.index') }}">Beranda</a><span>Keranjang</span></div></div></div>
<section class="shopping-cart spad"><div class="container"><h3>Keranjang Belanja</h3><div class="cart-table table-responsive"><table><thead><tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Total</th><th></th></tr></thead><tbody id="cart-items"></tbody></table></div>
<div class="row"><div class="col-lg-6"><a href="{{ route('menu.index') }}" class="primary-btn">Tambah Menu</a></div><div class="col-lg-6"><div class="proceed-checkout"><ul><li class="subtotal">Subtotal <span id="cart-subtotal">Rp0</span></li><li class="cart-total">Total <span id="cart-total">Rp0</span></li></ul><a href="{{ route('checkout.index') }}" class="proceed-btn">LANJUT CHECKOUT</a></div></div></div></div></section></main>
@endsection



