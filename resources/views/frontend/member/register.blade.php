@extends('frontend.layouts.re-log')
@section('content')
@if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                        {{session('success')}}
                    </div>
@endif
<div class="col-sm-4 col-sm-offset-4">
    <div class="signup-form"><!--sign up form-->
         @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                        {{session('success')}}
                    </div>
                @endif
        <h2>Register</h2>
        <form method="post" class="form-horizontal form-material" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="col-md-12">Ảnh đại diện</label>
                <div class="col-md-12">
                    <input type="file" name="avatar" placeholder="Tải hình ảnh tại đây" class="form-control form-control-line">
                </div>
            </div>
            @error('avatar')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label class="col-md-12">Họ và Tên</label>
                <div class="col-md-12">
                    <input type="text" name="name" class="form-control form-control-line" value="">
                </div>
            </div>
            @error('name')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label for="example-email" class="col-md-12">Email</label>
                <div class="col-md-12">
                    <input type="email" class="form-control form-control-line" name="email" id="example-email" value="">
                </div>
            </div>
            @error('email')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label for="address" class="col-md-12">Địa chỉ</label>
                <div class="col-md-12">
                    <input type="text"  class="form-control form-control-line" name="address" id="address" value="">
                </div>
            </div>
            @error('address')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label class="col-md-12">Mật khẩu</label>
                <div class="col-md-12">
                    <input type="password" name="password" value="" class="form-control form-control-line">
                </div>
            </div>
            @error('password')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label class="col-md-12">Xác nhận mật khẩu</label>
                <div class="col-md-12">
                    <input type="password" name="password_confirmation" value="" class="form-control form-control-line">
                </div>
            </div>
            @error('password_confirmation')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label class="col-md-12">Số điện thoại</label>
                <div class="col-md-12">
                    <input type="text" name="phone" class="form-control form-control-line" value="">
                </div>
            </div>
            @error('phone')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label class="col-sm-12">Tỉnh</label>
                <div class="col-sm-12">
                    <select name="country" class="form-control form-control-line">
                        @foreach ($countries as $country)
                        <option value="{{ $country->id }}">
                            {{ $country->name_country }}
                        </option>

                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-default">Signup</button>
            </div>
        </form>
    </div>
</div>
@endsection