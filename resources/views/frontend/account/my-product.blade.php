@extends('frontend.layouts.app')
@section('content')
<section id="cart_items">
    <div class="table-responsive cart_info">
        @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                        {{session('success')}}
                    </div>
        @endif
        <table class="table table-condensed">
            <thead>
                <tr class="cart_menu">
                    <td class="image">Image</td>
                    <td class="description">Name</td>
                    <td class="price">Price</td>
                    <td colspan="3" class="action" style="align-items: center;">Action</td>
                    <td colspan="4">
                        <a href="{{ 'add-product' }}"><button id="button">Thêm sản phẩm mới</button></a>
                    </td>
                </tr>
            </thead>
            <tbody>
                @if ($products->isEmpty())
                <tr>
                    <td >Không có mặt hàng nào</td>
                </tr>
                @else
                @foreach ($products as $product)
                <tr>
                    @php
                        $images = json_decode($product->image, true);
                    @endphp

                    <td  class="cart_product">
                        @if (!empty($images))
                            <a href="#"><img src="{{ asset('upload/product/'.$product->id_user.'/hinh85_'.$images[0]) }}" alt=""></a>
                        @else
                            <span>No image</span>
                        @endif
                    </td>
                    <td class="cart_description">
                        <h4><a href="#">{{ $product->name }}</a></h4>
                    </td>
                    <td  class="cart_price">
                        <p>${{ $product->price }}</p>
                    </td>
                    <td class="action_edit">
                        <form action="{{ url('frontend/account/edit-product/'.$product->id)}}">
                            <button type="submit" name="submit_edit">Edit</button>
                        </form>
                        
                    </td>
                    <td class="action_delete">
                        <form action="{{ url('frontend/account/delete-product/'.$product->id)}}">
                            @csrf
                            <button type="submit" name="submit_delete">Delete</button>
                        </form> 
                    </td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
</div>
</section>
@endsection