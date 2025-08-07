@foreach($cmts as $cmt)
@php
$parts = explode(' ', $cmt->created_at);
@endphp
<li class="media {{ $cmt->level > 0 ? 'second-media' : '' }}" id="comment-{{ $cmt->id }}" data-level="{{ $cmt->level }}">
    <a class="pull-left" href="#">
        <img class="media-object" src="{{ asset('upload/user/avatar/'.$cmt->avatar) }}" alt="">
    </a>
    <div class="media-body">
        <ul class="sinlge-post-meta">
            <li><i class="fa fa-user"></i> {{ $cmt->name }}</li>
            <li><i class="fa fa-clock-o"></i> {{ $parts[1] }}</li>
            <li><i class="fa fa-calendar"></i> {{ $parts[0] }}</li>
        </ul>
        <p>{{ $cmt->cmt }}</p>
        <a href="#" class="btn btn-primary btn-reply" data-comment-id="{{ $cmt->id }}">
            <i class="fa fa-reply"></i>Reply
        </a>
        <div class="replay-box" id="reply-box" style="display: none;">
            <div class="row">
                <div class="col-sm-12">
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
                            <input type="hidden" name="level" id="level" value="">
                            <input type="hidden" name="parent_id" class="parent_id" value="">
                            <button class="btn btn-primary" type="submit">post comment</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        {{-- Hiển thị reply nếu có --}}
       
    </div>
</li>

@if($cmt->children->count())
<li class="media second-media">
        <ul class="media-list">
            @include('frontend/blog/cmt', ['cmts' => $cmt->children])
        </ul>
        </li>
@endif

@endforeach
