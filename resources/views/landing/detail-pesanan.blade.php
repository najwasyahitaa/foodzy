@extends('landing.layouts.app')

@section('title', 'Detail Pesanan | Foodzy')

@section('content')
<section class="breadcrumb-section position-relative fix bg-cover" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/hero/breadcrumb-banner.jpg);') }}') }}">
<div class="container">
<div class="breadcrumb-content">
<h3 class="white-clr fs-1 fw-semibold text-center heading-font mb-2">
                    Track your Order
                </h3>
<p class="fs-16 text-white text-center mb-xxl-4 mb-3">
                    Get real-time updates on your delivery status
                </p>
<div class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 max-w-750 mx-auto p-2 mb-md-5 mb-4">
<form action="#" class="gap-2 d-flex align-items-center bg-white rounded-pill ps-4">
<input class="fs-14 w-100 py-2 px-2 border-0" placeholder="Enter your Order Number or Phone Number" type="text"/>
</form>
<div class="d-flex align-items-center gap-xl-4 gap-3">
<button class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill" type="submit">
<i class="fa-solid fa-magnifying-glass fs-14"></i> <span class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Search</span>
</button>
</div>
</div>
</div>
</div>
<img alt="img" class="bread-shape-start position-absolute" src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"/>
<img alt="img" class="bread-shape-end position-absolute d-sm-block d-none" src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"/>
</section>
<section class="reservation-section fix section-padding position-relative">
<div class="container">
<div class="shadow-cus p-lg-5 p-sm-4 p-3">
<div class="d-flex justify-content-between flex-wrap gap-2 mb-xxl-5 mb-xl-4 mb-3">
<div>
<h4 class="text-black mb-1 lh-1">Order #mOZAPIZZO896</h4>
<span class="text-clr fs-16">Place on:04.24 pm June 12, 2025</span>
</div>
<div>
<h4 class="text-black mb-1 lh-1 fs-20">Estimate Delivery</h4>
<span class="text-clr fs-16">05.13 pm, June 12 ,2025.</span>
</div>
</div>
<div class="progress-area mb-xxl-5 mb-xl-4 mb-3">
<div class="d-flex align-items-end justify-content-between gap-2 mb-2">
<h4 class="text-black fw-500 text-capitalize">delivery Progress</h4>
<h4 class="text-black fw-500 text-capitalize">34%</h4>
</div>
<div class="progress">
<div aria-valuemax="100" aria-valuemin="0" aria-valuenow="75" class="progress-bar w-50" role="progressbar"></div>
</div>
</div>
<div class="d-flex align-items-center gap-2 bg-gray-10 rounded py-2 px-3 mb-40">
<img alt="img" src="{{ asset('assets/landing/img/icons/pre-icon.png') }}"/>
<div>
<h6 class="fw-500 text-black lh-1">Preparing</h6>
<span class="fs-14 text-clr">Your order is being prepared.</span>
</div>
</div>
<h4 class="text-black mb-lg-4 mb-sm-3 mb-2">Order Timeline</h4>
<ul class="preparetion-traking">
<li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 active">
<i class="fa-solid fa-circle fs-20 text-clr"></i>
<div>
<h5 class="fw-500 fs-20 text-black mb-2 lh-1">Order Placed</h5>
<p class="fs-14 text-clr mb-1 lh-1">your order has been received by our system</p>
<p class="text-black fs-14 m-0">June12, 04.24 pm</p>
</div>
</li>
<li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 active">
<i class="fa-solid fa-circle fs-20 text-clr"></i>
<div>
<h5 class="fw-500 fs-20 text-black mb-2 lh-1">Order Confirmed</h5>
<p class="fs-14 text-clr mb-1 lh-1">We’ve confirmed the order with the restaurant.</p>
<p class="text-black fs-14 m-0">June12, 04.24 pm</p>
</div>
</li>
<li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 active">
<i class="fa-solid fa-circle fs-20 text-clr"></i>
<div>
<h5 class="fw-500 fs-20 text-black mb-2 lh-1">Food Preparation</h5>
<p class="fs-14 text-clr mb-1 lh-1">The restaurant is preparing your food.</p>
<p class="text-black fs-14 m-0">June12, 04.24 pm</p>
</div>
</li>
<li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
<i class="fa-solid fa-circle fs-20 text-clr"></i>
<div>
<h5 class="fw-500 fs-20 text-black mb-2 lh-1">Ready for Pickup</h5>
<p class="fs-14 text-clr mb-1 lh-1">Your order is ready for pickup by the delivery person.
                            </p>
