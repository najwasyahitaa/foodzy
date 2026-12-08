@extends('landing.layouts.app')
@section('content')
    <main>

        <!-- Breadcrumb Section Begin -->
        <div class="breacrumb-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb-text">
                            <a href="{{ route('foodzy.index') }}"><i class="fa fa-home"></i> Beranda</a>
                            <span>Pertanyaan Umum</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb Section Begin -->

        <!-- Faq Section Begin -->
        <div class="faq-section spad">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="faq-accordin">
                            <div class="accordion" id="accordionExample">
                                <div class="card">
                                    <div class="card-heading active">
                                        <a class="active" data-toggle="collapse" data-target="#collapseOne">
                                            Apakah ada minimal pemesanan?
                                        </a>
                                    </div>
                                    <div id="collapseOne" class="collapse show" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <p>Tidak ada minimal pemesanan. Untuk pesanan di atas Rp99.000, ongkos kirim gratis.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" data-target="#collapseTwo">
                                            Berapa lama makanan sampai?
                                        </a>
                                    </div>
                                    <div id="collapseTwo" class="collapse" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <p>Rata-rata 30-45 menit, tergantung jarak dan antrean dapur. Estimasi waktu tampil saat Anda memesan.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" data-target="#collapseThree">
                                            Apa saja metode pembayarannya?
                                        </a>
                                    </div>
                                    <div id="collapseThree" class="collapse" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <p>Anda bisa membayar tunai di tempat (COD), transfer bank, atau e-wallet.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Faq Section End -->

        <!-- Partner Logo Section Begin -->
        <div class="partner-logo">
            <div class="container">
                <div class="logo-carousel owl-carousel">
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-1.png') }}" alt="">
                        </div>
                    </div>
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-2.png') }}" alt="">
                        </div>
                    </div>
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-3.png') }}" alt="">
                        </div>
                    </div>
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-4.png') }}" alt="">
                        </div>
                    </div>
                    <div class="logo-item">
                        <div class="tablecell-inner">
                            <img src="{{ asset('assets/landing/img/logo-carousel/logo-5.png') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Partner Logo Section End -->


    </main>
@endsection



