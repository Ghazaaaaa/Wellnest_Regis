@extends('layouts.app')
@section('title')
  Client Dashboard - Indonesia International Halal Festival
@endsection

@section('styles')
  <link rel="stylesheet" href={{asset('css/client/dashboard.css')}}>
  <link rel="stylesheet" href={{asset('css/client/booth.css')}}>
  <link rel="stylesheet" href={{asset('css/client/booth-component.css')}}>
@endsection


@section('content')
  <div class="bg-container">
    <div class="main-container container d-flex flex-column justify-content-center align-items-center"  style="padding-top: 200px">
    {{-- <div class="d-flex exhibitor-section-container gap-4">
      <div class="booth-selection-container">
      <div>
        <div class="booth-container justify-content-center">
        <div class="booth-svg-container">
          <div style="display: flex; align-items: center; gap: 20px;">
          <img src={{asset('images/icons/booth_colored.png')}} alt="" style="height: 40px; width: auto;">
          <h3
            style="font-size:30px; font-weight: 800;line-height: 54px;letter-spacing: 1px;text-transform: uppercase;color: #2d373c;">
            Select Booth</h3>
          </div>
          @include('components.booth-component')
        </div>
        </div>
        @routes
        <script src={{asset('js/jquery-3.6.0.min.js')}}></script>
        <script src={{asset('js/client/booth.js')}}></script>
        <script>
        initBoothJS();
        </script>
      </div>
      </div>
      <div class="d-flex flex-column booth-detail-container">
        <div class="booth-detail">
          <h3 style="font-size:30px; font-weight: 800;line-height: 54px;letter-spacing: 1px;text-transform: uppercase;color: #2d373c;">Booth Detail</h3>
                          <div id="booth-selected" class="booth-selected-container-card mt-1">
                    <div id="booth-in-choice-color" class="booth-left" style="width: 30px;">
                    </div>
                    <div class="booth-right">
                        <h3 class="booth-title mb-2" id="booth-in-cart">
                            <p id="booth-in-choice-name"></p>
                            <img src={{asset('images/icons/clear.png')}} alt="">
                        </h3>
                        <h4 id="booth-booked-by" class="mb-0 mt-2 fs-5"></h4>
                        
                        <h5 id="booth-subproduct" class="mb-1 mt-0 fs-6"></h5>
                        <p id="booth-notes" class="mb-2"></p>

                        <p id="booth-price"></p>
                        <p id="booth-payment-status" class="fw-bolder"></p>
                        <div class="booth-facilities mb-1" id="booth-in-choice-description-container">
                            <h5>Facilities</h5>
                            <div class="row">
                                <div class="col-md-12">
                                    <ul>
                                    <li><i class="bi bi-check"></i><span  id="booth-in-choice-description"></span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <p id="booth-subporduct"></p>
                    </div>
                </div>
                <div id="booth-selected-empty" class="booth-selected-empty">
                    You can select booth!
                </div>
        </div>
        <div class="booth-summary">
          <h3  style="font-size:30px; font-weight: 800;line-height: 54px;letter-spacing: 1px;text-transform: uppercase;color: #2d373c;">Booth Summary</h3>
          @livewire('client.booth-summary')
           @livewireScripts
        </div>
        
      </div>
    </div> --}}
    <div class="visitor-section-container text-center">
      <div style="justify-items: center">
        <h3 class="mb-5 visitor-report-title">Booth Visitor Count</h3>
      </div>
      @livewire('concert.visitor-summary')
      @livewireScripts
      <!-- <div class="mt-4 mb-5">
        <div class="card-custom p-4"  style="width: 100%;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-gold mb-0">Visitor Statistics Chart</h5>
            </div>
            <div style="position: relative; height: 400px;">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>
    </div> -->
    </div>
    </div>
  </div>
@endsection


@section('scripts')
  <script src={{asset('js/client/booth.js')}}></script>
  <!-- <script src={{asset('js/client/concertVisitor-chart.js')}}></script> -->
  <script src={{asset('js/chart.umd.min.js')}}></script>
@endsection