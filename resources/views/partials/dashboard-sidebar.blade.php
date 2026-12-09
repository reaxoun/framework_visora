@php
    $role = auth()->user()?->role ?? 'user';
    $items = match ($role) {
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'dashboard.admin', 'active' => 'dashboard.admin', 'icon' => 'dashboard'],
            ['label' => 'Kategori Layanan', 'route' => 'kategori-layanan.index', 'active' => 'kategori-layanan.*', 'icon' => 'category'],
            ['label' => 'Paket Layanan', 'route' => 'paket-layanan.index', 'active' => 'paket-layanan.*', 'icon' => 'package'],
            ['label' => 'Add-on Layanan', 'route' => 'addon-layanan.index', 'active' => 'addon-layanan.*', 'icon' => 'addon'],
            ['label' => 'Penugasan', 'route' => 'penugasan.index', 'active' => 'penugasan.*', 'icon' => 'assign'],
        ],
        'eksekutor' => [
            ['label' => 'Dashboard', 'route' => 'dashboard.eksekutor', 'active' => 'dashboard.eksekutor', 'icon' => 'dashboard'],
            ['label' => 'Penerimaan Pesanan', 'route' => 'penerimaan-pesanan.index', 'active' => 'penerimaan-pesanan.*', 'icon' => 'check'],
            ['label' => 'Pengerjaan & Progres', 'route' => 'pengerjaan-pesanan.index', 'active' => 'pengerjaan-pesanan.*', 'icon' => 'work'],
            ['label' => 'Hasil Pekerjaan', 'route' => 'hasil-pekerjaan.index', 'active' => 'hasil-pekerjaan.*', 'icon' => 'upload'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'dashboard.user', 'active' => 'dashboard.user', 'icon' => 'dashboard'],
            ['label' => 'Pesan Layanan', 'route' => 'katalog-layanan', 'active' => 'katalog-layanan', 'icon' => 'catalog'],
        ],
    };
@endphp

<aside id="visora-sidebar" class="visora-sidebar is-open" aria-label="Menu samping">
    <div class="visora-sidebar-header">
        <div class="visora-sidebar-brand">
            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-pink-300">
                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" aria-hidden="true">
                    <path d="M12 3 4 7.5v9L12 21l8-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M4 7.5 12 12l8-4.5M12 12v9" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                </svg>
            </span>
            <div class="leading-tight">
                <span class="block text-base font-bold tracking-wide text-white">Menu</span>
                <span class="block text-[10px] font-semibold uppercase tracking-widest text-pink-300">{{ $role }} area</span>
            </div>
        </div>

        <button type="button"
                id="visora-sidebar-btn"
                class="visora-sidebar-toggle"
                title="Buka / Tutup Menu"
                aria-label="Toggle sidebar"
                aria-expanded="true">
            {{-- Ikon saat tertutup: 3 garis penuh (hamburger rata tengah seperti contoh) --}}
            <svg class="icon-menu-closed hidden h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 6.5h16M4 12h16M4 17.5h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            {{-- Ikon saat terbuka: 3 garis bertingkat rata kanan (seperti contoh) --}}
            <svg class="icon-menu-open h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 6.5h16M8 12h12M12 17.5h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
    </div>

    <ul class="visora-sidebar-list" role="navigation" aria-label="Navigasi dashboard">
        @foreach ($items as $item)
            @php
                $active = request()->routeIs($item['active']);
                $icon = $item['icon'];
            @endphp
            <li class="visora-sidebar-item">
                <a href="{{ route($item['route']) }}"
                   @if ($active) aria-current="page" @endif
                   class="visora-sidebar-link {{ $active ? 'is-active' : '' }}">
                    <span class="visora-sidebar-icon">
                        <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5" aria-hidden="true">
                            @if ($icon === 'dashboard')
                                <path d="M3.25 3.25h5.5v5.5h-5.5zM11.25 3.25h5.5v5.5h-5.5zM11.25 11.25h5.5v5.5h-5.5zM3.25 11.25h5.5v5.5h-5.5z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            @elseif ($icon === 'category')
                                <path d="M3.5 4.5h13M3.5 10h13M3.5 15.5h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            @elseif ($icon === 'package')
                                <path d="m10 2.75 6.5 3.5v7.5L10 17.25l-6.5-3.5v-7.5L10 2.75Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                <path d="m3.75 6.5 6.25 3.4 6.25-3.4M10 10v7" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            @elseif ($icon === 'addon')
                                <rect x="3.25" y="3.25" width="13.5" height="13.5" rx="3.25" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M10 6.5v7M6.5 10h7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            @elseif ($icon === 'assign')
                                <path d="M6 3.5h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-10a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M7 7.25h6M7 10.25h6M7 13.25h3.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            @elseif ($icon === 'check')
                                <circle cx="10" cy="10" r="6.75" stroke="currentColor" stroke-width="1.6"/>
                                <path d="m6.75 10 2.1 2.1 4.4-4.4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            @elseif ($icon === 'work')
                                <path d="M6.5 6V4.75A1.75 1.75 0 0 1 8.25 3h3.5a1.75 1.75 0 0 1 1.75 1.75V6M3.25 7h13.5v8A1.75 1.75 0 0 1 15 16.75H5A1.75 1.75 0 0 1 3.25 15V7Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                <path d="M3.5 10.25h13" stroke="currentColor" stroke-width="1.6"/>
                            @elseif ($icon === 'upload')
                                <path d="M3.5 6.5A1.75 1.75 0 0 1 5.25 4.75h3.1l1.6 1.75h4.8A1.75 1.75 0 0 1 16.5 8.25v6.5a1.75 1.75 0 0 1-1.75 1.75h-9.5A1.75 1.75 0 0 1 3.5 14.75v-8.25Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            @else
                                <circle cx="10" cy="10" r="6.75" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M10 6.75v6.5M6.75 10h6.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            @endif
                        </svg>
                    </span>
                    <span class="visora-links-name">{{ $item['label'] }}</span>
                    @if ($active)
                        <span class="visora-active-dot"></span>
                    @endif
                </a>
                <span class="visora-tooltip">{{ $item['label'] }}</span>
            </li>
        @endforeach
    </ul>
</aside>

<script>
(function () {
    const sidebar = document.getElementById('visora-sidebar');
    const toggleBtn = document.getElementById('visora-sidebar-btn');
    if (!sidebar || !toggleBtn) return;

    const iconClosed = toggleBtn.querySelector('.icon-menu-closed');
    const iconOpen = toggleBtn.querySelector('.icon-menu-open');
    const storageKey = 'visora_sidebar_open';

    function applyState(isOpen) {
        sidebar.classList.toggle('is-open', isOpen);
        toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if (iconOpen && iconClosed) {
            iconOpen.classList.toggle('hidden', !isOpen);
            iconClosed.classList.toggle('hidden', isOpen);
        }
    }

    const saved = window.localStorage ? localStorage.getItem(storageKey) : null;
    if (window.innerWidth < 800) {
        applyState(false);
    } else if (saved !== null) {
        applyState(saved === '1');
    } else {
        applyState(true);
    }

    toggleBtn.addEventListener('click', function () {
        const next = !sidebar.classList.contains('is-open');
        applyState(next);
        if (window.localStorage && window.innerWidth >= 800) {
            localStorage.setItem(storageKey, next ? '1' : '0');
        }
    });
})();
</script>
