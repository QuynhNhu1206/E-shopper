@extends('frontend/layouts/app')
@section('content')
<div class="col-sm-9">

    <div class="blog-post-area">
        <h2 class="title text-center">Latest From our Blog</h2>
        
        @foreach($blog as $blogs)
            @php
             $parts = explode(' ', $blogs->created_at);
            @endphp

        
            <div class="single-blog-post">
                <h3>{{ $blogs->title}}</h3>
                <div class="post-meta">
                    <ul>
                        <li><i class="fa fa-user"></i>{{$blogs->user->name  }}</li>
                        <li><i class="fa fa-clock-o"></i> {{ $parts[1] }}</li>
                        <li><i class="fa fa-calendar"></i> {{ $parts[0] }}</li>
                    </ul>
                    <span>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-o"></i>
                    </span>
                </div>

                <a href="{{ url('frontend/blog_detail/'.$blogs->id) }}">
                    <img src="{{ asset('upload/blog/images/'.$blogs->image) }}" alt="">
                </a>
                <p>{{ $blogs->description}}</p>
                <a class="btn btn-primary" href="{{ url('frontend/blog_detail/'.$blogs->id) }}">Read More</a>
            </div>

        @endforeach
        <div class="pagination-area">
            {!! $blog->links('pagination::bootstrap-4') !!}
        </div>

    </div>
    @endsection