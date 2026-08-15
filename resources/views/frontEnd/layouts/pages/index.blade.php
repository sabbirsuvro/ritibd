@extends('frontEnd.layouts.master') @section('title', 'Home') @push('seo')
<meta name="app-url" content="" />
<meta name="robots" content="index, follow" />
<meta name="description" content="" />
<meta name="keywords" content="" />

<!-- Open Graph data -->
<meta property="og:title" content="" />
<meta property="og:type" content="website" />
<meta property="og:url" content="" />
<meta property="og:image" content="{{ asset($generalsetting->white_logo) }}" />
<meta property="og:description" content="" />
@endpush @push('css')
<link rel="stylesheet" href="{{ asset('frontEnd/css/owl.carousel.min.css') }}" />
<link rel="stylesheet" href="{{ asset('frontEnd/css/owl.theme.default.min.css') }}" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.css" rel="stylesheet" />
@endpush @section('content')
<section class="slider-section">
    <div class="container">
        <div class="row">

            @if ($webSection->hero_section == 'sidebar_with_banner')
                <div class="col-sm-3 hidetosm">
                    <div class="sidebar-menu">
                        <ul class="hideshow">
                            @foreach ($menucategories as $key => $category)
                                <li>
                                    <a href="{{ route('category', $category->slug) }}">
                                        <img src="{{ asset($category->image) }}" alt="" />
                                        {{ $category->name }}
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                    <ul class="sidebar-submenu">
                                        @foreach ($category->subcategories as $key => $subcategory)
                                            <li>
                                                <a href="{{ route('subcategory', $subcategory->slug) }}">
                                                    {{ $subcategory->subcategoryName }} <i
                                                        class="fa-solid fa-chevron-right"></i> </a>
                                                <ul class="sidebar-childmenu">
                                                    @foreach ($subcategory->childcategories as $key => $childcat)
                                                        <li>
                                                            <a href="{{ route('products', $childcat->slug) }}">
                                                                {{ $childcat->childcategoryName }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-sm-9">
                    <div class="home-slider-container">
                        <div class="main_slider owl-carousel">
                            @foreach ($sliders as $key => $value)
                                @if (!empty($value->link) && $value->link !== '#')
                                    <a href="{{ $value->link }}">
                                        <div class="slider-item">
                                            <img src="{{ asset($value->image) }}" alt="{{ $value->image }}" />
                                        </div>
                                    </a>
                                @else
                                    <div class="slider-item">
                                        <img src="{{ asset($value->image) }}" alt="{{ $value->image }}" />
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if ($webSection->hero_section == 'only_banner')
                <div class="col-sm-12">
                    <div class="home-slider-container">
                        <div class="main_slider owl-carousel">
                            @foreach ($sliders as $key => $value)
                                @if (!empty($value->link) && $value->link !== '#')
                                    <a href="{{ $value->link }}">
                                        <div class="slider-item">
                                            <img src="{{ asset($value->image) }}" alt="{{ $value->image }}" />
                                        </div>
                                    </a>
                                @else
                                    <div class="slider-item">
                                        <img src="{{ asset($value->image) }}" alt="{{ $value->image }}" />
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if ($webSection->hero_section == 'banner_with_2_ads')
                <div class="col-sm-9">
                    <div class="home-slider-container">
                        <div class="main_slider owl-carousel">
                            @foreach ($sliders as $key => $value)
                                @if (!empty($value->link) && $value->link !== '#')
                                    <a href="{{ $value->link }}">
                                        <div class="slider-item">
                                            <img src="{{ asset($value->image) }}" alt="{{ $value->image }}" />
                                        </div>
                                    </a>
                                @else
                                    <div class="slider-item">
                                        <img src="{{ asset($value->image) }}" alt="{{ $value->image }}" />
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        @foreach ($sliderbottomads as $item)
                            <div class="col-sm-12 mb-4">
                                @if (!empty($item->link) && $item->link !== '#')
                                    <a href="{{ $item->link }}">
                                        <img src="{{ asset($item->image) }}" alt="{{ $item->image }}" width="100%"
                                            style="height:220px">
                                    </a>
                                @else
                                    <img src="{{ asset($item->image) }}" alt="{{ $item->image }}" width="100%"
                                        style="height:220px">
                                @endif
                            </div>
                        @endforeach
                    </div>

                </div>
            @endif
        </div>
    </div>
</section>
<!-- slider end -->

@if ($webSection->category_show_home)
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="section-title-header px-2 py-1 mb-2 d-flex justify-content-between align-items-center">
                        <h3 class="">
                            <span class="section-title-name">Top Categories</span>
                        </h3>
                        <div class="">
                            <a href="" class="view_more_btn">View All</a>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="topcategory category-slider owl-carousel">
                        @foreach ($menucategories as $key => $value)
                            <div class="cat_item">
                                <div class="cat_img">
                                    <a href="{{ route('category', $value->slug) }}">
                                        <img src="{{ asset($value->image) }}" alt="" />
                                    </a>
                                </div>
                                <div class="cat_name">
                                    <a href="{{ route('category', $value->slug) }}">
                                        {{ $value->name }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
@endif

@if ($hotdeal_top && $hotdeal_top->count() > 0)
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title">
                        <h3 class="section-title-header px-2 py-1">
                            <div class="timer_inner">
                                <div class="">
                                    <span class="section-title-name"> Hot Deal </span>
                                </div>

                                <div class="d-flex ">
                                    <div class="offer_timer mx-3" id="simple_timer"></div>
                                    <a href="{{ route('hotdeals') }}" class="view_more_btn d-flex align-items-center">View All</a>
                                </div>
                            </div>
                        </h3>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="hotdeals-slider owl-carousel">
                        @foreach ($hotdeal_top as $key => $value)
                            <div class="product_item wist_item">
                                <div class="product_item_inner">
                                    @if ($value->old_price)
                                        <div class="sale-badge">
                                            <div class="sale-badge-inner">
                                                <div class="sale-badge-box">
                                                    <span class="sale-badge-text">
                                                        <p>@php $discount=(((($value->old_price)-($value->new_price))*100) / ($value->old_price)) @endphp {{ number_format($discount, 0) }}%</p>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="pro_img">
                                        <a href="{{ route('product', $value->slug) }}">
                                            <img src="{{ asset($value->image ? $value->image->image : '') }}"
                                                alt="{{ $value->name }}" />
                                        </a>
                                    </div>
                                    <div class="pro_des">
                                        <div class="pro_name">
                                            <a
                                                href="{{ route('product', $value->slug) }}">{{ Str::limit($value->name, 80) }}</a>
                                        </div>
                                        <div class="pro_price">
                                            <p> ৳ {{ $value->new_price }}

                                                @if ($value->old_price)
                                                    <del>৳ {{ $value->old_price }}</del>
                                                @endif

                                            </p>
                                        </div>
                                    </div>
                                </div>

                                @if (!$value->prosizes->isEmpty() || !$value->procolors->isEmpty())
                                    <div class="pro_btn1">

                                        <div class="cart_btn">
                                            <a href="{{ route('product', $value->slug) }}"
                                                class="addcartbutton">Choose
                                                color/size</a>
                                            {{-- <a href="{{ route('product', $value->slug) }}" class="addcartbutton"> রঙ/সাইজ
                                            নির্বাচন করুন</a> --}}
                                        </div>
                                    </div>
                                @else
                                    <div class="pro_btn">
                                        <form action="{{ route('cart.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $value->id }}" />
                                            <input type="hidden" name="qty" value="1" />
                                            <button type="submit">Buy Now</button>
                                            {{-- <button type="submit">অর্ডার করুন</button> --}}
                                        </form>
                                        <div class="cart_btn">
                                            <a data-id="{{ $value->id }}" class="addcartbutton"
                                                title="add to cart"><i class="fa-solid fa-cart-shopping"></i></a>
                                            {{-- <a data-id="{{ $value->id }}" class="addcartbutton">কার্টে যোগ করন</a> --}}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@foreach ($homeproducts as $homecat)
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="section-title-header px-2 py-1 mb-2 d-flex justify-content-between align-items-center">
                        <h3 class="">
                            <span class="section-title-name">{{ $homecat->name }}</span>
                        </h3>
                        <div class="">
                            <a href="{{ route('category', $homecat->slug) }}" class="view_more_btn">View All</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="product_slider owl-carousel">
                        @foreach ($homecat->products as $key => $value)
                            <div class="product_item wist_item">
                                <div class="product_item_inner">
                                    @if ($value->old_price)
                                        <div class="sale-badge">
                                            <div class="sale-badge-inner">
                                                <div class="sale-badge-box">
                                                    <span class="sale-badge-text">
                                                        <p>-@php $discount=(((($value->old_price)-($value->new_price))*100) / ($value->old_price)) @endphp {{ number_format($discount, 0) }}%</p>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="pro_img">
                                        <a href="{{ route('product', $value->slug) }}">
                                            <img src="{{ asset($value->image ? $value->image->image : '') }}"
                                                alt="{{ $value->name }}" />
                                        </a>
                                    </div>
                                    <div class="pro_des">
                                        <div class="pro_name">
                                            <a
                                                href="{{ route('product', $value->slug) }}">{{ Str::limit($value->name, 80) }}</a>
                                        </div>
                                        <div class="pro_price">
                                            <p><b>৳ {{ $value->new_price }}</b>

                                                @if ($value->old_price)
                                                    <del>৳ {{ $value->old_price }}</del>
                                                @endif

                                            </p>
                                        </div>
                                    </div>
                                </div>

                                @if (!$value->prosizes->isEmpty() || !$value->procolors->isEmpty())
                                    <div class="pro_btn1">

                                        <div class="cart_btn">
                                            <a href="{{ route('product', $value->slug) }}"
                                                class="addcartbutton">Choose color/size</a>
                                        </div>
                                    </div>
                                @else
                                    {{-- <div class="pro_btn"> --}}
                                    <div class="pro_btn">
                                        <form action="{{ route('cart.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $value->id }}" />
                                            <input type="hidden" name="qty" value="1" />
                                            <button type="submit">Buy Now</button>
                                        </form>
                                        <div class="cart_btn">
                                            <a data-id="{{ $value->id }}" class="addcartbutton"
                                                title="add to cart"> <i class="fa-solid fa-cart-shopping"></i></a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endforeach

@if ($footertopads && $footertopads->count() > 0)
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title">
                        <h4 class="text-center">Customer Review</h4>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="hotdeals-slider owl-carousel">
                        @foreach ($footertopads as $item)
                            <div class="product_item wist_item">
                                <div class="product_item_inner">
                                    @if (!empty($item->link) && $item->link !== '#')
                                        <a href="{{ $item->link }}">
                                            <img src="{{ asset($item->image) }}" alt="Customer Review"
                                                width="100%" style="max-height:350px">
                                        </a>
                                    @else
                                        <img src="{{ asset($item->image) }}" alt="Customer Review" width="100%"
                                            style="max-height:350px">
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@endsection @push('script')
<script src="{{ asset('frontEnd/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('frontEnd/js/jquery.syotimer.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $(".main_slider").owlCarousel({
            margin: 15,
            items: 1,
            loop: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false,
                },
                600: {
                    items: 1,
                    nav: false,
                },
                1000: {
                    items: 1,
                    nav: false,
                },
            },
        });
    });
</script>
<script>
    $(document).ready(function() {
        $(".hotdeals-slider").owlCarousel({
            margin: 15,
            loop: true,
            dots: false,
            autoplay: false,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 2,
                    nav: true,
                },
                600: {
                    items: 3,
                    nav: false,
                },
                1000: {
                    items: 5,
                    nav: true,
                    loop: false,
                },
            },
        });
    });
</script>
<script>
    $(document).ready(function() {
        $(".category-slider").owlCarousel({
            margin: 15,
            loop: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 3,
                    nav: true,
                },
                600: {
                    items: 5,
                    nav: false,
                },
                1000: {
                    items: 8,
                    nav: true,
                    loop: false,
                },
            },
        });

        $(".product_slider").owlCarousel({
            margin: 15,
            items: 6,
            loop: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 2,
                    nav: false,
                },
                600: {
                    items: 3,
                    nav: false,
                },
                1000: {
                    items: 5,
                    nav: false,
                },
            },
        });
    });
</script>

<script>
    $("#simple_timer").syotimer({
        date: new Date(2015, 0, 1),
        layout: "hms",
        doubleNumbers: false,
        effectType: "opacity",

        periodUnit: "d",
        periodic: true,
        periodInterval: 1,
    });
</script>
@endpush
