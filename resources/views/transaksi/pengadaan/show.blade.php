<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Detail Pengadaan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur rounded-3xl shadow-lg border border-pink-100">

                {{-- HEADER INFO --}}
                <div class="px-8 pt-8 pb-4 border-b border-pink-100">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-pink-400">
                                ID Pengadaan
                            </p>
                            <p class="text-lg font-semibold text-pink-700">
                                #{{ $header->idpengadaan }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-pink-400">
                                    Vendor
                                </p>
                                <p class="font-medium text-pink-800">
                                    {{ $header->nama_vendor }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs uppercase tracking-wide text-pink-400">
                                    Dibuat Oleh
                                </p>
                                <p class="font-medium text-pink-800">
                                    {{ $header->username }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs uppercase tracking-wide text-pink-400">
                                    Tanggal
                                </p>
                                <p class="font-medium text-pink-800">
                                    {{ \Carbon\Carbon::parse($header->timestamp)->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs uppercase tracking-wide text-pink-400">
                                    Status
                                </p>
                                @php
                                    $label = 'Belum Selesai';
                                    $color = 'bg-yellow-100 text-yellow-800';
                                    if ($header->status === 'P') {
                                        $label = 'Pending';
                                        $color = 'bg-orange-100 text-orange-800';
                                    } elseif ($header->status === 'S') {
                                        $label = 'Selesai';
                                        $color = 'bg-emerald-100 text-emerald-800';
                                    }
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $color }}">
                                    {{ $label }}
                                </span>
                            </div>
                        </div>
                    </div>

                 {{-- Ringkasan nilai --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6 text-sm">
                    <div class="bg-pink-50/80 border border-pink-100 rounded-2xl px-4 py-3">
                        <p class="text-xs uppercase tracking-wide text-pink-400">
                            Subtotal
                        </p>
                        <p class="text-base font-semibold text-pink-700">
                            Rp{{ number_format($header->subtotal_nilai, 0, ',', '.') }}
                        </p>
                    </div>

                    @php
                        $persenPpn = $header->subtotal_nilai > 0
                            ? floor($header->ppn / $header->subtotal_nilai * 100)
                            : 0;
                    @endphp

                    <div class="bg-pink-50/80 border border-pink-100 rounded-2xl px-4 py-3">
                        <p class="text-xs uppercase tracking-wide text-pink-400">
                            PPN ({{ $persenPpn }}%)
                        </p>
                        <p class="text-base font-semibold text-pink-700">
                            Rp{{ number_format($header->ppn, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="bg-pink-100 border border-pink-200 rounded-2xl px-4 py-3">
                        <p class="text-xs uppercase tracking-wide text-pink-500">
                            Total
                        </p>
                        <p class="text-lg font-bold text-pink-700">
                            Rp{{ number_format($header->total_nilai, 0, ',', '.') }}
                        </p>
                    </div>
                </div>   

                {{-- TABEL DETAIL BARANG --}}
                <div class="p-8">
                    <h3 class="text-sm font-semibold text-pink-700 mb-4">
                        Detail Barang Pengadaan
                    </h3>

                    <div class="overflow-x-auto rounded-2xl border border-pink-100 bg-pink-50/40">
                        <table class="min-w-full text-sm">
                            <thead class="bg-pink-100/80 text-pink-700">
                                <tr>
                                    <th class="py-3 px-4 text-left text-xs font-semibold">No</th>
                                    <th class="py-3 px-4 text-left text-xs font-semibold">Barang</th>
                                    <th class="py-3 px-4 text-center text-xs font-semibold">Satuan</th>
                                    <th class="py-3 px-4 text-center text-xs font-semibold">Jumlah</th>
                                    <th class="py-3 px-4 text-right text-xs font-semibold">Harga (Rp)</th>
                                    <th class="py-3 px-4 text-right text-xs font-semibold">Sub Total (Rp)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-pink-50 bg-white/60">
                                @forelse($detail as $index => $item)
                                    <tr>
                                        <td class="py-3 px-4 align-middle">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="py-3 px-4 align-middle">
                                            <span class="font-medium text-pink-800">
                                                {{ $item->nama_barang }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center align-middle">
                                            {{ $item->nama_satuan }}
                                        </td>
                                        <td class="py-3 px-4 text-center align-middle">
                                            {{ $item->jumlah }}
                                        </td>
                                        <td class="py-3 px-4 text-right align-middle">
                                            Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-right align-middle text-pink-600 font-semibold">
                                            Rp{{ number_format($item->sub_total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-6 px-4 text-center text-pink-400">
                                            Belum ada detail barang untuk pengadaan ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('transaksi.pengadaan.index') }}"
                           class="inline-flex items-center px-4 py-2.5 rounded-full text-sm font-medium bg-pink-100 text-pink-700 hover:bg-pink-200 transition">
                            Kembali ke Daftar Pengadaan
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
