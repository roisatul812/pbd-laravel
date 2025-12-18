<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Laporan Transaksi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 lg:px-0">
            <div class="sac-card">
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Laporan Pengadaan & Penjualan</h3>
                        <p class="sac-card-subtitle">
                            Filter berdasarkan rentang tanggal transaksi.
                        </p>
                    </div>
                </div>

                <div class="sac-card-body">
                    {{-- Filter tanggal --}}
                    <form method="GET" class="flex flex-wrap gap-3 items-end mb-4 text-sm">
                        <div>
                            <label class="block text-pink-800 mb-1 text-xs font-medium">
                                Tanggal Mulai
                            </label>
                            <input type="date" name="start_date"
                                value="{{ request('start_date') }}"
                                class="border border-pink-200 rounded-xl px-3 py-2 bg-white/70
                                       focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-400">
                        </div>
                        <div>
                            <label class="block text-pink-800 mb-1 text-xs font-medium">
                                Tanggal Akhir
                            </label>
                            <input type="date" name="end_date"
                                value="{{ request('end_date') }}"
                                class="border border-pink-200 rounded-xl px-3 py-2 bg-white/70
                                       focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-400">
                        </div>
                        <button type="submit" class="sac-primary-btn">
                            Tampilkan
                        </button>
                    </form>

                    <div class="sac-table-wrapper">
                        <table class="sac-table">
                            <thead>
                                <tr class="sac-table-head-row">
                                    <th class="sac-th sac-th-left-rounded w-20">Tanggal</th>
                                    <th class="sac-th">Jenis</th>
                                    <th class="sac-th">Referensi</th>
                                    <th class="sac-th text-right">Subtotal</th>
                                    <th class="sac-th text-right">PPN</th>
                                    <th class="sac-th text-right sac-th-right-rounded">Grand Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $row)
                                    <tr class="sac-tr">
                                        <td class="sac-td">
                                            {{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}
                                        </td>
                                        <td class="sac-td">{{ $row->jenis_transaksi }}</td>
                                        <td class="sac-td">{{ $row->keterangan ?? '-' }}</td>
                                        <td class="sac-td text-right">
                                            Rp {{ number_format($row->subtotal_nilai, 0, ',', '.') }}
                                        </td>
                                        <td class="sac-td text-right">
                                            Rp {{ number_format($row->ppn, 0, ',', '.') }}
                                        </td>
                                        <td class="sac-td text-right">
                                            Rp {{ number_format($row->total_nilai, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="sac-td text-center text-pink-600">
                                            Tidak ada transaksi pada rentang tanggal tersebut.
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
