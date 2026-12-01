<!DOCTYPE html>
<html lang="id">

@include('admin.layouts.head')

<body>
    <!-- Preloader start -->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!-- Preloader end -->

    <!-- Main wrapper start -->
    <div id="main-wrapper">

        @include('admin.layouts.header')

        @include('admin.layouts.sidebar')

        <!-- Content body start -->
        <div class="content-body">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
        <!-- Content body end -->

        @include('admin.layouts.footer')

    </div>
    <!-- Main wrapper end -->

    @include('admin.layouts.script')
</body>
</html>