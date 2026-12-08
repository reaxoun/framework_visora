<x-guest-layout>
    <div class="mb-6 text-center">
        <a href="/home" class="text-3xl font-bold text-indigo-600">VISORA</a>
        <p class="mt-2 text-sm text-slate-600">
            Selamat datang kembali! Masuk ke akun Anda.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login.process') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
                class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember" class="inline-flex items-center cursor-pointer">
                <input
                    id="remember"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                >
                <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 text-white font-semibold text-sm px-4 py-2.5 hover:bg-indigo-700 transition">
                Masuk
            </button>
        </div>
    </form>

    <div class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:underline">
            Daftar Sekarang
        </a>
    </div>
</x-guest-layout>
