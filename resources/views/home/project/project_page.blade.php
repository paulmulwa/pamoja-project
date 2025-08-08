 <!-- Breadcrumbs Start -->
@extends('home.home_master')
@section('home')


<div class="rs-breadcrumbs img3" style="background-image: url('{{ asset('frontend/assets/images/banner/style3/home-11.jpg') }}'); background-size: cover; background-position: center center;">
    <div class="breadcrumbs-inner text-center">
        <h1 class="page-title">Projects</h1>
        <ul>
            <li title="Braintech - IT Solutions and Technology Startup HTML Template">
                <a class="active" href="{{ url('/') }}">Home</a>
            </li>
            <li>Projects</li>
        </ul>
    </div>
</div>

            <!-- Breadcrumbs End -->

            <!-- Project Section Start -->
            <div class="rs-project style3 modify1 case-style3">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-30">
                            <div class="project-item">
                                <div class="project-img">
                                    <a href="#"><img src="{{ asset('frontend/assets/images/project/main-home/1.jpg')}}" alt="images"></a>
                                </div>
                                <div class="project-content">
                                    <div class="portfolio-inner">
                                        <h3 class="title"><a href="case-studies-single.html">Product Design</a></h3>
                                        <span class="category"><a href="case-studies-single.html">IT Technology</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-30">
                            <div class="project-item">
                                <div class="project-img">
                                    <a href="#"><img src="{{ asset('frontend/assets/images/project/main-home/2.jpg')}}" alt="images"></a>
                                </div>
                                <div class="project-content">
                                    <div class="portfolio-inner">
                                        <h3 class="title"><a href="case-studies-single.html">Growth Strategies</a></h3>
                                        <span class="category"><a href="case-studies-single.html">IT Technology</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-30">
                            <div class="project-item">
                                <div class="project-img">
                                    <a href="#"><img src="{{ asset('frontend/assets/images/project/main-home/3.jpg')}}" alt="images"></a>
                                </div>
                                <div class="project-content">
                                    <div class="portfolio-inner">
                                        <h3 class="title"><a href="case-studies-single.html">latform Integration</a></h3>
                                        <span class="category"><a href="case-studies-single.html">IT Technology</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 md-mb-30">
                            <div class="project-item">
                                <div class="project-img">
                                    <a href="#"><img src="{{ asset('frontend/assets/images/project/main-home/4.jpg')}}" alt="images"></a>
                                </div>
                                <div class="project-content">
                                    <div class="portfolio-inner">
                                        <h3 class="title"><a href="case-studies-single.html">Innovative Interfaces</a></h3>
                                        <span class="category"><a href="case-studies-single.html">IT Technology</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 sm-mb-30">
                            <div class="project-item">
                                <div class="project-img">
                                    <a href="#"><img src="{{ asset('frontend/assets/images/project/main-home/5.jpg')}}" alt="images"></a>
                                </div>
                                <div class="project-content">
                                    <div class="portfolio-inner">
                                        <h3 class="title"><a href="case-studies-single.html">Product Engineering</a></h3>
                                        <span class="category"><a href="case-studies-single.html">IT Technology</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="project-item">
                                <div class="project-img">
                                    <a href="#"><img src="{{ asset('frontend/assets/images/project/main-home/6.jpg')}}" alt="images"></a>
                                </div>
                                <div class="project-content">
                                    <div class="portfolio-inner">
                                        <h3 class="title"><a href="case-studies-single.html">Analytic Solutions</a></h3>
                                        <span class="category"><a href="case-studies-single.html">IT Technology</a></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Project Section End -->

        </div>
@endsection
