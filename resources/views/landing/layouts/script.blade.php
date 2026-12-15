<script src="{{ asset('assets/landing/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/landing/js/viewport.jquery.js') }}"></script>
<script src="{{ asset('assets/landing/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/landing/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('assets/landing/js/jquery.waypoints.js') }}"></script>
<script src="{{ asset('assets/landing/js/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('assets/landing/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/landing/js/jquery.meanmenu.min.js') }}"></script>
<script src="{{ asset('assets/landing/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/landing/js/wow.min.js') }}"></script>
<script src="{{ asset('assets/landing/js/main.js') }}"></script>
@if (request()->routeIs('login', 'register'))
    <script src="{{ asset('assets/admin/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/deznav-init.js') }}"></script>
@endif