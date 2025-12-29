<!doctype html>
<html lang="en">
<head>
<title>
    @yield('title')
</title>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon -->
    <link rel="icon" href={{asset('images/favicon.png')}} type="image/gif" sizes="20x20">
    <!-- Fancybox css -->
    <link rel="stylesheet" href= {{asset('css/jquery.fancybox.min.css')}} >
    <!-- animate css -->
    <link rel="stylesheet" href={{asset('css/animate.css')}}>
    <!-- font icon -->
    <link rel="stylesheet" href={{asset('css/all.min.css')}} >
    <!-- Jquery UI -->
    <link rel="stylesheet" href={{asset('css/jquery-ui.css')}} >
    <!-- Bootstarp icons CSS -->
    <link rel="stylesheet" href={{asset('css/bootstrap-icons.css')}} >
    <!-- Swiper CSS -->
    <link rel="stylesheet" href={{asset('css/swiper-bundle.min.css')}}>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href={{asset('css/bootstrap.min.css')}} >
    <!-- Custom CSS -->
    <link rel="stylesheet" href={{asset('css/style.css')}}>
    <link rel="stylesheet" href={{asset('css/responsive.css')}}>
    <link rel="stylesheet" href={{asset('css/select2.min.css')}}>
    @yield('styles')
    @yield('metas')
    <meta name="asset-url" content="{{ asset('') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body>

    <!-- Start Preloader Area -->
    <div class="preloader">
        <div class="loader">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
          </div>
    </div>
    <!-- End Preloader Area -->
   
    <!-- ===============  header area start =============== -->
    @include('layouts.header')
    <!-- ===============  header area end =============== -->

    <!-- ===============  Body area start  =============== -->
    @yield('content')
    <!-- ===============  Body area start  =============== -->

    <!-- ===============  footer area start  =============== -->

    @include('layouts.footer')
    
    <!-- ===============  footer area end  =============== -->

      <!-- Custom Cursor -->

      <div class="cursor"></div>
      <div class="cursor2"></div>
  
      <!-- Custom Cursor End -->


    <!--Javascript -->
    <script src={{asset('js/jquery-3.6.0.min.js')}}></script>
    <script src={{asset('js/bootstrap.bundle.min.js')}}  ></script>
    <script src={{asset('js/swiper-bundle.min.js')}}></script>
    <script src={{asset('js/jquery-ui.js')}} ></script>
    <script src={{asset('js/wow.min.js')}}  ></script>
    <script src={{asset('js/jquery.fancybox.min.js')}} ></script>
    <script src={{asset('js/jquery.counterup.js')}} ></script>
    <script src={{asset('js/jquery.waypoints.js')}} ></script>
    <script src={{asset('js/popper.min.js')}} > </script>
    <script src={{asset('js/select2.min.js')}} ></script>
    

    <!-- Custom JavaScript -->
    <script src={{asset('js/exhibitor/profile.js')}}></script>
    <script src={{asset('js/main.js')}}></script>
    <script src={{asset('js/helper.js')}}></script>

    @yield('scripts')
    @stack('scripts')
    @routes
</body>
</html>