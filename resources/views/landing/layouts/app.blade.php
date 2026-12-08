<!doctype html>
<html lang="id">
    <head>
        @include('landing.layouts.head')
    </head>
    <body>

        <!-- preloader -->
        <div id="preloder">
            <div class="loader"></div>
        </div>
        <!-- preloader-end -->

        <!-- header-area -->
        @include('landing.layouts.header')
        <!-- header-area-end -->


        <!-- main-area -->
        @yield('content')
        <!-- main-area-end -->


        <!-- footer-area -->
        @include('landing.layouts.footer')
        <!-- footer-area-end -->


        <!-- JS here -->
        @include('landing.layouts.script')
    </body>
</html>



