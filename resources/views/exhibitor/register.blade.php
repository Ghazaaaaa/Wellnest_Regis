@extends('layouts.app')
@section('title')
  Exhibitor Registration - Indonesia International Halal Festival
@endsection


@section('styles')
  <link href={{asset('css/exhibitor/register.css')}} rel="stylesheet" />
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="form-container">
  <x-auth-session-status class="mb-4" :status="session('status')" />
    <div >
        <section class="bg" style="margin-top:110px">
            <div class="container d-flex flex-column justify-content-center align-items-center">
                <div class="register-box text-center">
                    <div class="logo mb-4">
                        <img src={{asset('images/logo_hei_min.png')}} alt="halal_expo_logo">
                    </div>

                    <div class="form-header mb-4" >
                      <span class="badge bg-dark mb-2 px-3 py-1">EXHIBITOR REGISTER PAGE</span>
                      <!-- <h1>EXHIBITOR</h1> -->
                    </div>
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
        
                        <div class="mb-3 text-start">
                            <label for="name" class="form-label">{{ __('NAME') }}</label>
                            <input id="name" type="text" class="form-control"  name="name" value="{{ old('name') }}" autofocus autocomplete="name"  placeholder="Enter Name" required>
                            @error('name')
                                <p class="input-register-error">*{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3 text-start">
                            <label for="email" class="form-label">{{ __('EMAIL') }}</label>
                            <input id="email" type="text" class="form-control" type="email" name="email" value="{{old('email')}}"  autofocus autocomplete="email" placeholder="Enter Email" required>
                            @error('email')
                                <p class="input-register-error">*{{ $message }}</p>
                            @enderror
                        </div>
        
                        <div class="mb-3 text-start">
                            <label for="password" class="form-label">{{ __('PASSWORD') }}</label>
                            <input id="password" type="password" class="form-control" name="password" placeholder="Enter Password" required autocomplete="new-password">
                        </div>

                        <div class="mb-3 text-start">
                            <label for="password_confirmation" class="form-label">{{ __('RE-ENTER PASSWORD') }}</label>
                            <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" placeholder="Re Enter Password" required autocomplete="new-password">
                            
                            @error('password')
                                <p class="input-register-error">*{{ $message }}</p>
                            @enderror
                        </div>                        
        
                        <div class="btn-container mt-3">
                            <button type="submit" class="btn btn-register w-100">{{ __('Register') }}</button>
                        </div>
                        <p class="mt-3">
                            <span>Have an account?</span>  
                            <a class="fw-bold text-decoration-underline text-dark" href="{{ route('exhibitor.login') }}">Login</a>
                        </p>
                        
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>


@endsection