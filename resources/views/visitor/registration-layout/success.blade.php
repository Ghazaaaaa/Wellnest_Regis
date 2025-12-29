@extends('layouts.app')
@section('title')
  Visitor Registration - Halal Expo Indonesia
@endsection


@section('styles')
  <link rel="stylesheet" href={{asset('css/visitor/success.css')}}>
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="form-container mt-110">
    <img class="logo-hei" src={{asset('images/logo_hei_new.png')}} alt="hei_logo">
    <div class="form-box">
      <div class="form-header mb-4" >
        <span class="badge bg-dark mb-2 px-3 py-1">REGISTRATION SUCCESS</span>
        <h1>INDONESIA HALAL EXPO</h1>
      </div>
        <ul class="qr-warn-text">
          <li>
            *Please show this QR in the entrance gate while check in
          </li>
          <li>*Please <strong>do not share </strong> the QR because 1 QR is only valid for 1 entry</li>
        </ul>
        <div class="mt-4" style="text-align: center;">
          <img style="max-width: 80%" src={{asset('images/qr_00001.png')}} alt="">
        </div>
    </div>
  </div>


@endsection