<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Saya</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-800 scroll-smooth">

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Konten Halaman --}}
    <main class="pt-16">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

</body>
</html>
