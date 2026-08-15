<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $generalsetting->name }}</title>
    <link rel="shortcut icon" href="{{ asset($generalsetting->favicon) }}" type="image/x-icon" />
    <!-- fot awesome -->
    <link rel="stylesheet" href="{{ asset('/frontEnd/campaign/css') }}/all.css" />
    <!-- core css -->
    <link rel="stylesheet" href="{{ asset('/frontEnd/campaign/css') }}/bootstrap.min.css" />
    <link rel="stylesheet" href="{{ asset('/frontEnd/campaign/css') }}/animate.css" />
    <!-- owl carousel -->
    <link rel="stylesheet" href="{{ asset('/frontEnd/campaign/css') }}/owl.theme.default.css" />
    <link rel="stylesheet" href="{{ asset('/frontEnd/campaign/css') }}/owl.carousel.min.css" />
    <!-- owl carousel -->
    <link rel="stylesheet" href="{{ asset('/frontEnd/campaign/css') }}/select2.min.css" />
    <!-- common css -->
    <link rel="stylesheet" href="{{ asset('/frontEnd/campaign/css') }}/style.css" />
    <link rel="stylesheet" href="{{ asset('/frontEnd/campaign/css') }}/responsive.css" />


    <meta name="app-url" content="{{ route('campaign', $campaign_data->slug) }}" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="{{ $campaign_data->description }}" />
    <meta name="keywords" content="{{ $campaign_data->slug }}" />

    <!-- Twitter Card data -->
    <meta name="twitter:card" content="product" />
    <meta name="twitter:site" content="{{ $campaign_data->name }}" />
    <meta name="twitter:title" content="{{ $campaign_data->name }}" />
    <meta name="twitter:description" content="{{ $campaign_data->description }}" />
    <meta name="twitter:creator" content="hellodinajpur.com" />
    <meta property="og:url" content="{{ route('campaign', $campaign_data->slug) }}" />
    <meta name="twitter:image" content="{{ asset($campaign_data->image_one) }}" />

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $campaign_data->name }}" />
    <meta property="og:type" content="product" />
    <meta property="og:url" content="{{ route('campaign', $campaign_data->slug) }}" />
    <meta property="og:image" content="{{ asset($campaign_data->image_one) }}" />
    <meta property="og:description" content="{{ $campaign_data->description }}" />
    <meta property="og:site_name" content="{{ $campaign_data->name }}" />

    <style>
        .product-card {
            position: relative;
            display: block;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .product-card:hover {
            border-color: #999;
        }

        .product-card.selected {
            border: 2px solid #198754;
            background: #f8fff9;
        }

        .product-row {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        /* LEFT */
        .product-left {
            width: 180px;
            flex-shrink: 0;
        }

        .product-title {
            font-size: 15px;
            font-weight: 600;
            line-height: 1.4;
            color: #222;
        }

        .product-image {
            width: 80px;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        /* MIDDLE */
        .product-middle {
            flex: 1;
        }

        .option-group {
            width: 100%;
        }

        .option-title {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .option-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .option-btn {
            cursor: pointer;
            min-width: 45px;
        }

        /* RIGHT */


        .quantity-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .quantity-input {
            text-align: center;
            width: 75px;
        }

        /* SELECTED ICON */
        .selected-check {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: #198754;
            color: #fff;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .product-card.selected .selected-check {
            display: flex;
        }

        /* MOBILE */
        @media (max-width: 767px) {
            .product-row {
                gap: 12px;
                align-items: flex-start;
            }

            .product-left {
                width: 100px;
            }

            .product-title {
                font-size: 13px;
            }

            .product-image {
                width: 70px;
                height: 90px;
            }

            .product-middle {
                min-width: 0;
            }

            .option-title {
                font-size: 12px;
            }

            .option-btn {
                font-size: 12px;
                padding: 4px 8px;
            }


            .quantity-input {
                width: 55px;
                padding: 5px 2px;
            }
        }

        .quantity-control {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 120px;
        }

        .qty-btn {
            width: 35px;
            height: 38px;
            border: 1px solid #ddd;
            background: #f8f9fa;
            font-size: 20px;
            font-weight: 600;
            cursor: pointer;
        }

        .qty-btn:hover {
            background: #e9ecef;
        }

        .qty-minus {
            border-radius: 5px 0 0 5px;
        }

        .qty-plus {
            border-radius: 0 5px 5px 0;
        }

        .quantity-input {
            width: 50px;
            height: 38px;
            text-align: center;
            border-radius: 0;
            border-left: 0;
            border-right: 0;
            padding: 0;
        }

        /* Remove number input arrows */
        .quantity-input::-webkit-inner-spin-button,
        .quantity-input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .quantity-input {
            -moz-appearance: textfield;
        }
    </style>
    <style>
        .selected {
            border: 2px solid green;
            /* Change border color to green */
        }

        .countdown-container {
            text-align: center;
        }

        .counter-card {
            border: 2px dotted white;
            /* Dotted border */
            border-radius: 15px;
            /* Rounded corners */
            padding: 5px;
            /* Padding for the card */
            background-color: transparent;
            /* Slightly transparent white background */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            /* Subtle shadow for depth */
            text-align: center;
            /* Center the text within each card */

        }

        .counter-card div {
            font-size: 1.2em;
            font-weight: bolder;
            color: white;
        }


        .counter-card span {
            display: block;
            /* Make the span block-level for better spacing */
            font-size: 0.8em;
            /* Font size for labels */
            color: orange;
        }

        @keyframes colorAnimation {
            0% {
                color: pink;
                /* Start with pink */
            }

            33% {
                color: green;
                /* Transition to green */
            }

            66% {
                color: red;
                /* Transition to red */
            }

            100% {
                color: pink;
                /* Return to pink */
            }
        }

        .animated-heading {
            font-size: 2em;
            font-weight: bold;
            animation: colorAnimation 3s linear infinite;


        }

        .form_inn {
            padding: 10px;
        }

        @media (max-width: 992px) {

            .campro_inn,
            .cont_inner,
            .cont_num,
            .discount_inn {
                padding: 10px !important;
            }

            .discount_inn {
                margin: 10px 0 0 0;
            }

            .campro_inn h2 {
                font-size: 20px;
            }
        }


        .button-3d {
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }




        .button-3d:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }




        .button-animated-border {
            position: relative;
            overflow: hidden;
            border: 3px solid white;
            /* Initial border */
            border-radius: 10px;
            /* Optional: for rounded corners */
            transition: color 0.3s ease;
            /* Transition for text color */
            animation: border-animation 3s linear infinite;
            /* Animation */
        }



        @keyframes border-animation {
            0% {
                border-color: white;
                /* Transparent at start */
                transform: scale(0.95);
                /* Initial scale */
            }

            25% {
                border-color: yellow;
                /* Fill with white */
                transform: scale(1);
                /* Slightly grow */
            }

            50% {
                border-color: white;
                /* Transparent in middle */
                transform: scale(0.95);
                /* Back to original scale */
            }

            75% {
                border-color: yellow;
                /* Fill with white again */
                transform: scale(1);
                /* Slightly grow again */
            }

            100% {
                border-color: white;
                /* Transparent at end */
                transform: scale(0.95);
                /* Back to original scale */
            }
        }

        .button-animated-border:hover {
            color: #fff;
            /* Change text color on hover */
        }

        .product-card {
            border: 2px solid #ddd;
            transition: .3s;
        }

        .product-card.selected {
            border: 3px solid green !important;
            box-shadow: 0 0 10px rgba(0, 128, 0, .4);
        }
    </style>

    {!! $generalsetting->header_code !!}
</head>

<body>
    @php
        $subtotal = Cart::instance('shopping')->subtotal();
        $subtotal = str_replace(',', '', $subtotal);
        $subtotal = str_replace('.00', '', $subtotal);
        $shipping = Session::get('shipping') ? Session::get('shipping') : 0;
    @endphp
    <section style="background-image: radial-gradient(at center center, #139525 28%, #0E320F 79%)">
        <div class="container py-2 py-md-4">
            <div class="row gy-2">
                <div class="col-md-7">
                    <h4 class="text-light text-center py-2 py-md-4 fw-bolder">{!! $campaign_data->top_title_1 !!} <span
                            class="text-warning"> {!! $campaign_data->top_title_2 !!}</span> </h4>
                </div>
                <div class="col-md-5">
                    <div class="countdown-container">
                        <div class="countdown" id="countdown">
                            <div class="row g-1">
                                <div class="col-3">
                                    <div class="counter-card">
                                        <div id="days"></div>
                                        <span>Days</span>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="counter-card">
                                        <div id="hours"></div>
                                        <span>Hours</span>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="counter-card">
                                        <div id="minutes"></div>
                                        <span>Minutes</span>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="counter-card">
                                        <div id="seconds"></div>
                                        <span>Seconds</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container py-2 py-md-4">
            <div class="py-2 py-md-4  rounded" style="border:2px dashed green">
                <h2 class="animated-heading text-center">{!! $campaign_data->heading_1 !!}</h2>
            </div>
        </div>
    </section>

    <section>
        <div class="container py-2 py-md-4">
            <div class="row gy-1">
                @if ($campaign_data->banner)
                    <div class="col-sm-12 mb-3">
                        <img class="img-fluid shadow w-100" src="{{ asset($campaign_data->banner) }}">
                    </div>
                @endif
                @if ($campaign_data->image_one)
                    <div class="col-sm-6">
                        <img class="img-fluid shadow" src="{{ asset($campaign_data->image_one) }}">
                    </div>
                @endif
                @if ($campaign_data->image_two)
                    <div class="col-sm-6">
                        <img class="img-fluid shadow" src="{{ asset($campaign_data->image_two) }}">
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($campaign_data->video != null)
        <section class="camp_video_sec">
            <div class="container">

                <div class="row justify-content-center gy-2 gy-md-4">
                    <div class="col-md-8">
                        <h2 class="p-2 py-md-3 rounded text-center"
                            style="background-color:black;border:green 2px solid;color:white;font-weight:bolder">
                            প্রডাক্টের "ভিডিও দেখুন"</h2>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <div class="camp_vid rounded" style="border:5px solid red">
                            <iframe width="100%" height="480"
                                src="https://www.youtube.com/embed/{{ $campaign_data->video }}"
                                title="{{ $campaign_data->banner_title }}" Recipe"" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen=""></iframe>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="ord_btn">
                            <a href="#order_form" class="cam_order_now" id="cam_order_now"> অর্ডার করতে ক্লিক করুন <i
                                    class="fa-solid fa-hand-point-right"></i> </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="py-2 py-md-4" style="background: linear-gradient(to bottom, #FAF4B3, #ECC7CF);">
        <div class="container my-2 my-md-4">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h2 class="text-center p-2 p-md-4 rounded"
                        style="background-color:#FBEFF7;border:2px dashed #F1ACE7">আমাদের থেকে বিস্তারিত জানতে এই
                        নাম্বারে কল করুন {{ $contact->phone }}</h2>
                    <div class="row justify-content-center my-2 my-md-4 gy-2">
                        <div class="col-md-6 custom_btn">
                            <div class="shadow-lg">
                                <a href="tel:{{ $contact->phone }}"
                                    class="btn btn-danger btn-lg d-block py-md-3 fs-2 fw-bolder button-3d button-animated-border">
                                    <i class="fa-solid fa-phone"></i> আমাদের কল করুন </a>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="shadow-lg">
                                <a href="https://wa.me/{{ $contact->whatsapp }}"
                                    class="btn btn-success btn-lg d-block py-md-3 fs-2 text-light fw-bolder button-3d button-animated-border">
                                    <i class="fa-brands fa-whatsapp"></i> হোয়াটসঅ্যাপ
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (
        (optional($campaign_data)->short_description && strlen($campaign_data->short_description) > 15) ||
            (optional($campaign_data)->description && strlen($campaign_data->description) > 15))
        <section class="rules_sec">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body">
                                <h2>বিস্তারিত</h2>
                                {!! $campaign_data->short_description !!}
                                <br>
                                <br>
                                {!! $campaign_data->description !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <section>
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="campro_inn">
                        <div class="campro_head">
                            <h2>{{ $campaign_data->name }}</h2>
                        </div>

                        <div class="campro_img_slider owl-carousel">
                            @if ($campaign_data->image_one)
                                <div class="campro_img_item">
                                    <img src="{{ asset($campaign_data->image_one) }}" alt="">
                                </div>
                            @endif
                            @if ($campaign_data->image_two)
                                <div class="campro_img_item">
                                    <img src="{{ asset($campaign_data->image_two) }}" alt="">
                                </div>
                            @endif
                            @if ($campaign_data->image_three)
                                <div class="campro_img_item">
                                    <img src="{{ asset($campaign_data->image_three) }}" alt="">
                                </div>
                            @endif
                        </div>
                        <div class="col-sm-12">
                            <div class="ord_btn">
                                <a href="#order_form" class="cam_order_now" id="cam_order_now"> অর্ডার করতে ক্লিক
                                    করুন <i class="fa-solid fa-hand-point-right"></i> </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <section>
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="rev_inn">
                        <div class="review_slider owl-carousel">
                            @foreach ($campaign_data->images as $key => $value)
                                <div class="review_item">
                                    <img src="{{ asset($value->image) }}" alt="">
                                </div>
                            @endforeach
                        </div>
                        <div class="col-sm-12">
                            <div class="ord_btn">
                                <a href="#order_form" class="cam_order_now" id="cam_order_now"> অর্ডার করতে ক্লিক
                                    করুন <i class="fa-solid fa-hand-point-right"></i> </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="form_sec">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="form_inn">
                        <div class="col-sm-12">
                            <div class="row">
                                <div class="col-sm-12">
                                    <h2 class="campaign_offer">অফারটি সীমিত সময়ের জন্য, তাই অফার শেষ হওয়ার আগেই অর্ডার
                                        করুন</h2>
                                    @if ($campaign_data->note)
                                        <p class="my-1 text-center">
                                            {!! $campaign_data->note !!}
                                        </p>
                                    @endif
                                </div>

                            </div>
                            <form action="{{ route('campaign.order.save') }}" method="POST" data-parsley-validate="">
                                @csrf
                                <div class="row order_by">
                                    <div class="col-lg-7 cust-order-1">
                                        <div class="cart_details">

                                            @if ($products->count())

                                                <div class="card mb-2">
                                                    <div class="card-header">
                                                        <div class="row">
                                                            <div class="col-8">
                                                                <h5 class="potro_font">এক বা একাধিক পণ্য সিলেক্ট করুন
                                                                </h5>
                                                            </div>
                                                            <div class="col-4">

                                                                <div>
                                                                    <span class="text-muted">
                                                                        Selected Products:
                                                                    </span>

                                                                    <strong id="selectedCount" class="text-danger">
                                                                        0
                                                                    </strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card-body">

                                                        <div class="row g-3" id="productContainer">


                                                            @foreach ($products as $product)
                                                                <div class="mb-3">
                                                                    {{-- Product Checkbox --}}
                                                                    <input type="checkbox"
                                                                        class="product-checkbox d-none"
                                                                        id="product_{{ $product->id }}"
                                                                        value="{{ $product->id }}"
                                                                        data-product-name="{{ $product->name }}"
                                                                        onchange="handleProductSelect(this)">

                                                                    {{-- Product Card --}}
                                                                    <label for="product_{{ $product->id }}"
                                                                        class="product-card card w-100 p-3"
                                                                        id="card_{{ $product->id }}">

                                                                        <div class="row align-items-center g-3">
                                                                            <div class="col-12">
                                                                                <p class="fw-semibold mb-2">
                                                                                    {{ $product->name }}- <span
                                                                                        style="color:#108b16;">{{ $product->new_price }}
                                                                                        tk</span>
                                                                                    @if ($product->old_price)
                                                                                        <span><del
                                                                                                style="color:#FF3838;">৳{{ $product->old_price }}
                                                                                                tk</del></span>
                                                                                    @endif
                                                                                </p>
                                                                            </div>
                                                                            {{-- LEFT: Product Name + Image --}}
                                                                            <div class="col-3">



                                                                                <img src="{{ asset($product->image->image) }}"
                                                                                    alt="{{ $product->name }}"
                                                                                    class="img-thumbnail w-100">

                                                                            </div>


                                                                            {{-- MIDDLE: Size + Color --}}
                                                                            <div class="col-5">

                                                                                {{-- SIZE --}}
                                                                                @if ($product->sizes && $product->sizes->count())
                                                                                    <div class="mb-1">

                                                                                        <p class="fw-semibold mb-1"
                                                                                            style="font-size: 11px;">
                                                                                            Size
                                                                                        </p>

                                                                                        <div
                                                                                            class="d-flex flex-wrap gap-2">

                                                                                            @foreach ($product->sizes as $size)
                                                                                                <input type="radio"
                                                                                                    class="btn-check"
                                                                                                    name="size[{{ $product->id }}]"
                                                                                                    id="size_{{ $product->id }}_{{ $size->id }}"
                                                                                                    value="{{ $size->sizeName }}"
                                                                                                    autocomplete="off">

                                                                                                <label
                                                                                                    class="btn btn-outline-secondary btn-xsm py-0 px-2"
                                                                                                    style="font-size: 11px;"
                                                                                                    for="size_{{ $product->id }}_{{ $size->id }}">
                                                                                                    {{ $size->sizeName }}
                                                                                                </label>
                                                                                            @endforeach

                                                                                        </div>

                                                                                    </div>
                                                                                @endif


                                                                                {{-- COLOR --}}
                                                                                @if ($product->colors && $product->colors->count())
                                                                                    <div>

                                                                                        <p class="fw-semibold mb-1"
                                                                                            style="font-size: 11px;">
                                                                                            Color
                                                                                        </p>

                                                                                        <div
                                                                                            class="d-flex flex-wrap gap-2">

                                                                                            @foreach ($product->colors as $color)
                                                                                                <input type="radio"
                                                                                                    class="btn-check"
                                                                                                    name="color[{{ $product->id }}]"
                                                                                                    id="color_{{ $product->id }}_{{ $color->id }}"
                                                                                                    value="{{ $color->colorName }}"
                                                                                                    autocomplete="off">

                                                                                                <label
                                                                                                    class="btn btn-outline-secondary btn-xsm py-0 px-2"
                                                                                                    style="font-size: 11px;"
                                                                                                    for="color_{{ $product->id }}_{{ $color->id }}">
                                                                                                    {{ $color->colorName }}
                                                                                                </label>
                                                                                            @endforeach

                                                                                        </div>

                                                                                    </div>
                                                                                @endif

                                                                            </div>


                                                                            {{-- RIGHT: Quantity --}}
                                                                            <div class="col-4 product-quantity">

                                                                                <label
                                                                                    class="fw-semibold d-block mb-1 text-center"
                                                                                    style="font-size: 11px;">
                                                                                    Qty
                                                                                </label>

                                                                                <div
                                                                                    class="input-group input-group-sm justify-content-center">

                                                                                    <button type="button"
                                                                                        class="btn btn-outline-secondary py-0 px-2"
                                                                                        onclick="decreaseQty(this)">
                                                                                        −
                                                                                    </button>

                                                                                    <input type="number"
                                                                                        name="campaign_products[{{ $product->id }}][qty]"
                                                                                        value="1" min="1"
                                                                                        readonly
                                                                                        class="form-control text-center py-0 px-1"
                                                                                        style="max-width: 40px; font-size: 11px;">

                                                                                    <button type="button"
                                                                                        class="btn btn-outline-secondary py-0 px-2"
                                                                                        onclick="increaseQty(this)">
                                                                                        +
                                                                                    </button>

                                                                                </div>

                                                                            </div>

                                                                        </div>

                                                                    </label>

                                                                </div>
                                                            @endforeach

                                                        </div>

                                                    </div>
                                                </div>

                                            @endif
                                        </div>
                                    </div>


                                    <div class="col-lg-5 cus-order-2">
                                        <div class="checkout-shipping" id="order_form">
                                            <input type="hidden" name="campaign_id"
                                                value="{{ $campaign_data->id }}">
                                            <input type="hidden" name="campaign_products" id="campaign_products">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="potro_font">আপনার ইনফরমেশন দিন </h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="form-group mb-3">
                                                                <label for="name">আপনার নাম লিখুন * </label>
                                                                <input type="text" id="name"
                                                                    class="form-control @error('name') is-invalid @enderror"
                                                                    name="name" value="{{ old('name') }}"
                                                                    placeholder="নাম" required>
                                                                @error('name')
                                                                    <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <!-- col-end -->
                                                        <div class="col-sm-12">
                                                            <div class="form-group mb-3">
                                                                <label for="phone">আপনার মোবাইল লিখুন *</label>
                                                                <input type="number" minlength="11" id="number"
                                                                    maxlength="11" pattern="0[0-9]+"
                                                                    title="please enter number only and 0 must first character"
                                                                    title="Please enter an 11-digit number."
                                                                    id="phone"
                                                                    class="form-control @error('phone') is-invalid @enderror"
                                                                    name="phone" value="{{ old('phone') }}"
                                                                    placeholder="+৮৮ বাদে ১১ সংখ্যা " required>
                                                                @error('phone')
                                                                    <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <!-- col-end -->
                                                        <div class="col-sm-12">
                                                            <div class="form-group mb-3">
                                                                <label for="address">আপনার ঠিকানা লিখুন *</label>
                                                                <input type="address" id="address"
                                                                    class="form-control @error('address') is-invalid @enderror"
                                                                    placeholder="জেলা, থানা, গ্রাম " name="address"
                                                                    value="{{ old('address') }}" required>
                                                                @error('email')
                                                                    <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="form-group mb-3">
                                                                <label for="area">আপনার এরিয়া সিলেক্ট করুন
                                                                    *</label>
                                                                <select type="area" id="area"
                                                                    class="form-control @error('area') is-invalid @enderror"
                                                                    name="area" required>
                                                                    @foreach ($shippingcharge as $key => $value)
                                                                        <option value="{{ $value->id }}">
                                                                            {{ $value->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('email')
                                                                    <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <!-- col-end -->
                                                        <div class="col-sm-12">
                                                            <div class="form-group">
                                                                <button class="order_place" type="submit">অর্ডার
                                                                    কন্ফার্ম করুন </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- card end -->

                                        </div>
                                        @if ($campaign_data->billing_details)
                                            <p class="my-1 text-center">
                                                {!! $campaign_data->billing_details !!}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </form>


                        </div>
                    </div>
                </div>
    </section>

    <script src="{{ asset('/frontEnd/campaign/js/jquery-2.1.4.min.js') }}"></script>
    <script src="{{ asset('/frontEnd/campaign/js/all.js') }}"></script>
    <script src="{{ asset('/frontEnd/campaign/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/frontEnd/campaign/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/frontEnd/campaign/js/select2.min.js') }}"></script>
    <script src="{{ asset('/frontEnd/campaign/js/script.js') }}"></script>
    <!-- bootstrap js -->
    <script>
        $(document).ready(function() {
            $(".owl-carousel").owlCarousel({
                margin: 15,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                items: 1,
            });
            $('.owl-nav').remove();
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
    <script>
        $("#area").on("change", function() {
            var id = $(this).val();
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "{{ route('shipping.charge') }}",
                dataType: "html",
                success: function(response) {
                    $('.cartlist').html(response);
                }
            });
        });
    </script>

    <script>
        $('.review_slider').owlCarousel({
            dots: false,
            arrow: false,
            autoplay: true,
            loop: true,
            margin: 10,
            smartSpeed: 1000,
            mouseDrag: true,
            touchDrag: true,
            items: 4,
            responsiveClass: true,
            responsive: {
                300: {
                    items: 2,
                },
                480: {
                    items: 2,
                },
                768: {
                    items: 3,
                },
                1170: {
                    items: 3,
                },
            }
        });
    </script>

    <script>
        $('.campro_img_slider').owlCarousel({
            dots: false,
            arrow: false,
            autoplay: true,
            loop: true,
            margin: 10,
            smartSpeed: 1000,
            mouseDrag: true,
            touchDrag: true,
            items: 3,
            responsiveClass: true,
            responsive: {
                300: {
                    items: 1,
                },
                480: {
                    items: 2,
                },
                768: {
                    items: 3,
                },
                1170: {
                    items: 3,
                },
            }
        });
    </script>

    // Set the deadline from the campaign data
    <script>
        const deadline = new Date("{{ $campaign_data->deadline }}").getTime();

        // Update the countdown every 1 second
        const x = setInterval(function() {
            // Get current date and time
            const now = new Date().getTime();

            // Calculate the distance between now and the deadline
            const distance = deadline - now;

            // Time calculations for days, hours, minutes and seconds
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Display the result in the respective elements
            document.getElementById("days").innerHTML = days;
            document.getElementById("hours").innerHTML = hours;
            document.getElementById("minutes").innerHTML = minutes;
            document.getElementById("seconds").innerHTML = seconds;

            // If the countdown is over, write some text
            if (distance < 0) {
                clearInterval(x);
                document.getElementById("countdown").innerHTML = "EXPIRED";
            }
        }, 1000);
        // Event listener for size selector change
        $(document).on('change', '.cart-size-selector', function() {
            var rowId = $(this).data('id'); // Get the row ID
            var selectedSize = $(this).val(); // Get the selected size

            if (rowId) {
                $.ajax({
                    type: "GET", // Change to GET if your route accepts GET requests
                    data: {
                        'id': rowId,
                        'product_size': selectedSize // New size to update
                    },
                    url: "{{ route('cart.update') }}", // Use the same route for updating size
                    success: function(data) {
                        if (data) {
                            $(".cartlist").html(data); // Update the cart list UI with new data
                            return cart_count(); // Update the cart count
                        }
                    },
                    error: function() {
                        alert('An error occurred while updating the size. Please try again.');
                    }
                });
            }
        });


        // Event listener for color selector change
        $(document).on('change', '.cart-color-selector', function() {
            var rowId = $(this).data('id'); // Get the row ID
            var selectedColor = $(this).val(); // Get the selected color

            if (rowId) {
                $.ajax({
                    type: "GET", // Change to GET if your route accepts GET requests
                    data: {
                        'id': rowId,
                        'product_color': selectedColor // New size to update
                    },
                    url: "{{ route('cart.update') }}", // Use the same route for updating size
                    success: function(data) {
                        if (data) {
                            $(".cartlist").html(data); // Update the cart list UI with new data
                            return cart_count(); // Update the cart count
                        }
                    },
                    error: function() {
                        alert('An error occurred while updating the size. Please try again.');
                    }
                });
            }
        });
    </script>


    <script>
        function handleProductSelect(checkbox) {

            const productId = checkbox.value;

            const card = document.getElementById('card_' + productId);
            const options = document.getElementById('options_' + productId);

            if (checkbox.checked) {

                card.classList.add('selected');

                if (options) {
                    options.classList.add('show');
                }

            } else {

                card.classList.remove('selected');

                if (options) {
                    options.classList.remove('show');
                }

                // Clear size
                document
                    .querySelectorAll('input[name="size[' + productId + ']"]')
                    .forEach(input => {
                        input.checked = false;
                    });

                // Clear color
                document
                    .querySelectorAll('input[name="color[' + productId + ']"]')
                    .forEach(input => {
                        input.checked = false;
                    });
            }

            updateSelectedCount();
        }


        function updateSelectedCount() {

            const selectedProducts =
                document.querySelectorAll('.product-checkbox:checked');

            const count = selectedProducts.length;

            document.getElementById('selectedCount').innerText = count;

            const orderButton =
                document.getElementById('orderButton');

            orderButton.disabled = count === 0;
        }

        updateSelectedCount();
    </script>
    <script>
        function increaseQty(button) {

            const input = button.parentElement.querySelector('input');

            let qty = parseInt(input.value) || 1;

            input.value = qty + 1;
        }


        function decreaseQty(button) {

            const input = button.parentElement.querySelector('input');

            let qty = parseInt(input.value) || 1;

            if (qty > 1) {
                input.value = qty - 1;
            }

        }
    </script>

    <script>
    function prepareCampaignProducts() {

        let products = {};

        document.querySelectorAll('.product-checkbox:checked').forEach(function(checkbox) {

            let productId = checkbox.value;

            // Quantity
            let qtyInput = document.querySelector(
                `input[name="campaign_products[${productId}][qty]"]`
            );

            // Size
            let sizeInput = document.querySelector(
                `input[name="size[${productId}]"]:checked`
            );

            // Color
            let colorInput = document.querySelector(
                `input[name="color[${productId}]"]:checked`
            );

            products[productId] = {
                qty: qtyInput ? parseInt(qtyInput.value) || 1 : 1,
                size: sizeInput ? sizeInput.value : null,
                color: colorInput ? colorInput.value : null
            };
        });

        document.getElementById('campaign_products').value =
            JSON.stringify(products);

        return products;
    }


    // Form Submit
    document.querySelector(
        'form[action="{{ route('campaign.order.save') }}"]'
    ).addEventListener('submit', function(e) {

        let selectedProducts = prepareCampaignProducts();

        // No product selected
        if (Object.keys(selectedProducts).length === 0) {

            e.preventDefault();

            alert('Please select at least one product.');

            return false;
        }

    });
</script>

</body>

</html>
