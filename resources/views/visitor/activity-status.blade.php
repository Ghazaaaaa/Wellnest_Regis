<!doctype html>
<html lang="en">
<head>
<title>Visitor Activity Status</title>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="{{ asset('images/wellnest-logo-1.png') }}" type="image/gif" sizes="20x20">

<!-- Styles -->
<link rel="stylesheet" href="{{ asset('css/jquery.fancybox.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/animate.css') }}">
<link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/jquery-ui.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
<link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/visitor-status-style.css') }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
<link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@yield('styles')
@yield('metas')

<meta name="asset-url" content="{{ asset('') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
        <style>
        * {
            all: unset;
            display: revert;
            box-sizing: border-box;
        }

        .activity-container {
        max-width: 600px;
        width: 100%;

        background-image: url("{{ asset('images/bg-opacity.png') }}");
        background-size: 98%;        /* 👈 KECILKAN DI SINI */
        background-position: center;
        background-repeat: no-repeat;
        }

        /* ================= TIMELINE LAYOUT ================= */

        /* ================= TIMELINE WRAPPER ================= */
        .timeline-wrapper {
        display: flex;
        flex-direction: column;
        }

        /* ================= ROW ================= */
        .timeline-row {
        display: grid;
        grid-template-columns: 1fr 60px 1fr;
        align-items: center;
        }

        /* ================= CENTER ================= */
        .timeline-center {
        display: flex;
        flex-direction: column;
        align-items: center;
        }

        .timeline-center .line {
        width: 3px;
        height: 32px;
        background: #D8D8D8;
        }

        /* ================= DOT ================= */
        .timeline-center .dot {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        border: 3px solid #36AFB2;   /* WARNA DEFAULT */
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        background: #fff;
        color: #36AFB2;
        }

        /* ================= DOT COMPLETED ================= */
        .timeline-center .dot.completed {
        background: #13C39C;
        border-color: #25FFAE;      /* PENTING: BIAR BORDER IKUT GANTI */
        color: #fff;
        }

        /* ================= SIDE ================= */
        .timeline-side {
        display: flex;
        }

        .timeline-side.left {
        justify-content: flex-end;
        padding-right: 16px;
        }

        .timeline-side.right {
        justify-content: flex-start;
        padding-left: 16px;
        }

        /* ================= BOX ================= */
        .timeline-box {
        border: 2px solid #2BB0AE;
        border-radius: 12px;
        padding: 12px 18px;
        font-weight: 600;
        color: #2BB0AE;
        text-align: center;
        max-width: 260px;
        }

        </style>

<!-- Start Preloader Area -->
<div class="preloader">
    <div class="loader">
        <img src="{{ asset('images/wellnest-logo-1.png') }}" alt="Wellnest Logo">
    </div>
</div>
    <!-- End Preloader Area -->


<!-- 🧩 WRAPPER UTAMA -->
<div class="page-wrapper min-vh-100 pb-4" style="background-color: #282828ef;">

    <!-- 🧱 BAGIAN PUTIH DI TENGAH -->
    <div class="content-wrapper mx-auto"
         style="background:#fff; max-width:700px; width:100%;">
        {{-- ✅ ISI HALAMAN --}}
        {{-- @yield('content') --}}

 <!-- 🧩 WRAPPER UTAMA -->
