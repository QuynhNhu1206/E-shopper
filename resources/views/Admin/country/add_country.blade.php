@extends('Admin.layouts.master')
@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card card-body">
                <h4 class="card-title">Thêm thông tin tỉnh</h4>

                <form class="form-horizontal m-t-30" method="post">
                @csrf
                    <div class="form-group">
                        <label>Tên tỉnh</label>
                        <input name="name_country" type="text" class="form-control" value="">
                    </div>
                    @error('name_country')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    <div class="form-group">
                        <div class="col-sm-12">
                            <button class="btn btn-success">Thêm thông tin</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection