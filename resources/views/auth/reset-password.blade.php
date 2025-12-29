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
                            Please create a new password for your account. Make sure it’s strong and secure so you can keep your account safe.
                        </div>
                                           
                        <form method="POST" action="{{ route('password.store') }}">
                            @csrf
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">
                            <div>
                                <div style="justify-items: start">
                                    <label for="email">Email</label>
                                    <input id="email" class="block mt-1 w-full mt-3 mb-3" type="email" name="email" value="{{old('email', $request->email)}}"
                                    required autofocus />
                                    @if ($errors->get('email'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <p>Please enter a valid Email!</p>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                    @endif
                                </div>
                                <div style="justify-items: start">
                                    <label for="password">New Password</label>
                                    <input id="password" class="block mt-1 w-full mt-3 mb-3" type="password" name="password" 
                                    required autocomplete="new-password" />
                                    @if ($errors->get('password'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <p>Please enter a valid new password.</p>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                    @endif
                                </div>
                                <div style="justify-items: start">
                                    <label for="password_confirmation">Re-Enter New Password</label>
                                    <input id="password_confirmation" class="block mt-1 w-full mt-3 mb-3" type="password" name="password_confirmation" 
                                    required autocomplete="new-password" />
                                    @if ($errors->get('password_confirmation'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <p>The passwords you entered don’t match. Please try again.</p>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                    @endif
                                </div>

                            </div>
                            <button type="submit" class="btn btn-resend mt-3">Reset Password</button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection