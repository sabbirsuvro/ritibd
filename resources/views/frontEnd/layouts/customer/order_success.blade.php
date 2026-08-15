@extends('frontEnd.layouts.master')
@section('title', 'Order Success')
@section('content')
    <section class="customer-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-8">
                    <!--<div class="success-img">-->
                    <!--    <img src="{{ asset('public/frontEnd/images/order-success2.gif') }}" alt="">-->
                    <!--</div>-->
                    <div class="success-title">
                        <h2>আপনার অর্ডারটি আমাদের কাছে সফলভাবে পৌঁছেছে, কিছুক্ষনের মধ্যে আমাদের একজন প্রতিনিধি আপনার
                            নাম্বারে কল করবেন </h2>
                    </div>

                    <h5 class="my-3">Your Order Details</h5>
                    <div class="success-table">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td>
                                        <p>Invoice ID</p>
                                        <p><strong>{{ $order->invoice_id }}</strong></p>
                                    </td>
                                    <td>
                                        <p>Date</p>
                                        <p><strong>{{ $order->created_at->format('d-m-y') }}</strong></p>
                                    </td>
                                    <td>
                                        <p>Phone</p>
                                        <p><strong>{{ $order->shipping ? $order->shipping->phone : '' }}</strong></p>
                                    </td>
                                    <td>
                                        <p>Total</p>
                                        <p><strong>৳ {{ $order->amount }}</strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    @php
                                        $payments = App\Models\Payment::where('order_id', $order->id)->first();
                                    @endphp
                                    <td colspan="4">
                                        <p>Payment Method</p>
                                        <p><strong>{{ $payments->payment_method }}</strong></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- success table -->
                    <h5 class="my-4">Pay with cash upon delivery</h5>
                    <div class="success-table">
                        <h6 class="mb-3">Order Delivery</h6>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->orderdetails as $value)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $value->product_name }}</strong>

                                                <div class="mt-1 small text-muted">
                                                    @if ($value->product_size)
                                                        <span class="me-3">
                                                            <strong>Size:</strong>
                                                            {{ $value->product_size }}
                                                        </span>
                                                    @endif

                                                    @if ($value->product_color)
                                                        <span class="me-3">
                                                            <strong>Color:</strong>
                                                            {{ $value->product_color }}
                                                        </span>
                                                    @endif

                                                    <span>
                                                        <strong>Qty:</strong>
                                                        {{ $value->qty }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <strong>
                                                ৳{{ number_format($value->sale_price * $value->qty, 2) }}
                                            </strong>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <th class="text-end px-4">Net Total</th>
                                    <td><strong id="net_total">৳{{ $order->amount - $order->shipping_charge }}</strong></td>
                                </tr>
                                <tr>
                                    <th class="text-end px-4">Shipping Cost</th>
                                    <td>
                                        <strong id="cart_shipping_cost">৳{{ $order->shipping_charge }}</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-end px-4">Grand Total</th>
                                    <td>
                                        <strong id="grand_total">৳{{ $order->amount }}</strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td>
                                        <h5 class="my-4">Billing Address</h5>
                                        <p>{{ $order->shipping ? $order->shipping->name : '' }}</p>
                                        <p>{{ $order->shipping ? $order->shipping->phone : '' }}</p>
                                        <p>{{ $order->shipping ? $order->shipping->address : '' }}</p>
                                        <p>{{ $order->shipping ? $order->shipping->area : '' }}</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- success table -->
                    <a href="{{ route('home') }}" class=" my-5 btn btn-primary">Go To Home</a>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('script')
    {{-- Gtm  --}}
    <script>
        window.dataLayer = window.dataLayer || [];

        // Clear previous ecommerce object (important for GA4)
        dataLayer.push({
            ecommerce: null
        });

        dataLayer.push({
            event: "purchase",

            customer: {
                name: "{{ $order->shipping->name ?? '' }}",
                phone_number: "{{ $order->shipping->phone ?? '' }}",
                email: "{{ $order->shipping->email ?? '' }}",
                address: "{{ $order->shipping->address ?? '' }}",
                country: "Bangladesh"
            },

            ecommerce: {
                transaction_id: "{{ $order->invoice_id }}",
                value: {{ $order->amount }},
                currency: "BDT",
                shipping: {{ $order->shipping_charge }},
                items: [
                    @foreach ($order->orderdetails as $item)
                        {
                            item_id: "{{ $item->product_id }}",
                            item_name: "{{ $item->product_name }}",
                            price: {{ $item->sale_price }},
                            quantity: {{ $item->qty }},
                            item_discount: 0
                        },
                    @endforeach
                ]
            }
        });
    </script>
    <script src="{{ asset('public/frontEnd/') }}/js/parsley.min.js"></script>
    <script src="{{ asset('public/frontEnd/') }}/js/form-validation.init.js"></script>
@endpush
