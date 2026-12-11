@extends('landing.layouts.app')

@section('title', 'Beranda | Foodzy')

@section('content')
<section class="hero-section fix hero-style1 bg-cover" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/home-1/element/hero-bg1.jpg);') }}') }}">
<div class="container">
<div class="hero-content1 z-1 pt-100 text-center">
<p class="fs-20 mb-lg-3 mb-2 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.5s">Explore
                    top-rated attractions, activities
                    and more</p>
<h2 class="mb-sm-4 mb-3 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.7s">Fast Delivery.
                    Zero Hassle.</h2>
<div class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 max-w-750 mx-auto p-2 mb-md-5 mb-4 wow fadeInUp" data-wow-delay="0.8s">
<form action="#" class="gap-2 d-flex align-items-center bg-white rounded-pill ps-4">
<i class="fa-solid fa-location-dot"></i>
<input class="fs-14 w-100 py-2 px-2 border-0" placeholder="Enter delivery address" type="text"/>
</form>
<div class="d-flex align-items-center gap-xl-4 gap-3">
<div class="d-flex align-content-center gap-2 text-title fw-medium cursor-pointer">
<i class="fa-solid fa-location-crosshairs"></i> <span class="d-sm-block fs-16 d-none fs-16 fw-medium text-title">Locate Me</span>
</div>
<button class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill" type="submit">
<i class="fa-solid fa-magnifying-glass fs-14"></i> <span class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Search</span>
</button>
</div>
</div>
<div class="hero-menu-wrap flex-wrap max-w-750 mx-auto d-flex justify-content-md-between justify-content-center gap-3 pt-3">
<div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.5s">
<a class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white" href="{{ url('/menu') }}">
<img alt="icon" class="rounded-3 icon" height="60" src="{{ asset('assets/landing/img/home-1/menu-l1.png') }}" width="60"/>
</a>
<h6 class="text-white pt-1"><a class="text-white" href="{{ url('/menu') }}">Burger</a></h6>
</div>
<div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.6s">
<a class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white" href="{{ url('/menu') }}">
<img alt="icon" class="rounded-3 icon" height="60" src="{{ asset('assets/landing/img/home-1/menu-l2.png') }}" width="60"/>
</a>
<h6 class="text-white pt-1"><a class="text-white" href="{{ url('/menu') }}">Pasta</a></h6>
</div>
<div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.7s">
<a class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white" href="{{ url('/menu') }}">
<img alt="icon" class="rounded-3 icon" height="60" src="{{ asset('assets/landing/img/home-1/menu-l3.png') }}" width="60"/>
</a>
<h6 class="text-white pt-1"><a class="text-white" href="{{ url('/menu') }}">Salad</a></h6>
</div>
<div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.8s">
<a class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white" href="{{ url('/menu') }}">
<img alt="icon" class="rounded-3 icon" height="60" src="{{ asset('assets/landing/img/home-1/menu-l4.png') }}" width="60"/>
</a>
<h6 class="text-white pt-1"><a class="text-white" href="{{ url('/menu') }}">Pizza</a></h6>
</div>
<div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="0.9s">
<a class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white" href="{{ url('/menu') }}">
<img alt="icon" class="rounded-3 icon" height="60" src="{{ asset('assets/landing/img/home-1/menu-l5.png') }}" width="60"/>
</a>
<h6 class="text-white pt-1"><a class="text-white" href="{{ url('/menu') }}">Sandwich</a></h6>
</div>
<div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="1s">
<a class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white" href="{{ url('/menu') }}">
<img alt="icon" class="rounded-3 icon" height="60" src="{{ asset('assets/landing/img/home-1/menu-l6.png') }}" width="60"/>
</a>
<h6 class="text-white pt-1"><a class="text-white" href="{{ url('/menu') }}">Fried Rice</a>
</h6>
</div>
</div>
</div>
</div>
<img alt="img" class="hero1-shape-start position-absolute" src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"/>
<img alt="img" class="hero1-shape-end position-absolute d-sm-block d-none" src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"/>
</section>
<section class="offer-section position-relative pt-80 pb-80 fix">
<div class="container">
<div class="row g-4">
<a class="col-sm-6 col-lg-4" href="{{ url('/kontak') }}">
<div class="offer-card fix h-100 rounded-20 p-4 bg-cover wow fadeInUp" data-wow-delay="0.7s" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/home-1/offer-bg1.jpg);') }}') }}">
<div class="cont p-2">
<p class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                10% Off: FEASTA10</p>
<h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Tango <br/>
                                Bruger
                            </h3>
