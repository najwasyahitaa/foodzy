<!DOCTYPE html>
<html lang="id">

@include('admin.layouts.head')

<body>
    <!-- Preloader start (Sego) -->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!-- Preloader end -->

    <!-- Main wrapper start (Sego) -->
    <div id="main-wrapper">

        @include('admin.layouts.header')

        @include('admin.layouts.sidebar')

        <!-- Content body start (Sego) -->
        <div class="content-body">
            @if(session('success'))
                <div class="container-fluid pt-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
        <!-- Content body end -->

        @include('admin.layouts.footer')

    </div>
    <!-- Main wrapper end -->

    @include('admin.layouts.script')
</body>
</html>
