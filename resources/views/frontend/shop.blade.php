{{-- frontend/shop.blade.php --}}

@extends('layouts.frontend')

@section('content')
    <!------------- Breadcrumb Section start ----------->
    <div class="ayur-bread-section">
        <div class="ayur-breadcrumb-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="ayur-bread-content">
                            <h2>Shop</h2>

                            <div class="ayur-bread-list">
                                <span>
                                    <a href="{{ url('/') }}">Home</a>
                                </span>

                                <span class="ayur-active-page">Shop</span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!------------- Breadcrumb Section end ----------->


    <!------------- Shop Section start ----------->
    <div class="ayur-bgcover ayur-shopsin-sec">

        <div class="container">

            <div class="row">

                {{-- Sidebar --}}
                <div class="col-lg-4 col-md-6 col-sm-12">

                    <div class="ayur-shop-sidebar">

                        {{-- Search --}}
                        <div class="ayur-widget ayur-shop-search">

                            <form action="{{ route('shop') }}" method="GET">

                                <div class="ayur-form-input">

                                    <input type="text" name="search" class="form-control" placeholder="Search Here..."
                                        value="{{ request('search') }}">

                                </div>

                                <button class="ayur-btn">
                                    Search
                                </button>

                            </form>

                        </div>

                        {{-- Categories --}}
                        <div class="ayur-widget ayur-shop-categories">

                            <h3>Categories</h3>

                            <ul>

                                @foreach ($categories as $category)
                                    <li>

                                        <a href="{{ route('shop', ['category' => $category->slug]) }}">

                                            <img src="{{ asset('frontend/assets/images/right-arrow.png') }}" alt="arrow">

                                            {{ $category->name }}

                                        </a>

                                    </li>
                                @endforeach

                            </ul>

                        </div>

                        {{-- Featured Products --}}
                        <div class="ayur-widget ayur-shop-tpro">

                            <h3>Featured Products</h3>

                            <div class="ayur-sidepro-wrap">

                                @foreach ($featuredProducts as $product)
                                    <div class="ayur-sidepro-box">

                                        <img src="{{ asset($product->image) }}" alt="image">

                                        <div class="ayur-sidepro-boxtext">

                                            <h4>

                                                <a href="{{ route('shop.detail', $product->slug) }}">

                                                    {{ $product->name }}

                                                </a>

                                            </h4>

                                            <p>₹{{ $product->sale_price }}</p>

                                        </div>

                                    </div>
                                @endforeach

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Product Listing --}}
                <div class="col-lg-8 col-md-6 col-sm-12">

                    <div class="ayur-shopsin-products">

                        <div class="row">

                            @foreach ($products as $product)
                                <div class="col-lg-6 col-md-12 col-sm-6">

                                    <div class="ayur-tpro-box ayur-shoppro-sing">

                                        <div class="ayur-tpro-img">

                                            <a href="{{ route('shop.detail', $product->slug) }}">

                                                <img src="{{ asset($product->image) }}" alt="img">

                                            </a>

                                            <div
                                                class="ayur-tpro-sale
                                            @if ($product->badge == '30% Off') ayur-tpro-sale-off
                                            @elseif($product->badge == '')
                                                ayur-tpro-sale-star @endif">

                                                @if ($product->badge)
                                                    <p>{{ $product->badge }}</p>
                                                @endif

                                                <div class="ayur-tpro-like">

                                                    <a href="javascript:void(0)" class="ayur-tpor-click">

                                                        <img src="{{ asset('frontend/assets/images/like.svg') }}"
                                                            class="unlike" />

                                                        <img src="{{ asset('frontend/assets/images/like-fill.svg') }}"
                                                            class="like" />

                                                    </a>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="ayur-tpro-text">

                                            <h3>

                                                <a href="{{ route('shop.detail', $product->slug) }}">

                                                    {{ $product->name }}

                                                </a>

                                            </h3>

                                            <div class="ayur-tpro-price">

                                                <p>

                                                    <del>₹{{ $product->price }}</del>

                                                    ₹{{ $product->sale_price }}

                                                </p>

                                                <div class="ayur-tpro-star">

                                                    <img src="{{ asset('frontend/assets/images/star-icon.png') }}"
                                                        alt="star">

                                                    <p>{{ $product->rating }}/5</p>

                                                </div>

                                            </div>

                                            <div class="ayur-tpro-btn">

                                                <a href="{{ route('shop.detail', $product->slug) }}" class="ayur-btn">

                                                    Add to Cart

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                        {{-- Pagination --}}
                        {{-- @if ($products->hasPages())

                        <div class="row">

                            <div class="col-lg-12">

                                <div class="text-center mt-4">

                                    {{ $products->links() }}

                                </div>

                            </div>

                        </div>

                    @endif --}}

                    </div>

                </div>

            </div>

        </div>

    </div>
    <!------------- Shop Section end ----------->


    <!------------- Trending Product Section start ----------->
    <div class="ayur-bgcover ayur-trenproduct-sec ayur-trenproduct-sin">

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

                @foreach ($trendingProducts as $product)
                    <div class="col-lg-3 col-md-6 col-sm-6">

                        <div class="ayur-tpro-box ayur-trepro-box">

                            <div class="ayur-tpro-img">

                                <a href="{{ route('shop.detail', $product->slug) }}">

                                    <img src="{{ asset($product->image) }}" alt="img">

                                </a>

                                <div
                                    class="ayur-tpro-sale
                                @if ($product->badge == '30% Off') ayur-tpro-sale-off
                                @elseif($product->badge == '')
                                    ayur-tpro-sale-star @endif">

                                    @if ($product->badge)
                                        <p>{{ $product->badge }}</p>
                                    @endif

                                    <div class="ayur-tpro-like">

                                        <a href="javascript:void(0)" class="ayur-tpor-click">

                                            <img src="{{ asset('frontend/assets/images/like.svg') }}" class="unlike" />

                                            <img src="{{ asset('frontend/assets/images/like-fill.svg') }}"
                                                class="like" />

                                        </a>

                                    </div>

                                </div>

                            </div>

                            <div class="ayur-tpro-text">

                                <h3>

                                    <a href="{{ route('shop.detail', $product->slug) }}">

                                        {{ $product->name }}

                                    </a>

                                </h3>

                                <div class="ayur-tpro-price">

                                    <p>

                                        <del>₹{{ $product->price }}</del>

                                        ₹{{ $product->sale_price }}

                                    </p>

                                    <div class="ayur-tpro-star">

                                        <img src="{{ asset('frontend/assets/images/star-icon.png') }}" alt="star">

                                        <p>{{ $product->rating }}/5</p>

                                    </div>

                                </div>

                                <div class="ayur-tpro-btn">

                                    <a href="{{ route('shop.detail', $product->slug) }}" class="ayur-btn">

                                        Add to Cart

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

        </div>

    </div>
    <!------------- Trending Product Section end ----------->
@endsection
