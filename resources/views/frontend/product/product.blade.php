@extends('frontend.layouts.app');
@section('content')
    {{-- <div class="shipping text-center"><!--shipping-->
        <img src="images/home/shipping.jpg" alt="" />
    </div> --}}
    @if(isset( $info))
        <h2 class="title text-center">Kết quả tìm kiếm cho: "{{ $info }}"</h2>
    @endif
    <div class="features_items"><!--features_items-->
        <form action="{{ route('frontend.filter') }}" method="GET">
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="text" name="name" placeholder="Name" class="form-control" style="width: 150px;">

                <select name="price" class="form-control" style="width: 150px;">
                    <option value="">Choose price</option>
                    <option value="0-100" {{ request('price') == '0-100' ? 'selected' : '' }}>Dưới 100</option>
                    <option value="100-200" {{ request('price') == '100-200' ? 'selected' : '' }}>100 - 200</option>
                    <option value="200-500" {{ request('price') == '200-500' ? 'selected' : '' }}>200 - 500</option>
                </select>


                <select name="category" class="form-control" style="width: 150px;">
                    <option value="">Category</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <select name="brand" class="form-control" style="width: 150px;">
                    <option value="">Brand</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status" class="form-control" style="width: 150px;">
                    <option value="">Status</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>New</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Sale</option>
                </select>

                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>

        @if(request()->hasAny(['name', 'price', 'category', 'brand', 'status']))
            <h2 class="title text-center">Kết quả tìm kiếm</h2>
        @else
            <h2 class="title text-center">Features Items</h2>

        @endif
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
        <div class="text-center">
            {{ $products->links() }}
        </div>

    </div><!--features_items-->
@endsection
