@extends('layouts.app')

@section('title')
    Eventlab - Event & Conference Organization HTML Template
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
        <div class="container position-relative">
            <div class="row">
                <div class="col-xl-8">
                    <div class="ed-main-wrap">
                        <div class="ed-top">
                            <ul class="ed-status">
                                <li><i class="bi bi-calendar2-week"></i> May XX-XX, 2025</li>
                                <li class="active"><i class="bi bi-diagram-3"></i> <span>100</span> Tenant</li>
                                <li><i class="bi bi-pin-map"></i>Mampang Prapatan, South Jakarta</li>
                            </ul>
                        </div>
                        <div class="details-tab-content">
                            <h3 class="ed-title mb-3">Our Tenant</h3>
                            <p>Cras semper, massa vel aliquam luctus, eros odio tempor turpis, ac placerat metus
                                tortor eget magna. Donec mattis posuere pharetra. Donec vestibulum ornare velit
                                ut sollicitudin. Pellentesque in faucibus purus.Nulla nisl tellus, hendrerit nec
                                dignissim pellentesque, posuere in est. Suspendisse bibendum vestibulum elit eu
                                placerat. In ut ipsum in odio euismod tincidunt non lacinia nunc. Donec ligula
                                augue, mattis eu varius ac.</p>

                            <div class="row ed-overview mt-3">
                                <div class="col-lg-6">
                                    <h5 class="ed-subtitle">Benefit</h5>
                                    <ul class="overview-list mt-3" style="display: flex; flex-direction: column; gap: 10px;">
                                        <li><i class="bi bi-check2"></i> You Got Full Free Certificate.</li>
                                        <li><i class="bi bi-check2"></i> Unlimited Coffe & Tea When U Boring.
                                        </li>
                                        <li><i class="bi bi-check2"></i> Etiam dictum, dui sit amet venenatis.
                                        </li>
                                        <li><i class="bi bi-check2"></i> Class aptent taciti sociosqu ad litora.
                                        </li>
                                        <li><i class="bi bi-check2"></i> Lunch Suspendisse in commodo feli.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="event-d-sidebar">
                        <div class="event-book-form">
                            <div class="category-title"><i class="bi bi-bookmark-check"></i>
                                <h4>Exhibitor Login</h4>
                            </div>
                            <form action="#" id="login-exhibitor" class="event-book mb-5">
                                <div class="primary-input-group">
                                    <input type="email" id="login-email" placeholder="Your Email">
                                </div>
                                <div class="primary-input-group">
                                    <input type="text" id="login-password" placeholder="Password">
                                </div>
                                <div class="primary-input-group" style="display: flex">
                                    <button class="btn btn-secondary">
                                        xx8172d
                                    </button>
                                    <input type="text" id="login-captcha" placeholder="Enter Captcha">
                                </div>
                                <div class="submit-btn">
                                    <button type="submit" id="exhibitor-login"
                                        class="primary-submit d-block w-100">Login</button>
                                </div>
                            </form>
                            <div style="text-align: center">
                                <hr style="border-color: grey; padding-inline: 10px;">
                                <p>Dont have account? Register First!</p>
                                <form action="#" id="reg-exhibitor" class="event-book">
                                    <div class="primary-input-group">
                                        <input type="text" id="reg-name" placeholder="Full Name">
                                    </div>
                                    <div class="primary-input-group">
                                        <input type="email" id="reg-email" placeholder="Your Email">
                                    </div>
                                    <div class="primary-input-group">
                                        <input type="tel" id="reg-tel" placeholder="Phone">
                                    </div>
                                    <div class="primary-input-group">
                                        <input type="text" id="reg-password" placeholder="Password">
                                    </div>
                                    <div class="primary-input-group">
                                        <input type="text" id="reg-e-password" placeholder="Re-enter Password">
                                    </div>
                                    <div class="primary-input-group" style="display: flex">
                                        <input type="text" id="reg-email-code" placeholder="Verification Code">
                                        <button class="btn btn-secondary">
                                            Get
                                        </button>
                                    </div>
                                    <div class="submit-btn">

                                        <button type="submit" id="exhibitor-register"
                                            class="primary-submit d-block w-100">Register</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============  Event Area end  =============== -->

    

@endsection