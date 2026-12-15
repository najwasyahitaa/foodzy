<!DOCTYPE html>
<html lang="id" class="{{ request()->routeIs('login') ? 'h-100' : '' }}">
<head>
    @include('landing.layouts.head')
</head>
<body class="{{ request()->routeIs('login') ? 'h-100' : '' }}">
    @if (!request()->routeIs('login'))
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
        @if (request()->routeIs('home'))
            @include('landing.layouts.header-home')
        @else
            @include('landing.layouts.header')
        @endif
    @endif
    @yield('content')
    @if (!request()->routeIs('login'))
        <!-- Footer -->
        @include('landing.layouts.footer')
    @endif
    @include('landing.layouts.script')
</body>
</html>
