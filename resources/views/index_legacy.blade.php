@extends('layouts.app')

@section('title')
    Eventlab - Event & Conference Organization HTML Template
@endsection

@section('content')
    <div class="main-slider-wrapper gray-300">
        <!-- ===============  hero area start  =============== -->
        <div class="hero-area">
            <div class="hero-shape">
                <img src={{asset('images/shapes/hero-shape.png')}} alt="">
            </div>
            <div class="container">
                <div class="swiper-container hero-slider overflow-hidden">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                    <div class="slide-content">
                                        <h5><i class="bi bi-calendar2-week"></i> May XX-XY, 2025</h5>
                                        <h2 style="font-family: 'Deka', sans-serif; font-weight: bold;">HALAL EXPO
                                            <span> INDONESIA 2025</span>
                                        </h2>
                                        <ul class="featured-event">
                                            <li><i class="bi bi-diagram-3"></i> <span>2000++ </span>Visitor Seat</li>
                                            <li><i class="bi bi-megaphone"></i> <span>100+</span> Tenant</li>
                                            <li><i class="bi bi-pin-map"></i> Mampang Prapatan, South Jakarta</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-lg-6 text-center">
                                    <div class="slide-figure  position-relative d-lg-flex justify-content-center">
                                        <img src={{asset('images/logo_hei_crop.png')}} alt="" class="img-fluid" style="max-height:400px">

                                        <div class="animated-shape">
                                            <h1 style="color: #ecd06284">2025</h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                </div>
            </div>



        </div>
        <!-- ===============  hero area end  =============== -->
        <!-- ===============  main searchbar area start  =============== -->
        <div class="main-searchbar-area">
            <div class="container">
                <div class="searchbar-wrapper" style="text-align: center; ">
                    <div class="mb-5">
                        <h1>JOIN AND BE PART OF US!</h1>
                    </div>
                        <div class="row" style="justify-content: center; gap: 10px;">
                            <div class="col-lg-2">
                                <div class="search-submit">
                                    <a href={{route('visitor-registration.index')}} class="primary-btn-fill">Visitor</a>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="search-submit">
                                    <a href={{route('exhibitor-registration.index')}} class="primary-btn-fill">Exhibitor</a>
                                </div>
                            </div>
                        </div>
                    
                </div>
            </div>
        </div>
        <!-- ===============  main searchbar area end  =============== -->


        <!-- ===============  Blog area end  =============== -->
@endsection