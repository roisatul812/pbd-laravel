<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Detail Penerimaan #{{ $penerimaan->idpenerimaan }}
        </h2>
        <p class="mt-1 text-sm text-pink-600">
            Informasi lengkap penerimaan barang.
        </p>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Header info --}}
    <div class="mb-6 rounded-2xl bg-white p-6 shadow-sm">
        <div class="grid gap-4 md:grid-cols-3">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    ID Penerimaan
                </div>
                <div class="mt-1 text-lg font-semibold text-pink-700">
                    #{{ $penerimaan->idpenerimaan }}
                </div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    ID Pengadaan
                </div>
                <div class="mt-1 text-lg font-semibold text-pink-700">
                    #{{ $penerimaan->idpengadaan }}
                </div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Tanggal Penerimaan
                </div>
                <div class="mt-1 text-sm text-slate-800">
                    {{ \Carbon\Carbon::parse($penerimaan->created_at)->format('d/m/Y H:i') }} WIB
                </div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Vendor
                </div>
                <div class="mt-1 text-sm font-semibold text-slate-900">
                    {{ $penerimaan->nama_vendor }}
                </div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Dibuat Oleh
                </div>
                <div class="mt-1 text-sm text-slate-800">
                    {{ $penerimaan->created_by }}
                </div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Total Item / Qty
                </div>
                <div class="mt-1 text-sm text-slate-800">
                    <span class="mr-2 rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">
                        {{ $jumlahItem }} item
                    </span>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                        {{ $totalQty }} qty
                    </span>
                </div>
            </div>
        </div>

        <div class="mt-4 border-t border-pink-50 pt-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Total Nilai Penerimaan
            </div>
            <div class="mt-1 text-2xl font-bold text-emerald-700">
                Rp {{ number_format($penerimaan->total_nilai ?? 0, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Detail barang --}}
    <div class="rounded-2xl bg-white shadow-sm">
        <div class="border-b border-pink-50 px-6 py-4">
            <h3 class="text-sm font-semibold text-pink-800">
                Daftar Barang yang Diterima
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b bg-pink-50 text-xs font-semibold uppercase tracking-wide text-pink-700">
                        <th class="px-3 py-2 text-center">No</th>
                        <th class="px-3 py-2 text-left">Nama Barang</th>
                        <th class="px-3 py-2 text-center">Satuan</th>
                        <th class="px-3 py-2 text-center">Qty Terima</th>
                        <th class="px-3 py-2 text-right">Harga Satuan</th>
                        <th class="px-3 py-2 text-right">PPN</th>
                        <th class="px-3 py-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pink-50">
                    @forelse ($details as $idx => $row)
                        <tr>
                            <td class="px-3 py-2 text-center text-xs">
                                {{ $idx + 1 }}
                            </td>
                            <td class="px-3 py-2">
                                <div class="text-sm font-medium text-slate-900">
                                    {{ $row->nama_barang }}
                                </div>
                            </td>
                            <td class="px-3 py-2 text-center text-xs text-slate-700">
                                {{ $row->nama_satuan }}
                            </td>
                            <td class="px-3 py-2 text-center text-xs">
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 font-semibold text-emerald-700">
                                    {{ $row->jumlah_terima }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-right text-xs text-slate-700">
                                Rp {{ number_format($row->harga_satuan_terima, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-2 text-right text-xs text-slate-700">
                                Rp {{ number_format($row->ppn ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-2 text-right text-xs font-semibold text-emerald-700">
                                Rp {{ number_format($row->subtotal_nilai, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-slate-500">
                                Tidak ada detail barang untuk penerimaan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="border-t bg-pink-50">
                    <tr>
                        <td colspan="6" class="px-4 py-3 text-right text-sm font-semibold text-pink-900">
                            TOTAL
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-bold text-emerald-700">
                            Rp {{ number_format($penerimaan->total_nilai ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="flex justify-between gap-3 border-t border-pink-50 px-6 py-4 text-xs text-slate-600">
            <a href="{{ route('transaksi.penerimaan.index') }}"
               class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                Kembali ke Daftar Penerimaan
            </a>
            <span>
                Stok barang sudah otomatis bertambah saat penerimaan dibuat.
            </span>
        </div>
    </div>
</x-app-layout>
