@extends('layouts.registration-layout')
@section('title')
    Visitor Registration - Wellnest Festival 2026
@endsection


@section('styles')
    <link rel="stylesheet" href={{asset('css/visitor/index.css')}}>
    <link rel="stylesheet" href={{asset('css/visitor/registration.css')}}>
@endsection


@section('content')
    <div class="form-container">
        @livewire('visitor.registration')
        @livewireScripts
    </div>
@endsection


@section('scripts')
    <script src={{asset('js/visitor/index.js')}}></script>
@endsection
