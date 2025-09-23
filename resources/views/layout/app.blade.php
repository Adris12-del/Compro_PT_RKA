<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user" content='@json(auth()->check()
            ? auth()->user()->only(['id', 'name', 'role_id'])
            : null)'>

    <title>PT. Rekan Kinerja Abadi</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('image/image.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="node_modules/simplebar/dist/simplebar.css" />
    <script src="node_modules/simplebar/dist/simplebar.min.js"></script>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=e0b23db48be5c0d4772a62a3c0cb8de135f6488088535630d55ddbcc14f36f83&libraries=places">
    </script>

    <!-- Base URL untuk JS fetch -->
    <meta name="base-url" content="{{ url('') }}">

    <!-- Vite CSS -->
    @vite(['resources/css/app.css'])
</head>
<x-forum-widget />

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
    @vite(['resources/js/forum.js'])

</body>

</html>
