@extends('layouts.app')

@section('title', 'Single Food Menu - Foodzy')

@section('content')
 Back To Top start 
 <button id="back-top" class="back-to-top">
            <i class="fa-regular fa-arrow-up"></i>
        </button> 
 Preloader Start 
<div class="preloader" id="preloader">
<div class="animation-preloader">
<div class="spinner">
</div>
<div class="txt-loading">
<span class="letters-loading" data-text-preloader="M">
                    M
                </span>
<span class="letters-loading" data-text-preloader="O">
                    O
                </span>
<span class="letters-loading" data-text-preloader="Z">
                    Z
                </span>
<span class="letters-loading" data-text-preloader="Z">
                    Z
                </span>
<span class="letters-loading" data-text-preloader="O">
                    O
                </span>
</div>
<p class="text-center">Loading</p>
</div>
<div class="loader">
<div class="row">
<div class="col-3 loader-section section-left">
<div class="bg"></div>
</div>
<div class="col-3 loader-section section-left">
<div class="bg"></div>
</div>
<div class="col-3 loader-section section-right">
<div class="bg"></div>
</div>
<div class="col-3 loader-section section-right">
<div class="bg"></div>
</div>
</div>
</div>
</div>
 Offcanvas Area Start 
<div class="fix-area">
<div class="offcanvas__info">
<div class="offcanvas__wrapper">
<div class="offcanvas__content">
<div class="offcanvas__top mb-4 d-flex justify-content-between align-items-center">
<div class="offcanvas__logo">
<a href="{{ route('home') }}">
<img alt="logo-img" src="{{ asset('assets/landing/img/logo/logo-white.png') }}"/>
</a>
</div>
<div class="offcanvas__close">
<button>
<i class="fas fa-times"></i>
</button>
</div>
</div>
<div class="mobile-menu fix mb-3"></div>
<div class="offcanvas__contact">
<div class="mb-4 d-xl-block d-none">
<h4 class="mb-2">Demo</h4>
<a class="w-75 d-center" href="{{ route('home') }}">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/hero/home1.jpg') }}"/>
</a>
</div>
<h4>Contact Info</h4>
<ul>
<li class="d-flex align-items-center">
<div class="offcanvas__contact-icon">
<i class="fal fa-map-marker-alt"></i>
</div>
<div class="offcanvas__contact-text">
<a href="#" target="_blank">Strits Es/154 Maces Road 1/8 United State</a>
</div>
</li>
<li class="d-flex align-items-center">
<div class="offcanvas__contact-icon mr-15">
<i class="fal fa-envelope"></i>
</div>
<div class="offcanvas__contact-text">
<a href="mailto:info@example.com"><span class="mailto:info@example.com">info@example.com</span></a>
<a href="mailto:info@example.com"><span class="mailto:info@example.com">ex@example.com</span></a>
</div>
</li>
<li class="d-flex align-items-center">
<div class="offcanvas__contact-icon mr-15">
<i class="fal fa-clock"></i>
</div>
<div class="offcanvas__contact-text">
<a href="#" target="_blank">Sat-friday, 02am -09pm</a>
</div>
</li>
<li class="d-flex align-items-center">
<div class="offcanvas__contact-icon mr-15">
<i class="far fa-phone"></i>
</div>
<div class="offcanvas__contact-text">
<a class="d-block" href="tel:+11002345909">365 5552-0127</a>
<a href="tel:+11002345909">5421 5545 5422</a>
</div>
</li>
</ul>
<div class="header-button mt-4">
<a class="theme-btn d-inline-flex text-white justify-content-center align-items-center gap-xxl-2 gap-2 fs-16 rounded-1 fw-500 black-clr overflow-hidden" href="contact.html">
                                Get Start
                                <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
<div class="social-icon d-flex align-items-center">
<a href="#"><i class="fab fa-facebook-f"></i></a>
<a href="#"><i class="fab fa-twitter"></i></a>
<a href="#"><i class="fab fa-youtube"></i></a>
<a href="#"><i class="fab fa-linkedin-in"></i></a>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="offcanvas__overlay"></div>
 Header Section Start 
 Hero section start 
<section class="breadcrumb-section position-relative fix bg-cover" style="background-image: url(assets/img/hero/breadcrumb-banner.jpg);">
<div class="container">
<div class="breadcrumb-content">
<h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Single Food Menu
                </h2>
<ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
<li>
<a href="{{ route('home') }}">
                            Home
                        </a>
</li>
<li>
<i class="fa-solid fa-angle-right"></i>
</li>
<li>
<a href="{{ route('home') }}">
                            Pages
                        </a>
</li>
<li>
<i class="fa-solid fa-angle-right"></i>
</li>
<li>
                        Single Food Menu
                    </li>
