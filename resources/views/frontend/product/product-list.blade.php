
        @if ($products->count())
            @foreach ($products as $product)
                <div class="col-sm-4">
                    <div class="product-image-wrapper">
                        @php
                            $images = json_decode($product->image, true);
                        @endphp
                        <div class="single-products">
                            <div class="productinfo text-center">
                                <img src="{{ asset('upload/product/' . $product->id_user . '/' . $images[0]) }}"
                                    alt="" />
                                <h2>{{ $product->price }}</h2>
                                <p>{{ $product->name }}</p>
                                <a href="#" class="btn btn-default add-to-cart" data-id="{{ $product->id }}">
                                    <i class="fa fa-shopping-cart"></i> Add to cart
                                </a>
                            </div>

                            <a href="{{ url('frontend/product-detail/' . $product->id) }}">
                                <div class="product-overlay">
                                    <div class="overlay-content">
                                        <input class="id" type="hidden" value="{{ $product->id }}">
                                        <h2>{{ $product->price }}</h2>
                                        <p>{{ $product->name }}</p>
                                        <a href="#" class="btn btn-default add-to-cart" data-id="{{ $product->id }}">
                                            <i class="fa fa-shopping-cart"></i> Add to cart
                                        </a>
                                    </div>
                                </div>
                            </a>

                            @if ($product->status == '0')
                                <img src="{{ asset('frontend/images/home/new.png') }}" class="new" alt="New" />
                            @else
                                <img src="{{ asset('frontend/images/home/sale.png') }}" class="sale" alt="Sale" />
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

        @else
            <p class="text-center">Không tìm thấy sản phẩm nào phù hợp.</p>
        @endif
