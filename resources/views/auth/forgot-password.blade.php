@extends('layouts.app')
@section('title')
    Email Password Reset Exhibitor - Indonesia International Halal Festival
@endsection


@section('styles')
    <link href={{asset('css/auth/verify_email.css')}} rel="stylesheet" />
@endsection


@section('content')
    <!-- ===============  FAQ wrapper start =============== -->
    <div class="form-container">
        <div>
            <section class="bg mt-110">
                <div class="container d-flex flex-column justify-content-center align-items-center">
                    <div class="verify-box text-center">
                        <div class="logo mb-4">
                            <img src={{asset('images/logo_hei_min.png')}} alt="halal_expo_logo">
                        </div>

                        <div class="form-header mb-4">
                            <span class="badge bg-dark mb-2 px-3 py-1">EXHIBITOR PASSWORD RESET</span>
                        </div>
                        <div class="mb-4 text-sm text-gray-600">
                            {{ __('Forgot your password? Don’t worry. Enter your email address below and we’ll send you a link to reset your password.') }}
                        </div>                        
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div>
                                <label for="email">Email</label>
                                <input id="email" class="block mt-1 w-full mt-3 mb-3" type="email" name="email" value="{{old('email')}}"
                                    required autofocus />
                                @if ($errors->get('email'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        @foreach ($errors->get('email') as $message)
                                            <p>{{ $message }}</p>
                                        @endforeach
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif
                                
                                @if ($errors->get('email_to_many_request'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <p>{{$message}}</p>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>
                                @endif
                                @if (Session('status'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ Session('status') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                @endif
                            
                            </div>
                            <button type="submit" class="btn btn-resend mt-3">Send Email Password Reset Link</button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection