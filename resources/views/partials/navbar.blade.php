@php
    // SEMENTARA dummy. Nanti diganti auth()->user()->role setelah RBAC Zalfa masuk.
    // Nilai: 'guest', 'admin', 'user', 'eksekutor'
    $role = $role ?? 'guest';
@endphp

<nav class="bg-white border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="/home" class="text-xl font-bold text-indigo-600">VISORA</a>

        <div class="flex items-center gap-5 text-sm font-medium">
            <a href="/home" class="hover:text-indigo-600">Beranda</a>

            @if ($role === 'guest')
                <a href="{{ route('login') }}" class="hover:text-indigo-600">Login</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">Daftar</a>
            @endif

            @if ($role === 'admin')
                <a href="#" class="hover:text-indigo-600">Dashboard</a>
                <a href="#" class="hover:text-indigo-600">Kategori</a>
                <a href="#" class="hover:text-indigo-600">Paket Layanan</a>
                <a href="#" class="hover:text-indigo-600">Penugasan</a>
            @endif

            @if ($role === 'user')
                <a href="#" class="hover:text-indigo-600">Dashboard</a>
                <a href="#" class="hover:text-indigo-600">Pesan Layanan</a>
                <a href="#" class="hover:text-indigo-600">Pesanan Saya</a>
            @endif

            @if ($role === 'eksekutor')
                <a href="#" class="hover:text-indigo-600">Dashboard</a>
                <a href="#" class="hover:text-indigo-600">Tugas Saya</a>
            @endif

            @if ($role !== 'guest')
                <a href="#" class="text-red-600 hover:underline">Logout</a>
            @endif
        </div>
    </div>
</nav>
