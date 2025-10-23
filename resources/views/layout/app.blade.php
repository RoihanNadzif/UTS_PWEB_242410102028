<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GYM ASLI REAL')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-cover bg-center min-h-screen flex flex-col text-white"
      style="background-image: url('{{ asset('asset/bglayout.png') }}')">
    <x-navbar />
    <main class="flex grow p-6">@yield('content')</main>
    <x-footer />
</body>
</html>
