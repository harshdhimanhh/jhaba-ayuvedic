@extends('layouts.frontend')

@section('content')

<!------------- Breadcrumb Section start ----------->
<div class="ayur-bread-section">

    <div class="ayur-breadcrumb-wrapper">

        <div class="container">

            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12">

                    <div class="ayur-bread-content">

                        <h2>About Us</h2>

                        <div class="ayur-bread-list">

                            <span>
                                <a href="{{ url('/') }}">Home</a>
                            </span>

                            <span class="ayur-active-page">
                                About Us
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!------------- Breadcrumb Section end ----------->



<!------------- About Section start ----------->
<div class="ayur-bgcover ayur-about-sec ayur-inner-about">

    <div class="container">

        <div class="row">

            <div class="col-lg-6 col-md-12 col-sm-12">

                <div class="ayur-about-img">

                      <img src="{{ asset($about->image) }}" alt="img" data-tilt data-tilt-max="10"
                            data-tilt-speed="1000" data-tilt-perspective="1000" />

                    <div class="ayur-about-exp">

                        <p>{{ $about->experience_year }}</p>

                        <p>Years of Experience</p>

                    </div>

                </div>

            </div>

            <div class="col-lg-6 col-md-12 col-sm-12">

                <div class="ayur-heading-wrap ayur-about-head">

                    <h5>{{ $about->small_title }}</h5>

                    <h3>{{ $about->title }}</h3>

                    <p>{{ $about->description }}</p>

                    <a href="#"
                       class="ayur-btn">

                        Know More

                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="ayur-bgshape ayur-about-bgshape">

        <img src="{{ asset('frontend/assets/images/bg-shape2.png') }}"
             alt="img" />

    </div>

</div>
<!------------- About Section end ----------->



<!-------------Why choose Section start ----------->
<div class="ayur-bgcover ayur-inner-whychoose">

    <div class="container">

        <div class="row">

            <div class="col-lg-6 col-md-12 col-sm-12">

                <div class="ayur-heading-wrap ayur-about-head">

                    <h5>{{ $whychoose->small_title }}</h5>

                    <h3>{{ $whychoose->title }}</h3>

                    <p>{{ $whychoose->description }}</p>

                    <div class="ayur-whycho-boxwrapper">

                        @foreach($whychoose->features as $feature)

                            <div class="ayur-whycho-box">

                                <div class="ayur-whycho-boximg">

                                    <img src="{{ asset($feature->icon) }}"
                                         alt="checkmark">

                                </div>

                                <div class="ayur-whycho-boxtext">

                                    <h3>{{ $feature->title }}</h3>

                                    <p>{{ $feature->description }}</p>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

            <div class="col-lg-6 col-md-12 col-sm-12">

                <div class="ayur-about-img">

                            <img src="{{ asset($whychoose->video_image) }}" alt="img" data-tilt data-tilt-max="10"
                            data-tilt-speed="1000" data-tilt-perspective="1000" />

                </div>

            </div>

        </div>

    </div>

    <div class="ayur-bgshape ayur-about-bgshape">

        <img src="{{ asset('frontend/assets/images/bg-leaf2.png') }}"
             alt="img" />

    </div>

</div>
<!-------------Why choose Section end ----------->



<!------------- Achievment Section start ----------->
<div class="ayur-bgcover ayur-achievement-sec">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-4 col-md-12 col-sm-12">

                <div class="ayur-heading-wrap ayur-heading-left">

                    <h5>Our Recent Achievements</h5>

                    <h3>Benefit From Choosing The Best</h3>

                </div>

            </div>

            <div class="col-lg-8 col-md-12 col-sm-12">

                <div class="ayur-achieve-box-wrapper">

                    @foreach ($achievements as $achievement)

                        <div class="ayur-achieve-box">

                            <div class="ayur-achieve-icon">

                                <img src="{{ asset($achievement->icon) }}"
                                     alt="icon">

                            </div>

                            <div class="ayur-achieve-text">

                                <h2 class="ayur-counting"
                                    data-to="{{ $achievement->count }}">

                                    {{ $achievement->count }}

                                </h2>

                                <p>{{ $achievement->title }}</p>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</div>
<!------------- Achievment Section end ----------->



<!------------- Why Section start ----------->
<div class="ayur-bgcover ayur-why-sec ayur-why-single">

    <div class="container">

        <div class="row">

            <div class="col-lg-12 col-md-12 col-sm-12">

                <div class="ayur-heading-wrap ayur-why-head">

                    <h5>Best For You</h5>

                    <h3>Why Pure Ayurveda</h3>

                </div>

            </div>

        </div>

        <div class="row align-items-center">

            <div class="col-lg-6 col-md-12 col-sm-12">

                <div class="ayur-why-secbox">

                    @foreach($whychoose->features as $feature)

                        <div class="ayur-why-box">

                            <div class="ayur-why-boxicon">

                                <img src="{{ asset($feature->icon) }}"
                                     alt="icon"/>

                            </div>

                            <div class="ayur-why-boxtext">

                                <h4>{{ $feature->title }}</h4>

                                <p>{{ $feature->description }}</p>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

            <div class="col-lg-6 col-md-12 col-sm-12">

                <div class="ayur-why-textheading">

                    <h3>{{ $whychoose->bottom_title }}</h3>

                    <p>{{ $whychoose->bottom_description }}</p>

                    <ul>

                        <li>

                            <img src="{{ asset('frontend/assets/images/tick.png') }}"
                                 alt="icon">

                            <p>100% Organic Products</p>

                        </li>

                        <li>

                            <img src="{{ asset('frontend/assets/images/tick.png') }}"
                                 alt="icon">

                            <p>Natural Ayurvedic Ingredients</p>

                        </li>

                        <li>

                            <img src="{{ asset('frontend/assets/images/tick.png') }}"
                                 alt="icon">

                            <p>Trusted By Thousands</p>

                        </li>

                        <li>

                            <img src="{{ asset('frontend/assets/images/tick.png') }}"
                                 alt="icon">

                            <p>Safe & Hygienic Products</p>

                        </li>

                    </ul>

                    <p>

                        Experience the power of Ayurveda with our premium quality natural products.

                    </p>

                    <div class="ayur-why-btn">

                        <a href="#"
                           class="ayur-btn">

                            Read More

                        </a>

                    </div>

                </div>

            </div>

            <div class="col-lg-12 col-md-12 col-sm-12">

                <div class="ayur-video-section">

                    <div class="ayur-video-img">

                        <img src="{{ asset($whychoose->video_image) }}"
                             alt="img">

                        <a href="javascript:void(0)"
                           class="ayur-video-playicon"
                           id="popup">

                            <img src="{{ asset('frontend/assets/images/play-icon.svg') }}"
                                 alt="icon">

                        </a>

                        <div id="videoPopup1"
                             class="ayur-popup">

                            <div class="ayur-popup-content">

                                <span class="close"
                                      id="close">

                                    ×

                                </span>

                                <iframe src="{{ $whychoose->video_url }}"
                                        frameborder="0"
                                        allowfullscreen=""></iframe>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="ayur-bgshape ayur-why-bgshape">

        <img src="{{ asset('frontend/assets/images/bg-shape4.png') }}"
             alt="img" />

        <img src="{{ asset('frontend/assets/images/bg-leaf4.png') }}"
             alt="img" />

    </div>

</div>
<!------------- Why Section end ----------->

@endsection