@php
    $role = auth()->user()->role;
    $items = match ($role) {
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'dashboard.admin', 'active' => 'dashboard.admin'],
            ['label' => 'Kategori Layanan', 'route' => 'kategori-layanan.index', 'active' => 'kategori-layanan.*'],
            ['label' => 'Paket Layanan', 'route' => 'paket-layanan.index', 'active' => 'paket-layanan.*'],
            ['label' => 'Add-on Layanan', 'route' => 'addon-layanan.index', 'active' => 'addon-layanan.*'],
            ['label' => 'Penugasan', 'route' => 'penugasan.index', 'active' => 'penugasan.*'],
        ],
        'eksekutor' => [
            ['label' => 'Dashboard', 'route' => 'dashboard.eksekutor', 'active' => 'dashboard.eksekutor'],
            ['label' => 'Penerimaan Pesanan', 'route' => 'penerimaan-pesanan.index', 'active' => 'penerimaan-pesanan.*'],
            ['label' => 'Pengerjaan & Progres', 'route' => 'pengerjaan-pesanan.index', 'active' => 'pengerjaan-pesanan.*'],
            ['label' => 'Hasil Pekerjaan', 'route' => 'hasil-pekerjaan.index', 'active' => 'hasil-pekerjaan.*'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'dashboard.user', 'active' => 'dashboard.user'],
            ['label' => 'Pesan Layanan', 'route' => 'katalog-layanan', 'active' => 'katalog-layanan'],
        ],
    };
@endphp

<aside class="dashboard-sidebar rounded-2xl border border-slate-200 bg-white p-3 shadow-sm md:p-4">
    <div class="mb-4 flex items-center gap-3 border-b border-slate-100 px-2 pb-4 md:mb-5">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#172554] text-lg font-black text-white shadow-sm">
            V<span class="text-pink-300">.</span>
        </div>
        <div class="min-w-0">
            <p class="text-sm font-extrabold tracking-wide text-[#172554]">VISORA</p>
            <p class="mt-0.5 truncate text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">{{ ucfirst($role) }} area</p>
        </div>
        <span class="dashboard-sidebar-hint ml-auto shrink-0 text-[10px] font-medium text-slate-400">Geser →</span>
    </div>
    <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Navigasi</p>
    <nav aria-label="Navigasi dashboard" class="dashboard-sidebar-nav">
        @foreach ($items as $item)
            @php
                $active = request()->routeIs($item['active']);
                $icon = match ($item['route']) {
                    'dashboard.admin', 'dashboard.user', 'dashboard.eksekutor' => 'dashboard',
                    'kategori-layanan.index' => 'category',
                    'paket-layanan.index' => 'package',
                    'addon-layanan.index' => 'addon',
                    'penugasan.index' => 'assign',
                    'penerimaan-pesanan.index' => 'check',
                    'pengerjaan-pesanan.index' => 'work',
                    'hasil-pekerjaan.index' => 'upload',
                    default => 'catalog',
                };
            @endphp
            <a href="{{ route($item['route']) }}"
               @if ($active) aria-current="page" @endif
               class="dashboard-sidebar-link group flex items-center gap-3 rounded-xl border px-3.5 py-3 text-sm font-semibold transition-colors duration-150 {{ $active ? 'border-[#172554] bg-[#172554] text-white shadow-sm' : 'border-transparent text-slate-600 hover:border-pink-100 hover:bg-pink-50/70 hover:text-[#172554]' }}">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $active ? 'bg-white/10 text-pink-300' : 'bg-slate-100 text-slate-500 group-hover:bg-pink-100 group-hover:text-pink-600' }}">
                    <svg viewBox="0 0 20 20" fill="none" class="h-4 w-4" aria-hidden="true">
                        @if ($icon === 'dashboard')
                            <path d="M3.25 3.25h5.5v5.5h-5.5zM11.25 3.25h5.5v4h-5.5zM11.25 9.75h5.5v7h-5.5zM3.25 10.75h5.5v6h-5.5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        @elseif ($icon === 'category')
                            <path d="M3.5 4h5v5h-5zM11.5 4h5v5h-5zM3.5 12h5v4h-5zM11.5 12h5v4h-5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        @elseif ($icon === 'package')
                            <path d="m10 2.75 6.5 3.5v7.5L10 17.25l-6.5-3.5v-7.5L10 2.75Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m3.75 6.5 6.25 3.4 6.25-3.4M10 10v7" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        @elseif ($icon === 'addon')
                            <path d="M10 3v14M3 10h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        @elseif ($icon === 'assign')
                            <path d="M6 3.5h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-10a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.5"/><path d="M7 7h6M7 10h6M7 13h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        @elseif ($icon === 'check')
                            <circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.5"/><path d="m6.75 10 2.1 2.1 4.4-4.4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        @elseif ($icon === 'work')
                            <path d="M6.5 6V4.75A1.75 1.75 0 0 1 8.25 3h3.5a1.75 1.75 0 0 1 1.75 1.75V6M3.5 7h13v8.25A1.75 1.75 0 0 1 14.75 17h-9.5A1.75 1.75 0 0 1 3.5 15.25V7Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M3.75 10.25h12.5M8 10v1.5h4v-1.5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        @elseif ($icon === 'upload')
                            <path d="M10 12V3.5m0 0L6.75 6.75M10 3.5l3.25 3.25M4 11.5v4A1.5 1.5 0 0 0 5.5 17h9a1.5 1.5 0 0 0 1.5-1.5v-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        @else
                            <path d="M3.5 5.25h13M3.5 10h13M3.5 14.75h8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        @endif
                    </svg>
                </span>
                {{ $item['label'] }}
                @if ($active)
                    <span class="ml-auto h-1.5 w-1.5 rounded-full bg-pink-300"></span>
                @endif
            </a>
        @endforeach
    </nav>
</aside>
