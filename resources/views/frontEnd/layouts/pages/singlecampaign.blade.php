<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="app-url" content="{{ route('product', $details->slug) }}" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="{{ $details->meta_description }}" />
    <meta name="keywords" content="{{ $details->slug }}" />

    <!-- Twitter Card data -->
    <meta name="twitter:card" content="product" />
    <meta name="twitter:site" content="{{ $details->name }}" />
    <meta name="twitter:title" content="{{ $details->name }}" />
    <meta name="twitter:description" content="{{ $details->meta_description }}" />
    <meta name="twitter:creator" content="gomobd.com" />
    <meta property="og:url" content="{{ route('product', $details->slug) }}" />
    <meta name="twitter:image" content="{{ asset($details->image->image) }}" />

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $details->name }}" />
    <meta property="og:type" content="product" />
    <meta property="og:url" content="{{ route('product', $details->slug) }}" />
    <meta property="og:image" content="{{ asset($details->image->image) }}" />
    <meta property="og:description" content="{{ $details->meta_description }}" />
    <meta property="og:site_name" content="{{ $details->name }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <link rel="stylesheet" href="{{ asset('frontEnd/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontEnd/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontEnd/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontEnd/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontEnd/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('backEnd/assets/css/toastr.min.css') }}" />

    <title>{{ $details->name }}</title>
    <style>
        .product-description h1,
        .product-description h2,
        .product-description h3,
        .product-description h4,
        .product-description h5,
        .product-description h6 {
            margin-bottom: 15px;
            font-weight: 700;
            line-height: 1.3;
            color: #222;
        }

        .product-description h1 span,
        .product-description h2 span,
        .product-description h3 span,
        .product-description h4 span,
        .product-description h5 span,
        .product-description h6 span {
            margin-bottom: 15px;
            font-weight: 700;
            line-height: 1.3;
            color: #222;
        }

        .product-description p {
            margin-bottom: 16px;
            font-size: 16px;
            line-height: 1.8;
            color: #555;
        }

        .product-description strong {
            font-weight: 700;
            color: #222;
        }

        .product-description span {
            color: inherit;
        }

        .product-description ul,
        .product-description ol {
            margin: 0 0 16px 20px;
        }

        .product-description li {
            margin-bottom: 8px;
            line-height: 1.7;
        }

        .product-description {
            max-height: 620px;
            overflow-x: auto;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <!-- Hero -->

        <section class="hero text-center">

            <h1 class="mb-5"> 📌 {{ $details->name }}</h1>
            <div class="row">
                <div class="col-md-6">
                    {!! $details->meta_description !!}

                    @if ($reviews->count() > 0)
                        <div class="reviewsabbir owl-carousel pt-5">
                            @foreach ($reviews as $key => $review)
                                <div class="review-card d-flex justify-content-center align-items-center flex-column">
                                    <p class="reviewer_name"><i data-feather="message-square"></i>
                                        {{ $review->name }}</p>
                                    <p class="review_data">
                                        {{ $review->created_at->format('d-m-Y') }}</p>
                                    <p class="review_star text-warning">{!! str_repeat('<i class="fa-solid fa-star"></i>', $review->ratting) !!}</p>
                                    <p class="review_content">{{ $review->review }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-content">
                            <i class="fa fa-clipboard-list"></i>
                            <p class="empty-text">This product has no reviews yet. Be the first one to
                                write a review.</p>
                        </div>
                    @endif
                    <a href="{{ route('home') }}" class="btn btn-success mt-3">
                        View full Website
                    </a>
                </div>
                <div class="col-md-6">
                    <div class="details_slider owl-carousel">
                        @foreach ($details->images->take(2) as $value)
                            <div class="dimage_item">
                                <img src="{{ asset($value->image) }}" class="block__pic" alt="">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @if ($details->old_price)
                @php $discount=(((($details->old_price)-($details->new_price))*100) / ($details->old_price)) @endphp
                <h4 class="text-success mt-3">
                    {{ number_format($discount, 0) }}% OFF

                    New Price @if ($details->old_price)
                        <del class="text-danger">{{ $details->old_price }}৳</del>
                    @endif {{ $details->new_price }}৳
                </h4>
            @endif

            <a href="#order" class="btn btn-warning btn-lg fw-bold mt-2">
                🛒 অর্ডার করতে চাই
            </a>

            <br>

            <a href="javascript:void(0);" onclick="whatsappOrder()" class="btn btn-success border-0 text-white mt-2">
                <i class="fa-brands fa-whatsapp"></i> Whatsapp
                Order
            </a>
        </section>

        <!-- Description -->

        <section class="py-5">

            <div class="row align-items-center g-4">

                <div class="col-lg-6 product-description">

                    <h3>প্রিমিয়াম কোয়ালিটি</h3>

                    <p>{!! $details->description !!}</p>

                </div>

                <div class="col-lg-6">
                    <div class="details_slider owl-carousel">
                        @foreach ($details->images->skip(2) as $value)
                            <div class="dimage_item">
                                <img src="{{ asset($value->image) }}" class="block__pic" alt="">
                            </div>
                        @endforeach
                    </div>

                </div>

            </div>

        </section>

        <!-- Checkout -->

        <section id="order" class="py-5">
            <form action="{{ route('customer.ordersave') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $details->id }}">
                <input type="hidden" name="price" value="{{ $details->new_price }}">

                <div class="card shadow">

                    <div class="card-body">

                        <div class="row">

                            <div class="col-lg-7">

                                <h4>Billing Details</h4>

                                <input type="hidden" name="product_id" value="{{ $details->id }}">
                                <input type="hidden" name="price" value="{{ $details->new_price }}">

                                <div class="mb-3">
                                    <input type="text" name="name" class="form-control"
                                        placeholder="আপনার নাম" required>
                                </div>

                                <div class="mb-3">
                                    <input type="text" name="phone" class="form-control"
                                        placeholder="মোবাইল নাম্বার" required>
                                </div>

                                <div class="mb-3">
                                    <textarea name="address" class="form-control" rows="4" placeholder="ঠিকানা" required></textarea>
                                </div>

                            </div>

                            <div class="col-lg-5">

                                <div class="card">

                                    <div class="card-body">

                                        <h5>Your Order</h5>
                                        <div class="product">
                                            <div class="product-cart">
                                                <p class="name">{{ $details->name }}
                                                    @if ($details->count() > 0)
                                                        <sup class="btn btn-sm btn-success p-0">
                                                            {{ $details->brand ? $details->brand->name : $generalsetting->name }}
                                                        </sup>
                                                    @endif
                                                    - {{ $details->new_price }} ৳
                                                </p>



                                                    @if ($productcolors->count() > 0)
                                                        <div class="pro-color" style="width: 100%;">
                                                            <div class="color_inner">
                                                                <p>Color -</p>
                                                                <div class="size-container" style="overflow:auto">
                                                                    <div class="selector">
                                                                        @foreach ($productcolors as $procolor)
                                                                            <div class="selector-item">
                                                                                <input type="radio"
                                                                                    id="fc-option{{ $procolor->id }}"
                                                                                    value="{{ $procolor->color ? $procolor->color->colorName : '' }}"
                                                                                    name="product_color"
                                                                                    class="selector-item_radio emptyalert"
                                                                                    required />

                                                                                <label
                                                                                    for="fc-option{{ $procolor->id }}"
                                                                                    class="selector-item_label tooltip-size"
                                                                                    data-size="{{ $procolor->color ? $procolor->color->colorName : '' }}">
                                                                                    {{ $procolor->color ? $procolor->color->colorName : '' }}
                                                                                </label>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endif @if ($productsizes->count() > 0)
                                                            <div class="pro-size" style="width: 100%;">
                                                                <div class="size_inner">
                                                                    <p>Size - <span class="attibute-name"></span></p>
                                                                    <div class="size-container"style="overflow: auto;">
                                                                        <div class="selector">
                                                                            @foreach ($productsizes as $prosize)
                                                                                <div class="selector-item">
                                                                                    <input type="radio"
                                                                                        id="f-option{{ $prosize->id }}"
                                                                                        value="{{ $prosize->size ? $prosize->size->sizeName : '' }}"
                                                                                        name="product_size"
                                                                                        class="selector-item_radio emptyalert"
                                                                                        required />
                                                                                    <label
                                                                                        for="f-option{{ $prosize->id }}"
                                                                                        class="selector-item_label tooltip-size"
                                                                                        data-size="{{ $prosize->size ? $prosize->size->sizeName : '' }}">
                                                                                        {{ $prosize->size ? $prosize->size->sizeName : '' }}
                                                                                    </label>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        @if ($details->pro_unit)
                                                            <div class="pro_unig">
                                                                <label>Unit: {{ $details->pro_unit }}</label>
                                                                <input type="hidden" name="pro_unit"
                                                                    value="{{ $details->pro_unit }}" />
                                                            </div>
                                                        @endif


                                                        <div class="row d-flex justify-content-between">

                                                            <div class="col-5">
                                                                <div class="qty-cart">
                                                                    <div class="quantity">
                                                                        <span class="minus">-</span>
                                                                        <input type="number" name="qty"
                                                                            value="1" min="1" />
                                                                        <span class="plus">+</span>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="col-7 mt-3">
                                                                <div class="form-group">
                                                                    <select name="area" class="form-control"
                                                                        required>
                                                                        @foreach ($shippingcharge as $item)
                                                                            <option value="{{ $item->id }}">
                                                                                {{ $item->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mt-3">

                                                            <label>

                                                                <input type="radio" name="payment_method"
                                                                    value="Cash On Delivery" checked>

                                                                Cash On Delivery

                                                            </label>

                                                        </div>
                                            </div>
                                        </div>
                                        <hr>

                                        <button class="btn btn-warning w-100 fw-bold">
                                            অর্ডার কনফার্ম করুন
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            </form>
        </section>

    </div>
    <script src="{{ asset('frontEnd/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontEnd/js/owl.carousel.min.js') }}"></script>

    <script src="{{ asset('frontEnd/js/jquery-3.6.3.min.js') }}"></script>

    <script src="{{ asset('/frontEnd/js/owl.carousel.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $(".details_slider").owlCarousel({
                margin: 15,
                items: 1,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 4000,
                autoplayHoverPause: true,
            });
            $(".indicator-item").on("click", function() {
                var slideIndex = $(this).data("id");
                $(".details_slider").trigger("to.owl.carousel", slideIndex);
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".reviewsabbir").owlCarousel({
                margin: 15,
                items: 3,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
            });
            $(".indicator-item").on("click", function() {
                var slideIndex = $(this).data("id");
                $(".details_slider").trigger("to.owl.carousel", slideIndex);
            });
        });
    </script>
    <!--Data Layer Start-->
    <script type="text/javascript">
        window.dataLayer = window.dataLayer || [];
        dataLayer.push({
            ecommerce: null
        });
        dataLayer.push({
            event: "view_item",
            ecommerce: {
                items: [{
                    item_name: "{{ $details->name }}",
                    item_id: "{{ $details->id }}",
                    price: "{{ $details->new_price }}",
                    item_brand: "{{ $details->brand ? $details->brand->name : '' }}",
                    item_category: "{{ $details->category->name }}",
                    item_variant: "{{ $details->pro_unit }}",
                    currency: "BDT",
                    quantity: {{ $details->stock ?? 0 }}
                }],
                impression: [
                    @foreach ($products as $value)
                        {
                            item_name: "{{ $value->name }}",
                            item_id: "{{ $value->id }}",
                            price: "{{ $value->new_price }}",
                            item_brand: "{{ $details->brand ? $details->brand->name : '' }}",
                            item_category: "{{ $value->category ? $value->category->name : '' }}",
                            item_variant: "{{ $value->pro_unit }}",
                            currency: "BDT",
                            quantity: {{ $value->stock ?? 0 }}
                        },
                    @endforeach
                ]
            }
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#add_to_cart').click(function() {
                gtag("event", "add_to_cart", {
                    currency: "BDT",
                    value: "1.5",
                    items: [
                        @foreach (Cart::instance('shopping')->content() as $cartInfo)
                            {
                                item_id: "{{ $details->id }}",
                                item_name: "{{ $details->name }}",
                                price: "{{ $details->new_price }}",
                                currency: "BDT",
                                quantity: {{ $cartInfo->qty ?? 0 }}
                            },
                        @endforeach
                    ]
                    // event.preventDefault();
                });
                event.preventDefault();
                var url = $(this).data('target');
                location.replace(url);
            });
            event.preventDefault();
            var url = $(this).data('target');
            location.replace(url);
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#order_now').click(function() {
                gtag("event", "add_to_cart", {
                    currency: "BDT",
                    value: "1.5",
                    items: [
                        @foreach (Cart::instance('shopping')->content() as $cartInfo)
                            {
                                item_id: "{{ $details->id }}",
                                item_name: "{{ $details->name }}",
                                price: "{{ $details->new_price }}",
                                currency: "BDT",
                                quantity: {{ $cartInfo->qty ?? 0 }}
                            },
                        @endforeach
                    ]
                });
            });
        });
    </script>

    <!-- Data Layer End-->
    <script>
        $(document).ready(function() {
            $(".related_slider").owlCarousel({
                margin: 10,
                items: 6,
                loop: true,
                dots: true,
                nav: true,
                autoplay: true,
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
                        loop: true,
                    },
                },
            });
            // $('.owl-nav').remove();
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".minus").click(function() {
                var $input = $(this).parent().find("input");
                var count = parseInt($input.val()) - 1;
                count = count < 1 ? 1 : count;
                $input.val(count);
                $input.change();
                return false;
            });
            $(".plus").click(function() {
                var $input = $(this).parent().find("input");
                $input.val(parseInt($input.val()) + 1);
                $input.change();
                return false;
            });
        });
    </script>

    <script>
        function sendSuccess() {

            var form = document.forms["formName"];

            // Check size only if exists
            if (form["product_size"]) {
                var size = form["product_size"].value;
                if (!size) {
                    toastr.warning("Please select any size");
                    return false;
                }
            }

            // Check color only if exists
            if (form["product_color"]) {
                var color = form["product_color"].value;
                if (!color) {
                    toastr.error("Please select any color");
                    return false;
                }
            }

            // Change form action based on clicked button
            if (event.target.id === "add_now") {
                form.action = "{{ route('addtocart') }}";
            } else {
                form.action = "{{ route('cart.store') }}";
            }

            return true;
        }
    </script>
    <script>
        $(document).ready(function() {
            $(".rating label").click(function() {
                $(".rating label").removeClass("active");
                $(this).addClass("active");
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".thumb_slider").owlCarousel({
                margin: 15,
                items: 4,
                loop: true,
                dots: false,
                nav: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
            });
        });
    </script>

    <script type="text/javascript">
        $(".block__pic").imagezoomsl({
            zoomrange: [3, 3]
        });
    </script>

    <!-- tab  -->
    <script>
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>
    <!-- tab end -->

    {{-- whatsappOrder --}}
    <script>
        function whatsappOrder() {

            var productName = "{{ $details->name }}";
            var price = "{{ $details->new_price }}";
            var productCode = "{{ $details->product_code }}";
            var url = "{{ route('product', $details->slug) }}";
            var phone = "{{ preg_replace('/[^0-9]/', '', $contact->hotline) }}";

            var qty = document.querySelector('input[name="qty"]').value;

            // Get selected size (if exists)
            var size = document.querySelector('input[name="product_size"]:checked');
            size = size ? size.value : '';

            // Get selected color (if exists)
            var color = document.querySelector('input[name="product_color"]:checked');
            color = color ? color.value : '';

            var message = "Hello, I want to order this product:%0A%0A";
            message += "Product Name: " + productName + "%0A";
            message += "Product Code: " + productCode + "%0A";
            message += "Price: ৳" + price + "%0A";
            message += "Quantity: " + qty + "%0A";

            if (size) {
                message += "Size: " + size + "%0A";
            }

            if (color) {
                message += "Color: " + color + "%0A";
            }

            message += "Product Link: " + url;

            var whatsappURL = "https://wa.me/" + phone + "?text=" + message;

            window.open(whatsappURL, "_blank");
        }
    </script>
</body>

</html>
