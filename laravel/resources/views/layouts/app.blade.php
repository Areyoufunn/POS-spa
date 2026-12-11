<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS Atmosphere')</title>
    
    <!-- Vite: Memanggil CSS dan JS Lokal (Hasil Build) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @stack('styles')
</head>
<body class="h-screen w-full overflow-hidden bg-[#F8FAFC] text-slate-800 antialiased selection:bg-blue-500 selection:text-white flex flex-col">

    @yield('content')

    @stack('scripts')
</body>
</html>