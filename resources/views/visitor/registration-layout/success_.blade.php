@extends('layouts.app')
@section('title')
  Eventlab - Event & Conference Organization HTML Template
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="faq-wrapper ">
    <div class="container position-relative pt-110">
    <div class="row">
      <div class="col-lg-12">
      <div class="section-head">
        <h3>Visitor Online Registration</h3>
      </div>
      </div>
    </div>
    </div>

    <div class="row justify-content-center text-center">
    <div class="error-illustration">
      <img src={{asset('images/mail.jpg')}} alt="" class="img-fluid" style="max-height: 300px">
    </div>
    <h3>Registration Success</h3>
    <p>Check your email in 2x24 hours</p>

    <div class="error-back-btn">
      <a href={{route('home')}} class="primary-btn-fill">GO TO HOME</a>
    </div>
    </div>
  </div>


@endsection