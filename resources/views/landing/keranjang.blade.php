@extends('landing.layouts.app')

@section('title', 'Keranjang | Foodzy')

@section('content')
<section class="breadcrumb-section position-relative fix bg-cover" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/hero/breadcrumb-banner.jpg);') }}') }}">
<div class="container">
<div class="breadcrumb-content">
<h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Cart Page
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
                        Cart Page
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
<div class="col-lg-9">
<div class="table-cart-inner p-xxl-4 p-xl-4 p-3">
<div class="table-responsive">
<table class="table m-0 align-middle table-borderless">
<thead>
<tr>
<th class="pb-lg-4 pb-3">
<div class="fs-18 fw-semibold text-black m-0">Item</div>
</th>
<th class="pb-lg-4 pb-3">
<div class="fs-18 fw-semibold text-black m-0">Price</div>
</th>
<th class="pb-lg-4 pb-3">
<div class="fs-18 fw-semibold text-black m-0">Quantity</div>
</th>
<th class="pb-lg-4 pb-3">
<div class="fs-18 fw-semibold text-black m-0">Subtotal</div>
</th>
<th class="pb-lg-4 pb-3">
<div class="fs-18 fw-semibold text-black m-0">Remove</div>
</th>
</tr>
</thead>
<tbody>
<tr class="border overflow-hidden rounded">
<td class="p-3">
<a class="d-flex align-items-center gap-3" href="{{ url('/checkout') }}">
<img alt="" class="border rounded-2" src="{{ asset('assets/landing/img/inner/shop-cart.jpg') }}"/>
<h5 class="text-black max-w-180 fw-500">Spicy Mushroom Pasta</h5>
</a>
</td>
<td class="p-3">
<h5 class="theme-clr fw-500">$12.00</h5>
</td>
<td class="p-3">
<div class="wow fadeInUp" data-wow-delay="0.7s">
<div class="quantity-wrapper d-inline-flex align-items-center">
<button class="quantityDecrement" type="button">-</button>
<input readonly="" type="text" value="1"/>
<button class="quantityIncrement" type="button">+</button>
</div>
</div>
</td>
<td class="p-3">
<h5 class="p-3 theme-clr fw-500">$24.00 </h5>
</td>
<td class="text-center">
<button class="text-center btn p-0 border-0" type="button"><i class="fa-solid fa-xmark"></i></button>
</td>
</tr>
<tr class="border overflow-hidden rounded">
<td class="p-3">
<a class="d-flex align-items-center gap-3" href="{{ url('/checkout') }}">
<img alt="" class="border rounded-2" src="{{ asset('assets/landing/img/inner/shop-cart.jpg') }}"/>
<h5 class="text-black max-w-180 fw-500">Spicy Mushroom Pasta</h5>
</a>
</td>
<td class="p-3">
<h5 class="theme-clr fw-500">$44.00</h5>
</td>
<td class="p-3">
<div class="wow fadeInUp" data-wow-delay="0.7s">
<div class="quantity-wrapper d-inline-flex align-items-center">
<button class="quantityDecrement" type="button">-</button>
<input readonly="" type="text" value="1"/>
<button class="quantityIncrement" type="button">+</button>
</div>
</div>
</td>
<td class="p-3">
<h5 class="p-3 theme-clr fw-500">$24.00 </h5>
</td>
<td class="text-center">
<button class="text-center btn p-0 border-0" type="button"><i class="fa-solid fa-xmark"></i></button>
</td>
</tr>
<tr class="border overflow-hidden rounded">
<td class="p-3">
<a class="d-flex align-items-center gap-3" href="{{ url('/checkout') }}">
<img alt="" class="border rounded-2" src="{{ asset('assets/landing/img/inner/shop-cart.jpg') }}"/>
<h5 class="text-black max-w-180 fw-500">Spicy Mushroom Pasta</h5>
</a>
</td>
<td class="p-3">
<h5 class="theme-clr fw-500">$09.00</h5>
</td>
<td class="p-3">
<div class="wow fadeInUp" data-wow-delay="0.7s">
<div class="quantity-wrapper d-inline-flex align-items-center">
<button class="quantityDecrement" type="button">-</button>
<input readonly="" type="text" value="1"/>
<button class="quantityIncrement" type="button">+</button>
</div>
</div>
</td>
<td class="p-3">
<h5 class="p-3 theme-clr fw-500">$09.00</h5>
</td>
<td class="text-center">
<button class="text-center btn p-0 border-0" type="button"><i class="fa-solid fa-xmark"></i></button>
</td>
</tr>
<tr class="border overflow-hidden rounded">
<td class="p-3">
<a class="d-flex align-items-center gap-3" href="{{ url('/checkout') }}">
<img alt="" class="border rounded-2" src="{{ asset('assets/landing/img/inner/shop-cart.jpg') }}"/>
<h5 class="text-black max-w-180 fw-500">Spicy Mushroom Pasta</h5>
</a>
</td>
<td class="p-3">
<h5 class="theme-clr fw-500">$22.00</h5>
</td>
<td class="p-3">
<div class="wow fadeInUp" data-wow-delay="0.7s">
<div class="quantity-wrapper d-inline-flex align-items-center">
<button class="quantityDecrement" type="button">-</button>
<input readonly="" type="text" value="1"/>
<button class="quantityIncrement" type="button">+</button>
</div>
</div>
</td>
<td class="p-3">
<h5 class="p-3 theme-clr fw-500">$44.00</h5>
</td>
<td class="text-center">
<button class="text-center btn p-0 border-0" type="button"><i class="fa-solid fa-xmark"></i></button>
</td>
</tr>
<tr class="border overflow-hidden rounded">
<td class="p-3">
<a class="d-flex align-items-center gap-3" href="{{ url('/checkout') }}">
<img alt="" class="border rounded-2" src="{{ asset('assets/landing/img/inner/shop-cart.jpg') }}"/>
<h5 class="text-black max-w-180 fw-500">Spicy Mushroom Pasta</h5>
</a>
</td>
<td class="p-3">
<h5 class="theme-clr fw-500">$44.00</h5>
</td>
<td class="p-3">
<div class="wow fadeInUp" data-wow-delay="0.7s">
<div class="quantity-wrapper d-inline-flex align-items-center">
<button class="quantityDecrement" type="button">-</button>
<input readonly="" type="text" value="1"/>
<button class="quantityIncrement" type="button">+</button>
</div>
</div>
</td>
<td class="p-3">
<h5 class="p-3 theme-clr fw-500">$44.00</h5>
</td>
<td class="text-center">
<button class="text-center btn p-0 border-0" type="button"><i class="fa-solid fa-xmark"></i></button>
</td>
</tr>
</tbody>
</table>
</div>
<div class="d-flex align-items-center gap-4 mt-4">
<h6 class="text-black">Back</h6>
<button class="theme-btn rounded-2" type="button">
                                Cancel Order
                            </button>
