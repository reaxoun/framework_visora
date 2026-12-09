
<nav class="bg-[#172554] text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-5 py-4">
        <div class="flex flex-wrap items-center justify-between gap-4">

            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-wide">
                VISORA<span class="text-pink-300">.</span>
            </a>

            <div class="flex flex-wrap items-center gap-4 text-sm font-medium">

                @guest
                    <a href="{{ route('home') }}" class="hover:text-pink-300">Beranda</a>
                    <a href="{{ route('login') }}" class="hover:text-pink-300">Login</a>
                    <a href="{{ route('register') }}"
                       class="bg-pink-300 text-[#172554] px-4 py-2 rounded-lg hover:bg-pink-200">
                        Daftar
                    </a>
                @else
                    @php($role = auth()->user()->role)

                    @if (request()->routeIs('dashboard.*'))
                        <span class="text-sm text-pink-200">Area {{ ucfirst($role) }}</span>
                    @else
                        @if($role === 'admin')
                            <a href="{{ route('dashboard.admin') }}" class="hover:text-pink-300">Dashboard</a>
                            <a href="{{ route('kategori-layanan.index') }}" class="hover:text-pink-300">Kategori</a>
                            <a href="{{ route('paket-layanan.index') }}" class="hover:text-pink-300">Paket</a>
                            <a href="{{ route('addon-layanan.index') }}" class="hover:text-pink-300">Add-on</a>
                            <a href="{{ route('penugasan.index') }}" class="hover:text-pink-300">Penugasan</a>
                        @elseif($role === 'user')
                            <a href="{{ route('dashboard.user') }}" class="hover:text-pink-300">Dashboard</a>
                            <a href="{{ route('katalog-layanan') }}" class="hover:text-pink-300">Pesan Layanan</a>
                        @elseif($role === 'eksekutor')
                            <a href="{{ route('dashboard.eksekutor') }}" class="hover:text-pink-300">Dashboard</a>
                            <a href="{{ route('penerimaan-pesanan.index') }}" class="hover:text-pink-300">Penerimaan</a>
                            <a href="{{ route('pengerjaan-pesanan.index') }}" class="hover:text-pink-300">Pengerjaan</a>
                            <a href="{{ route('hasil-pekerjaan.index') }}" class="hover:text-pink-300">Unggah Hasil</a>
                            <a href="{{ route('katalog-layanan') }}" class="hover:text-pink-300">Katalog</a>
                        @endif
                    @endif

                    <span class="text-pink-200">
                        {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="border border-pink-300 text-pink-200 px-3 py-2 rounded-lg hover:bg-pink-300 hover:text-[#172554]">
                            Logout
                        </button>
                    </form>
                @endguest

            </div>
        </div>
    </div>
</nav>
