@extends('landing.layouts.app')

@section('title', 'Kategori | Foodzy')

@section('content')
<section class="breadcrumb-section position-relative fix bg-cover" style="background-image: url({{ asset('{{ asset('assets/landing/landing/img/hero/breadcrumb-banner.jpg);') }}') }}">
<div class="container">
<div class="breadcrumb-content">
<h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Menu Categories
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
                        Menu Categories
                    </li>
</ul>
</div>
</div>
<img alt="img" class="bread-shape-start position-absolute" src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}"/>
<img alt="img" class="bread-shape-end position-absolute d-sm-block d-none" src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}"/>
</section>
<section class="restaurant-section position-relative section-padding pb-0 fix">
<div class="container">
<div class="section-title-style1 mb-40">
<div class="d-flex flex-column align-items-center text-center gap-2">
<h6 class="fs-18 text-uppercase mb-1">Special offer</h6>
<h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                        Super Delicious Deal
                    </h2>
</div>
</div>
<div class="row g-4">
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.3s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/visit1.jpg') }}"/>
<div class="restaurant-order-text position-absolute text-center">
<div class="pt-lg-4 pt-3">
<h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
<h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
<a class="theme-btn border bg-white rounded py-2 px-3 theme3-clr" href="{{ url('/keranjang') }}">
<span class="theme3-clr">Order Later</span>
</a>
</div>
</div>
</div>
<div class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">North-East Cafe</a>
</h6>
<div class="d-flex gap-2 align-items-center mb-1">
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px"><i class="fa-solid fa-star"></i></div><span><span class="text-black">4.8</span>
                                        (32)</span>
</div>
<span class="" style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
<div class="d-flex align-items-center gap-1 fs-14 text-clr">
<i class="fa-regular fa-clock"></i> 20-30 mins
                                </div>
</div>
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.5s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/visit2.jpg') }}"/>
<div class="restaurant-order-text position-absolute text-center">
<div class="pt-lg-4 pt-3">
<h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
<h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
<a class="theme-btn border bg-white rounded py-2 px-3 theme3-clr" href="{{ url('/keranjang') }}">
<span class="theme3-clr">Order Later</span>
</a>
</div>
</div>
</div>
<div class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Pizza mama</a>
</h6>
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
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.6s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/visit3.jpg') }}"/>
<div class="restaurant-order-text position-absolute text-center">
<div class="pt-lg-4 pt-3">
<h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
<h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
<a class="theme-btn border bg-white rounded py-2 px-3 theme3-clr" href="{{ url('/keranjang') }}">
<span class="theme3-clr">Order Later</span>
</a>
</div>
</div>
</div>
<div class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Crispe Fry Buket</a>
</h6>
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
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.4s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/visit4.jpg') }}"/>
<div class="restaurant-order-text position-absolute text-center">
<div class="pt-lg-4 pt-3">
<h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
<h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
<a class="theme-btn border bg-white rounded py-2 px-3 theme3-clr" href="{{ url('/keranjang') }}">
<span class="theme3-clr">Order Later</span>
</a>
</div>
</div>
</div>
<div class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> FOODIO
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Mr Bakery Shop</a>
</h6>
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
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.7s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/visit5.jpg') }}"/>
<div class="restaurant-order-text position-absolute text-center">
<div class="pt-lg-4 pt-3">
<h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
<h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
<a class="theme-btn border bg-white rounded py-2 px-3 theme3-clr" href="{{ url('/keranjang') }}">
<span class="theme3-clr">Order Later</span>
</a>
</div>
</div>
</div>
<div class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Jikkas restaurant</a>
</h6>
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
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.4s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/visit6.jpg') }}"/>
<div class="restaurant-order-text position-absolute text-center">
<div class="pt-lg-4 pt-3">
<h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
<h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
<a class="theme-btn border bg-white rounded py-2 px-3 theme3-clr" href="{{ url('/keranjang') }}">
<span class="theme3-clr">Order Later</span>
</a>
</div>
</div>
</div>
<div class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Korean Restaurant</a>
</h6>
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
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="1s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/visit7.jpg') }}"/>
<div class="restaurant-order-text position-absolute text-center">
<div class="pt-lg-4 pt-3">
<h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
<h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
<a class="theme-btn border bg-white rounded py-2 px-3 theme3-clr" href="{{ url('/keranjang') }}">
<span class="theme3-clr">Order Later</span>
</a>
</div>
</div>
</div>
<div class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Pizzario Pan</a>
</h6>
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
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-4 col-xl-3">
<div class="restaurant-card restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp" data-wow-delay="0.5s">
<div class="thumb rounded-top-3 d-block position-relative">
<img alt="img" class="w-100" src="{{ asset('assets/landing/img/home-1/visit8.jpg') }}"/>
<div class="restaurant-order-text position-absolute text-center">
<div class="pt-lg-4 pt-3">
<h6 class="fs-15 fw-500 text-white mb-xl-1 mb-0">Temporarily unavailable</h6>
<h6 class="fs-15 text-white fw-bold mb-xl-3 mb-lg-2 mb-2">Open at 26 May 2025, 11:00
                                        AM</h6>
