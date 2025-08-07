@extends('frontend/layouts/app')
@section('content')
    <div class="blog-post-area">
        <h2 class="title text-center">Edit product</h2>
        <div class="signup-form">
            <form method="post" class="form-horizontal form-material" id="form_data" enctype="multipart/form-data">
                @csrf
            <input type="hidden" name="id" value="{{ $product->id }}">
            <div class="form-group">
                <label for="name" class="col-md-12">Name</label>
                <div class="col-md-12">
                    <input type="text" class="form-control form-control-line" name="name" id="name" value="{{ $product->name }}">
                </div>
            </div>
            @error('name')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label for="example-email" class="col-md-12">Price</label>
                <div class="col-md-12">
                    <input type="text" class="form-control form-control-line" name="price" id="price" value="{{ $product->price }}">
                </div>
            </div>
            @error('price')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label for="category" class="col-md-12">Category</label>
                <div class="col-sm-12">
                    <select name="category" class="form-control form-control-line">
                        <option value="">Chọn danh mục</option>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }} " {{ $product->id_category ==  $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            @error('category')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label class="col-md-12">Brand</label>
                <div class="col-sm-12">
                    <select name="brand" class="form-control form-control-line">
                        <option value="">Chọn thương hiệu</option>
                       @foreach ($brands as $brand)
                        
                        <option value="{{ $brand->id }}" {{ $product->id_brand ==  $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            @error('brand')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label class="col-md-12">Status</label>
                <div class="col-md-12" id="sale">
                    <select name="status" class="form-control form-control-line">
                        <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>New</option>
                        <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Sale</option>
                    </select>
                </div>
                <div class="input-group">
                    <div class="col-md-12" id="discount" style="display:none">
                        <input type="text" class="form-control form-control-line" name="discount" value="{{ $product->sale }}" >
                        <span class = "input-group-text">%</span>
                    </div>
                </div>
            </div>

            @error('status')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label for="example-email" class="col-md-12">Company</label>
                <div class="col-md-12">
                    <input type="text" class="form-control form-control-line" name="company" id="company" value="{{ $product->company }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-12">Image</label>
                <div class="col-md-12">
                    <input type="file" name="image[]" placeholder="Tải hình ảnh tại đây" class="form-control form-control-line" multiple> 
                </div>
            </div>
            @php
                $images = json_decode($product->image, true);
            @endphp
             @foreach ($images as $idx => $img)
                <div class="col-md-3 text-center mb-3">
                    <img  class="img-thumbnail w-100"
                        src="{{ asset('upload/product/'.$product->id_user.'/hinh85_'.$img) }}"
                        alt="image {{ $idx }}">

                    <div class="form-check mt-2" >
                        <input  class="form-check-input"
                                type="checkbox"
                                name="hinhanhxoa[]"
                                id="d{{ $idx }}"
                                value="{{ $img }}">
                    </div>
                </div>
            @endforeach
            @error('image')
            
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label for="description" class="col-md-12">Description</label>
                <div class="col-md-12">
                    <textarea type="text" class="form-control form-control-line" name="description" id="description" value="{{ $product->detail }}"></textarea>
                </div>
            </div>
            @error('description')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div>
                <button type="submit" class="btn btn-default">Cập nhật sản phẩm</button>
            </div>
        </form>
        </div>
    </div>
@endsection
@section('js_product')
    <script>
        if (screen.width <= 736) {
            document.getElementById("viewport").setAttribute("content", "width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no");
        }
        $(document).ready(function(){
            $.ajaxSetup({
            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('select[name="status"]').on('change', function() {
                var sale_value = $(this).val();
                if (sale_value == '1') {
                    $('#discount').show();
                } else {
                    $('#discount').hide();
                }
            });
            
        });
    </script>
@endsection