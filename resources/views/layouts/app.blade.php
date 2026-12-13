<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sarris Perabot')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@include('layouts.partials.navbar')
<main class="container site-main py-4 py-lg-5">@yield('content')</main>
<footer class="site-footer py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <span><strong class="text-dark">Sarris Perabot</strong> <span class="ms-1">Perabot rumah untuk ruang yang lebih nyaman.</span></span>
        <span>&copy; {{ date('Y') }} Sarris Perabot</span>
    </div>
</footer>
</body>
</html>