<p class="text-black fs-14 m-0">June12, 04.24 pm</p>
</div>
</li>
<li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
<i class="fa-solid fa-circle fs-20 text-clr"></i>
<div>
<h5 class="fw-500 fs-20 text-black mb-2 lh-1">Picked Up</h5>
<p class="fs-14 text-clr mb-1 lh-1">Our delivery partner is on the way from the restaurant.
                            </p>
<p class="text-black fs-14 m-0">June12, 04.24 pm</p>
</div>
</li>
<li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
<i class="fa-solid fa-circle fs-20 text-clr"></i>
<div>
<h5 class="fw-500 fs-20 text-black mb-2 lh-1">On the Way</h5>
<p class="fs-14 text-clr mb-1 lh-1">Your order is arriving to your location.</p>
<p class="text-black fs-14 m-0">June12, 04.24 pm</p>
</div>
</li>
<li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2">
<i class="fa-solid fa-circle fs-20 text-clr"></i>
<div>
<h5 class="fw-500 fs-20 text-black mb-2 lh-1">Delivered</h5>
<p class="fs-14 text-clr mb-1 lh-1">You’ve received the order. Enjoy your meal!</p>
<p class="text-black fs-14 m-0">June12, 04.24 pm</p>
</div>
</li>
</ul>
</div>
<div class="traking-order mb-60">
<div class="row g-4">
<div class="col-md-6">
<div class="delivery-box-indetails h-100 shadow-cus rounded wow fadeInUp" data-wow-delay="0.4s">
<h5 class="fs-20 text-black fw-semibold mb-xl-3 mb-2">Delivery Details</h5>
<div class="d-flex align-items-center gap-2 mb-xl-4 mb-3">
<img alt="img" class="rounded-circle" height="40" src="{{ asset('assets/landing/img/inner/delivery-thumb01.png') }}" width="40"/>
<div>
<h5 class="text-black lh-1 fs-16">Michal Rodrigues</h5>
<div class="d-flex align-items-center gap-1 fs-14">
                                        ⭐ 4.6 (50 deliveries)
                                    </div>
</div>
</div>
<div class="bg-gray-10 fs-16 text-black rounded py-2 px-3 mb-3">
                                Some Current Task
                            </div>
<div class="d-flex align-items-center gap-2 mb-3">
<div class="bg-gray-10 py-2 px-3 rounded w-100">
<span class="fs-14 text-clr d-block lh-1 mb-1">Estimated Arrival</span>
<span class="text-black fs-16 fw-semibold d-block">Directions</span>
</div>
<div class="bg-gray-10 py-2 px-3 rounded w-100">
<span class="fs-14 text-clr d-block lh-1 mb-1">Current Distance</span>
<span class="text-black fs-16 fw-semibold d-block">Estimates</span>
</div>
</div>
<div class="d-flex align-items-center gap-2">
<a class="h-40px w-100 shadow-cus text-center py-1 px-2 text-black fs-16 fw-500" href="{{ url('/kontak') }}">
                                    Call
                                </a>
<a class="theme-btn w-100 justify-content-center fs-16 fw-500 h-40px" href="{{ url('/kontak') }}">
                                    Message
                                </a>
