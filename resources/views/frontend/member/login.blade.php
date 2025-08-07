@extends('frontend.layouts.re-log')
@section('content')
<div class="col-sm-4 col-sm-offset-1 row justify-content-center">
    <div class="login-form"><!--sign up form-->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
            {{session('success')}}
        </div>
        @endif
        <h2>Login</h2>
        <form method="post" class="form-horizontal form-material">
            @csrf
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
                <label class="col-md-12">Mật khẩu</label>
                <div class="col-md-12">
                    <input type="password" name="password" value="" class="form-control form-control-line">
                </div>
            </div>
            @error('password')
            <small class="text-danger">{{ $message }}</small>
            @enderror
            <div>
                <span>
                    <input name="remember_me" type="checkbox" class="checkbox">
                    Ghi nhớ tài khoản
                </span>
            </div>

            <button type="submit" class="btn btn-default">Login</button>
        </form>

    </div>
</div>
@endsection