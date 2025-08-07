@extends('frontend.layouts.app');
@section('content')
    <section id="cart_items">
        <div class="container">
            <div class="breadcrumbs">
                <ol class="breadcrumb">
                    <li><a href="#">Home</a></li>
                    <li class="active">Shopping Cart</li>
                </ol>
            </div>
            <div class="table-responsive cart_info">
                <table class="table table-condensed">
                    <thead>
                        <tr class="cart_menu">
                            <td class="image">Item</td>
                            <td class="description"></td>
                            <td class="price">Price</td>
                            <td class="quantity">Quantity</td>
                            <td class="total">Total</td>
                            <td></td>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($cart))
                            @foreach ($cart as $item)
                                <tr>
                                    <td class="cart_product">
                                        <a href="#"><img src="{{ $item['img'] }}" alt="{{ $item['name'] }}"
                                                style="width:100px"></a>
                                    </td>
                                    <td class="cart_description">
                                        <h4><a href="#">{{ $item['name'] }}</a></h4>
                                        <p>ID: {{ $item['id'] }}</p>
                                    </td>
                                    <td class="cart_price">
                                        <p>${{ number_format($item['price'], 2) }}</p>
                                    </td>
                                    <td class="cart_quantity">
                                        <div class="cart_quantity_button">
                                            <a class=" cart_quantity_up"> + </a>
                                            <input class="cart_quantity_input" type="text"
                                                value="{{ $item['quantity'] }}" readonly>
                                            <a class="cart_quantity_down "> - </a>
                                        </div>
                                    </td>
                                    <td class="cart_total">
                                        <p class="cart_total_price">
                                            ${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                    </td>
                                    <td class="cart_delete">
                                        <a class="cart_quantity_delete" href="#"><i class="fa fa-times"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center">Your cart is empty.</td>
                            </tr>
                        @endif
                    </tbody>

                </table>
            </div>
        </div>
    </section> <!--/#cart_items-->

    <section id="do_action">
        <div class="container">
            <div class="heading">
                <h3>What would you like to do next?</h3>
                <p>Choose if you have a discount code or reward points you want to use or would like to estimate your
                    delivery cost.</p>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <div class="chose_area">
                        <ul class="user_option">
                            <li>
                                <input type="checkbox">
                                <label>Use Coupon Code</label>
                            </li>
                            <li>
                                <input type="checkbox">
                                <label>Use Gift Voucher</label>
                            </li>
                            <li>
                                <input type="checkbox">
                                <label>Estimate Shipping & Taxes</label>
                            </li>
                        </ul>
                        <ul class="user_info">
                            <li class="single_field">
                                <label>Country:</label>
                                <select>
                                    <option>United States</option>
                                    <option>Bangladesh</option>
                                    <option>UK</option>
                                    <option>India</option>
                                    <option>Pakistan</option>
                                    <option>Ucrane</option>
                                    <option>Canada</option>
                                    <option>Dubai</option>
                                </select>

                            </li>
                            <li class="single_field">
                                <label>Region / State:</label>
                                <select>
                                    <option>Select</option>
                                    <option>Dhaka</option>
                                    <option>London</option>
                                    <option>Dillih</option>
                                    <option>Lahore</option>
                                    <option>Alaska</option>
                                    <option>Canada</option>
                                    <option>Dubai</option>
                                </select>

                            </li>
                            <li class="single_field zip-field">
                                <label>Zip Code:</label>
                                <input type="text">
                            </li>
                        </ul>
                        <a class="btn btn-default update" href="">Get Quotes</a>
                        <a class="btn btn-default check_out" href="">Continue</a>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="total_area">
                        <ul>
                            <li>Cart Sub Total <span class="total">${{ number_format($total, 2) }}</span></li>
                            <li>Eco Tax <span>$2</span></li>
                            <li>Shipping Cost <span>Free</span></li>
                            <li>Total <span>$61</span></li>
                        </ul>
                        <a class="btn btn-default update" href="">Update</a>
                        <a class="btn btn-default check_out" href="">Check Out</a>
                    </div>
                </div>
            </div>
        </div>
    </section><!--/#do_action-->
@endsection
@section('js_ajax_handle_cart')
<script>
        if (screen.width <= 736) {
            document.getElementById("viewport").setAttribute("content", "width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no");
        }

       $(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        method: "GET",
        url: "{{ url('/frontend/get-count-cart') }}",
        success: function(res) {
            if (res.success) {
                $(".count_cart").text(res.totalQty);
            }
        }
    });

    $(".cart_quantity_up").click(function(){
        var row = $(this).closest("tr");
        var z = $(".total_area").find("span.total");
        var getid = row.find(".cart_description p").text().replace('ID:', '').trim();
        var getTong = z.text();

        $.ajax({
            method: "POST",
            url: "{{ url('frontend/cart/update-quantity-up') }}",
            data: {
                id: getid,
                action: "plus"
            },
            success: function(res){
                if (res.success) {
                    row.find("input").val(res.qty);
                    var tong = res.price * res.qty;
                    row.find(".cart_total_price").text("$" + tong.toFixed(2));
                    z.text("$" + res.totalCart.toFixed(2));
                    hienThiQty(res.totalQty);
                }
            }
        });
    });

    $(".cart_quantity_down").click(function(){
        var row = $(this).closest("tr");
        var z = $(".total_area").find("span.total");
        var getid = row.find(".cart_description p").text().replace('ID:', '').trim();
        var getTong = z.text();

        $.ajax({
            method: "POST",
            url: "{{ url('frontend/cart/update-quantity-down') }}",
            data: {
                id: getid,
                action: "minus"
            },
            success: function(res){
                if (res.success) {
                    row.find("input").val(res.qty);
                    var tong = res.price * res.qty;
                    row.find(".cart_total_price").text("$" + tong.toFixed(2));
                    z.text("$" + res.totalCart.toFixed(2));
                    hienThiQty(res.totalQty);

                } else {

                alert(res.message);
            }
            }
        });
    });

     $(".cart_quantity_delete").click(function(){
        var row = $(this).closest("tr");
        var z = $(".total_area").find("span.total");
        var getid = row.find(".cart_description p").text().replace('ID:', '').trim();
        var getTong = z.text();

        $.ajax({
            method: "POST",
            url: "{{ url('frontend/cart/update-quantity-delete') }}",
            data: {
                id: getid,
                action: "delete"
            },
            success: function(res){
                if (res.success) {
                    row.remove();
                    z.text("$" + res.totalCart.toFixed(2));
                    hienThiQty(res.totalQty);

                    if ($(".cart_info tbody tr").length == 0) {
                        $(".cart_info tbody").append(`
                            <tr><td colspan="6" class="text-center">Your cart is empty.</td></tr>
                        `);
                    }
                }
            }
        });
    });

    function hienThiQty(qty) {
        var $countElement = $(".cart_log span .count_cart");
        if ($countElement.length) {
            if (qty > 0) {
                $countElement.text(qty);
            } else {
                $countElement.text("Cart");
            }
        }
    }
});

    </script>
@endsection

