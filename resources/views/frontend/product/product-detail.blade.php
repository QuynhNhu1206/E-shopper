@extends('frontend.layouts.app')

@section('content')
<div class="product-details">
    <div class="col-sm-5">
        @php
            $images = json_decode($products->image, true);
        @endphp

        <div class="view-product">
            <a href="{{ asset('upload/product/'.$products->id_user.'/'.$images[0]) }}" rel="prettyPhoto" id="main-image-link">
                <img id="main-image" src="{{ asset('upload/product/'.$products->id_user.'/'.$images[0]) }}" alt="Product Image">
				 <h3>ZOOM</h3>
            </a>
           
        </div>

        <div id="similar-product" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                @foreach (array_chunk($images, 3) as $chunkIndex => $chunk)
                    <div class="item {{ $chunkIndex == 0 ? 'active' : '' }}">
                        @foreach ($chunk as $img)
                            <a href="javascript:void(0);" onclick="changeMainImage('{{ asset('upload/product/'.$products->id_user.'/'.$img) }}', '{{ asset('upload/product/'.$products->id_user.'/'.$img) }}')">
                                <img id="image_slide" src="{{ asset('upload/product/'.$products->id_user.'/hinh85_'.$img) }}" />
                            </a>
                           
                        @endforeach
                    </div>
                @endforeach
            </div>

            <a class="left item-control" href="#similar-product" data-slide="prev"><i class="fa fa-angle-left"></i></a>
            <a class="right item-control" href="#similar-product" data-slide="next"><i class="fa fa-angle-right"></i></a>
        </div>
    </div>

    <div class="col-sm-7">
        <div class="product-information">
             @if ($products->status == '0')
                <img src="{{ asset('frontend/images/product-details/new.jpg') }}" class="newarrival" alt="" />
            @endif
            <h2>{{ $products->name }}</h2>
            <p>{{ $products->id }}</p>
            <img src="{{ asset('frontend/images/product-details/rating.png')}}" alt="" />
            <span>
                <span>{{ $products->price }}</span>
                <label>Quantity:</label>
                <input type="text" value="3" />
                <button type="button" class="btn btn-fefault cart">
                    <i class="fa fa-shopping-cart"></i>
                    Add to cart
                </button>
            </span>
            <p><b>Availability:</b> In Stock</p>
            <p><b>Condition:</b> New</p>
            <p><b>Brand:</b> E-SHOPPER</p>
            <a href=""><img src="{{ asset('frontend/images/product-details/share.png')}}" class="share img-responsive" alt="" /></a>
        </div>
    </div>
</div>
@endsection

@section('js_product-detail')
<script>
    if (screen.width <= 736) {
        document.getElementById("viewport").setAttribute("content", "width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no");
    }

    function changeMainImage(fullImageUrl, largeImageUrl) {
        document.getElementById('main-image').src = largeImageUrl;
        document.getElementById('main-image-link').href = fullImageUrl;
    }

    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


});
</script>
@endsection
