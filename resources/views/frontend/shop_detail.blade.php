@extends('layouts.frontend')

@section('content')

<!------------- Breadcrumb Section start ----------->
<div class="ayur-bread-section">

    <div class="ayur-breadcrumb-wrapper">

        <div class="container">

            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12">

                    <div class="ayur-bread-content">

                        <h2>{{ $product->name }}</h2>

                        <div class="ayur-bread-list">

                            <span>
                                <a href="{{ url('/') }}">Home</a>
                            </span>

                            <span>
                                <a href="#">Shop</a>
                            </span>

                            <span class="ayur-active-page">
                                {{ $product->name }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!------------- Breadcrumb Section end ----------->

<!------------- Shop single page Section start ----------->
<div class="ayur-bgcover ayur-shopsin-section">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 col-md-6 col-sm-12">

                <div class="ayur-shopsin-img">

                    <img src="{{ asset($product->image) }}"
                         alt="{{ $product->name }}" />

                </div>

            </div>

            <div class="col-lg-6 col-md-6 col-sm-12">

                <div class="ayur-shopsin-details">

                    <div class="ayur-tpro-price">

                        <p>

                            <del>₹{{ $product->price }}</del>

                            ₹{{ $product->sale_price }}

                        </p>

                    </div>

                    <div class="ayur-shopsin-heaing">

                        <h3>{{ $product->name }}</h3>

                        <div class="ayur-tpro-star">

                            @for ($i = 1; $i <= 5; $i++)

                                <img src="{{ asset('frontend/assets/images/star-icon.png') }}"
                                     alt="star">

                            @endfor

                            <p>({{ $product->rating }}/5 Reviews)</p>

                        </div>

                        <p>

                            {!! $product->description !!}

                        </p>

                    </div>

                    <div class="ayur-shopsin-quantity">

                        <input type="number"
                               class="form-control"
                               value="1"
                               min="1"
                               max="10" />

                        <button class="shop-add">
                            <span></span>
                        </button>

                        <button class="shop-sub">
                            <span></span>
                        </button>

                    </div>

                    <div class="ayur-shopsin-btn">

                        <a href="#"
                           class="ayur-btn">

                            Add To Cart

                        </a>

                    </div>

                </div>

            </div>

            <div class="col-lg-12 co-md-12 col-sm-12">

                <div class="ayur-shopsin-tablist">

                    <ul class="nav nav-tabs"
                        id="myTab"
                        role="tablist">

                        <li class="nav-item"
                            role="presentation">

                            <button class="nav-link active"
                                    id="nav-home-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#nav-home"
                                    type="button"
                                    role="tab">

                                Product Description

                            </button>

                        </li>

                        <li class="nav-item"
                            role="presentation">

                            <button class="nav-link"
                                    id="nav-profile-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#nav-profile"
                                    type="button"
                                    role="tab">

                                Customer Reviews

                            </button>

                        </li>

                    </ul>

                    <div class="tab-content"
                         id="myTabContent">

                        <div class="tab-pane fade show active"
                             id="nav-home"
                             role="tabpanel">

                            <div class="ayur-product-desc">

                                <p>

                                    {!! $product->description !!}

                                </p>

                            </div>

                        </div>

                        <div class="tab-pane fade"
                             id="nav-profile"
                             role="tabpanel">

                            @foreach ($testimonials as $testimonial)

                                <div class="ayur-post-div ayur-shop-post">

                                    <div class="review-author">

                                        <img src="{{ asset($testimonial->image) }}"
                                             alt="image"
                                             class="img-responsive">

                                    </div>

                                    <div class="ayur-blog-post-para">

                                        <h3>

                                            {{ $testimonial->name }}

                                        </h3>

                                        <p>

                                            {{ $testimonial->message }}

                                        </p>

                                    </div>

                                    <div class="ayur-shop-review">

                                        @for ($i = 1; $i <= 5; $i++)

                                            <img src="{{ asset('frontend/assets/images/star-icon.png') }}"
                                                 alt="star">

                                        @endfor

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="ayur-bgshape ayur-shopsin">

        <img src="{{ asset('frontend/assets/images/bg-shape1.png') }}"
             alt="img">

    </div>

</div>
<!------------- Shop single page Section end ----------->

<!------------- Trending Product Section start ----------->
<div class="ayur-bgcover ayur-trenproduct-sec">

    <div class="container">

        <div class="row">

            <div class="col-lg-12 col-md-12 col-sm-12">

                <div class="ayur-heading-wrap">

                    <h5>Product</h5>

                    <h3>Trending Product</h3>

                </div>

            </div>

        </div>

        <div class="row">

            @foreach ($trendingProducts as $item)

                <div class="col-lg-3 col-md-6 col-sm-6">

                    <div class="ayur-tpro-box ayur-trepro-box">

                        <div class="ayur-tpro-img">

                            <img src="{{ asset($item->image) }}"
                                 alt="img">

                            <div class="ayur-tpro-sale 
                                @if($item->badge == '30% Off')
                                    ayur-tpro-sale-off
                                @elseif($item->badge == '')
                                    ayur-tpro-sale-star
                                @endif">

                                @if($item->badge)

                                    <p>{{ $item->badge }}</p>

                                @endif

                                <div class="ayur-tpro-like">

                                    <a href="javascript:void(0)"
                                       class="ayur-tpor-click">

                                        <img src="{{ asset('frontend/assets/images/like.svg') }}"
                                             class="unlike"/>

                                        <img src="{{ asset('frontend/assets/images/like-fill.svg') }}"
                                             class="like"/>

                                    </a>

                                </div>

                            </div>

                        </div>

                        <div class="ayur-tpro-text">

                            <h3>

                                <a href="{{ route('shop.detail', $item->slug) }}">

                                    {{ $item->name }}

                                </a>

                            </h3>

                            <div class="ayur-tpro-price">

                                <p>

                                    <del>₹{{ $item->price }}</del>

                                    ₹{{ $item->sale_price }}

                                </p>

                                <div class="ayur-tpro-star">

                                    <img src="{{ asset('frontend/assets/images/star-icon.png') }}"
                                         alt="star">

                                    <p>{{ $item->rating }}/5</p>

                                </div>

                            </div>

                            <div class="ayur-tpro-btn">

                                <a href="{{ route('shop.detail', $item->slug) }}"
                                   class="ayur-btn">

                                    Add To Cart

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

    <div class="ayur-bgshape ayur-trenpro-bgshape">

        <img src="{{ asset('frontend/assets/images/bg-shape3.png') }}"
             alt="img" />

        <img src="{{ asset('frontend/assets/images/bg-leaf3.png') }}"
             alt="img" />

    </div>

</div>
<!------------- Trending Product Section end ----------->

@endsection