<img alt="img" class="position-absolute bottom-0 end-0 float-bob-y me-3" src="{{ asset('assets/landing/img/home-1/offer-burger.png') }}"/>
<img alt="img" src="{{ asset('assets/landing/img/home-1/text-price11.png') }}"/>
</div>
</div>
</a>
<a class="col-sm-6 col-lg-4" href="{{ url('/kontak') }}">
<div class="offer-card fix text-center h-100 rounded-20 p-4 bg-cover wow fadeInUp" data-wow-delay="0.9s" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/home-1/offer-bg2.jpg);') }}') }}">
<div class="cont p-2">
<p class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                15% off: BOGO-Mojo</p>
<h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Creamy Pasta
                            </h3>
<img alt="img" src="{{ asset('assets/landing/img/home-1/text-price15.png') }}"/>
</div>
</div>
</a>
<a class="col-sm-12 col-md-6 col-lg-4" href="{{ url('/kontak') }}">
<div class="offer-card z-1 fix h-100 position-relative rounded-20 p-4 bg-cover wow fadeInUp" data-wow-delay="1s" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/home-1/offer-bg3.png);') }}') }}">
<div class="cont p-2">
<p class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                12%Off: FRIE12</p>
<h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Cheesy <br/>
                                Pizza!
                            </h3>
<img alt="img" src="{{ asset('assets/landing/img/home-1/text-price12.png') }}"/>
</div>
<img alt="img" class="ani-circle position-absolute cir36" src="{{ asset('assets/landing/img/home-1/offer-pizza.png') }}"/>
</div>
</a>
</div>
</div>
</section>
<section class="restaurant-section position-relative pb-80 fix">
<div class="container">
<div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
<div class="section-title-style1 wow fadeInRight" data-wow-delay="0.7s">
<div class="d-flex flex-column gap-2">
<h3 class="white-clr text-black fs-30 lh-1 fw-semibold">
                            Most Visited Restaurants
                        </h3>
<span class="w-32px section-badge1"></span>
</div>
</div>
<a class="theme-btn btn-outline-blak heading-font" href="{{ url('/menu') }}">
                    See all Restaurant <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
<div class="row g-4">
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.3s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/restaurant-thumb1.jpg') }}"/>
<div class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/top-badge.svg') }}"/> Top Rated
                            </div>
</div>
<div class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<div class="d-flex gap-2 align-items-center mb-1">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i class="fa-solid fa-star"></i></div><span><span class="text-black">4.8</span> (32)</span>
</div>
<span class="" style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
</div>
<h6 class="mb-2"><a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Burger
                                    Express</a>
</h6>
<p class="d-block text-clr fs-15 mb-2 lh-1">Rice, Chicken</p>
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 6391 Elgin St. Celina
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.5s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/restaurant-thumb2.jpg') }}"/>
<div class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/top-badge.svg') }}"/> Top Rated
                            </div>
</div>
<div class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<div class="d-flex gap-2 align-items-center mb-1">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div>
<span>
<span class="text-black">4.8</span>
                                        (32)
                                    </span>
</div>
<span class="" style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
</div>
<h6 class="mb-2"><a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">north Wind
                                    Restaurant</a></h6>
<p class="d-block text-clr fs-15 mb-2 lh-1">Rice, Chicken</p>
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 6391 Elgin St. Celina
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.6s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/restaurant-thumb3.jpg') }}"/>
<div class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/top-badge.svg') }}"/> Top Rated
                            </div>
</div>
<div class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<div class="d-flex gap-2 align-items-center mb-1">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div>
<span>
<span class="text-black">4.8</span>
                                        (32)
                                    </span>
</div>
<span class="" style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
</div>
<h6 class="mb-2"><a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">KFG Cafe
                                    Shop</a>
</h6>
<p class="d-block text-clr fs-15 mb-2 lh-1">Rice, Chicken</p>
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 6391 Elgin St. Celina
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.7s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/restaurant-thumb4.jpg') }}"/>
<div class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/top-badge.svg') }}"/> Top Rated
                            </div>
</div>
<div class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<div class="d-flex gap-2 align-items-center mb-1">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
<i class="fa-solid fa-star"></i>
</div>
<span>
<span class="text-black">4.8</span>
                                        (32)
                                    </span>
</div>
<span class="" style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
</div>
<h6 class="mb-2"><a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Food
                                    Station99</a>
