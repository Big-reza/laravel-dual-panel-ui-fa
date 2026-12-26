<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'پنل کاربری')</title>

<link rel="stylesheet" href="{{ asset('assets_front_end/fonts/fonts.css') }}">

<!-- Shared users panel styles -->
<link rel="stylesheet" href="{{ asset('assets_back_end/assets_panel_users/css/user_panel.css') }}?v={{ @filemtime(public_path('assets_back_end/assets_panel_users/css/user_panel.css')) }}">

<!-- Page specific styles -->
@stack('styles')
