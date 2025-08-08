 <div class="full-width-header">
                <!--Header Start-->
                <header id="rs-header" class="rs-header style2">
                    <!-- Topbar Area Start -->
                    <div class="topbar-area style2">
                       <div class="container">
                           <div class="row y-middle">
                               <div class="col-lg-8">
                                   <ul class="topbar-contact">
                                        <li>
                                           <i class="flaticon-email"></i>
                                           <a href="mailto:info@pamojatech.co.ke">info@pamojatech.co.ke</a>
                                        </li>
                                        <li>
                                           <i class="flaticon-call"></i>
                                           <a href="tel:+254704753346">+254704753346</a>
                                        </li>
                                        <li>
                                           <i class="flaticon-location"></i>
                                          Nairobi, Kenya
                                        </li>
                                   </ul>
                               </div>
                               <div class="col-lg-4 text-right">
                                   <div class="toolbar-sl-share">
                                       <ul>
                                            <li class="opening"> <em><i class="flaticon-clock"></i> 08:00am-6:00pm</em> </li>
                                           <li><a href="https://www.facebook.com/pamojatech" target="_blank"><i class="fa fa-facebook"></i></a></li>
<li><a href="https://twitter.com/pamojatech" target="_blank"><i class="fa fa-twitter"></i></a></li>
<li><a href="https://www.pinterest.com/pamojatech" target="_blank"><i class="fa fa-pinterest-p"></i></a></li>
<li><a href="https://www.instagram.com/pamojatech" target="_blank"><i class="fa fa-instagram"></i></a></li>
<li><a href="https://www.linkedin.com/company/pamojatech" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                                       </ul>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
                    <!-- Topbar Area End -->
                    <!-- Menu Start -->
                   <div class="menu-area menu-sticky">
    <div class="container">
        <div class="row align-items-center">
            <!-- Logo Section -->
            <div class="col-lg-3">
                <div class="logo-part">
                    <a href="index.html">
                        <img src="{{ asset('frontend/assets/images/logo-dark.png') }}" alt="Logo">
                    </a>
                </div>
                <div class="mobile-menu">
                    <a href="#" class="rs-menu-toggle rs-menu-toggle-close secondary">
                        <i class="fa fa-bars"></i>
                    </a>
                </div>
            </div>

            <!-- Navigation Menu -->
            <div class="col-lg-9 text-right">
    <div class="rs-menu-area">
        <div class="main-menu">
            <nav class="rs-menu pr-100 lg-pr-50 md-pr-0">
                <ul class="nav-menu">
                    <li class="{{ request()->is('/') ? 'current-menu-item' : '' }}">
                        <a href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="{{ request()->routeIs('about.page') ? 'current-menu-item' : '' }}">
                        <a href="{{ route('about.page') }}">About Us</a>
                    </li>
                    <li class="{{ request()->routeIs('project.page') ? 'current-menu-item' : '' }}">
                        <a href="{{ route('project.page') }}">Projects</a>
                    </li>
                    <li class="{{ request()->routeIs('blog.page') ? 'current-menu-item' : '' }}">
                        <a href="{{ route('blog.page') }}">Blog</a>
                    </li>
                    <li class="{{ request()->routeIs('contact.page') ? 'current-menu-item' : '' }}">
                        <a href="{{ route('contact.page') }}">Contact</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div> <!-- /.rs-menu-area -->
</div>

        </div>
    </div>
</div>

                    <!-- Menu End -->
                </header>
                <!--Header End-->
                <!-- Canvas Menu start -->
                <nav class="right_menu_togle hidden-md">
                    <div class="close-btn"><span id="nav-close" class="text-center"><i class="fa fa-close"></i></span></div>
                    <div class="canvas-logo">
                        <a href="index.html"><img src="{{ asset('frontend/assets/images/logo-dark.png')}}" alt="logo"></a>
                    </div>
                    <div class="offcanvas-text">
                        <p>Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using ‘Content here, content here’, making it look like readable English.</p>
                    </div>
                    <div class="canvas-contact">
                        <h5 class="canvas-contact-title">Contact Info</h5>
                        <ul class="contact">
                            <li><i class="fa fa-globe"></i>Middle Badda, Dhaka, BD</li>
                            <li><i class="fa fa-phone"></i>+123445789</li>
                            <li><i class="fa fa-envelope"></i><a href="mailto:info@yourcompany.com">info@yourcompany.com</a></li>
                            <li><i class="fa fa-clock-o"></i>10:00 AM - 11:30 PM</li>
                        </ul>
                        <ul class="social">
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-pinterest-p"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </nav>
                <!-- Canvas Menu end -->
            </div>
