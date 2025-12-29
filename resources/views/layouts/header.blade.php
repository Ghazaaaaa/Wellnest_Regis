<header>
    <div class="header-area header-style-one">
        <div class="container">
            <div class="row">
                <div class="col-xl-2 col-lg-12 col-md-12 col-sm-12 col-xs-12 d-xl-flex align-items-center">
                    <div class="logo d-flex align-items-center justify-content-between">
                        <a href={{route('home')}}>
                            <img src={{asset('images/cnn_Indonesia_logo.png')}} alt="logo" style="max-height: 100px" >
                        </a>
                        {{-- <div class="mobile-menu d-flex ">
                            <a href="javascript:void(0)" class="hamburger d-block d-xl-none">
                                <span class="h-top"></span>
                                <span class="h-middle"></span>
                                <span class="h-bottom"></span>
                            </a>
                        </div> --}}
                    </div>
                </div>
                
                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-6 col-xs-6">

                    <nav class="main-nav">
                        <div class="inner-logo d-xl-none">
                            <a href={{route('home')}}><img src={{asset('images/logo-v2.png')}} alt=""></a>
                        </div>
                        <ul>
                            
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
                            <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('admin.dashboard.scanner')}}>VISITOR-SCANNER</a>
                                </div>
                            </li>   
                            <li class= "my-1">
                                <div>
                                    <a class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('admin.visitor.index')}}>ALL-VISITOR</a>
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
                                        <button type="submit" class="primary-btn-fill" style="padding-block: 10px; padding-inline:15px"  href={{route('logout')}}>Logout</button>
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