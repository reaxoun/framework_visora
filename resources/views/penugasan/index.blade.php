@extends('layouts.app')

@section('title', 'Penugasan & Monitoring Pesanan')

@section('content')
<div class="dashboard-shell">
    <div>@include('partials.dashboard-sidebar')</div>
    <section class="dashboard-main space-y-10">
    <div>
        <p class="text-sm text-pink-500 font-semibold">TRANSAKSI T2 · ADMIN</p>
        <h1 class="text-2xl md:text-3xl font-bold text-[#172554] mt-1">Penugasan & Monitoring Pesanan</h1>
        <p class="mt-1 text-slate-600">Pilih eksekutor untuk menangani pesanan baru dan pantau status penerimaan, progres pengerjaan, hingga hasil akhir.</p>
    </div>

    {{-- Bagian 1: Pesanan Siap Ditugaskan --}}
    <section class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-lg font-bold text-[#172554]">Pesanan Menunggu Penugasan ({{ $pesananSiapTugaskan->count() }})</h2>

        @if ($eksekutors->isEmpty())
            <div class="mt-4 rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                Belum ada akun ber-role <strong>eksekutor</strong>. Jalankan <code>php artisan db:seed</code> untuk membuat akun eksekutor.
            </div>
        @endif

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($pesananSiapTugaskan as $order)
                <div class="py-5 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                        <div class="space-y-1.5 text-sm">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900">Pesanan #{{ $order->id }}</span>
                                @if ($order->nama_kategori)
                                    <span class="rounded-full bg-indigo-50 text-indigo-700 px-2.5 py-0.5 text-xs font-semibold">{{ $order->nama_kategori }}</span>
                                @endif
                                <span class="font-semibold text-slate-800">{{ $order->nama_paket ?? 'Paket Layanan' }}</span>
                            </div>
                            <p class="text-slate-600">
                                Pelanggan: <span class="font-medium">{{ $order->nama_pemesan ?? 'User #' . $order->user_id }}</span>
                                · Deadline: <span class="font-medium">{{ \Carbon\Carbon::parse($order->deadline)->format('d M Y') }}</span>
                                · Total: <span class="font-semibold text-indigo-600">Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</span>
                            </p>
                            @if (!empty($order->addons) && $order->addons->isNotEmpty())
                                <p class="text-xs text-slate-500">
                                    Add-on: {{ $order->addons->pluck('nama_addon')->join(', ') }}
                                </p>
                            @endif
                            <p class="rounded-lg bg-slate-50 border border-slate-200 p-3 text-slate-700 text-xs">
                                <span class="font-semibold">Brief:</span> {{ $order->brief }}
                            </p>
                        </div>

                        <form method="POST" action="{{ route('penugasan.store') }}" class="w-full lg:w-96 bg-slate-50 rounded-xl border border-slate-200 p-4 space-y-3 shrink-0">
                            @csrf
                            <input type="hidden" name="pemesanan_id" value="{{ $order->id }}">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Pilih Tenaga Kreatif (Eksekutor) *</label>
                                <select name="eksekutor_id" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                                    <option value="">-- Pilih Eksekutor --</option>
                                    @foreach ($eksekutors as $eks)
                                        <option value="{{ $eks->id }}">{{ $eks->name }} ({{ $eks->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Catatan Admin (Opsional)</label>
                                <input type="text" name="catatan_admin" maxlength="1000" placeholder="Instruksi tambahan untuk eksekutor..."
                                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                            </div>
                            <button type="submit" class="w-full rounded-lg bg-indigo-600 text-white text-sm font-semibold py-2 hover:bg-indigo-700">
                                Tugaskan Pesanan
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-slate-500">Tidak ada pesanan yang menunggu penugasan saat ini.</p>
            @endforelse
        </div>
    </section>

    {{-- Bagian 2: Monitoring Seluruh Penugasan (T2 -> T3 -> T4 -> T5) --}}
    <section class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-lg font-bold text-[#172554]">Riwayat & Monitoring Penugasan ({{ $daftarPenugasan->count() }})</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-pink-50 text-[#172554]">
                    <tr>
                        <th class="p-3 font-semibold">Penugasan</th>
                        <th class="p-3 font-semibold">Pelanggan & Paket</th>
                        <th class="p-3 font-semibold">Eksekutor</th>
                        <th class="p-3 font-semibold">Status T3 (Respon)</th>
                        <th class="p-3 font-semibold">Status T4 (Progres)</th>
                        <th class="p-3 font-semibold">T5 (Hasil)</th>
                        <th class="p-3 font-semibold text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarPenugasan as $row)
                        <tr>
                            <td class="p-3 font-medium">#{{ $row->id }} <span class="text-xs text-slate-500 block">Pesanan #{{ $row->pemesanan_id }}</span></td>
                            <td class="p-3">
                                <div class="font-medium">{{ $row->nama_paket ?? 'Paket Layanan' }}</div>
                                <div class="text-xs text-slate-500">{{ $row->nama_pemesan ?? '-' }}</div>
                            </td>
                            <td class="p-3">{{ $row->nama_eksekutor ?? '-' }}</td>
                            <td class="p-3">
                                @if ($row->status_penerimaan === 'diterima')
                                    <span class="rounded-full bg-green-100 text-green-700 px-2.5 py-0.5 text-xs font-semibold">Diterima</span>
                                @elseif ($row->status_penerimaan === 'ditolak')
                                    <span class="rounded-full bg-red-100 text-red-700 px-2.5 py-0.5 text-xs font-semibold">Ditolak</span>
                                @else
                                    <span class="rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-semibold">Menunggu</span>
                                @endif
                            </td>
                            <td class="p-3">
                                @if ($row->status_pengerjaan)
                                    <span class="text-xs font-semibold text-slate-700">{{ str($row->status_pengerjaan)->replace('_', ' ')->title() }} ({{ $row->persentase ?? 0 }}%)</span>
                                @else
                                    <span class="text-xs text-slate-400">Belum dimulai</span>
                                @endif
                            </td>
                            <td class="p-3">
                                <span class="text-xs font-medium {{ ($row->jumlah_hasil ?? 0) > 0 ? 'text-green-700' : 'text-slate-400' }}">
                                    {{ $row->jumlah_hasil ?? 0 }} file
                                </span>
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('penugasan.show', $row->id) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">
                                    Monitoring
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500">Belum ada data penugasan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    </section>
</div>
@endsection
