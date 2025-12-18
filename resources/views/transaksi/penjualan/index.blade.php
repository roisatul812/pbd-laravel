<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Penjualan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 lg:px-0">
            <div class="sac-card">
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Riwayat Penjualan</h3>
                        <p class="sac-card-subtitle">
                            Data transaksi penjualan beserta margin yang digunakan.
                        </p>
                    </div>

                    <a href="{{ route('transaksi.penjualan.create') }}" class="sac-primary-btn">
                        + Buat Penjualan
                    </a>
                </div>

                <div class="sac-card-body">
                    <div class="sac-table-wrapper">
                        <table class="sac-table">
                            <thead>
                                <tr class="sac-table-head-row">
                                    <th class="sac-th sac-th-left-rounded w-16">ID</th>
                                    <th class="sac-th">User</th>
                                    <th class="sac-th">Margin</th>
                                    <th class="sac-th text-right">Subtotal</th>
                                    <th class="sac-th text-right">PPN</th>
                                    <th class="sac-th text-right">Grand Total</th>
                                    <th class="sac-th sac-th-right-rounded w-28 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $row)
                                    <tr class="sac-tr">
                                        <td class="sac-td">{{ $row->idpenjualan }}</td>
                                        <td class="sac-td">{{ $row->username }}</td>
                                        <td class="sac-td">
                                            {{ $row->margin_persen ? $row->margin_persen . '%' : '-' }}
                                        </td>
                                        <td class="sac-td text-right">
                                            Rp {{ number_format($row->subtotal_nilai, 0, ',', '.') }}
                                        </td>
                                        <td class="sac-td text-right">
                                            Rp {{ number_format($row->ppn, 0, ',', '.') }}
                                        </td>
                                        <td class="sac-td text-right">
                                            Rp {{ number_format($row->total_nilai, 0, ',', '.') }}
                                        </td>
                                        <td class="sac-td text-center">
                                            <a href="{{ route('transaksi.penjualan.show', $row->idpenjualan) }}"
                                                class="sac-btn-edit">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="sac-td text-center text-pink-600">
                                            Belum ada data penjualan.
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
