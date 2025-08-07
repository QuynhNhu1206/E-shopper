@extends('frontend/layouts/app')
@section('content')
<div class="col-sm-9">
    <div class="blog-post-area">
        <h2 class="title text-center">Latest From our Blog</h2>
        <?php

        $parts = explode(' ', $blogs->created_at);

        ?>
        <div class="single-blog-post">
            <h3>{{$blogs->title}}</h3>
            <div class="post-meta">
                <ul>
                    <li><i class="fa fa-user"></i> {{ $blogs->user->name }} </li>
                    <li><i class="fa fa-clock-o"></i> {{ $parts[1] }}</li>
                    <li><i class="fa fa-calendar"></i> {{ $parts[0] }}</li>
                </ul>
                <div class="rate" data-id_blog="{{ $blogs->id }}">
                    <div class="vote">
                        @for ($i = 1; $i <= 5; $i++)
                            <div class="star_{{ $i }} ratings_stars @if($userRate && $i <= $userRate) ratings_over @endif">
                            <input value="{{ $i }}" type="hidden">
                    </div>
                    @endfor
                    <span class="rate-np">{{ $avgRate ?? '0.0' }}</span>
                </div>
            </div>
        </div>
        <a href="">
            <img src="{{ asset('upload/blog/images/'.$blogs->image) }}" alt="">
        </a>
        <p>{!! $blogs->content!!}</p>
        <div class="pager-area">
            <ul class="pager pull-right">
                @if ($prev)
                <li><a href="{{ url('frontend/blog_detail/'.$prev->id) }}">Pre</a></li>
                @endif

                @if ($next)
                <li><a href="{{ url('frontend/blog_detail/'.$next->id) }}">Next</a></li>
                @endif
            </ul>
        </div>
    </div>

</div>

<div class="rating-area">
    <ul class="ratings">
        <li class="rate-this">Rate this item:</li>
        <li class="star-list">
            @for ($i = 1; $i <= 5; $i++)
                <i class="fa fa-star {{ $i <= $avgRate ? 'color selected-star' : '' }}" data-value="{{ $i }}"></i>
                @endfor
        </li>
        <li class="color vote-count">({{ $voteCount }} votes)</li>
    </ul>
    <ul class="tag">
        <li>TAG:</li>
        <li><a class="color" href="">Pink <span>/</span></a></li>
        <li><a class="color" href="">T-Shirt <span>/</span></a></li>
        <li><a class="color" href="">Girls</a></li>
    </ul>
</div><!--/rating-area-->

<div class="socials-share">
    <a href=""><img src="images/blog/socials.png" alt=""></a>
</div><!--/socials-share-->

<div class="media commnets">
    <a class="pull-left" href="#">
        <img class="media-object" src="{{ asset('frontend/images/blog/man-one.jpg') }}" alt="">
    </a>
    <div class="media-body">
        <h4 class="media-heading">Annie Davis</h4>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
        <div class="blog-socials">
            <ul>
                <li><a href=""><i class="fa fa-facebook"></i></a></li>
                <li><a href=""><i class="fa fa-twitter"></i></a></li>
                <li><a href=""><i class="fa fa-dribbble"></i></a></li>
                <li><a href=""><i class="fa fa-google-plus"></i></a></li>
            </ul>
            <a class="btn btn-primary" href="">Other Posts</a>
        </div>
    </div>
</div>
<!-- comment paste ở đây -->
<div class="response-area">
    <h2>{{ $totalCmt }} RESPONSES</h2>
    <ul class="media-list">
        @include('frontend/blog/cmt', ['cmts' => $cmts])
    </ul>
</div>

<!--/Repaly Box-->
<div class="replay-box">
    <div class="row">
        <div class="col-sm-12">
            <h2>Leave a comment</h2>
            <form class="response_cmt">
                @csrf
                <div class="text-area"
                    data-id_blog="{{ $blogs->id }}"
                    data-id_user="{{ $users->id}}"
                    data-name="{{ $users->name}}"
                    data-avt="{{ $users->avatar}}">
                    <div class="blank-arrow">
                        <label class="name">{{ $users->name }}</label>
                    </div>
                    <span>*</span>
                    <textarea name="message" id="message" rows="5"></textarea>
                    @error('message')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <input type="hidden" name="level" id="level" value="0">
                    <button class="btn btn-primary" type="submit">post comment</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
