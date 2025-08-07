@extends('frontend.layouts.app')
@section('content')
    <section id="cart_items">
        <div class="container">
            <div class="breadcrumbs">
                <ol class="breadcrumb">
                    <li><a href="#">Home</a></li>
                    <li class="active">Check out</li>
                </ol>
            </div><!--/breadcrums-->

            <div class="step-one">
                <h2 class="heading">Step1</h2>
            </div>
            <div class="checkout-options">
                <h3>New User</h3>
                <p>Checkout options</p>
                <ul class="nav">
                    <li>
                        <label><input type="checkbox"> Register Account</label>
                    </li>
                    <li>
                        <label><input type="checkbox"> Guest Checkout</label>
                    </li>
                    <li>
                        <a href=""><i class="fa fa-times"></i>Cancel</a>
                    </li>
                </ul>
            </div><!--/checkout-options-->

            <div class="register-req">
                <p>Please use Register And Checkout to easily get access to your order history, or use Checkout as Guest</p>

            </div><!--/register-req-->

            <div class="shopper-informations">
                <div class="row">
                    {{-- Nếu đã đăng nhập --}}
                    @auth
                        <div class="col-sm-4">
                            <div class="shopper-info">
                                <p>Shopper Information</p>
                                <form method="POST" action="{{ route('checkout.confirm') }}">
                                    @csrf
                                    <input type="text" name="name" placeholder="Display Name"
                                        value="{{ auth()->user()->name }}">
                                    <input type="email" name="email" placeholder="Email"
                                        value="{{ auth()->user()->email }}">
                                    <input type="text" name="phone" placeholder="Phone"
                                        value="{{ auth()->user()->phone }}">
                                    <input type="text" name="address" placeholder="Address"
                                        value="{{ auth()->user()->address }}">
                                    <button class="btn btn-primary">Xác nhận đơn hàng</button>
                                </form>
                            </div>
                        </div>
                    @endauth

                    {{-- Nếu chưa đăng nhập (chưa đăng ký) --}}
                    @guest
                        <div class="col-sm-4 col-sm-offset-4">
                            <div class="signup-form">
                                <h2>Bạn chưa có tài khoản?</h2>
                                <p>Nhấn đăng ký tại đây để tiếp tục đặt hàng</p>

                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible">
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                        <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                                    @csrf
                                    <!-- Avatar -->
                                    <div class="form-group">
                                        <label>Ảnh đại diện</label>
                                        <input type="file" name="avatar" class="form-control">
                                        @error('avatar')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Name -->
                                    <div class="form-group">
                                        <label>Họ và Tên</label>
                                        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Address -->
                                    <div class="form-group">
                                        <label>Địa chỉ</label>
                                        <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                                        @error('address')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Password -->
                                    <div class="form-group">
                                        <label>Mật khẩu</label>
                                        <input type="password" name="password" class="form-control">
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Password Confirmation -->
                                    <div class="form-group">
                                        <label>Xác nhận mật khẩu</label>
                                        <input type="password" name="password_confirmation" class="form-control">
                                        @error('password_confirmation')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Phone -->
                                    <div class="form-group">
                                        <label>Số điện thoại</label>
                                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Country -->
                                    <div class="form-group">
                                        <label>Tỉnh</label>
                                        <select name="country" class="form-control">
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}">{{ $country->name_country }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Submit -->
                                    <button type="submit" class="btn btn-default">Đăng ký tại đây</button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>

            <div class="review-payment">
                <h2>Review & Payment</h2>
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
                                            <input class="cart_quantity_input" type="text"
                                                value="{{ $item['quantity'] }}" readonly>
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
            <div class="payment-options">
                <span>
                    <label><input type="checkbox"> Direct Bank Transfer</label>
                </span>
                <span>
                    <label><input type="checkbox"> Check Payment</label>
                </span>
                <span>
                    <label><input type="checkbox"> Paypal</label>
                </span>
            </div>
        </div>
    </section>
@endsection
