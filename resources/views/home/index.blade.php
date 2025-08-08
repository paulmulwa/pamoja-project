@extends('home.home_master')
@section('home')


 <!-- Services Section Start -->

            <!-- Services Section End -->
{{-- @include('home.homelayout.services') --}}

            <!-- About Section Start -->
@include('home.homelayout.slider')

@include('home.homelayout.sc')

@include('home.homelayout.about')

@include('home.homelayout.services')

@include('home.homelayout.call')

@include('home.homelayout.counter')

@include('home.homelayout.process')

@include('home.homelayout.projects')

@include('home.homelayout.pricing')

@include('home.homelayout.testimonial')

@include('home.homelayout.cta')

@include('home.homelayout.blog')

@include('home.homelayout.partner')




@endsection
