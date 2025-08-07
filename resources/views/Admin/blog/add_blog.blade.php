@extends('Admin.layouts.master')
@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="card card-body">
                <h4 class="card-title">Thêm nội dung bài viết</h4>

                <form class="form-horizontal m-t-30" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Tiêu đề</label>
                        <input name="title" type="text" class="form-control" value="">
                    </div>
                    @error('title')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <div class="form-group">
                        <label>Hình ảnh</label>
                        <input name="image" type="file" class="form-control" value="">
                    </div>
                    @error('image')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <div class="form-group">
                        <label>Mô tả</label>
                        <input name="description" type="text" class="form-control" value="">
                    </div>
                    @error('description')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <div class="form-group">
                        <label>Nội dung</label>
                        <textarea name="content" type="text" class="form-control" value=""></textarea>
                    </div>
                    @error('content')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <div class="form-group">
                        <div class="col-sm-12">
                            <button class="btn btn-success">Thêm bài viết</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection