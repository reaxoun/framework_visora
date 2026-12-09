
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'VISORA') | Creative Services</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .dashboard-shell { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; width: 100%; max-width: 90rem; margin-inline: auto; padding: 1.5rem 1rem; }
        .dashboard-main { min-width: 0; width: 100%; }
        .dashboard-sidebar { min-width: 0; }
        .dashboard-sidebar-nav { display: flex; gap: .5rem; overflow-x: auto; padding-bottom: .25rem; }
        .dashboard-sidebar-link { flex: 0 0 auto; white-space: nowrap; }
        .dashboard-sidebar-hint { display: inline; }
        @media (min-width: 800px) {
            .dashboard-shell { grid-template-columns: 15rem minmax(0, 1fr); padding: 2rem 1.5rem; }
            .dashboard-sidebar { position: sticky; top: 1.5rem; }
            .dashboard-sidebar-nav { flex-direction: column; overflow: visible; padding-bottom: 0; }
            .dashboard-sidebar-link { width: 100%; white-space: normal; }
            .dashboard-sidebar-hint { display: none; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

    @include('partials.navbar')

    <main class="min-h-[80vh]">
        @if ($errors->any())
            <div class="max-w-7xl mx-auto px-5 pt-4">
                <div class="rounded-xl bg-red-100 text-red-700 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-5 pt-4">
                <div class="rounded-xl bg-green-100 text-green-700 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-5 pt-4">
                <div class="rounded-xl bg-red-100 text-red-700 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-[#172554] text-white mt-12 py-5">
        <div class="max-w-7xl mx-auto px-5 text-center text-sm text-slate-300">
            &copy; {{ date('Y') }} VISORA. Creative Services Platform.
        </div>
    </footer>

</body>
</html>
