<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Laporan Stok Barang
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 lg:px-0">
            <div class="sac-card">
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Ringkasan Stok</h3>
                        <p class="sac-card-subtitle">
                            Stok akhir tiap barang berdasarkan kartu stok.
                        </p>
                    </div>
                </div>

                <div class="sac-card-body">
                    {{-- Filter nama barang --}}
                    <form method="GET" class="flex items-center gap-3 text-sm text-pink-800 mb-3">
                        <span>Cari</span>
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="Nama atau kode barang"
                            class="border border-pink-200 rounded-xl px-3 py-2 bg-white/70 w-64
                                   focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-400">
                        <button type="submit" class="sac-primary-btn">
                            Filter
                        </button>
                    </form>

                    <div class="sac-table-wrapper">
                        <table class="sac-table">
                            <thead>
                                <tr class="sac-table-head-row">
                                    <th class="sac-th sac-th-left-rounded w-16">No</th>
                                    <th class="sac-th">Nama Barang</th>
                                    <th class="sac-th">Satuan</th>
                                    <th class="sac-th text-right">Harga Satuan</th>
                                    <th class="sac-th text-right">Stok Akhir</th>
                                    <th class="sac-th sac-th-right-rounded text-right">Nilai Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $index => $row)
                                    <tr class="sac-tr">
                                        <td class="sac-td">{{ $index + 1 }}</td>
                                        <td class="sac-td font-medium">{{ $row->nama_barang ?? $row->nama }}</td>
                                        <td class="sac-td">{{ $row->nama_satuan ?? '-' }}</td>
                                        <td class="sac-td text-right">
                                            Rp {{ number_format($row->harga, 0, ',', '.') }}
                                        </td>
                                        <td class="sac-td text-right">
                                            {{ $row->stok_akhir }}
                                        </td>
                                        <td class="sac-td text-right">
                                            Rp {{ number_format($row->stok_akhir * $row->harga, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="sac-td text-center text-pink-600">
                                            Tidak ada data stok.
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
