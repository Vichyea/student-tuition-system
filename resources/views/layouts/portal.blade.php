<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('page_title', 'Dashboard') | {{ config('app.name') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="portal-body">
@php
    $portal = trim($__env->yieldContent('portal', 'admin'));
@endphp
<div class="portal-shell">
    @include('partials.sidebar', ['portal' => $portal])

    <main class="portal-workspace">
        <header class="portal-header">
            <div class="breadcrumb-bar">
                <span>{{ $portal === 'admin' ? 'Admin Portal' : 'Student Portal' }}</span>
                <i class="bi bi-chevron-right"></i>
                <i class="bi bi-file-earmark-text"></i>
                <strong>@yield('page_title', 'Dashboard')</strong>
            </div>
            <div class="page-title-block">
                <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
                <p class="page-subtitle">@yield('subtitle')</p>
            </div>
        </header>

        <div class="portal-content">
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
