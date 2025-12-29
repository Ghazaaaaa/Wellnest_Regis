@extends('layouts.app')
@section('title')
  Exhibitor Registration - Halal Expo Indonesia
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
        </ul>
        <div class="mt-4" style="text-align: center;">
          <p>This is QR Code for enter the Venue</p>
          <img style="max-width: 80%" src={{asset('images/qr_00001.png')}} alt="">
        </div>
        <div class="login-information">
          <p style="color: black; font-weight: 600;">Login Information :</p>
          <p>Username: <span class="text-success">my-company</span></p>
          <p>Password: <span class="text-success">pass-company-123</span></p>
        </div>
        <a type="button" class="btn btn-primary" href={{route('under-construction')}}>Go To Login Page</a>
    </div>
    <div>
    </div>
  </div>


@endsection