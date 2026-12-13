<link rel="stylesheet" href="{{ asset('assets-admin/css/site-layout.css') }}">
<link rel="stylesheet" href="{{ asset('assets-admin/css/customer-account-menu.css') }}">
<link rel="stylesheet" href="{{ asset('assets-admin/css/tahuyr-theme.css') }}?v={{ filemtime(public_path('assets-admin/css/tahuyr-theme.css')) }}">
@if (request()->routeIs('products.*', 'transactions.*', 'cart.*', 'profile.*'))
    <script src="{{ asset('assets-admin/js/customer-scroll-reveal.js') }}?v={{ filemtime(public_path('assets-admin/js/customer-scroll-reveal.js')) }}" defer></script>
@endif
