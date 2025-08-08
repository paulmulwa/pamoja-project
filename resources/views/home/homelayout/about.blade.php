
@php
    $about = \App\Models\AboutUs::first();
@endphp
<div class="rs-about bg4 pt-120 pb-120 md-pt-80 md-pb-80">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 md-mb-50">
                            <div class="images">
                               <img src="{{ $about->image }}" alt="">
                            </div>
                        </div>
                        <div class="col-lg-6 pl-60 md-pl-15">
                            <div class="contact-wrap">
                                <div class="sec-title mb-30">
                                    <div class="sub-text style2">About Us</div>
                                    <h2 class="title pb-38">
                                        {{ $about->title }}
                                    </h2>
                                    <div class="desc pb-35">
                                       {{ $about->description }}
                                    </div>
                                </div>
                                <div class="btn-part">
                                    <a class="readon learn-more contact-us" href="{{ $about->link }}">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                    </div>
                </div>