</h6>
<p class="d-block text-clr fs-15 mb-2 lh-1">Rice, Chicken</p>
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 6391 Elgin St. Celina
                            </div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="restaurant-section position-relative pb-80 fix">
<div class="container">
<div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
<div class="section-title-style1">
<div class="d-flex flex-column gap-2">
<h3 class="wow fadeInRight white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                            Super Delicious Deals
                        </h3>
<span class="w-32px section-badge1"></span>
</div>
</div>
<div class="d-flex align-items-center gap-1">
<button class="theme-btn p-0 w-40px h-40px d-center btn-outline-blak array-prev" type="button">
<i class="fa-solid fa-arrow-left"></i>
</button>
<button class="theme-btn p-0 w-40px h-40px d-center btn-outline-blak array-next" type="button">
<i class="fa-solid fa-arrow-right"></i>
</button>
</div>
</div>
<div class="swiper superDeals-slider">
<div class="swiper-wrapper">
<div class="swiper-slide">
<div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.3s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/super-deals1.jpg') }}"/>
</div>
<div class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> BOGO
                            </div>
<div class="position-absolute z-1 top-0 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="margin-top: 54px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> Flat 15% Off
                            </div>
<div class="cont py-3 px-xxl-4 px-3">
<div class="d-flex gap-2 align-items-center mb-1">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i class="fa-solid fa-star"></i></div> <span><span class="text-black">4.8</span> (32)</span>
</div>
<span class="" style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                    </div>
</div>
<h6 class="mb-2"><a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Oven
                                        Baked
                                        Pasta</a>
</h6>
<p class="d-block text-clr fs-15 mb-2 lh-1">Rice, Chicken</p>
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 6391 Elgin St. Celina
                                </div>
</div>
</div>
</div>
<div class="swiper-slide">
<div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.3s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/super-deals2.jpg') }}"/>
<div class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/top-badge.svg') }}"/> Top Rated
                                </div>
</div>
<div class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> BOGOBuy 1 Get 2
                            </div>
<div class="position-absolute z-1 top-0 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="margin-top: 54px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> Flat 15% Off
                            </div>
<div class="cont py-3 px-xxl-4 px-3">
<div class="d-flex gap-2 align-items-center mb-1">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i class="fa-solid fa-star"></i></div> <span><span class="text-black">4.8</span>
                                            (32)</span>
</div>
<span class="" style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                    </div>
</div>
<h6 class="mb-2"><a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">
                                        Cheshunt Salad</a>
</h6>
<p class="d-block text-clr fs-15 mb-2 lh-1">Rice, Chicken</p>
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 6391 Elgin St. Celina
                                </div>
</div>
</div>
</div>
<div class="swiper-slide">
<div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.3s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/super-deals3.jpg') }}"/>
<div class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/top-badge.svg') }}"/> Top Rated
                                </div>
</div>
<div class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> BOGO
                            </div>
<div class="position-absolute z-1 top-0 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="margin-top: 54px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> Flat 15% Off
                            </div>
<div class="cont py-3 px-xxl-4 px-3">
<div class="d-flex gap-2 align-items-center mb-1">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i class="fa-solid fa-star"></i></div> <span><span class="text-black">4.8</span>
                                            (32)</span>
</div>
<span class="" style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                    </div>
</div>
<h6 class="mb-2"><a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">
                                        Smoky Sandwich</a>
</h6>
<p class="d-block text-clr fs-15 mb-2 lh-1">Rice, Chicken</p>
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 6391 Elgin St. Celina
                                </div>
</div>
</div>
</div>
<div class="swiper-slide">
<div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.3s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/super-deals4.jpg') }}"/>
<div class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/top-badge.svg') }}"/> Top Rated
                                </div>
</div>
<div class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> Buy 1 Get 2
                            </div>
<div class="position-absolute z-1 top-0 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1" style="margin-top: 54px;">
<img alt="img" src="{{ asset('assets/landing/img/icons/badge-off.svg') }}"/> Flat 10% Off
                            </div>
<div class="cont py-3 px-xxl-4 px-3">
<div class="d-flex gap-2 align-items-center mb-1">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i class="fa-solid fa-star"></i></div> <span><span class="text-black">4.8</span>
                                            (32)</span>
</div>
<span class="" style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                    </div>
</div>
<h6 class="mb-2"><a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">
                                        The BBQ Chicken Burger</a>
</h6>
<p class="d-block text-clr fs-15 mb-2 lh-1">Rice, Chicken</p>
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 6391 Elgin St. Celina
                                </div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="restaurant-near-section position-relative pt-80 pb-80 fix">
