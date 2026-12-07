@hasSection('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'VISORA') - Jasa Video Editing & Desain Grafis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800">

    @include('partials.navbar')

    <main class="flex-1">
        @if (session('success'))
            <div class="max-w-6xl mx-auto mt-4 px-4">
                <div class="rounded-lg bg-green-100 text-green-800 px-4 py-3">{{ session('success') }}</div>
            </div>
        @endif
        @if (session('error'))
            <div class="max-w-6xl mx-auto mt-4 px-4">
                <div class="rounded-lg bg-red-100 text-red-800 px-4 py-3">{{ session('error') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-300 text-sm py-6 mt-12">
        <div class="max-w-6xl mx-auto px-4 text-center">
            &copy; {{ date('Y') }} VISORA. Platform Pemesanan Jasa Video Editing & Desain Grafis.
        </div>
    </footer>

</body>
</html>
@else
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
@endif
