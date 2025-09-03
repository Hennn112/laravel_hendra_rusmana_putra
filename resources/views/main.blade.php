<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('pages') - FDTest</title>
    @include('include.link')
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    @include('include.navigation')
    <div class="body-wrapper">
        @include('include.header')
        <div class="container-fluid">
            @yield('content-change-pass')
            <div class="row">
                @yield('content')
            </div>
            <div class="py-6 px-6 text-center">
                <p class="mb-0 fs-4">© 2025 Hendra Rusmana Putra. All rights reserved.</p>
            </div>
        </div>
    </div>
    @include('include.script')
</body>

</html>
