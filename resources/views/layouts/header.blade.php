<header>
    <div class="header-area header-style-one">
        <div class="container">
            <div class="row my-3">
                <div class="col-xl-2 col-lg-12 col-md-12 col-sm-12 col-xs-12 d-xl-flex align-items-center">
                    <div class="logo d-flex align-items-center justify-content-between">
                        {{-- <a href={{route('home')}}> --}}
                            <img src={{asset('images/wellnest-logo-1.png')}} alt="Wellnest Festival Logo" style="max-height: 80px" >
                        {{-- </a> --}}
                        <div class="mobile-menu d-flex ">
                            <a href="javascript:void(0)" class="hamburger d-block d-xl-none">
                                <span class="h-top"></span>
                                <span class="h-middle"></span>
                                <span class="h-bottom"></span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="align-middle my-auto col-xl-8 col-lg-8 col-md-8 col-sm-6 col-xs-6">

                    <nav class="main-nav" style="background-color: white;">
                        <div class="inner-logo d-xl-none">
                            <a href={{route('home')}}><img src={{asset('images/wellnest-logo-1.png')}} alt="Wellnest Festival Logo" style="max-height: 80px"></a>
                        </div>
                        <ul class="mx-4">

                            {{-- <li>
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('exhibitor.login')}}>EXHIBITOR</a>
                                </div>
                            </li> --}}

                            {{-- @role('admin')
                            <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px;"  href={{route('admin.dashboard.orders')}}>ADMIN-ORDERS</a>
                                </div>
                            </li>
                            <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('admin.dashboard.booths')}}>ADMIN-BOOTHS</a>
                                </div>
                            </li>
                            <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('admin.dashboard.customers')}}>ADMIN-EXHIBITOR-LIST</a>
                                </div>
                            </li>

                            @endrole --}}

                            @role('admin|business-team|event-team|scanner')
                            {{-- <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('admin.dashboard.scanner')}}>Visitor Scanner</a>
                                </div>
                            </li> --}}
                            {{-- <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('admin.visitor.index')}}>All Visitors</a>
                                </div>
                            </li> --}}
                            <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('counting.dashboard')}}>Booth Visitors</a>
                                </div>
                            </li>
                            <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('concert.dashboard')}}>Concert Visitors</a>
                                </div>
                            </li>
                            {{-- <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('client.dashboard')}}>CLIENT-DASHBOARD</a>
                                </div>
                            </li>                 --}}
                            @endrole

                            {{-- @role('business-team|event-team')
                            <li>
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('admin.dashboard.orders')}}>ORDER-LIST</a>
                                </div>
                            </li>
                            <li>
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('admin.dashboard.booths')}}>BOOTH-LIST</a>
                                </div>
                            </li>
                                                        <li>
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('client.dashboard')}}>CLIENT-DASHBOARD</a>
                                </div>
                            </li>

                            @endrole --}}

                            @if (Auth::user())
                            <li>
                                <form action={{route('logout')}} method="POST">
                                    @csrf
                                    <div>
                                        <button type="submit" class="primary-btn-fill" href={{route('logout')}} onclick="clearBoothSession()">Logout</button>
                                    </div>
                                </form>
                            </li>
                            @endif
                        </ul>
                    </nav>
                </div>


            </div>
        </div>
    </div>
</header>
