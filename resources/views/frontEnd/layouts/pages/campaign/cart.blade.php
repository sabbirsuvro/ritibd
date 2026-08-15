
@php
    $subtotal = Cart::instance('shopping')->subtotal();
    $subtotal = str_replace(',', '', $subtotal);
    $subtotal = str_replace('.00', '', $subtotal);

    $shipping = Session::get('shipping') ?? 0;
@endphp

<table class="cart_table table table-bordered table-striped text-center mb-0">

    <thead>
        <tr>
            <th style="width: 40%;">প্রোডাক্ট</th>
            <th style="width: 20%;">পরিমাণ</th>
            <th style="width: 20%;">মূল্য</th>
        </tr>
    </thead>

    <tbody>

        @foreach(Cart::instance('shopping')->content() as $value)

            @php
                $product = App\Models\Product::with([
                    'sizes',
                    'colors'
                ])->find($value->id);
            @endphp

            <tr>

                {{-- PRODUCT --}}
                <td class="text-start">

                    <a
                        style="font-size:14px;"
                        href="{{ route('product', $value->options->slug) }}"
                    >

                        <img
                            src="{{ asset($value->options->image) }}"
                            height="30"
                            width="30"
                        >

                        {{ Str::limit($value->name, 20) }}

                    </a>


                    {{-- SIZE / COLOR --}}
                    @if($product)

                        @if($product->sizes->isNotEmpty() || $product->colors->isNotEmpty())

                            <div class="row g-2 mt-2">

                                {{-- SIZE --}}
                                @if($product->sizes->isNotEmpty())

                                    <div class="col-6">

                                        <label
                                            class="form-label mb-1"
                                            style="font-size:13px;"
                                        >
                                            Size
                                        </label>

                                        <select
                                            class="form-select form-select-sm campaign-size-selector"
                                        >

                                            <option value="">
                                                Select Size
                                            </option>

                                            @foreach($product->sizes as $size)

                                                <option
                                                    value="{{ $size->sizeName }}"
                                                    {{ ($value->options->product_size ?? '') == $size->sizeName ? 'selected' : '' }}
                                                >
                                                    {{ $size->sizeName }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                @endif


                                {{-- COLOR --}}
                                @if($product->colors->isNotEmpty())

                                    <div class="col-6">

                                        <label
                                            class="form-label mb-1"
                                            style="font-size:13px;"
                                        >
                                            Color
                                        </label>

                                        <select
                                            class="form-select form-select-sm campaign-color-selector"
                                        >

                                            <option value="">
                                                Select Color
                                            </option>

                                            @foreach($product->colors as $color)

                                                <option
                                                    value="{{ $color->colorName }}"
                                                    {{ ($value->options->product_color ?? '') == $color->colorName ? 'selected' : '' }}
                                                >
                                                    {{ $color->colorName }}
                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                @endif

                            </div>

                        @endif

                    @endif

                </td>


                {{-- QUANTITY --}}
                <td class="cart_qty">

                    <div class="qty-cart vcart-qty">

                        <div class="quantity">

                            <button
                                class="minus cart_decrement"
                                data-id="{{ $value->rowId }}"
                                type="button"
                            >
                                -
                            </button>

                            <input
                                type="text"
                                value="{{ $value->qty }}"
                                readonly
                            >

                            <button
                                class="plus cart_increment"
                                data-id="{{ $value->rowId }}"
                                type="button"
                            >
                                +
                            </button>

                        </div>

                    </div>

                </td>


                {{-- PRICE --}}
                <td>
                    ৳{{ $value->price * $value->qty }}
                </td>

            </tr>

        @endforeach

    </tbody>


    <tfoot>

        <tr>

            <th colspan="2" class="text-end px-4">
                মোট
            </th>

            <td>

                <span id="net_total">

                    <span class="alinur">৳ </span>

                    <strong>
                        {{ $subtotal }}
                    </strong>

                </span>

            </td>

        </tr>


        <tr>

            <th colspan="2" class="text-end px-4">
                ডেলিভারি চার্জ
            </th>

            <td>

                <span id="cart_shipping_cost">

                    <span class="alinur">৳ </span>

                    <strong>
                        {{ $shipping }}
                    </strong>

                </span>

            </td>

        </tr>


        <tr>

            <th colspan="2" class="text-end px-4">
                সর্বমোট
            </th>

            <td>

                <span id="grand_total">

                    <span class="alinur">৳ </span>

                    <strong>
                        {{ $subtotal + $shipping }}
                    </strong>

                </span>

            </td>

        </tr>

    </tfoot>

</table>
