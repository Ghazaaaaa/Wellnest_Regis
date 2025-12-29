@extends('layouts.app')
@section('title')
  Two Factor Authentication - Indonesia International Halal Festival
@endsection


@section('styles')
  <link href={{asset('css/auth/two_factor.css')}} rel="stylesheet" />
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
                      <span class="badge bg-dark mb-2 px-3 py-1">EXHIBITOR TWO FACTOR AUTHENTICATION</span>
                    </div>
                    <div class="mb-4 text-sm text-gray-600">
                        {{ __('Received an email with a login code? If not, click.') }}
                        <a class="text-decoration-underline" style="color: black" href="{{ route('verify.resend') }}">here</a>.
                    </div>

                            <!-- Session Status -->
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('verify.store') }}">
                        @csrf
                        <div>
                            <input id="two_factor_code" type="text" name="two_factor_code" required autofocus placeholder="Enter Code"
                                class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            Submit
                        </button>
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