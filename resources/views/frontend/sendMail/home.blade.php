@extends('frontend.layouts.app')
@section('content')
    @if(isset( $info))
        <h2 class="title text-center">Kết quả tìm kiếm cho: "{{ $info }}"</h2>
    @endif
    <div  class="features_items"><!--features_items-->
        <h2 class="title text-center">Features Items</h2>
        <div id="filtered-products">
        @foreach ($products as $product)
            <div class="col-sm-4">
                <div class="product-image-wrapper">

                    @php
                        $images = json_decode($product->image, true);
                    @endphp
                    <div class="single-products">

                        <div class="productinfo text-center">
                            <img src="{{ asset('upload/product/' . $product->id_user . '/' . $images[0]) }}" alt="" />
                            <h2>{{ $product->price }}</h2>
                            <p>{{ $product->name }}</p>
                            <a href="#" type="submit" class="btn btn-default add-to-cart"
                                data-id="{{ $product->id }}"><i class="fa fa-shopping-cart"></i>Add to cart</a>
                        </div>
                        @if ($product->status == '0')
                            <img src="{{ asset('frontend/images/home/new.png') }}" class="new" alt="" />
                        @else
                            <img src="{{ asset('frontend/images/home/sale.png') }}" class="sale" alt="" />
                        @endif

                    </div>


                </div>
            </div>
        @endforeach
        </div>
    </div>
@endsection

@section('js_main')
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
                url: '{{ url("frontend/get-count-cart") }}',
                type: 'get',
                success: function(response) {
                    hienThiQty(response.totalQty);
                },
                error: function(xhr) {
                    console.error('Lỗi khi lấy dữ liệu giỏ hàng', xhr);
                }
            });


            $(".add-to-cart").click(function(e) {
                e.preventDefault();
                var id = $(this).data("id");

                if (!id) {
                    console.error("ID không hợp lệ:", $id);
                    alert("Dữ liệu sản phẩm không hợp lệ!");
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: '{{ url("frontend/home/add-to-cart/ajax") }}',
                    data: {
                        id
                    },
                    success: function(data) {
                        if (data.success) {
                            hienThiQty(data.total_quantity);
                            alert("Đã thêm sản phẩm vào giỏ!");
                        } else {
                            console.log("Thất bại:", data);
                            alert(data.message || "Thêm sản phẩm thất bại!");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("Lỗi AJAX:", xhr.responseText);
                        alert("Có lỗi xảy ra khi thêm sản phẩm!");
                    }
                });
            });

            function hienThiQty(qty) {
                var $countElement = $(".cart_log a .count_cart");
                if ($countElement.length) {
                    if (qty > 0) {
                        $countElement.text(qty);
                    } else {
                        $countElement.text("Cart");
                    }
                } else {
                    console.error("Không tìm thấy phần tử .cart_log a .count_cart");
                }
            }
        });
    </script>
@endsection