@section('js_rate')
<script>
    if (screen.width <= 736) {
        document.getElementById("viewport").setAttribute("content", "width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no");
    }
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        //vote
        $('.ratings_stars').hover(
            // Handles the mouseover
            function() {
                $(this).prevAll().andSelf().addClass('ratings_hover');
                // $(this).nextAll().removeClass('ratings_vote'); 
            },
            function() {
                $(this).prevAll().andSelf().removeClass('ratings_hover');
                // set_votes($(this).parent());
            }
        );

        $('.ratings_stars').click(function() {

            var checkLogin = "{{ Auth::Check() }}";
            if (checkLogin) {
                var rate = $(this).find("input").val();
                var id_blog = $(this).closest(".rate").data('id_blog');
                alert(rate);
                if ($(this).hasClass('ratings_over')) {
                    $('.ratings_stars').removeClass('ratings_over');
                    $(this).prevAll().andSelf().addClass('ratings_over');


                } else {
                    $(this).prevAll().andSelf().addClass('ratings_over');
                }

                $.ajax({
                    type: 'POST',
                    url: '{{ url("/blog/rate/ajax") }}',
                    data: {
                        rate: rate,
                        id_blog: id_blog
                    },
                    success: function(data) {
                        console.log(data);
                        if (data.avg) {
                            $('.rate[data-id_blog="' + id_blog + '"]').find('.rate-np').text(data.avg);
                        }
                        $('.star-list i').each(function(index) {
                            if (index < data.avg) {
                                $(this).addClass('color selected-star');
                            } else {
                                $(this).removeClass('color selected-star');
                            }
                        });

                        $('.vote-count').text(data.count);
                    }
                });
            } else {
                alert("Vui lòng đăng nhập để đánh giá")
            }
        });
    });
</script>
@endsection
@section('js_cmt')
<script>
    if (screen.width <= 736) {
        document.getElementById("viewport").setAttribute("content", "width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no");
    }
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(".response_cmt").submit(function() {
            var checkLogin = "{{ Auth::Check() }}";
            if (checkLogin) {
                var form = $(this);
                var textArea = form.find(".text-area");
                var message = textArea.find("#message").val();
                var id_blog = textArea.data('id_blog');
                var id_user = textArea.data('id_user');
                var name = textArea.data('name');
                var avt = textArea.data('avt');
                var level = form.find('input[name="level"]').val() || 0;
                var parent_id = form.find('input[name="parent_id"]').val();

                $.ajax({
                    type: 'POST',
                    url: '{{ url("/blog/cmt/ajax") }}',
                    data: {
                        message: message,
                        id_blog: id_blog,
                        id_user: id_user,
                        name: name,
                        avt: avt,
                        level: level,
                        parent_id: parent_id
                    },
                    success: function(data) {
                        alert(data.message);
                        let createdAt = new Date(data.created_at);
                        let time = createdAt.toLocaleTimeString();
                        let date = createdAt.toLocaleDateString();

                        let html = `
                            <li class="media ${data.level > 0 ? 'second-media' : ''}">
                                <a class="pull-left" href="#">
                                    <img class="media-object" src="/upload/user/avatar/${data.avatar}" alt="">
                                </a>
                                <div class="media-body">
                                    <ul class="sinlge-post-meta">
                                        <li><i class="fa fa-user"></i> ${data.name}</li>
                                        <li><i class="fa fa-clock-o"></i> ${time}</li>
                                        <li><i class="fa fa-calendar"></i> ${date}</li>
                                    </ul>
                                    <p>${data.cmt}</p>
                                    <a href="#" class="btn btn-primary btn-reply" 
                                        data-comment-id="${data.id}">
                                        <i class="fa fa-reply"></i>Reply
                                    </a>
                                </div>
                            </li>
                        `;

                        if (data.level > 0 && parent_id) {

                            $(`#comment-${parent_id}`).after(html);
                        } else {

                            $(".media-list").append(html);
                        }

                        form.find("#message").val("");
                        $("#reply-box").hide();
                    }
                });

            } else {
                alert("Vui lòng đăng nhập để đánh giá")
            }

        });

       $(document).on('click', '.btn-reply', function(e) {
            e.preventDefault();
            var checkLogin = "{{ Auth::check() }}";

            if (!checkLogin) {
                alert("Vui lòng đăng nhập để trả lời bình luận");
                return;
            }

            var parent_id = $(this).data('comment-id');
            var targetComment = $(this).closest("li.media");
            var replyBox = $('#reply-box');
            var currentTarget = targetComment.find('.media-body');

            // Nếu đã mở tại comment này rồi => ẩn đi (toggle)
            if (currentTarget.attr('data-active-reply') === 'true') {
                currentTarget.removeAttr('data-active-reply');
                replyBox.hide();
                return;
            }

            // Ẩn form ở chỗ khác nếu đang mở
            $('[data-active-reply="true"]').removeAttr('data-active-reply');
            replyBox.hide();

            // Gán vào comment mới
            replyBox.detach().appendTo(currentTarget);
            currentTarget.attr('data-active-reply', 'true');

            // Reset form
            $("#reply-box .parent_id").val(parent_id);
            var parentLevel = parseInt(targetComment.data('level')) || 0;
            $("#reply-box #level").val(parentLevel + 1);
            $("#reply-box #message").val("");

            replyBox.show();
        });

    });
</script>
@endsection