<div class="page-wrapper min-vh-100 pb-4" style="background-color: #282828ef;">

    <!-- 🧱 BAGIAN PUTIH DI TENGAH -->
    <div class="content-wrapper mx-auto"
         style="background:#fff; max-width:700px; width:100%;">

    <div class="container py-5 d-flex justify-content-center">
    <div class="activity-container">
        <h4 class="mt-5 fw-bold" style="color:#36AFB2; font-size:2rem;">
            Welcome, <span class="fw-normal">{{ session('visitor_name') }}</span>
        </h4>
        <h4 class="mb-5 fw-bold" style="color:#36AFB2; font-size:2rem;">
            Activity Status Tracking
        </h4>

        @php
            // Get visitor ID from session
            $visitorId = session('visitor_id');

            // Check completed activities
            $completed = [1 => false, 2 => false, 3 => false, 4 => false, 5 => false, 6 => false, 7 => false];

            if ($visitorId) {

                $activityIdMap = [
                    1 => 1,
                    2 => 2,
                    3 => 3,
                    4 => 4,
                    5 => 5,
                    6 => 6,
                    7 => 7
                ];

                // If you don't know the exact IDs, try to get all activities for this visitor
                $visitorActivities = DB::table('visitor_activities')
                    ->where('visitor_id', $visitorId)
                    ->get();

                // Debug: Show what we found
                // {{-- DEBUG: Found {{ $visitorActivities->count() }} activities --}}

                foreach ($visitorActivities as $activity) {
                    $activityId = $activity->activities_id;

                    // Check which step this activity ID belongs to
                    if ($activityId == 1) {
                        $completed[1] = true;
                    } elseif ($activityId == 2) {
                        $completed[2] = true;
                    } elseif ($activityId == 3) {
                        $completed[3] = true;
                    } elseif ($activityId == 4) {
                        $completed[4] = true;
                    } elseif ($activityId == 5) {
                        $completed[5] = true;
                    } elseif ($activityId == 6) {
                        $completed[6] = true;
                    } elseif ($activityId == 7) {
                        $completed[7] = true;
                    }
                }
            }
        @endphp

        <div class="timeline-wrapper">

        {{-- STEP 1 --}}
        <div class="timeline-row">
            <div class="timeline-side left"></div>

            <div class="timeline-center mt-2">
            <span class="dot {{ $completed[1] ? 'completed' : '' }}">
                {{ $completed[1] ? '✓' : '1' }}
            </span>
            <span class="line"></span>
            </div>

            <div class="timeline-side right">
            <div class="timeline-box">
                Brand Exhibition & Interactive Showcase
            </div>
            </div>
        </div>

        {{-- STEP 2 --}}
        <div class="timeline-row">
            <div class="timeline-side left">
            <div class="timeline-box">
                Content & Community Arena
            </div>
            </div>

            <div class="timeline-center">
            <span class="line"></span>
            <span class="dot {{ $completed[2] ? 'completed' : '' }}">
                {{ $completed[2] ? '✓' : '2' }}
            </span>
            <span class="line"></span>
            </div>

            <div class="timeline-side right"></div>
        </div>

        {{-- STEP 3 --}}
        <div class="timeline-row">
            <div class="timeline-side left"></div>

            <div class="timeline-center">
            <span class="line"></span>
            <span class="dot {{ $completed[3] ? 'completed' : '' }}">
                {{ $completed[3] ? '✓' : '3' }}
            </span>
            <span class="line"></span>
            </div>

            <div class="timeline-side right">
            <div class="timeline-box">
                Music & Performance Stage
            </div>
            </div>
        </div>

        {{-- STEP 4 --}}
        <div class="timeline-row">
            <div class="timeline-side left">
            <div class="timeline-box">
                Wellness Experience
            </div>
            </div>

            <div class="timeline-center">
            <span class="line"></span>
            <span class="dot {{ $completed[4] ? 'completed' : '' }}">
                {{ $completed[4] ? '✓' : '4' }}
            </span>
            <span class="line"></span>
            </div>

            <div class="timeline-side right"></div>
        </div>

        {{-- STEP 5 --}}
        <div class="timeline-row">
            <div class="timeline-side left"></div>

            <div class="timeline-center">
            <span class="line"></span>
            <span class="dot {{ $completed[5] ? 'completed' : '' }}">
                {{ $completed[5] ? '✓' : '5' }}
            </span>
            <span class="line"></span>
            </div>

            <div class="timeline-side right">
            <div class="timeline-box">
                Insight & Talks
            </div>
            </div>
        </div>

        {{-- STEP 6 --}}
        <div class="timeline-row">
            <div class="timeline-side left">
            <div class="timeline-box">
                Nutrition & Culinary
            </div>
            </div>

            <div class="timeline-center">
            <span class="line"></span>
            <span class="dot {{ $completed[6] ? 'completed' : '' }}">
                {{ $completed[6] ? '✓' : '6' }}
            </span>
            <span class="line"></span>
            </div>

            <div class="timeline-side right"></div>
        </div>

        {{-- STEP 7 --}}
        <div class="timeline-row">
            <div class="timeline-side left"></div>

            <div class="timeline-center">
            <span class="line"></span>
            <span class="dot {{ $completed[7] ? 'completed' : '' }}">
                {{ $completed[7] ? '✓' : '7' }}
            </span>
            </div>

            <div class="timeline-side right">
            <div class="timeline-box">
                Family & Creative Zone
            </div>
            </div>
        </div>

        </div>

        {{-- Debug section (remove after testing) --}}
        <div style="background: #f8f9fa; padding: 10px; margin-top: 20px; border-radius: 5px; display: none;">
            <h6>Debug Info:</h6>
            <p>Visitor ID: {{ $visitorId }}</p>
            <p>Completed Steps:</p>
            <ul>
                @for($i = 1; $i <= 7; $i++)
                    <li>Step {{ $i }}: {{ $completed[$i] ? 'COMPLETED' : 'NOT COMPLETED' }}</li>
                @endfor
            </ul>

            @if($visitorId)
                @php
                    $activitiesList = DB::table('visitor_activities')
                        ->where('visitor_id', $visitorId)
                        ->get();
                @endphp
                <p>Activities found in database: {{ $activitiesList->count() }}</p>
                @foreach($activitiesList as $act)
                    <p>Activity ID: {{ $act->activities_id }}</p>
                @endforeach
            @endif
        </div>
    </div>
    </div>


        <!-- ===============  footer area start  =============== -->
        <div class="footer-outer ">
            <div class="footer-area position-relative">
                <div class="container position-relative">
                    <div class="footer-wrapper">
                        <div class="row d-flex justify-content-between">
                             <div class="col-lg-6 col-md-6 col-sm-5 order-1">
                                <div class="footer-widget mt-0">
                                    <h5 class="footer-widget-title" style="font-size: 35px;">
                                        Organized By
                                    </h5>
                                    <div class="footer-about">
                                        <ul class="link-list-">
                                            <div class="footer-logo"><img src={{asset('images/logoFooter.png')}} width="20%" alt=""></div>
                                                <ul class="footer-social-icon d-flex">
                                                    <li><a href="https://www.youtube.com/@cnnidofficial"><i
                                                                class="fab fa-youtube"></i></a></li>
                                                    <li><a href="https://id.linkedin.com/company/cnn-indonesia"><i
                                                                class="fab fa-linkedin-in"></i></a></li>
                                                    <li><a href="https://x.com/cnnindonesia">
                                                        <i class="bi bi-twitter-x"></i>
                                                    </a></li>
                                                </ul>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                             <div class="col-lg-2 col-md-6 col-sm-7 order-lg-3 order-2 ">
                            </div>

                            <div class="col-lg-4 col-md-6 col-sm-7 order-lg-3 order-2 ">

                                <div class="footer-widget">
                                    <h5 class="footer-widget-title">
                                        Contact Info:
                                    </h5>
                                    <div class="footer-links">
                                        <ul class="link-list">
                                            <li class="contact-box">
                                                <div class="contact-links">
                                                    <a href="tel:+17632275032">Brian +62 763-227-5032</a>
                                                    <a href="tel:+17632275032">Biran +62 763-227-5032</a>
                                                     <a href="tel:+17632275032">Brian +62 763-227-5032</a>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="footer-bottom footer-bottom-style-two">
                        <div class="row align-items-center">
                            <div class="col-lg-12">
                                <div class="footer-copyright text-center">
                                    <p>©Transparent 2024. All rights reserved</p>
                                    <!-- <p>Badan Penyelenggara Jaminan Produk Halal (BPJPH)</p>
                                    <p><a href="#">Terms of Use / Privacy Policy</a></p> -->
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ===============  footer area end  =============== -->

    </div> <!-- end content-wrapper -->
</div> <!-- end page-wrapper -->


<!-- Custom Cursor -->
<div class="cursor"></div>
<div class="cursor2"></div>

<!-- Scripts -->
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('js/jquery-ui.js') }}"></script>
<script src="{{ asset('js/wow.min.js') }}"></script>
<script src="{{ asset('js/jquery.fancybox.min.js') }}"></script>
<script src="{{ asset('js/jquery.counterup.js') }}"></script>
<script src="{{ asset('js/jquery.waypoints.js') }}"></script>
<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>

<!-- Custom JavaScript -->
<script src="{{ asset('js/exhibitor/profile.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/helper.js') }}"></script>

@yield('scripts')
@stack('scripts')
@routes
</body>
</html>
