<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="Ananta Mahardika Rachmat — Backend Developer & AI Integration Engineer. Building modern web apps and AI-powered automation systems.">
    <meta name="theme-color" content="#02261a">

    <title>{{ $profile['call_name'] }} · {{ $profile['role'] }}</title>

    {{-- Preconnects --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Favicon (simple SVG with serpent green) --}}
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22 fill=%22%231a8a52%22>A</text></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="noise-overlay antialiased">

    {{-- Background ambient effects --}}
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 bg-grid opacity-30"></div>
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-radial-glow rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-radial-glow rounded-full blur-3xl opacity-30"></div>
    </div>

    <div class="relative z-10">
        @include('sections.navbar')

        <main>
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        @include('sections.footer')
    </div>

</body>
</html>
