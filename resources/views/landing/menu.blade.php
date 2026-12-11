@extends('landing.layouts.app')

@section('title', 'Menu | Foodzy')

@section('content')
<section class="breadcrumb-section position-relative fix bg-cover" style="background-image: url('{{ asset('assets/landing/img/hero/breadcrumb-banner.jpg);') }}') }}">
<div class="container">
<div class="breadcrumb-content">
<h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Shop Page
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
                        Shop Page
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
<div class="col-lg-3">
<div class="shop-category cmn-shadow-shop mb-xxl-4 mb-3">
<h4 class="mb-3">Categories</h4>
<div class="d-flex flex-column gap-3">
<a class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3" href="{{ url('/menu') }}">
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                    Breakfast
                                </span>
<span class="fs-13 text-clr">(25)</span>
</a>
<a class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3" href="{{ url('/menu') }}">
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                    Chinese
                                </span>
<span class="fs-13 text-clr">(35)</span>
</a>
<a class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3" href="{{ url('/menu') }}">
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                    Burger
                                </span>
<span class="fs-13 text-clr">(17)</span>
</a>
<a class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3" href="{{ url('/menu') }}">
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                    Fast Food
                                </span>
<span class="fs-13 text-clr">(12)</span>
</a>
<a class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3" href="{{ url('/menu') }}">
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                    Lunch
                                </span>
<span class="fs-13 text-clr">(50)</span>
</a>
<a class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3" href="{{ url('/menu') }}">
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                    Dinner
                                </span>
<span class="fs-13 text-clr">(23)</span>
</a>
<a class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3" href="{{ url('/menu') }}">
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                    Special Menu
                                </span>
<span class="fs-13 text-clr">(16)</span>
</a>
</div>
</div>
<div class="shop-category cmn-shadow-shop mb-xxl-4 mb-3">
<h4 class="mb-3">Categories</h4>
<div class="d-flex flex-wrap gap-3 justify-content-center border-bottom pb-xl-4 pb-2 mb-xl-4 mb-2">
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                Breakfast
                            </span>
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                Delivery
                            </span>
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                Special Menu
                            </span>
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                Online Food
                            </span>
<span class="d-flex align-items-center gap-1 fs-15 text-clr">
<img alt="img" src="{{ asset('assets/landing/img/icons/shop-check.png') }}"/>
                                Delicia's Food
                            </span>
</div>
<h4 class="mb-3">Filter By Price</h4>
<div class="price-range-wrapper">
<div class="slider-container">
<input class="slider" id="min-slider" max="500" min="130" type="range" value="130"/>
<input class="slider" id="max-slider" max="500" min="130" type="range" value="250"/>
</div>
<div class="price-text pt-4 d-flex gap-3">
<label for="amount">Price:</label>
<input id="amount" readonly="" style="border:0;" type="text"/>
</div>
</div>
<!-- <div class="d-flex price-range-area gap-xl-3 gap-2">
                            <div class="group w-100">
                                <input type="text" placeholder="$4" class="mb-2">
                                <p class="m-0 fs-14 text-clr">Min. Price</p>
                            </div>
                            <div class="group w-100">
                                <input type="text" placeholder="$99" class="mb-2">
                                <p class="m-0 fs-14 text-clr">Max. Price</p>
                            </div>
                        </div> -->