<div class="container">
<div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
<div class="section-title-style1">
<div class="d-flex flex-column gap-2">
<h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                            Restaurant Near at you
                        </h3>
<span class="w-32px section-badge1"></span>
</div>
</div>
<a class="theme-btn btn-outline-blak heading-font" href="{{ url('/menu') }}">
                    See all Menu <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
<div class="row g-4">
<div class="col-sm-6 col-lg-3 col-xl-3">
<div class="restaurant-card fix position-relative card-scale rounded-12 wow fadeInUp" data-wow-delay="0.3s">
<div class="thumb thumb-overlay d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/near1.jpg') }}"/>
<div class="con z-2 position-absolute bottom-0 start-0 mb-30 ms-30">
<h5 class="mb-3">
<a class="text-white link-effect" href="{{ url('/menu') }}">California</a>
</h5>
<div class="theme-bg rounded py-1 px-3 fs-14 text-white">
                                    25 Restaurants
                                </div>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-3 col-xl-3">
<div class="restaurant-card fix position-relative card-scale rounded-12 wow fadeInUp" data-wow-delay="0.5s">
<div class="thumb thumb-overlay d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/near2.jpg') }}"/>
<div class="con z-2 position-absolute bottom-0 start-0 mb-30 ms-30">
<h5 class="mb-3">
<a class="text-white link-effect" href="{{ url('/menu') }}">Indonesia</a>
</h5>
<div class="theme-bg rounded py-1 px-3 fs-14 text-white">
                                    25 Restaurants
                                </div>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-3 col-xl-3">
<div class="restaurant-card fix position-relative card-scale rounded-12 wow fadeInUp" data-wow-delay="0.7s">
<div class="thumb thumb-overlay d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/near3.jpg') }}"/>
<div class="con z-2 position-absolute bottom-0 start-0 mb-30 ms-30">
<h5 class="mb-3">
<a class="text-white link-effect" href="{{ url('/menu') }}">Thailand</a>
</h5>
<div class="theme-bg rounded py-1 px-3 fs-14 text-white">
                                    25 Restaurants
                                </div>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-3 col-xl-3">
<div class="restaurant-card fix position-relative card-scale rounded-12 wow fadeInUp" data-wow-delay="0.9s">
<div class="thumb thumb-overlay d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/near4.jpg') }}"/>
<div class="con z-2 position-absolute bottom-0 start-0 mb-30 ms-30">
<h5 class="mb-3">
<a class="text-white link-effect" href="{{ url('/menu') }}">Bangkok</a>
</h5>
<div class="theme-bg rounded py-1 px-3 fs-14 text-white">
                                    25 Restaurants
                                </div>
</div>
</div>
</div>
</div>
<div class="col-md-6 col-lg-6">
<div class="restaurant-card fix position-relative card-scale rounded-12 wow fadeInUp" data-wow-delay="1s">
<div class="thumb thumb-overlay d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/near5.jpg') }}"/>
<div class="con z-2 position-absolute bottom-0 start-0 mb-30 ms-30">
<h5 class="mb-3">
<a class="text-white link-effect" href="{{ url('/menu') }}">Chiang Mai</a>
</h5>
<div class="theme-bg rounded py-1 px-3 fs-14 text-white">
                                    25 Restaurants
                                </div>
</div>
</div>
</div>
</div>
<div class="col-md-6 col-lg-6">
<div class="restaurant-card fix position-relative card-scale rounded-12 wow fadeInUp" data-wow-delay="0.7s">
<div class="thumb thumb-overlay d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/near6.jpg') }}"/>
<div class="con z-2 position-absolute bottom-0 start-0 mb-30 ms-30">
<h5 class="mb-3">
<a class="text-white link-effect" href="{{ url('/menu') }}">Phuket</a>
</h5>
<div class="theme-bg rounded py-1 px-3 fs-14 text-white">
                                    25 Restaurants
                                </div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="big-burger-section position-relative section-padding fix bg-cover" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/home-1/big-burger-bg.jpg); background-attachment: fixed;') }}') }}">
<div class="container pt-xl-5">
<div class="row g-4">
<div class="col-lg-6">
<div class="big-burger-thumb position-relative">
<img alt="img" class="w-100 wow fadeInUp" src="{{ asset('assets/landing/img/home-1/big-burger.png') }}"/>
<!----- price -->
<img alt="img" class="position-absolute end-0 top-0 me-30 price" src="{{ asset('assets/landing/img/home-1/price-bik-burger.png') }}"/>
</div>
</div>
<div class="col-lg-6">
<div class="big-burger-content">
<div class="d-flex gap-1 flex-column mb-xl-3 mb-lg-3 mb-2">
<h2 class="text-white heading-font-edensor position-relative">
                                Big Burger
                            </h2>
