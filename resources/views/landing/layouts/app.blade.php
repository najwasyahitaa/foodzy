<!DOCTYPE html>
<html lang="id">

@include('landing.layouts.head')

<body>

    @include('landing.layouts.header')

    @yield('content')

    @include('landing.layouts.footer')

    @include('landing.layouts.script')

</body>
</html>