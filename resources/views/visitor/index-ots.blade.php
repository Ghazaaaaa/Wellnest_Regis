@extends('layouts.app')
@section('title')
    Visitor OTS Registration - Indonesia International Halal Festival
@endsection


@section('styles')
    <link rel="stylesheet" href={{asset('css/visitor/index.css')}}>
    <link rel="stylesheet" href={{asset('css/visitor/registration.css')}}>
@endsection


@section('content')
    <div class="form-container">
        @livewire('visitor.registration-ots')
        @livewireScripts
    </div>
@endsection


@section('scripts')
    <script src={{asset('js/visitor/index.js')}}></script>
@endsection