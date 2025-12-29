@extends('layouts.app')
@section('title')
  Email Verification Exhibitor - Indonesia International Halal Festival
@endsection


@section('styles')
  <link href={{asset('css/auth/verify_email.css')}} rel="stylesheet" />
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="form-container">
    <div >
        <section class="bg mt-110">
            <div class="container d-flex flex-column justify-content-center align-items-center">
                <div class="verify-box text-center">
                    <div class="logo mb-4">
                        <img src={{asset('images/logo_hei_min.png')}} alt="halal_expo_logo">
                    </div>

                    <div class="form-header mb-4" >
                      <span class="badge bg-dark mb-2 px-3 py-1">EXHIBITOR EMAIL VERIFICATION</span>
                    </div>
                    <div class="mb-4 text-sm text-gray-600">
                        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                    </div>
                    @if (session('status') == 'verification-link-sent')
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </div>
                @endif
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <div>
                            <button type="submit" class="btn btn-resend">
                                {{ __('Resend Verification Email') }}
                            </button>
                        </div>
                        @error('email')
                        <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
                            {{ $message }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @enderror
                    </form>
                    <div class="mt-3">

                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
            
                        <button type="submit" class="btn btn-danger">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                    

                </div>
            </div>
        </section>
    </div>
</div>


@endsection