<h2 class="text-white heading-font-edensor">Cheese</h2>
</div>
<a class="theme-btn btn-outline-white heading-font" href="{{ url('/kontak') }}">
                            See Details &amp; Offers <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
</div>
</div>
</div>
</section>
<section class="popular-section position-relative pt-80 pb-80 fix">
<div class="container">
<div class="row g-4">
<div class="col-xl-8 col-lg-8">
<div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-2 pb-2">
<div class="section-title-style1">
<div class="d-flex flex-column gap-2">
<h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                                    Most Popular Items
                                </h3>
<span class="w-32px section-badge1"></span>
</div>
</div>
<a class="theme-btn btn-outline-blak heading-font" href="{{ url('/kategori') }}">
                            See all Menu <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
<div class="row g-3">
<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
<div class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Breakfast Grilled
                                            Platter</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
<h6 class="theme-clr fs-16 fw-bold">$15.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items1.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
<div class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Appetizer</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
<h6 class="theme-clr fs-16 fw-bold">$19.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items2.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
<div class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Chicken
                                            Somucha</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
<h6 class="theme-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items3.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
<div class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Peri
                                            Peri Pasta</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
<h6 class="theme-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items4.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
<div class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Hot
                                            Chocolate Coffee</a>
</h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
<h6 class="theme-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items5.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
<div class="most-popular-card card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Mixed
                                            Fruits Salad</a>
</h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                        mushroom, fried egg...</p>
<h6 class="theme-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items6.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
</div>
</div>
<div class="col-xl-4 col-lg-4">
<div class="popular-thumb-most position-relative rounded-20 overflow-hidden h-100">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/popular-price.jpg') }}"/>
<div class="price-badge position-absolute top-0 start-0 ms-2 mt-5 pt-5">
<img alt="img" src="{{ asset('assets/landing/img/home-1/price-badge-black.png') }}"/>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="app-section position-relative py-lg-0 py-5 fix bg-cover" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/apps-bg.jpg);') }}') }}">
<div class="container position-relative py-lg-5">
<div class="row g-4 align-items-center justify-content-between py-5">
<div class="col-lg-5 col-md-6">
<h3 class="text-white mb-lg-3 mb-2 fw-semibold wow fadeInUp" data-wow-delay="0.3s">Download the app
                    </h3>
<h2 class="text-white mb-30 fw-light wow fadeInUp" data-wow-delay="0.4s">
                        Get <strong class="fw-bold">20% Discount</strong> of
                        your First Order
                    </h2>
<div class="d-flex align-items-center gap-xl-3 gap-2 wow fadeInUp" data-wow-delay="0.5s">
<img alt="img" src="{{ asset('assets/landing/img/google.png') }}"/>
<img alt="img" src="{{ asset('assets/landing/img/app-store.png') }}"/>
</div>
</div>
<div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
<div class="app-thumb1" style="margin-bottom: -140px;">
<img alt="" src="{{ asset('assets/landing/img/apps.png') }}"/>
</div>
</div>
</div>
</div>
<img alt="img" class="app-buger position-absolute bounce-x" src="{{ asset('assets/landing/img/fresh-beef.png') }}"/>
</section>
<section class="blog-section section-bg2 pt-100 pb-100">
<div class="container">
<div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
<h3 class="wow fadeInUp mb-sm-3 fw-bold mb-2 white-clr text-black fs-30 lh-1 fw-semibold text-capitalize" data-wow-delay=".3s">
                    Latest blog posts
                </h3>
<p class="fs-16 wow fadeInUp" data-wow-delay="0.5s">dolor sit amet consectetur. Massa a of est sit
                    commodo
                    convallis auctor aliquet ready works</p>
</div>
<div class="row g-md-4 g-4">
<div class="col-sm-6 col-lg-4">
<div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp" data-wow-delay=".4s">
<div class="thumb d-block w-100 overflow-hidden">
<img alt="img" class="w-100 overflow-hidden" src="{{ asset('assets/landing/img/home-1/blog1.png') }}"/>
</div>
<div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3" style="width: 90%; left: 50%; transform: translateX(-50%);">
<div class="p-xxl-2">
<ul class="blog-admin mb-1 d-flex align-items-center gap-2">
<li class="d-flex align-items-center gap-2 text-clr">
<i class="fa-regular fa-calendar text-clr"></i> 25 May, 2025 / Food
                                    </li>
