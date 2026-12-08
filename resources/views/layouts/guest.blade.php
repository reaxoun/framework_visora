<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'VISORA') }} - Jasa Video Editing & Desain Grafis</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col bg-slate-50 font-sans text-slate-800 antialiased">
        @include('partials.navbar')

        <main class="flex-1 flex items-center justify-center px-4 py-12">
            <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
                {{ $slot }}
            </div>
        </main>

        <footer class="bg-slate-900 text-slate-300 text-sm py-6">
            <div class="max-w-6xl mx-auto px-4 text-center">
                &copy; {{ date('Y') }} VISORA. Platform Pemesanan Jasa Video Editing & Desain Grafis.
            </div>
        </footer>
    </body>
</html>
