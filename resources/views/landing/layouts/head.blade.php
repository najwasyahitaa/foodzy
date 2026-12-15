<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="description" content="Foodzy - Sistem Pesan Antar Makanan">
<meta name="author" content="Foodzy">

<title>@yield('title', 'Foodzy | Pesan Antar Makanan')</title>

<link rel="shortcut icon" href="{{ asset('assets/landing/img/logo/favicon.png') }}">

<link rel="stylesheet" href="{{ asset('assets/landing/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/landing/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/landing/css/animate.css') }}">
<link rel="stylesheet" href="{{ asset('assets/landing/css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('assets/landing/css/meanmenu.css') }}">
<link rel="stylesheet" href="{{ asset('assets/landing/css/swiper-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/landing/css/nice-select.css') }}">
<link rel="stylesheet" href="{{ asset('assets/landing/css/expose.css') }}">
<link rel="stylesheet" href="{{ asset('assets/landing/css/main.css') }}">
<link rel="stylesheet" href="{{ asset('assets/landing/css/foodzy-home.css') }}">

@if (request()->routeIs('login', 'register'))
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">
@endif

@stack('styles')