</ul>
<h4>
<a class="fw-semibold lh-base" href="{{ url('/ulasan') }}">
                                        Chef’s specialty Food for
                                        personal and all staff
                                    </a>
</h4>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp" data-wow-delay=".6s">
<div class="thumb d-block w-100 overflow-hidden">
<img alt="img" class="w-100 overflow-hidden" src="{{ asset('assets/landing/img/home-1/blog2.jpg') }}"/>
</div>
<div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3" style="width: 90%; left: 50%; transform: translateX(-50%);">
<div class="p-xxl-2">
<ul class="blog-admin mb-1 d-flex align-items-center gap-2">
<li class="d-flex align-items-center gap-2 text-clr">
<i class="fa-regular fa-calendar text-clr"></i> 25 May, 2025 / Food
                                    </li>
</ul>
<h4>
<a class="fw-semibold lh-base" href="{{ url('/ulasan') }}">
                                        Marinate chicken Mango
                                        achiote, a Yucatecan
                                    </a>
</h4>
</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4">
<div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp" data-wow-delay=".8s">
<div class="thumb d-block w-100 overflow-hidden">
<img alt="img" class="w-100 overflow-hidden" src="{{ asset('assets/landing/img/home-1/blog3.jpg') }}"/>
</div>
<div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3" style="width: 90%; left: 50%; transform: translateX(-50%);">
<div class="p-xxl-2">
<ul class="blog-admin mb-1 d-flex align-items-center gap-2">
<li class="d-flex align-items-center gap-2 text-clr">
<i class="fa-regular fa-calendar text-clr"></i> 25 May, 2025 / Food
                                    </li>
</ul>
<h4>
<a class="fw-semibold lh-base" href="{{ url('/ulasan') }}">
                                        Preparation the best of
                                        vegetables, and starches
                                    </a>
</h4>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="team-partner-section position-relative z-1 section-bg2 pb-100">
<div class="container">
<div class="row g-md-4 g-4">
<div class="col-md-6 col-lg-6">
<div class="partner-single-item p-lg-4 p-3 bg7 card-effect position-relative rounded-16 overflow-hidden wow fadeInUp" data-wow-delay=".3s">
<div class="d-flex flex-sm-nowrap flex-wrap align-items-xl-center align-items-start gap-xxl-4 gap-xl-3 gap-3 py-xxl-2 px-xxl-3">
<div class="thumb min-w-110 d-block max-w-150 overflow-hidden rounded-12">
<img alt="img" class="w-100 overflow-hidden rounded-12" src="{{ asset('assets/landing/img/home-1/partner-thum1.png') }}"/>
</div>
<div class="content max-w-350">
<div class="p-xxl-2">
<h4 class="mb-1">
<a class="fw-semibold lh-base" href="{{ url('/pesanan') }}">
                                            List Your Restaurant
                                        </a>
</h4>
<p class="fs-16 mb-xxl-3 mb-2">dolor sitmet consecte Massa areestery
                                        sit commodo convallis auctor.</p>
<a class="theme-btn py-2 heading-font" href="{{ url('/pesanan') }}">
                                        Become a Partner <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
</div>
</div>
</div>
</div>
<div class="col-md-6 col-lg-6">
<div class="partner-single-item p-lg-4 p-3 bg7 card-effect position-relative rounded-16 overflow-hidden wow fadeInUp" data-wow-delay=".5s">
<div class="d-flex flex-sm-nowrap flex-wrap align-items-xl-center align-items-start gap-xxl-4 gap-xl-3 gap-3 py-xxl-2 px-xxl-3">
<div class="thumb min-w-110 d-block max-w-150 overflow-hidden rounded-12">
<img alt="img" class="w-100 overflow-hidden rounded-12" src="{{ asset('assets/landing/img/home-1/partner-thum2.png') }}"/>
</div>
<div class="content max-w-350">
<div class="p-xxl-2">
<h4 class="mb-1">
<a class="fw-semibold lh-base" href="{{ url('/pesanan') }}">
                                            Become a food Hero!
                                        </a>
</h4>
<p class="fs-16 mb-xxl-3 mb-2">dolor sitmet consecte Massa areestery
                                        sit commodo convallis auctor.</p>
<a class="theme-btn py-2 heading-font" href="{{ url('/pesanan') }}">
                                        Become a Hero <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
@endsection