<a class="theme-btn border bg-white rounded py-2 px-3 theme3-clr" href="{{ url('/keranjang') }}">
<span class="theme3-clr">Order Later</span>
</a>
</div>
</div>
</div>
<div class="position-absolute rounded-pill z-1 top-0 m-xxl-4 m-xl-3 m-lg-2 m-1 theme3-bg fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
<img alt="img" src="{{ asset('assets/landing/img/icons/offer_2.png') }}"/> Flat 15% Off
                        </div>
<div class="cont py-3 px-xxl-4 px-3">
<h6 class="mb-2">
<a class="text-black link-effect" data-bs-target="#exampleModal" data-bs-toggle="modal" href="{{ url('/menu') }}">Mango Cafe</a>
</h6>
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
<div class="d-flex align-items-center gap-2 fs-14 text-clr">
<i class="fa-solid fa-location-dot"></i> 8502 Preston Rd. Maineey
                            </div>
</div>
</div>
</div>
</div>
<div class="text-center mt-40">
<a class="theme-btn py-2 btn-outline-theme heading-font" href="{{ url('/menu') }}">
                    Show More <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
</div>
<img alt="img" class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-chess.png') }}"/>
</section>
<section class="populars-section position-relative pb-80 pt-80 fix wow fadeInDown" data-wow-delay=".4s">
<div class="container">
<div class="section-title-style d-flex align-items-center justify-content-between flex-wrap gap-3 mb-40">
<h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                    Super Delicious Deal
                </h2>
<div>
<a class="theme-btn py-2 btn-outline-theme heading-font" href="{{ url('/menu') }}">
                        Show More <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
</div>
<div class="row g-3">
<div class="col-lg-6 col-md-6">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Breakfast
                                    Grilled
                                    Platter</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$15.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items1.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Appetizer</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$19.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items2.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Chicken
                                    Somucha</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items3.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Peri Peri
                                    Pasta</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items4.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
</div>
</div>
<img alt="img" class="position-absolute top-0 start-0 float-bob-y pt-5 z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-oblet.png') }}"/>
</section>
<section class="populars-section position-relative fix wow fadeInDown" data-wow-delay=".5s">
<div class="container">
<div class="section-title-style d-flex align-items-center justify-content-center flex-wrap gap-3 mb-40">
<h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                    Super Delicious Deal
                </h2>
</div>
<div class="row g-3 justify-content-center">
<div class="col-lg-6 col-md-6 col-xxl-4">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Peri Peri
                                    Pasta</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items4.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 col-xxl-4">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Hot
                                    Chocolate Coffee</a>
</h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items5.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="#0">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 col-xxl-4">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Mixed
                                    Fruits Salad</a>
</h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items6.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
</div>
<div class="text-center mt-40">
<a class="theme-btn py-2 btn-outline-theme heading-font" href="{{ url('/menu') }}">
                    Show More <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
</div>
</section>
<section class="populars-section position-relative pb-80 pt-80 fix wow fadeInDown" data-wow-delay=".7s">
<div class="container">
<div class="section-title-style d-flex align-items-center justify-content-between flex-wrap gap-3 mb-40">
<h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                    Our Dinner item
                </h2>
<div>
<a class="theme-btn py-2 btn-outline-theme heading-font" href="{{ url('/menu') }}">
                        Show More <i class="fa-solid fa-arrow-right"></i>
</a>
</div>
</div>
<div class="row g-3">
<div class="col-lg-6 col-md-6">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Breakfast
                                    Grilled
                                    Platter</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$15.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items1.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Peri Peri
                                    Pasta</a></h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items4.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Hot
                                    Chocolate Coffee</a>
</h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items5.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="#0">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp" data-wow-delay="0.3s">
<div class="cont">
<h6 class="mb-lg-1 mb-1"><a class="link-effect" href="{{ url('/menu') }}">Mixed
                                    Fruits Salad</a>
</h6>
<p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Consists of grilled grilled
                                mushroom, fried egg...</p>
<h6 class="theme3-clr fs-16 fw-bold">$11.00</h6>
</div>
<div class="thumb rounded-2 position-relative w-90px h-90px">
<img alt="img" class="rounded-2" height="90" src="{{ asset('assets/landing/img/home-1/popular-items6.jpg') }}" width="90"/>
<a class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14" href="{{ url('/menu') }}">
<i class="fa-solid fa-plus"></i>
</a>
</div>
</div>
</div>
</div>
</div>
<img alt="img" class="position-absolute top-0 end-0 float-bob-y pt-5 z-n1 d-sm-block d-none" src="{{ asset('assets/landing/img/inner-global-pasta.png') }}"/>
</section>
@endsection
