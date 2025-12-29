@extends('layouts.app')

@section('title')
    Halal Expo Indonesia 2025
@endsection

@section('content')
    <div class="main-slider-wrapper gray-300 pt-100">
        <!-- ===============  hero area start  =============== -->
        <div class="hero-area home-page">
            {{-- <div class="hero-shape">
                <img src={{asset('images/shapes/hero-shape.png')}} alt="">
            </div> --}}
            <div class="container">
                <div class="swiper-container hero-slider overflow-hidden">
                    <div class="row align-items-center" style="margin-top: 110px">
                        <div class="col">
                            <div class="slide-content">
                                <h5><i class="bi bi-calendar2-week"></i> May 09-11, 2025</h5>
                                <h2 style="color: #ad974f">Exhibition, Coaching Clinic, Business Matching, Seminar, Kajian, Fashion Show &
                                Entertainments</h2>
                                <ul class="featured-event">
                                    <li style="color: whitesmoke"><i class="bi bi-diagram-3"></i> <span style="color: whitesmoke">2000++ </span>Visitor Seat</li>
                                    <li style="color: whitesmoke"><i class="bi bi-megaphone"></i> <span style="color: whitesmoke">100+</span> Tenant</li>
                                    <li style="color: whitesmoke"><i class="bi bi-pin-map"></i> Indonesia Convention Exhibition (ICE) BSD</li>
                                </ul>
                            </div>
                            <div class="container" style="margin-top: 30px">
                                <div class="row">
                                    <div class="col-sm-3 mb-3">
                                        <div class="search-submit">
                                            <a href={{route('visitor.index')}} class="primary-btn-fill">Visitor Registration</a>
                                        </div>
                                    </div>
                                        <div class="col-lg-6 mb-3">
                                            <div class="search-submit">
                                                <a href={{route('exhibitor.login')}} class="primary-btn-fill">Book a Space as Exhibitor</a>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>

                        {{-- <div class="home-figure col-lg-4 text-center">
                            <div class="slide-figure  position-relative d-lg-flex justify-content-center">
                                <img src={{asset('images/logo_hei_crop.png')}} alt="" class="img-fluid"
                                    style="max-height:400px">

                                <div class="animated-shape">
                                    <h1 style="color: #ecd06284">2025</h1>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>



        </div>
        <!-- ===============  hero area end  =============== -->

            <!-- ===============  Event area start  =============== -->
    <div class="event-style-two pt-110 position-relative" >
        <div class="watermark-bg mt-110">
            <img src="assets/images/background-texts/event-bg2.png" alt="" class="img-fluid">
        </div>
        <div class="container">
            <div class="row">
                <div class="section-head-style-two">
                    <h5>Event</h5>
                    <h3>Upcoming  <span>Event</span></h3>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="event-category-buttons ">
                        <ul class="nav nav-pills mb-3" id="events-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="pills-tab1" data-bs-toggle="pill" data-bs-target="#pills-event1" type="button" role="tab" aria-controls="pills-event1" aria-selected="true">DAY 1 </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-tab2" data-bs-toggle="pill" data-bs-target="#pills-event2" type="button" role="tab" aria-controls="pills-event2" aria-selected="false">DAY 2 </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-tab3" data-bs-toggle="pill" data-bs-target="#pills-event3" type="button" role="tab" aria-controls="pills-event3" aria-selected="false">DAY 3 </button>
                            </li>
                            <!--<li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-tab4" data-bs-toggle="pill" data-bs-target="#pills-event4" type="button" role="tab" aria-controls="pills-event4" aria-selected="false">DAY 4 </button>
                            </li>-->
                          </ul>
                    </div>
                </div>
    
                <div class="col-lg-12">
                    <div class="all-event-cards">
                        <div class="tab-content" id="events-tabContent">
						
                            <div class="tab-pane fade show active" id="pills-event1" role="tabpanel" aria-labelledby="pills-tab1">
                                <div class="row">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md13.png')}}  alt="">

                                                <div class="event-date">
                                                     <a href="#"> <i class="bi bi-calendar2-week"></i> May 09, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Indonesia Convention Exhibition, Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Bincang Bareng Babe Haikal Kepala BPJPH RI dengan judul “Prospek Industri Halal terhadap Pertumbuhan Ekonomi Indonesia”.</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md14.png')}}  alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> May 09, 2025 </a>
                                               </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Indonesia Convention Exhibition, Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Pusat pertemuan yang menghubungkan produsen Internasional dengan para pembeli ataupun importir lokal..</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md15.png')}} alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> May 09, 2025 </a>
                                               </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Indonesia Convention Exhibition, Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Menghadirkan ARTIS-ARTIS Nasional di hari HALAL EXPO 2025 menghadirkan hiburan spektakuler, mulai dari penampilan memukau.</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-event2" role="tabpanel" aria-labelledby="pills-tab2">
                                <div class="row">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md13.png')}}  alt="">

                                                <div class="event-date">
                                                     <a href="#"> <i class="bi bi-calendar2-week"></i> May 10, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Indonesia Convention Exhibition, Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Bincang Bareng Babe Haikal Kepala BPJPH RI dengan judul “Prospek Industri Halal terhadap Pertumbuhan Ekonomi Indonesia”.</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md14.png')}}  alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> May 10, 2025 </a>
                                               </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Indonesia Convention Exhibition, Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Pusat pertemuan yang menghubungkan produsen Internasional dengan para pembeli ataupun importir lokal..</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md15.png')}}  alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> May 10, 2025 </a>
                                               </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Indonesia Convention Exhibition, Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Menghadirkan ARTIS-ARTIS Nasional di hari HALAL EXPO 2025 menghadirkan hiburan spektakuler, mulai dari penampilan memukau dan seru</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="pills-event3" role="tabpanel" aria-labelledby="pills-tab3">
                                <div class="row">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md13.png')}}  alt="">

                                                <div class="event-date">
                                                     <a href="#"> <i class="bi bi-calendar2-week"></i> May 11, 2025 </a>
                                                </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Indonesia Convention Exhibition, Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Bincang Bareng Babe Haikal Kepala BPJPH RI dengan judul “Prospek Industri Halal terhadap Pertumbuhan Ekonomi Indonesia”.</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md14.png')}}  alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> May 11, 2025 </a>
                                               </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Indonesia Convention Exhibition, Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Pusat pertemuan yang menghubungkan produsen Internasional dengan para pembeli ataupun importir lokal..</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="event-card-style-two">
                                            <div class="event-thumb">
                                                <img src={{asset('images/event/ev-md15.png')}}  alt="">
                                                <div class="event-date">
                                                    <a href="#"> <i class="bi bi-calendar2-week"></i> May 11, 2025 </a>
                                               </div>
                                            </div>
                                            <div class="event-content">
                                                <div class="event-seat-lavbel">
                                                    {{-- <h6><i class="bi bi-diagram-3"></i> Seat Limit</h6> --}}
                                                </div>
                                                <div class="event-card-main">
                                                    <div class="event-location"><a href="#"> <i class="bi bi-geo-alt"></i> Indonesia Convention Exhibition, Jakarta - Indonesia</a></div>
                                                    <h5 class="event-title"><a href="#">Menghadirkan ARTIS-ARTIS Nasional di hari HALAL EXPO 2025 menghadirkan hiburan spektakuler, mulai dari penampilan memukau dan seru</a></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
							
                          </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ===============  Event area end  =============== -->
        <!-- ===============  Recent schedule start  =============== -->
@include('recent-schedule')
        <!-- ===============  Recent schedule end  =============== -->
@include('speaker-area')

@include('venue-area')
@endsection