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

    <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="faq-question-form">
      <div class="section-head">
        <form method="POST" action={{route('visitor-registration.store')}}>
          @csrf
        <div style="justify-items: center;">
          <div class="col-lg-6 my-3">
              <input class="form-control @error('visitor-name') is-invalid @enderror" type="text" name="visitor-name" id="visitor-name" placeholder="Name"  value="{{ old('visitor-name') }}" required>
          </div>
          @error('visitor-name')
          <div class="alert alert-danger d-flex align-items-center" role="alert">
            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
              <use xlink:href="#exclamation-triangle-fill"/>
            </svg>
          <div>
          {{ $message }}
          </div>
          </div>
          @enderror
          <div class="col-lg-6 my-3">
              <input type="text" id="visitor-email" placeholder="Email" required>
          </div>
          <div class="col-lg-6 my-3">
            <input type="tel" id="visitor-phone_number" placeholder="Phone Number" class="form-control @error('phone_number') is-invalid @enderror"
            id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required
            min="1000000000" max="9999999999999" oninput="if(this.value.length > 13) this.value = this.value.slice(0,13);" 
            pattern="\d{10,13}" title="Please enter a valid phone number">
          </div>
          <div class="col-lg-6 my-3">
             <p class="mb-2" style="color:grey">Enter this captcha to register :</p>
              <img src={{asset($captcha)}} class="mb-2" alt="captcha" id="captcha-image"><br>
                <input type="text" id="captcha" placeholder="Captcha" required>
          </div>
          <button type="submit" class="primary-submit">Register</button>
        </div>
        </form>
      </div>
      </div>
    </div>
    </div>
  </div>


@endsection