</div>
<div class="shop-category cmn-shadow-shop mb-xxl-4 mb-3">
<h4 class="mb-3">Popular item Menu</h4>
<div class="d-flex flex-column gap-sm-3 gap-2">
<div class="d-flex align-items-center gap-xl-3 gap-2">
<a class="thumb card-effect w-80px h-80px rounded-2" href="{{ url('/menu') }}">
<img alt="img" class="w-100 rounded-2" src="{{ asset('assets/landing/img/inner/shop-grilled1.jpg') }}"/>
</a>
<div class="content">
<a class="fs-16 fw-semibold text-black" href="{{ url('/menu') }}">Grilled Platter</a>
<div class="d-flex gap-1 mb-1">
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 text3-clr"></i>
</div>
<div class="fs-16 theme3-clr fw-bold">$19.00</div>
</div>
</div>
<div class="d-flex align-items-center gap-xl-3 gap-2">
<a class="thumb card-effect w-80px h-80px rounded-2" href="{{ url('/menu') }}">
<img alt="img" class="w-100 rounded-2" src="{{ asset('assets/landing/img/inner/shop-grilled2.jpg') }}"/>
</a>
<div class="content">
<a class="fs-16 fw-semibold text-black" href="{{ url('/menu') }}">Eggstasy Omelet</a>
<div class="d-flex gap-1 mb-1">
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 text3-clr"></i>
</div>
<div class="fs-16 theme3-clr fw-bold">$10.00</div>
</div>
</div>
<div class="d-flex align-items-center gap-xl-3 gap-2">
<a class="thumb card-effect w-80px h-80px rounded-2" href="{{ url('/menu') }}">
<img alt="img" class="w-100 rounded-2" src="{{ asset('assets/landing/img/inner/shop-grilled3.jpg') }}"/>
</a>
<div class="content">
<a class="fs-16 fw-semibold text-black" href="{{ url('/menu') }}">Scramble Shine
                                        Food</a>
<div class="d-flex gap-1 mb-1">
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 ratting-clr"></i>
<i class="fa-solid fa-star fs-16 text3-clr"></i>
</div>
<div class="fs-16 theme3-clr fw-bold">$980.00</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-9">
<div class="shop-filter-area border rounded-2 py-3 px-3 d-flex align-items-center justify-content-between flex-wrap gap-3 mb-xxl-4 mb-3">
<span class="fs-15 text-clr">Showing 1–16 of 38 results</span>
<div class="d-flex align-items-center shop-filter-inner">
<select name="sorting">
<option value="0">
                                    Default Sorting
                                </option>
<option value="0">
                                    001
                                </option>
<option value="0">
                                    002
                                </option>
</select>
<ul class="nav d-flex flex-nowrap align-items-center gap-3 nav-tabs border-0" id="myTab" role="tablist">
<li class="nav-item" role="presentation">
<button aria-controls="home" aria-selected="true" class="nav-link p-0 border-0 active" data-bs-target="#home" data-bs-toggle="tab" id="home-tab" role="tab" type="button">
<svg fill="none" height="20" viewbox="0 0 20 20" width="20" xmlns="http://www.w3.org/2000/svg">
<path d="M8 1H1V8H8V1Z" stroke="#353844" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4"></path>
<path d="M19 1H12V8H19V1Z" stroke="#353844" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4"></path>
<path d="M19 12H12V19H19V12Z" stroke="#353844" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4"></path>
<path d="M8 12H1V19H8V12Z" stroke="#353844" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4"></path>
</svg>
</button>
</li>
<li class="nav-item" role="presentation">
<button aria-controls="profile" aria-selected="false" class="nav-link p-0 border-0" data-bs-target="#profile" data-bs-toggle="tab" id="profile-tab" role="tab" type="button">
<svg fill="none" height="18" viewbox="0 0 24 18" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M7.33333 2H22.5M7.33333 9H22.5M7.33333 16H22.5M1.5 2H1.51167M1.5 9H1.51167M1.5 16H1.51167" stroke="#353844" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.33333"></path>
</svg>
</button>
</li>
</ul>
</div>
</div>
<div class="tab-content" id="myTabContent">
<div aria-labelledby="home-tab" class="tab-pane fade show active" id="home" role="tabpanel">
<div class="row g-xxl-4 g-xl-3 g-2">
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.3s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid1.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Smoky
                                                    Stack
                                                    Burger</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                beef patty with melted cheese and smoky BBQ sauce in every bite.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.4s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid2.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Creamy
                                                    Alfredo
                                                    Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Overflowing with molten cheese, crispy lettuce, and grilled chicken.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.5s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid3.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Tasty
                                                    Chicken
                                                    Salad</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Perfect for spice lovers — loaded with hot jalapeños and spicy sauce.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.6s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid4.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Desert
                                                    Delicia's</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Crispy on the outside, tender on the inside with fresh veggies and mayo.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.5s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid5.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Spicy
                                                    Fire
                                                    Burger</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Rich and velvety Alfredo sauce tossed with perfectly cooked fettuccine.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.5s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid6.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Crispy
                                                    Chicken
                                                    Wings</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Savor the perfect combo of a juicy burger paired with creamy.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.9s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid10.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Spicy
                                                    Arrabbiata Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Savor the perfect combo of a juicy burger paired with creamy.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.4s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid11.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Chicken
                                                    Mushroom Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Overflowing with molten cheese, crispy lettuce, and grilled chicken.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$11.50</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.5s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid12.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Burger
                                                    With
                                                    Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Perfect for spice lovers — loaded with hot jalapeños and spicy sauce.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.3s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid1.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Smoky
                                                    Stack
                                                    Burger</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                beef patty with melted cheese and smoky BBQ sauce in every bite.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.4s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid2.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Creamy
                                                    Alfredo
                                                    Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Overflowing with molten cheese, crispy lettuce, and grilled chicken.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.5s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid3.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Tasty
                                                    Chicken
                                                    Salad</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Perfect for spice lovers — loaded with hot jalapeños and spicy sauce.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
