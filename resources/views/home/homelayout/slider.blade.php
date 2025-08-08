

  @php
    $slider = \App\Models\Frontend::first();
@endphp

  <div class="rs-banner style3 pt-100 pb-100">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="banner-content">
                               <div class="sub-title">Secure & Clean Code</div>
                               <h1 class="title">{{ $slider->title }}</h1>
                                <p class="desc">
                                    {{ $slider->description }}
                                </p>
                                <ul class="banner-btn">
                                    <li><a class="readon started" href="{{ $slider->link }}">Get Started</a></li>
                                    <li>
                                        <div class="rs-videos">
                                            <div class="animate-border white-color">
                                                <a class="popup-border popup-videos" href="https://www.youtube.com/watch?v=YLN1Argi7ik">
                                                    <i class="fa fa-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <img class="d-none d-md-block images-part" src="{{ $slider->image }}" alt="">
            </div>
