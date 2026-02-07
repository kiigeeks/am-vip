<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('adminlte/dist/assets/img/favicon.png') }}">

    <title>Asset Management - @yield('title')</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

    @include('admin.includes.styles')
    
    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary {{ Auth::user()->role == 'admin' ? 'admin-role' : '' }}">
    <div class="app-wrapper">
        @include('admin.includes.navbar')
        @include('admin.includes.sidebar')

        <main class="app-main">
            @yield('container')
        </main>
        @include('admin.includes.footer')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')
    @include('admin.includes.scripts')
    @stack('addon-script')
</body>
</html>