</div>
</div>
</div>
<div class="col-md-6">
<div class="delivery-box-indetails h-100 shadow-cus rounded wow fadeInUp" data-wow-delay="0.6s">
<h5 class="fs-20 text-black fw-semibold mb-xl-3 mb-2">Restaurant</h5>
<div class="d-flex align-items-center gap-2 mb-xl-4 mb-3">
<img alt="img" class="rounded-circle" height="40" src="{{ asset('assets/landing/img/inner/delivery-thumb02.png') }}" width="40"/>
<div>
<h5 class="text-black lh-1 fs-16">Hilsa of Bengal Restaurant</h5>
<div class="d-flex align-items-center gap-1 fs-14">
                                        ⭐ 4.8 (Top Rated)
                                    </div>
</div>
</div>
<ul class="bg-gray-10 gap-2 d-flex flex-column fs-16 text-black rounded p-xxl-4 p-3">
<li class="d-flex align-items-center gap-1 fs-16 text-black">
<i class="fa-solid fa-circle text-clr"></i> 2464 Royal Ln. Mesa, New Jersey 45463
                                </li>
<li class="d-flex align-items-center gap-1 fs-16 text-black">
<i class="fa-solid fa-circle text-clr"></i> (217) 555-0113
                                </li>
<li class="d-flex align-items-center gap-1 fs-16 text-black">
<i class="fa-solid fa-circle text-clr"></i> Saturday To Friday 09.00 am to 11.00
                                </li>
</ul>
</div>
</div>
</div>
</div>
<div class="shadow-cus p-lg-5 p-sm-4 p-3">
<ul class="d-flex flex-column gap-xl-3 gap-2">
<li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Order Summary
                        <div class="theme-btn rounded-1 h-44px fw-semibold theme-opacity-10 text-capitalize fs-14">
<span class="theme-clr">Processing</span>
</div>
</li>
<li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Order ID:
                        <span>ORD-87494762</span>
</li>
<li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Payment:
                        <span class="text-clr">Paid online</span>
</li>
<li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Estimated delivery:
                        <span class="text-clr">2025-07-11 | 19:57 pm</span>
</li>
</ul>
<div class="border-bottom my-xl-5 my-4"></div>
<ul class="d-flex flex-column gap-xl-3 gap-2">
<li class="d-flex align-items-center justify-content-between fs-20 fw-semibold text-black">
                        Items:
                    </li>
<li class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
<div class="d-flex gap-2">
<img alt="img" class="rounded-circle" height="24" src="{{ asset('assets/landing/img/inner/traking-item1.png') }}" width="24"/>
<div>
<span class="fs-16 fw-semibold text-black mb-1">Delivery Fees:</span>
<span class="fs-14 text-black fw-normal d-block">(1 x $12.50)</span>
</div>
</div>
<span>$12.50</span>
</li>
<li class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
<div class="d-flex gap-2">
<img alt="img" class="rounded-circle" height="24" src="{{ asset('assets/landing/img/inner/traking-item2.png') }}" width="24"/>
<div>
<span class="fs-16 fw-semibold text-black mb-1">Classic Cheeseburger</span>
<span class="fs-14 text-black fw-normal d-block">(2 x $7.99)</span>
</div>
</div>
<span>$12.50</span>
</li>
<li class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
<div class="d-flex gap-2">
<img alt="img" class="rounded-circle" height="24" src="{{ asset('assets/landing/img/inner/traking-item3.png') }}" width="24"/>
<div>
<span class="fs-16 fw-semibold text-black mb-1">Chocolate Brownie Sundae</span>
<span class="fs-14 text-black fw-normal d-block">(1 x $3.49)</span>
</div>
</div>
<span>$12.50</span>
</li>
</ul>
<div class="border-bottom my-xl-5 my-4"></div>
<ul class="d-flex flex-column gap-xl-3 gap-2">
<li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Subtotal:
                    </li>
<li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Delivery Fees:
                        <span>$31.97</span>
</li>
<li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Tax:
                        <span>$3.00</span>
</li>
<li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                        Total:
                        <span>$34.97</span>
</li>
</ul>
</div>
</div>
<img alt="img" class="position-absolute top-40 end-0 float-bob-y z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-pasta.png') }}"/>
</section>
@endsection
