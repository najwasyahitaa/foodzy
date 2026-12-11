@extends('landing.layouts.app')

@section('title', 'Checkout | Foodzy')

@section('content')
<section class="breadcrumb-section position-relative fix bg-cover" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/hero/breadcrumb-banner.jpg);') }}') }}">
<div class="container">
<div class="breadcrumb-content">
<h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Checkout
                </h2>
<ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
<li>
<a href="{{ url('/') }}">
                            Home
                        </a>
</li>
<li>
<i class="fa-solid fa-angle-right"></i>
</li>
<li>
<a href="{{ url('/') }}">
                            Pages
                        </a>
</li>
<li>
<i class="fa-solid fa-angle-right"></i>
</li>
<li>
                        Checkout
                    </li>
</ul>
</div>
</div>
<img alt="img" class="bread-shape-start position-absolute" src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"/>
<img alt="img" class="bread-shape-end position-absolute d-sm-block d-none" src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"/>
</section>
<section class="shop-section position-relative z-1 fix section-padding">
<div class="container">
<div class="row g-4">
<div class="col-lg-8">
<div class="checkout-billing-details h-100">
<h4 class="text-black mb-lg-4 mb-3 wow fadeInUp" data-wow-delay="fadeInUp0.2s">Billing Details
                        </h4>
<form action="#0" class="billing-form">
<div class="row g-4">
<div class="col-sm-6">
<div class="form-group m-0">
<input placeholder="First Name" type="text"/>
</div>
</div>
<div class="col-sm-6">
<div class="form-group m-0">
<input placeholder="Last Name" type="text"/>
</div>
</div>
<div class="col-sm-6">
<div class="form-group m-0">
<input placeholder="Company Name" type="text"/>
</div>
</div>
<div class="col-sm-6">
<div class="form-group m-0">
<select name="select">
<option value="">Town / City</option>
<option value="">Us</option>
<option value="">Uk</option>
<option value="">Tr</option>
</select>
</div>
</div>
<div class="col-sm-6">
<div class="form-group m-0">
<select name="select">
<option value="">Country / Region*</option>
<option value="">Us</option>
<option value="">Uk</option>
<option value="">Tr</option>
</select>
</div>
</div>
<div class="col-sm-6">
<div class="form-group m-0">
<select name="select">
<option value="">State</option>
<option value="">Us</option>
<option value="">Uk</option>
<option value="">Tr</option>
</select>
</div>
</div>
<div class="col-sm-6">
<div class="form-group m-0">
<input placeholder="Apartment, Suite, unit, etc (Optional)" type="text"/>
</div>
</div>
<div class="col-sm-6">
<div class="form-group m-0">
<input placeholder="Zip Code" type="text"/>
</div>
</div>
<div class="col-sm-6">
<div class="form-group m-0">
<input placeholder="E-mail Address" type="text"/>
</div>
</div>
<div class="col-sm-6">
<div class="form-group m-0">
<input placeholder="Phone" type="text"/>
</div>
</div>
</div>
</form>
<div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mt-40">
<div>
<span class="text-black mb-3 d-block fs-16 wow fadeInUp" data-wow-delay="0.3s">Select a
                                    label for effective delivery:</span>
<div class="d-flex align-items-center gap-xl-3 gap-2">
<button class="btn office-tag d-flex align-items-center gap-1" type="button">
<i class="fa-solid fa-briefcase"></i> Home
                                    </button>
<button class="btn office-tag d-flex align-items-center gap-1" type="button">
<i class="fa-solid fa-briefcase"></i> OFFICE
                                    </button>
</div>
</div>
<button class="theme-btn px-4 rounded-2" type="button">
                                Save
                            </button>
</div>
</div>
</div>
<div class="col-lg-4">
<div class="shadow-cus d-flex flex-column justify-content-between coupon-group position-relative h-100 p-xl-4 p-3 rounded-3 bg-white wow fadeInDown" data-wow-delay="6.s">
<div class="div">
<h5 class="border-bottom pb-2 mb-3">Order Summary</h5>
<div class="d-flex flex-column gap-3 align-items-center pb-4">
<div class="order-summary d-flex justify-content-between w-100 gap-2">
<div class="d-flex align-items-center gap-3">
<img alt="" class="border rounded-2" height="40" src="{{ asset('assets/landing/img/inner/shop-cart.jpg') }}" width="40"/>
<div>
<h5 class="text-black fs-12 lh-1 max-w-180 fw-500">Spicy Mushroom Pasta</h5>
<span class="fw-semibold theme-clr fs-12">$24.00</span>
</div>
</div>
<div class="quantity-wrapper d-inline-flex align-items-center">
<button class="quantityDecrement" type="button">-</button>
<input readonly="" type="text" value="1"/>
<button class="quantityIncrement" type="button">+</button>
</div>
</div>
<div class="order-summary d-flex justify-content-between w-100 gap-2">
<div class="d-flex align-items-center gap-3">
<img alt="" class="border rounded-2" height="40" src="{{ asset('assets/landing/img/inner/shop-cart.jpg') }}" width="40"/>
<div>
<h5 class="text-black fs-12 lh-1 max-w-180 fw-500">Spicy Mushroom Pasta</h5>
<span class="fw-semibold theme-clr fs-12">$24.00</span>
</div>
</div>
<div class="quantity-wrapper d-inline-flex align-items-center">
<button class="quantityDecrement" type="button">-</button>
<input readonly="" type="text" value="1"/>
<button class="quantityIncrement" type="button">+</button>
</div>
</div>
<div class="order-summary d-flex justify-content-between w-100 gap-2">
<div class="d-flex align-items-center gap-3">
<img alt="" class="border rounded-2" height="40" src="{{ asset('assets/landing/img/inner/shop-cart.jpg') }}" width="40"/>
<div>
<h5 class="text-black fs-12 lh-1 max-w-180 fw-500">Spicy Mushroom Pasta</h5>
<span class="fw-semibold theme-clr fs-12">$24.00</span>
</div>
</div>
<div class="quantity-wrapper d-inline-flex align-items-center">
<button class="quantityDecrement" type="button">-</button>
<input readonly="" type="text" value="1"/>
<button class="quantityIncrement" type="button">+</button>
</div>
</div>
</div>
</div>
<div class="order-summary-footer">
<div class="d-flex flex-column">
<div class="d-flex align-items-center justify-content-between border-top pt-2 pb-1">
<span class="fs-12 text-black fw-medium">Subtotal</span>
<span class="fs-12 text-black fw-medium">$2,390.00</span>
</div>
<div class="d-flex align-items-center justify-content-between pb-2">
<span class="fs-12 text-black fw-medium">Subtotal</span>
<span class="fs-12 text-black fw-medium">$2,390.00</span>
</div>
<div class="d-flex align-items-center justify-content-between border-top pt-2 pb-3">
<span class="fs-12 text-black fw-medium">Total(USD)</span>
<span class="fs-12 text-black fw-medium">$2450.00</span>
</div>
</div>
<button class="theme-btn text-center justify-content-center w-100" type="button">
                                Confirm Order
                            </button>
</div>
</div>
</div>
</div>
</div>
<img alt="img" class="position-absolute bottom-0 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-pasta.png') }}"/>
</section>
@endsection
