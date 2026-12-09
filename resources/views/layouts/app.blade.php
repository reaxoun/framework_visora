<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'VISORA') | Creative Services</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .dashboard-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1.5rem;
            width: 100%;
            max-width: 90rem;
            margin-inline: auto;
            padding: 1.5rem 1rem;
            align-items: start;
        }
        .dashboard-main {
            min-width: 0;
            width: 100%;
        }

        /* Responsive Collapsible Pill Sidebar (VISORA Navy #172554 + Pink #f9a8d4) */
        .visora-sidebar {
            position: relative;
            background: linear-gradient(180deg, #172554 0%, #0f1b3d 100%);
            border-radius: 1.25rem;
            padding: 0.85rem 0.75rem;
            color: #ffffff;
            box-shadow: 0 18px 36px -12px rgba(23, 37, 84, 0.42);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: width 0.35s cubic-bezier(0.4, 0, 0.2, 1), padding 0.35s ease;
            width: 100%;
            z-index: 30;
        }

        .visora-sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 2.75rem;
            padding-inline: 0.25rem;
        }

        .visora-sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            overflow: hidden;
            white-space: nowrap;
            transition: opacity 0.25s ease, width 0.3s ease;
        }

        .visora-sidebar-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.6rem;
            height: 2.6rem;
            border-radius: 0.85rem;
            color: #f8fafc;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            cursor: pointer;
            flex-shrink: 0;
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        .visora-sidebar-toggle:hover {
            background: rgba(249, 168, 212, 0.18);
            color: #f9a8d4;
        }

        .visora-sidebar-list {
            list-style: none;
            margin: 0.85rem 0 0;
            padding: 0.75rem 0 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        .visora-sidebar-item {
            position: relative;
        }

        .visora-sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            height: 2.9rem;
            padding-inline: 0.7rem;
            border-radius: 0.9rem;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            border: 1px solid transparent;
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
            overflow: hidden;
        }

        .visora-sidebar-link:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #ffffff;
        }

        .visora-sidebar-link.is-active {
            background: rgba(249, 168, 212, 0.16);
            border-color: rgba(249, 168, 212, 0.38);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .visora-sidebar-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.5rem;
            height: 1.5rem;
            flex-shrink: 0;
            color: #e2e8f0;
            transition: color 0.2s ease, transform 0.2s ease;
        }
        .visora-sidebar-link:hover .visora-sidebar-icon,
        .visora-sidebar-link.is-active .visora-sidebar-icon {
            color: #f9a8d4;
        }

        .visora-links-name {
            color: inherit;
            font-size: 0.92rem;
            white-space: nowrap;
            opacity: 1;
            transition: opacity 0.28s ease;
        }

        .visora-active-dot {
            margin-left: auto;
            width: 0.42rem;
            height: 0.42rem;
            border-radius: 9999px;
            background: #f9a8d4;
            box-shadow: 0 0 8px rgba(249, 168, 212, 0.85);
            flex-shrink: 0;
            transition: opacity 0.2s ease;
        }

        .visora-tooltip {
            display: none;
        }

        /* Mobile collapsible menu (< 800px) */
        @media (max-width: 799px) {
            .visora-sidebar:not(.is-open) .visora-sidebar-list {
                display: none;
            }
        }

        /* Desktop floating pill collapse / expand (>= 800px) */
        @media (min-width: 800px) {
            .dashboard-shell {
                grid-template-columns: auto minmax(0, 1fr);
                padding: 2rem 1.5rem;
            }
            .visora-sidebar {
                position: sticky;
                top: 1.5rem;
                width: 4.65rem; /* Slim icon pill when collapsed */
                padding: 0.95rem 0.75rem;
            }
            .visora-sidebar.is-open {
                width: 15.5rem; /* Expanded menu card */
                padding: 1rem 0.95rem;
            }

            .visora-sidebar:not(.is-open) .visora-sidebar-header {
                justify-content: center;
                padding-inline: 0;
            }
            .visora-sidebar:not(.is-open) .visora-sidebar-brand {
                opacity: 0;
                width: 0;
                pointer-events: none;
                position: absolute;
            }
            .visora-sidebar:not(.is-open) .visora-sidebar-link {
                justify-content: center;
                padding-inline: 0;
                gap: 0;
            }
            .visora-sidebar:not(.is-open) .visora-links-name,
            .visora-sidebar:not(.is-open) .visora-active-dot {
                opacity: 0;
                width: 0;
                pointer-events: none;
                position: absolute;
            }

            /* Floating tooltip on hover when collapsed */
            .visora-sidebar:not(.is-open) .visora-tooltip {
                display: block;
                position: absolute;
                left: calc(100% + 0.85rem);
                top: 50%;
                transform: translateY(-50%) translateX(-6px);
                background: #172554;
                color: #ffffff;
                border: 1px solid rgba(249, 168, 212, 0.35);
                padding: 0.4rem 0.75rem;
                border-radius: 0.6rem;
                font-size: 0.78rem;
                font-weight: 600;
                white-space: nowrap;
                box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.35);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.2s ease, transform 0.2s ease;
                z-index: 50;
            }
            .visora-sidebar:not(.is-open) .visora-sidebar-item:hover .visora-tooltip {
                opacity: 1;
                transform: translateY(-50%) translateX(0);
            }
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
