<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BNI PLC ProjectTrack') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/jetstream-utilities.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/projecttrack.css') }}" rel="stylesheet">
    @livewireStyles
</head>
<body class="auth-body">
    <div class="auth-page">
        <div class="auth-brand"><span class="brand-mark">BNI</span><div><strong>ProjectTrack</strong><small>Bangladesh National Insurance PLC</small></div></div>
        <div class="auth-card-wrap">{{ $slot }}</div>
        <div class="auth-footer">Authorized personnel only <span>•</span> Secure corporate access</div>
    </div>
    @livewireScripts
</body>
</html>
