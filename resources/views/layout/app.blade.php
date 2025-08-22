
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Rekan Kinerja Abadi</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('image/image.png') }}" type="image/png">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="node_modules/simplebar/dist/simplebar.css" />
<script src="node_modules/simplebar/dist/simplebar.min.js"></script>

    <!-- Base URL untuk JS fetch -->
    <meta name="base-url" content="{{ url('') }}">

    <!-- Vite CSS -->
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100">

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Konten --}}
    <main class="pt-16">
        @yield('content')

    </main>

    {{-- JS di akhir body biar lebih cepat --}}
    @vite(['resources/js/app.js'])
    @vite(['resources/js/navbar.js'])
     @vite(['resources/js/map.js'])

</body>
</html>
