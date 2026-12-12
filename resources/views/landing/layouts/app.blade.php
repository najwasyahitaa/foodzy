<!DOCTYPE html>
<html lang="id">

<head>
    @include('landing.layouts.head')
</head>

<body>

    <!-- Preloader -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner"></div>
            <div class="txt-loading">
                <span data-text-preloader="F" class="letters-loading">F</span>
                <span data-text-preloader="O" class="letters-loading">O</span>
                <span data-text-preloader="O" class="letters-loading">O</span>
                <span data-text-preloader="D" class="letters-loading">D</span>
                <span data-text-preloader="Z" class="letters-loading">Z</span>
                <span data-text-preloader="Y" class="letters-loading">Y</span>
            </div>
            <p class="text-center">Loading</p>
        </div>
    </div>

    <!-- Header -->
    @if (request()->routeIs('home'))
        @include('landing.layouts.header-home')
    @else
        @include('landing.layouts.header')
    @endif

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    @include('landing.layouts.footer')

    <!-- JavaScript -->
    @include('landing.layouts.script')

</body>
</html>
