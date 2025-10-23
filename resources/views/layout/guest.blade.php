<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-cover bg-center min-h-screen flex items-center justify-center text-white"
      style="background-image: url('{{ asset('asset/bg.png') }}')">
    @yield('content')
</body>
</html>
