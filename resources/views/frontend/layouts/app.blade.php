

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>Document</title>
    <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/font-awesome.min.css')}}" rel="stylesheet">
    <link href="{{ asset('frontend/css/prettyPhoto.css')}}" rel="stylesheet">
    <link href="{{ asset('frontend/css/price-range.css')}}" rel="stylesheet">
    <link href="{{ asset('frontend/css/animate.css')}}" rel="stylesheet">
	<link href="{{ asset('frontend/css/main.css')}}" rel="stylesheet">
	<link href="{{ asset('frontend/css/responsive.css')}}" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/rate.css')}}">

    <script>

    </script>
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->
    <link rel="shortcut icon" href="images/ico/favicon.ico">
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="{{ asset('frontend/images/ico/apple-touch-icon-144-precomposed.png')}}">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="{{ asset('frontend/images/ico/apple-touch-icon-114-precomposed.png')}}">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="{{ asset('frontend/images/ico/apple-touch-icon-72-precomposed.png')}}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('frontend/images/ico/apple-touch-icon-57-precomposed.png')}}">


</head>
<body>
     @include('frontend.layouts.header')

    @if (!request()->is('frontend/account*'))
        @include('frontend.layouts.slide')
    @endif
    <section>
    <div class="container">
    <div class="row">

            @if (request()->is('frontend/account*'))
                @include('frontend.layouts.menu-account')
            @elseif (request()->is('frontend/cart*'))
            @elseif (request()->is('frontend/checkout*'))
            @else

                @include('frontend.layouts.menu-left')
            @endif

            <div class="col-sm-9 padding-right">
                @yield('content')
            </div>
        </div>
    </div>
    </section>
    @include('frontend.layouts.footer');

    <script src="{{ asset('frontend/js/jquery.js')}}"></script>
	<script src="{{ asset('frontend/js/bootstrap.min.js')}}"></script>
	<script src="{{ asset('frontend/js/jquery.scrollUp.min.js')}}"></script>
    <script>
        var filterPriceUrl = "{{ route('frontend.filter.price') }}";
    </script>
	<script src="{{ asset('frontend/js/price-range.js')}}"></script>
    <script src="{{ asset('frontend/js/jquery.prettyPhoto.js')}}"></script>
    <script>
        var urlGetCountCart = "{{ url('frontend/get-count-cart') }}";
    </script>


    <script src="{{ asset('frontend/js/main.js')}}"></script>

    @yield('js_rate')
    @yield('js_cmt')
    @yield('js_product')
    @yield('js_product-detail')
    @yield('js_main')
     @yield('js_ajax_handle_cart')
</body>
</html>
