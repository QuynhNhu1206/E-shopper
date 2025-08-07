@extends('frontend/layouts/app')
@section('content')
    <div class="blog-post-area">
        <h2 class="title text-center">Update user</h2>
        <div class="signup-form"><!--sign up form-->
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
                    <input type="text" name="name" class="form-control form-control-line" value="{{ $user->name }}">
                </div>
            </div>
            @error('name')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label for="example-email" class="col-md-12">Email</label>
                <div class="col-md-12">
                    <input type="email" class="form-control form-control-line" name="email" id="example-email" value="{{ $user->email }}">
                </div>
            </div>
            @error('email')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="form-group">
                <label for="address" class="col-md-12">Địa chỉ</label>
                <div class="col-md-12">
                    <input type="text"  class="form-control form-control-line" name="address" id="address" value="{{ $user-> address }}">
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
                <label class="col-md-12">Số điện thoại</label>
                <div class="col-md-12">
                    <input type="text" name="phone" class="form-control form-control-line" value="{{ $user->phone }}">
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
                        <option value="{{ $country->id }} " {{ $user->id_country == $country->id ? 'selected' : '' }}>
                            {{ $country->name_country }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-default">Update</button>
            </div>
        </form>
        </div>
</div>
@endsection