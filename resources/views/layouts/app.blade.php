<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Hitung</title>
    @vite('resources/css/app.css') {{-- kalau pakai Laravel + Vite --}}
</head>
<body class="bg-gray-100">
    <div class="container mx-auto mt-10">
        @yield('content')
    </div>
</body>
</html>