</ul>
</div>
</div>
<img alt="img" class="bread-shape-start position-absolute" src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"/>
<img alt="img" class="bread-shape-end position-absolute d-sm-block d-none" src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"/>
</section>
- single food menu Section 
<section class="single-food-section position-relative z-1 fix section-padding">
<div class="container">
<div class="row g-4 mb-lg-5 mb-4">
<div class="col-md-6">
<div class="single-food-inner">
<div class="mb-3">
<h3 class="text-black pb-lg-1 pb-0 fs-32 body-font fw-bold">Special Menu</h3>
<img alt="img" src="{{ asset('assets/landing/img/inner/single-menu-line.png') }}"/>
</div>
<div class="d-flex flex-column gap-4">
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Mozza Signature Burger
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Tandoori Chicken
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Mushroom Delight
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Chocolate Chip Waffle
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Cream with Bun
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
</div>
</div>
</div>
<div class="col-md-6">
<div class="single-food-inner">
<div class="mb-3">
<h3 class="text-black pb-lg-1 pb-0 fs-32 body-font fw-bold">Regular Menu</h3>
<img alt="img" src="{{ asset('assets/landing/img/inner/single-menu-line.png') }}"/>
</div>
<div class="d-flex flex-column gap-4">
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Margherita (12")
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Chicken Supreme
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Mozza Meat Lovers
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            BBQ Chicken Wrap
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Mozza Club Sandwich
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="row g-4 mb-lg-5 mb-4">
<div class="col-md-6">
<div class="single-food-inner">
<div class="mb-3">
<h3 class="text-black pb-lg-1 pb-0 fs-32 body-font fw-bold">Desert Menu</h3>
<img alt="img" src="{{ asset('assets/landing/img/inner/single-menu-line.png') }}"/>
</div>
<div class="d-flex flex-column gap-4">
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Molten Lava Cake
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$6.99</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Chocolate Brownie
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Choco Chip Waffle
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Strawberry Cheesecake
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Oreo Blast Sundae
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
</div>
</div>
</div>
<div class="col-md-6">
<div class="single-food-inner">
<div class="mb-3">
<h3 class="text-black pb-lg-1 pb-0 fs-32 body-font fw-bold">Beverage Menu</h3>
<img alt="img" src="{{ asset('assets/landing/img/inner/single-menu-line.png') }}"/>
</div>
<div class="d-flex flex-column gap-4">
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Espresso
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Americano
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Masala Milk Tea
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Hot Chocolate
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Cold Brew with Cream
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="row g-4">
<div class="col-md-6">
<div class="single-food-inner">
<div class="mb-3">
<h3 class="text-black pb-lg-1 pb-0 fs-32 body-font fw-bold">Fast Food Menu</h3>
<img alt="img" src="{{ asset('assets/landing/img/inner/single-menu-line.png') }}"/>
</div>
<div class="d-flex flex-column gap-4">
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Mozza Beef Burger
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$6.99</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Crispy Chicken Burger
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            BBQ Chicken Wrap
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Paneer Tikka Roll
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Garlic Bread (4 pcs)
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
</div>
</div>
</div>
<div class="col-md-6">
<div class="single-food-inner">
<div class="mb-3">
<h3 class="text-black pb-lg-1 pb-0 fs-32 body-font fw-bold">Chinese Menu</h3>
<img alt="img" src="{{ asset('assets/landing/img/inner/single-menu-line.png') }}"/>
</div>
<div class="d-flex flex-column gap-4">
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Chicken Hakka Noodles
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Beef Chow Mein
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Egg Fried Rice
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Mixed Fried Rice
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
<div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown" data-wow-delay="0.1s">
<img alt="img" class="rounded-circle" height="50" src="{{ asset('assets/landing/img/home-4/our-cafe1.png') }}" width="50"/>
<div class="menu-special-item w-100">
<div class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
<h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Cream with Bun
                                        </h4>
<span class="line w-100"></span>
<h4 class="theme5-clr heading-font fw-semibold">$3.45</h4>
</div>
<p class="fs-14 text-black body-font">
                                        Fresh Brewed Offer &amp; Steamed Milk
                                    </p>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<img alt="img" class="position-absolute bottom-0 start-0 float-bob-y pt-100 mt-4 mb-5 z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-left.png') }}"/>
<img alt="img" class="position-absolute top-50 end-0 float-bob-y z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-pasta.png') }}"/>
</section>
 Footer section start 
<div class="search-wrap">
<div class="search-inner">
<i class="fas fa-times search-close open" id="search-close"></i>
<div class="search-cell">
<form method="get">
<div class="search-field-holder">
<input class="main-search-input" placeholder="Search..." type="search"/>
</div>
</form>
</div>
</div>
</div>
<!-- All JS Plugins -->
<!-- Viewport Js -->
<!-- Bootstrap Js -->
<!-- Nice Select Js -->
<!-- Waypoints Js -->
<!-- Counterup Js -->
<!-- Swiper Slider Js -->
<!-- MeanMenu Js -->
<!-- Magnific Popup Js -->
<!-- Wow Animation Js -->
<!-- Main.js -->
@endsection
