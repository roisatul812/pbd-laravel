<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Pengadaan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            {{-- CARD UTAMA --}}
            <div class="bg-white/80 shadow-xl rounded-3xl border border-pink-100 overflow-hidden">

                {{-- HEADER CARD --}}
                <div class="px-8 pt-6 pb-4 bg-gradient-to-r from-pink-100 to-pink-50 border-b border-pink-100 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-pink-700">
                            Daftar Pengadaan
                        </h3>
                        <p class="text-sm text-pink-500">
                            Kelola dan pantau pengadaan barang Sakura Art Corner.
                        </p>
                    </div>
                    <a href="{{ route('transaksi.pengadaan.create') }}"
                       class="inline-flex items-center px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-pink-500 hover:bg-pink-600 shadow-md shadow-pink-200 transition">
                        + Buat Pengadaan
                    </a>
                </div>

                {{-- BODY CARD --}}
                <div class="px-8 py-6">
                    {{-- Notifikasi --}}
                    @if(session('success'))
                        <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- TABEL --}}
                    <div class="overflow-x-auto rounded-2xl border border-pink-100">
                        <table class="min-w-full text-sm">
                            <thead class="bg-pink-100 text-pink-700">
                                <tr>
                                    <th class="px-4 py-3 text-left w-16">No</th>
                                    <th class="px-4 py-3 text-left w-48">Tanggal</th>
                                    <th class="px-4 py-3 text-left">Vendor</th>
                                    <th class="px-4 py-3 text-left w-40">Dibuat Oleh</th>
                                    <th class="px-4 py-3 text-right w-40">Total</th>
                                    <th class="px-4 py-3 text-center w-32">Status</th>
                                    <th class="px-4 py-3 text-center w-32">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                @forelse($rows as $index => $row)
                                    @php
                                        $waktu = \Carbon\Carbon::parse($row->timestamp)
                                            ->setTimezone('Asia/Jakarta')
                                            ->format('d/m/Y H:i');

                                        // status pengadaan: D / P / S → label
                                        $statusLabel = match($row->status) {
                                            'D' => 'Belum selesai',
                                            'P' => 'Pending',
                                            'S' => 'Selesai',
                                            default => $row->status,
                                        };

                                        $statusClass = match($row->status) {
                                            'D' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                            'P' => 'bg-amber-100 text-amber-700 border-amber-200',
                                            'S' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                            default => 'bg-gray-100 text-gray-600 border-gray-200',
                                        };
                                    @endphp
                                    <tr class="border-t border-pink-50 hover:bg-pink-50/70 transition">
                                        <td class="px-4 py-3 text-left text-xs text-pink-600">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="px-4 py-3 text-left">
                                            <div class="text-sm text-pink-800">{{ $waktu }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-left">
                                            <div class="text-sm font-medium text-pink-800">
                                                {{ $row->nama_vendor }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-left">
                                            <span class="text-sm text-pink-700">
                                                {{ $row->username }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <span class="text-sm font-semibold text-pink-700">
                                                Rp{{ number_format($row->total_nilai ?? 0, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-medium border {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="{{ route('transaksi.pengadaan.show', $row->idpengadaan) }}"
                                               class="inline-flex items-center justify-center px-3 py-1.5 rounded-full text-xs font-semibold text-pink-600 bg-pink-50 hover:bg-pink-100 border border-pink-200 transition">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-8 text-center text-sm text-pink-400">
                                            Belum ada data pengadaan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
