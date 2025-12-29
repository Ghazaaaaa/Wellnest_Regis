@extends('layouts.app')

@section('title')
Exhibitor - Indonesia International Halal Festival
@endsection

@section('content')
<!-- ===============  breadcrumb area start =============== -->
<div class="breadcrumb-area">
    <div class="container">
        <div class="row align-items-end">
            <div class="col-lg-12">
                <div class="breadcrumb-content">
                    <div class="page-outlined-text">
                        <h1>Exhibitor</h1>
                    </div>
                    <h2 class="page-title">Exhibitor</h2>
                    <ul class="page-switcher">
                        <li><a href={{route('home')}}>Home <i class="bi bi-caret-right"></i></a></li>
                        <li>Exhibitor</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ===============  breadcrumb area end =============== -->

<!-- ===============  Event Area start  =============== -->
<div class="event-details-wrapper ">
    <div class="container pt-120 position-relative">
        <div class="background-title text-style-one">
            <h2>Exhibitor</h2>
        </div>
        <div class="row">
            <div class="col-xl-8">
                <div class="ed-main-wrap">
                    <div class="ed-top">
                        <div class="ed-thumb">
                            <img src={{asset('images/event/ed-thumb.png')}} alt="">
                        </div>
                        <ul class="ed-status">
                            <li><i class="bi bi-calendar2-week"></i> May 9-11, 2025</li>
                            <li class="active"><i class="bi bi-diagram-3"></i> <span>10.000</span> Visitor</li>
                            <li><i class="bi bi-pin-map"></i>Jl. BSD Grand Boulevard No.1</li>
                        </ul>

                        <div class="event-info row align-items-center">
                            <div class="col-lg-3 col-md-4">
                                <div class="single-event-info">
                                    <div class="info-icon"><i class="bi bi-blockquote-left"></i></div>
                                    <div class="info-content">
                                        <h5>Event</h5>
                                        <p>30 Events</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4">
                                <div class="single-event-info">
                                    <div class="info-icon"><i class="bi bi-megaphone"></i></div>
                                    <div class="info-content">
                                        <h5>Speaker</h5>
                                        <p>10 Best Speaker</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4">
                                <div class="single-event-info">
                                    <div class="info-icon"><i class="bi bi-lightning"></i></div>
                                    <div class="info-content">
                                        <h5>Sponsor</h5>
                                        <p>20 Sponsors</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4">
                                <div class="event-rating text-center">
                                    <ul class="d-flex justify-content-center">
                                        <li><i class="bi bi-star-fill"></i></li>
                                        <li><i class="bi bi-star-fill"></i></li>
                                        <li><i class="bi bi-star-fill"></i></li>
                                        <li><i class="bi bi-star-fill"></i></li>
                                        <li><i class="bi bi-star-half"></i></li>
                                    </ul>
                                    <h6>(500)</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--<div class="ed-tabs-wrapper">
                        <div class="tabs-pill">
                            <ul class="nav nav-pills justify-content-center" id="pills-tab2" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-details-tab" data-bs-toggle="pill" data-bs-target="#pills-details" type="button" role="tab" aria-controls="pills-details" aria-selected="true"> <i class="bi bi-info-circle"></i> <span>Details</span></button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-schedule-tab" data-bs-toggle="pill" data-bs-target="#pills-schedule" type="button" role="tab" aria-controls="pills-schedule" aria-selected="false"><i class="bi bi-calendar3"></i> <span>Schedule</span></button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-gallary-tab" data-bs-toggle="pill" data-bs-target="#pills-gallary" type="button" role="tab" aria-controls="pills-gallary" aria-selected="false"><i class="bi bi-images"></i> <span>Gallery</span></button>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content" id="pills-tabContent2">
                            <div class="tab-pane fade show active" id="pills-details" role="tabpanel" aria-labelledby="pills-details-tab">
                                <div class="details-tab-content">
                                    <h3 class="ed-title">Media companies need to better one then educate advertisers. better one then educate.</h3>
                                    <p>Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat metus tortor eget magna. Donec mattis posuere pharetra. Donec vestibulum ornare velit ut sollicitudin. Pellentesque in faucibus purus.Nulla nisl tellus, hendrerit nec dignissim pellentesque, posuere in est. Suspendisse bibendum vestibulum elit eu placerat. In ut ipsum in odio euismod tincidunt non lacinia nunc. Donec ligula augue, mattis eu varius ac.</p>

                                    <div class="row ed-overview">
                                        <div class="col-lg-6">
                                            <h5 class="ed-subtitle">Over View</h5>
                                            <ul class="overview-list">
                                                <li><i class="bi bi-check2"></i> You Got Full Free Certificate.</li>
                                                <li><i class="bi bi-check2"></i> Unlimited Coffe & Tea When U Boring.</li>
                                                <li><i class="bi bi-check2"></i> Etiam dictum, dui sit amet venenatis.</li>
                                                <li><i class="bi bi-check2"></i> Class aptent taciti sociosqu ad litora.</li>
                                                <li><i class="bi bi-check2"></i> Lunch Suspendisse in commodo feli.</li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="overview-images d-grid">
                                                <div class="overview-img1">
                                                    <img src="assets/images/gallary/view1.png" alt="" class="img-fluid">
                                                </div>
                                                <div class="overview-img2">
                                                    <img src="assets/images/gallary/view2.png" alt="" class="img-fluid">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <p>Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat metus tortor eget magna. Donec mattis posuere pharetra. Donec vestibulum ornare velit ut sollicitudin. Pellentesque in faucibus purus.Nulla nisl tellus, hendrerit nec dignissim pellentesque.</p>
                                    <div class="speakers-list">
                                        <h5 class="ed-subtitle">Main Speaker</h5>
                                        <div class="row ">
                                            <div class="col-md-6">
                                                <div class="single-speaker">
                                                    <div class="speaker-image">
                                                        <img src="assets/images/speaker/event-sm1.png" alt="">
                                                    </div>
                                                    <div class="speaker-info">
                                                        <h6>John Loganin</h6>
                                                        <strong>Digital Marketing</strong>
                                                        <ul class="speaker-social-links">
                                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="single-speaker">
                                                    <div class="speaker-image">
                                                        <img src="assets/images/speaker/event-sm2.png" alt="">
                                                    </div>
                                                    <div class="speaker-info">
                                                        <h6>Jackson Levi</h6>
                                                        <strong>CTO</strong>
                                                        <ul class="speaker-social-links">
                                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="single-speaker">
                                                    <div class="speaker-image">
                                                        <img src="assets/images/speaker/event-sm3.png" alt="">
                                                    </div>
                                                    <div class="speaker-info">
                                                        <h6>Victoria Lily</h6>
                                                        <strong>Marketing</strong>
                                                        <ul class="speaker-social-links">
                                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="single-speaker">
                                                    <div class="speaker-image">
                                                        <img src="assets/images/speaker/event-sm4.png" alt="">
                                                    </div>
                                                    <div class="speaker-info">
                                                        <h6>Hannah Emilia</h6>
                                                        <strong>Marketing</strong>
                                                        <ul class="speaker-social-links">
                                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="single-speaker">
                                                    <div class="speaker-image">
                                                        <img src="assets/images/speaker/event-sm5.png" alt="">
                                                    </div>
                                                    <div class="speaker-info">
                                                        <h6>Sebastian Mateo</h6>
                                                        <strong>Founder</strong>
                                                        <ul class="speaker-social-links">
                                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="single-speaker">
                                                    <div class="speaker-image">
                                                        <img src="assets/images/speaker/event-sm6.png" alt="">
                                                    </div>
                                                    <div class="speaker-info">
                                                        <h6>Willow Lucy</h6>
                                                        <strong>Co Founder</strong>
                                                        <ul class="speaker-social-links">
                                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="event-sponsor-tabs">
                                        <h5 class="ed-subtitle">This Event Sponsor</h5>

                                        <ul class="nav nav-pills justify-content-between" id="pills-tab1" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="pills-sponsor-tab1" data-bs-toggle="pill" data-bs-target="#pills-sponsor1" type="button" role="tab" aria-controls="pills-sponsor1" aria-selected="true"><img src="assets/images/sponsor/ed-sponsor1.png" alt=""></button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-sponsor-tab2" data-bs-toggle="pill" data-bs-target="#pills-sponsor2" type="button" role="tab" aria-controls="pills-sponsor2" aria-selected="false"><img src="assets/images/sponsor/ed-sponsor2.png" alt=""></button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-sponsor-tab3" data-bs-toggle="pill" data-bs-target="#pills-sponsor3" type="button" role="tab" aria-controls="pills-sponsor3" aria-selected="false"><img src="assets/images/sponsor/ed-sponsor4.png" alt=""></button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-sponsor-tab4" data-bs-toggle="pill" data-bs-target="#pills-sponsor4" type="button" role="tab" aria-controls="pills-sponsor4" aria-selected="false"><img src="assets/images/sponsor/ed-sponsor3.png" alt=""></button>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="pills-tabContent1">
                                            <div class="tab-pane fade show active" id="pills-sponsor1" role="tabpanel" aria-labelledby="pills-sponsor-tab1">
                                                <p>Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat metus tortor eget magna. Donec mattis posuere pharetra. Donec vestibulum ornare velit ut sollicitudin. tempor
                                                    Pellentesque in faucibus purus.Nulla nisl tellus, hendrerit nec dignissim pellentesque.</p>
                                            </div>
                                            <div class="tab-pane fade" id="pills-sponsor2" role="tabpanel" aria-labelledby="pills-sponsor-tab2">
                                                <p>Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat metus tortor eget magna. Donec mattis posuere pharetra. Donec vestibulum ornare velit ut sollicitudin. tempor
                                                    Pellentesque in faucibus purus.Nulla nisl tellus, hendrerit nec dignissim pellentesque.</p>
                                            </div>
                                            <div class="tab-pane fade" id="pills-sponsor3" role="tabpanel" aria-labelledby="pills-sponsor-tab3">
                                                <p>Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat metus tortor eget magna. Donec mattis posuere pharetra. Donec vestibulum ornare velit ut sollicitudin. tempor
                                                    Pellentesque in faucibus purus.Nulla nisl tellus, hendrerit nec dignissim pellentesque.</p>
                                            </div>
                                            <div class="tab-pane fade" id="pills-sponsor4" role="tabpanel" aria-labelledby="pills-sponsor-tab4">
                                                <p>Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat metus tortor eget magna. Donec mattis posuere pharetra. Donec vestibulum ornare velit ut sollicitudin. tempor
                                                    Pellentesque in faucibus purus.Nulla nisl tellus, hendrerit nec dignissim pellentesque.</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-schedule" role="tabpanel" aria-labelledby="pills-schedule-tab">
                                <div class="schedule-tab-content">
                                    <div class="schedule-wrapper">
                                        <div class="event-date">
                                            <h3>30 Sep 2021</h3>
                                        </div>
                                        <div class="single-schedule-card row">
                                            <div class="col-xl-5 col-lg-5 p-0">
                                                <div class="single-schedule-left">
                                                    <div class="schedule-top">
                                                        <h4>10.00 AM - 11.30 PM</h4>
                                                        <h5>Room No - <span>01</span></h5>
                                                    </div>
                                                    <div class="schedule-bottom">
                                                        <div class="speaker-image">
                                                            <img src="assets/images/speaker/speaker-sm1.png" alt="">
                                                        </div>
                                                        <div class="speaker-info">
                                                            <h4>John Loganin</h4>
                                                            <p>Marketing</p>

                                                            <ul class="speaker-social-links">
                                                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-7 col-lg-7 p-0">
                                                <div class="single-schedule-right">
                                                    <h3 class="schedule-title">
                                                        Nulla nisl tellus hendrerit nec dignissim pellentesqu.
                                                    </h3>
                                                    <p class="schedule-discription">Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat
                                                        metus tortor eget magna.</p>

                                                    <div class="schedule-topics">
                                                        <h5>Topic</h5>

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Color</li>
                                                                    <li><i class="bi bi-check"></i> Typhography</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Allingment</li>
                                                                    <li><i class="bi bi-check"></i> Development</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Graphic Design</li>
                                                                    <li><i class="bi bi-check"></i> Web Design</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="single-schedule-card row wow fadeInRight animated" data-wow-delay="300ms" data-wow-duration="1500ms">
                                            <div class="col-xl-5 col-lg-5 p-0">
                                                <div class="single-schedule-left">
                                                    <div class="schedule-top">
                                                        <h4>11.30 AM - 12.30 PM</h4>
                                                        <h5>Room No - <span>02</span></h5>
                                                    </div>
                                                    <div class="schedule-bottom">
                                                        <div class="speaker-image">
                                                            <img src="assets/images/speaker/speaker-sm2.png" alt="">
                                                        </div>
                                                        <div class="speaker-info">
                                                            <h4>Joseph
                                                                John</h4>
                                                            <p>Management</p>

                                                            <ul class="speaker-social-links">
                                                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-7 col-lg-7 p-0">
                                                <div class="single-schedule-right">
                                                    <h3 class="schedule-title">
                                                        Nulla nisl tellus hendrerit nec dignissim pellentesqu.
                                                    </h3>
                                                    <p class="schedule-discription">Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat
                                                        metus tortor eget magna.</p>

                                                    <div class="schedule-topics">
                                                        <h5>Topic</h5>

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Color</li>
                                                                    <li><i class="bi bi-check"></i> Typhography</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Allingment</li>
                                                                    <li><i class="bi bi-check"></i> Development</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Graphic Design</li>
                                                                    <li><i class="bi bi-check"></i> Web Design</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="single-schedule-card row wow fadeInLeft animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                                            <div class="col-xl-5 col-lg-5 p-0">
                                                <div class="single-schedule-left">
                                                    <div class="schedule-top">
                                                        <h4>01.00 AM - 01.30 PM</h4>
                                                        <h5>Room No - <span>05</span></h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-7 col-lg-7 p-0">
                                                <div class="single-schedule-right has-break">
                                                    <h3 class="break-type">Lunch Time</h3>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="single-schedule-card row fadeInRight animated" data-wow-delay="500ms" data-wow-duration="1500ms">
                                            <div class="col-xl-5 col-lg-5 p-0">
                                                <div class="single-schedule-left">
                                                    <div class="schedule-top">
                                                        <h4>02.00 PM - 03.00 PM</h4>
                                                        <h5>Room No - <span>07</span></h5>
                                                    </div>
                                                    <div class="schedule-bottom">
                                                        <div class="speaker-image">
                                                            <img src="assets/images/speaker/speaker-sm3.png" alt="">
                                                        </div>
                                                        <div class="speaker-info">
                                                            <h4>Gianna
                                                                Abiga</h4>
                                                            <p>Developing</p>

                                                            <ul class="speaker-social-links">
                                                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-7 col-lg-7 p-0">
                                                <div class="single-schedule-right">
                                                    <h3 class="schedule-title">
                                                        Nulla nisl tellus hendrerit nec dignissim pellentesqu.
                                                    </h3>
                                                    <p class="schedule-discription">Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat
                                                        metus tortor eget magna.</p>

                                                    <div class="schedule-topics">
                                                        <h5>Topic</h5>

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Color</li>
                                                                    <li><i class="bi bi-check"></i> Typhography</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Allingment</li>
                                                                    <li><i class="bi bi-check"></i> Development</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Graphic Design</li>
                                                                    <li><i class="bi bi-check"></i> Web Design</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="single-schedule-card row wow fadeInLeft animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                                            <div class="col-xl-5 col-lg-5 p-0">
                                                <div class="single-schedule-left">
                                                    <div class="schedule-top">
                                                        <h4>03.00 PM - 04.00 PM</h4>
                                                        <h5>Room No - <span>01</span></h5>
                                                    </div>
                                                    <div class="schedule-bottom">
                                                        <div class="speaker-image">
                                                            <img src="assets/images/speaker/speaker-sm4.png" alt="">
                                                        </div>
                                                        <div class="speaker-info">
                                                            <h4>Michael
                                                                Etha</h4>
                                                            <p>Marketing</p>

                                                            <ul class="speaker-social-links">
                                                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-7 col-lg-7 p-0">
                                                <div class="single-schedule-right">
                                                    <h3 class="schedule-title">
                                                        Nulla nisl tellus hendrerit nec dignissim pellentesqu.
                                                    </h3>
                                                    <p class="schedule-discription">Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat
                                                        metus tortor eget magna.</p>

                                                    <div class="schedule-topics">
                                                        <h5>Topic</h5>

                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Color</li>
                                                                    <li><i class="bi bi-check"></i> Typhography</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Allingment</li>
                                                                    <li><i class="bi bi-check"></i> Development</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <ul>
                                                                    <li><i class="bi bi-check"></i> Graphic Design</li>
                                                                    <li><i class="bi bi-check"></i> Web Design</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="ticket-progress-wrap">
                                            <div class="ticket-progressbar"></div>
                                            <h4>Available Seat: <span>390-500</span></h4>

                                            <div class="ticket-book-btn">
                                                <a href="#" class="primary-btn-fill">Book Now</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-gallary" role="tabpanel" aria-labelledby="pills-gallary-tab">
                                <div class="gallary-tab-content">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary1.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary1.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary-sm1.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary-sm1.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary-sm1.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary-sm2.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary-l1.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary-l1.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary-l2.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary-l2.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary1.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary1.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary-sm1.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary-sm1.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary-sm1.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary-sm2.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary-l1.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary-l1.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="gallary-item">
                                                <img src="assets/images/gallary/e-gallary-l2.png" alt="Image Gallery">
                                                <a class="gallary-item-overlay" data-fancybox="gallery" data-caption="Caption Here" href="assets/images/gallary/e-gallary-l2.png">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>-->


                </div>
            </div>

            <div class="col-xl-4">
                <div class="event-d-sidebar">
                    <div class="event-book-form">
                        <div class="category-title"><i class="bi bi-bookmark-check"></i> <h4>Login as Exhibitor</h4></div>
                        <div class="p-3">
                            @if (Session('status'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Password reset successful.</strong> You can now log in using your new password.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>
                            @endif
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                            <div class="primary-input-group">
                                <label for="email" class="form-label fw-bold">{{ __('EMAIL') }}</label>
                                <input type="email" id="email" name="email" value="{{old('email')}}" placeholder="Enter Email"> 
                            </div>
                            <div class="primary-input-group">
                                <label for="password" class="form-label fw-bold">{{ __('PASSWORD') }}</label>
                                <input id="password" type="password" name="password" placeholder="Enter Password" required>
                            </div>
                            @if ($errors->get('email') || $errors->get('password'))
                                <p class="mt-3 text-danger">Login failed, please check your email or password</p>
                            @endif
                            <div class="mt-2">
                                @if (Route::has('password.request'))
                                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                                    {{ __('Forgot your password?') }}
                                </a>
                                @endif
                            </div>
                            <div class="submit-btn">
                                <button type="submit" class="primary-submit d-block w-100" >Login</button>
                            </div>
                            </form>
                            <p class="mt-3">Don't have an account? <a class="fw-bold" href={{route('exhibitor.register')}}>Register</a></p>
                        </div>
                    </div>


                    <!--<div class="event-d-sidebar-cards">
                        <div class="category-title"><i class="bi bi-layout-text-sidebar-reverse"></i>
                            <h4>Recent Event</h4>
                        </div>

                        <ul class="event-cards-list">
                            <li class="event-card-sm">
                                <div class="event-thumb">
                                    <a href="event-details.html">
                                        <img src="assets/images/event/event-thumb-sm1.png" alt="">
                                    </a>
                                </div>
                                <div class="event-sm-info">
                                    <h5><a href="event-details.html">Donec risus dui, suscipit iand
                                            tempor lacinia vehicula.</a></h5>
                                    <div class="event-bottom">
                                        <a class="event-date" href="#"><i class="bi bi-calendar2-week"></i> January 21, 2021</a>
                                        <div class="event-deat"><i class="bi bi-diagram-3"></i> <span>500</span></div>
                                    </div>

                                    <div class="event-d-btn">
                                        <a href="event-details.html">Book Now</a>
                                    </div>
                                </div>
                            </li>
                            <li class="event-card-sm">
                                <div class="event-thumb">
                                    <a href="event-details.html">
                                        <img src="assets/images/event/event-thumb-sm2.png" alt="">
                                    </a>
                                </div>
                                <div class="event-sm-info">
                                    <h5><a href="event-details.html">Class aptent taciti sociosqu adness
                                            litora torquent per conubia.</a></h5>
                                    <div class="event-bottom">
                                        <a class="event-date" href="#"><i class="bi bi-calendar2-week"></i> January 21, 2021</a>
                                        <div class="event-deat"><i class="bi bi-diagram-3"></i> <span>500</span></div>
                                    </div>

                                    <div class="event-d-btn">
                                        <a href="event-details.html">Book Now</a>
                                    </div>
                                </div>
                            </li>
                            <li class="event-card-sm">
                                <div class="event-thumb">
                                    <a href="event-details.html">
                                        <img src="assets/images/event/event-thumb-sm3.png" alt="">
                                    </a>
                                </div>
                                <div class="event-sm-info">
                                    <h5><a href="event-details.html">Praesent ut cursus massa, nonfebriq
                                            tristique quam.</a></h5>
                                    <div class="event-bottom">
                                        <a class="event-date" href="#"><i class="bi bi-calendar2-week"></i> January 21, 2021</a>
                                        <div class="event-deat"><i class="bi bi-diagram-3"></i> <span>500</span></div>
                                    </div>

                                    <div class="event-d-btn">
                                        <a href="event-details.html">Book Now</a>
                                    </div>
                                </div>
                            </li>
                            <li class="event-card-sm">
                                <div class="event-thumb">
                                    <a href="event-details.html">
                                        <img src="assets/images/event/event-thumb-sm4.png" alt="">
                                    </a>
                                </div>
                                <div class="event-sm-info">
                                    <h5><a href="event-details.html">Mauris consequat tempor lectusin
                                            nec rutrum metus laoreet et.</a></h5>
                                    <div class="event-bottom">
                                        <a class="event-date" href="#"><i class="bi bi-calendar2-week"></i> January 21, 2021</a>
                                        <div class="event-deat"><i class="bi bi-diagram-3"></i> <span>500</span></div>
                                    </div>

                                    <div class="event-d-btn">
                                        <a href="event-details.html">Book Now</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>-->

                    <div class="event-organizer-wrap">
                        <div class="category-title"><i class="bi bi-person-plus"></i>
                            <h4>Event Organized By</h4>
                        </div>

                        <div class="organizer-info">
                            <div class="organizer-image">
                                <img src={{asset('images/logo-v3.png')}} alt="">
                            </div>
                            <h4>BPJPH</h4>
                            <h5>https://bpjph.halal.go.id/</h5>

                            <div class="organizer-signature">
                                <img src="assets/images/event/signature.png" alt="">
                            </div>
                        </div>
                    </div>

                    <div class="event-sidebar-banner">
                        <a href="#">
                            <img src="assets/images/banners/sb-banner.png" alt="" class="img-fluid">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===============  Event Area end  =============== -->


@endsection