</div>
</div>
</div>
<div class="col-lg-3">
<div class="d-flex flex-column gap-3">
<div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown" data-wow-delay="4.s">
<h5 class="border-bottom pb-2 mb-3">Coupon Code</h5>
<input class="mb-3" placeholder="Enter your Coupon Code" type="text"/>
<button class="theme-btn justify-content-center w-100 btn-outline-theme" type="button">
                                Apply Your Coupon
                            </button>
</div>
<div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown" data-wow-delay="6.s">
<h5 class="border-bottom pb-2 mb-3">Order Summary</h5>
<div class="d-flex flex-column gap-2">
<div class="d-flex align-items-center justify-content-between">
<span class="fs-16 text-color">Discount</span>
<span class="fs-16 text-black fw-medium">$20.00</span>
</div>
<div class="d-flex align-items-center justify-content-between">
<span class="fs-16 text-color">Delivery</span>
<span class="fs-16 text-black fw-medium">$2.00</span>
</div>
<div class="d-flex align-items-center justify-content-between">
<span class="fs-16 text-color">Tax</span>
<span class="fs-16 text-black fw-medium">$2.98</span>
</div>
<div class="d-flex align-items-center justify-content-between">
<span class="fs-16 text-color">Total</span>
<span class="fs-16 text-black fw-medium">$349.00</span>
</div>
</div>
</div>
<div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown" data-wow-delay="8.s">
<h5 class="border-bottom pb-2 mb-3">Payment Method</h5>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
<button class="btn p-0 border rounded-2 w-44px h-40px" type="button">
<img alt="img" height="30" src="{{ asset('assets/landing/img/icons/payment.png') }}" width="30"/>
</button>
<button class="btn p-0 border rounded-2 w-44px h-40px" type="button">
<img alt="img" height="30" src="{{ asset('assets/landing/img/icons/payment.png') }}" width="30"/>
</button>
<button class="btn p-0 border rounded-2 w-44px h-40px" type="button">
<img alt="img" height="30" src="{{ asset('assets/landing/img/icons/payment.png') }}" width="30"/>
</button>
<button class="btn p-0 border rounded-2 w-44px h-40px" type="button">
<img alt="img" height="30" src="{{ asset('assets/landing/img/icons/payment.png') }}" width="30"/>
</button>
<button class="btn p-0 border rounded-2 w-44px h-40px" type="button">
<img alt="img" height="30" src="{{ asset('assets/landing/img/icons/payment.png') }}" width="30"/>
</button>
</div>
<button class="theme-btn text-center justify-content-center w-100" type="button">
                                Apply Your Coupon
                            </button>
</div>
</div>
</div>
</div>
</div>
<img alt="img" class="position-absolute bottom-0 pb-100 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-pasta.png') }}"/>
</section>
@endsection
