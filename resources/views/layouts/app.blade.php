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
