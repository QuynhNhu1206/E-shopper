<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('Admin/images/favicon.png') }}">
    <title>Nice admin Template - The Ultimate Multipurpose admin template</title>
    <!-- Custom CSS -->
    <link href="{{ asset('Admin/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('Admin/libs/chartist/dist/chartist.min.css')}}" rel="stylesheet">
</head>

<body>
    
    <div id="main-wrapper" data-navbarbg="skin6" data-theme="light" data-layout="vertical" data-sidebartype="full" data-boxed-layout="full">
        @include('Admin.layouts.header')
        @include('Admin.layouts.left-sidebar')
        <div class="page-wrapper">
            
       

            @yield('content')
        </div>
        @include('Admin.layouts.footer')
    </div>

    
    <script src="{{ asset('Admin/libs/jquery/dist/jquery.min.js')}}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('Admin/libs/popper.js/dist/umd/popper.min.js')}}"></script>
    <script src="{{ asset('Admin/libs/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{ asset('Admin/extra-libs/sparkline/sparkline.js')}}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('Admin/js/waves.js')}}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('Admin/js/sidebarmenu.js')}}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('Admin/js/custom.min.js')}}"></script>
    <script src="{{ asset('Admin/libs/chartist/dist/chartist.min.js')}}"></script>
    <script src="{{ asset('Admin/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js')}}"></script>
    <script src="{{ asset('Admin/js/pages/dashboards/dashboard1.js')}}"></script>
    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
    <script >CKEDITOR.replace('content');</script>
</body>

</html>