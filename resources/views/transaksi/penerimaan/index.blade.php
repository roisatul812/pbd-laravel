<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Daftar Penerimaan
        </h2>
        <p class="mt-1 text-sm text-pink-600">
            Kelola data penerimaan barang dari pengadaan.
        </p>
    </x-slot>

    {{-- Flash message --}}
    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-4 flex items-center justify-between">
        <div class="text-sm text-pink-700">
            Total transaksi: <span class="font-semibold">{{ $stats['total'] ?? count($penerimaans) }}</span>
        </div>

        <a href="{{ route('transaksi.penerimaan.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-pink-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-600">
            <span class="material-icons text-base"></span>
            + Buat Penerimaan Baru
        </a>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b bg-pink-50 text-xs font-semibold uppercase tracking-wide text-pink-700">
                    <th class="px-4 py-3 text-left">ID</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">ID Pengadaan</th>
                    <th class="px-4 py-3 text-left">Vendor</th>
                    <th class="px-4 py-3 text-left">Dibuat Oleh</th>
                    <th class="px-4 py-3 text-center">Jumlah Item</th>
                    <th class="px-4 py-3 text-center">Total Qty</th>
                    <th class="px-4 py-3 text-right">Total Nilai</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-pink-50">
                @forelse ($penerimaans as $item)
                    <tr class="hover:bg-pink-50/40">
                        <td class="px-4 py-3 align-top">
                            <span class="rounded-full bg-pink-100 px-3 py-1 text-xs font-semibold text-pink-700">
                                #{{ $item->idpenerimaan }}
                            </span>
                        </td>
                        <td class="px-4 py-3 align-top text-xs text-slate-700">
                            {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}<br>
                            <span class="text-[11px] text-slate-500">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }} WIB
                            </span>
                        </td>
                        <td class="px-4 py-3 align-top">
                            <span class="text-sm font-semibold text-pink-700">
                                #{{ $item->idpengadaan }}
                            </span>
                        </td>
                        <td class="px-4 py-3 align-top">
                            <div class="text-sm font-medium text-slate-800">
                                {{ $item->nama_vendor }}
                            </div>
                        </td>
                        <td class="px-4 py-3 align-top text-sm text-slate-700">
                            {{ $item->created_by }}
                        </td>
                        <td class="px-4 py-3 align-top text-center text-xs">
                            <span class="rounded-full bg-sky-100 px-2.5 py-1 font-semibold text-sky-700">
                                {{ $item->jumlah_item ?? 0 }}
                            </span>
                        </td>
                        <td class="px-4 py-3 align-top text-center text-xs">
                            <span class="rounded-full bg-emerald-100 px-2.5 py-1 font-semibold text-emerald-700">
                                {{ $item->total_qty ?? 0 }}
                            </span>
                        </td>
                        <td class="px-4 py-3 align-top text-right text-sm font-semibold text-emerald-700">
                            Rp {{ number_format($item->total_nilai ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 align-top text-center">
                            <a href="{{ route('transaksi.penerimaan.show', $item->idpenerimaan) }}"
                               class="inline-flex items-center rounded-full bg-white px-3 py-1 text-xs font-semibold text-pink-600 shadow-sm ring-1 ring-pink-200 hover:bg-pink-50">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-10 text-center text-sm text-slate-500">
                            Belum ada data penerimaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