</div>
</div>
<div aria-labelledby="profile-tab" class="tab-pane fade" id="profile" role="tabpanel">
<div class="row g-xxl-4 g-xl-3 g-2">
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid6.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Crispy
                                                    Chicken
                                                    Wings</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Savor the perfect combo of a juicy burger paired with creamy.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid10.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Spicy
                                                    Arrabbiata Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Savor the perfect combo of a juicy burger paired with creamy.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid11.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Chicken
                                                    Mushroom Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Overflowing with molten cheese, crispy lettuce, and grilled chicken.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$11.50</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid12.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Burger
                                                    With
                                                    Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Perfect for spice lovers — loaded with hot jalapeños and spicy sauce.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid1.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Smoky
                                                    Stack
                                                    Burger</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                beef patty with melted cheese and smoky BBQ sauce in every bite.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid2.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Creamy
                                                    Alfredo
                                                    Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Overflowing with molten cheese, crispy lettuce, and grilled chicken.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid3.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Tasty
                                                    Chicken
                                                    Salad</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Perfect for spice lovers — loaded with hot jalapeños and spicy sauce.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid1.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Smoky
                                                    Stack
                                                    Burger</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                beef patty with melted cheese and smoky BBQ sauce in every bite.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid2.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Creamy
                                                    Alfredo
                                                    Pasta</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Overflowing with molten cheese, crispy lettuce, and grilled chicken.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid3.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Tasty
                                                    Chicken
                                                    Salad</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Perfect for spice lovers — loaded with hot jalapeños and spicy sauce.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid4.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Desert
                                                    Delicia's</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Crispy on the outside, tender on the inside with fresh veggies and mayo.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/inner/shop-grid5.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="border-bottom-right-radius: 20px;">
                                            Sale
                                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Spicy
                                                    Fire
                                                    Burger</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-2">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div> <span><span class="text-black">4.8</span>
                                                        (32)</span>
</div>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                                </div>
</div>
<p class="fs-12 mb-3 lh-18">
                                                Rich and velvety Alfredo sauce tossed with perfectly cooked fettuccine.
                                            </p>
<div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
<div class="d-flex align-items-center gap-1">
<del class="fs-16 text4-clr">$23.00</del><span class="theme3-clr fw-semibold fs-16">$16.50</span>
</div>
<a class="theme-btn btn-outline-theme heading-font rounded-pill py-2 px-3" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/keranjang') }}">
                                                    Add to Cart
                                                </a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<ul class="pagination d-flex align-items-center gap-1 justify-content-center flex-wrap mt-40">
<li>
<a class="fs-14 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg" href="{{ url('/menu') }}">
                                Previous Page
                            </a>
</li>
<li>
<a class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg active" href="{{ url('/menu') }}">
                                1
                            </a>
</li>
<li>
<a class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg" href="{{ url('/menu') }}">
                                2
                            </a>
</li>
<li>
<a class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg" href="{{ url('/menu') }}">
                                3
                            </a>
</li>
<li>
<a class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg" href="{{ url('/menu') }}">
                                4
                            </a>
</li>
<li>
<a class="fs-14 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg" href="{{ url('/menu') }}">
                                Next Page
                            </a>
</li>
</ul>
</div>
</div>
</div>
<img alt="img" class="position-absolute bottom-0 start-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-left.png') }}"/>
<img alt="img" class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-chess.png') }}"/>
</section>
@endsection
