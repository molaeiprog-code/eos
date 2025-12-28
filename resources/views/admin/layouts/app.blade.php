<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | پنل مدیریت</title>

    <!-- Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/vazirmatn@33.003/font.css" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/admin/main.css') }}">
    @stack('styles')

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="admin-panel">
<!-- Sidebar -->
@include('admin.layouts.partials.sidebar')

<!-- Main Content -->
<div class="main-content">
    <!-- Header -->
    @include('admin.layouts.partials.header')

    <!-- Page Content -->
    <main class="content-wrapper">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('admin.layouts.partials.footer')
</div>

<!-- Scripts -->
<script src="{{ asset('js/admin/app.js') }}"></script>
@stack('scripts')
</body>
</html>
