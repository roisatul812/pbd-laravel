<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Margin Penjualan
        </h2>
    </x-slot>

    <div class="py-6">
        {{-- gunakan lebar yang sama dengan daftar barang --}}
        <div class="max-w-6xl mx-auto px-4 lg:px-0">
            <div class="sac-card">
                {{-- HEADER CARD --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Daftar Margin Penjualan</h3>
                        <p class="sac-card-subtitle">
                            Atur persentase margin aktif untuk perhitungan harga jual Sakura Art Corner.
                        </p>
                    </div>

                    <a href="{{ route('master.margin.create') }}" class="sac-primary-btn">
                        + Tambah Margin
                    </a>
                </div>

                {{-- BODY --}}
                <div class="sac-card-body">
                    {{-- Catatan aturan margin --}}
                    <div class="mb-6 rounded-2xl bg-pink-50 border border-pink-100 px-4 py-3 text-sm text-pink-700">
                        <span class="font-semibold">Catatan:</span>
                        Hanya <span class="font-semibold">satu margin</span> yang boleh berstatus aktif.
                        Saat kamu mengubah suatu margin menjadi aktif, margin lain akan otomatis menjadi nonaktif.
                    </div>

                    {{-- Filter status --}}
                    <form method="GET"
                          action="{{ route('master.margin.index') }}"
                          class="inline-block mb-4">
                        <label class="text-sm text-pink-700 mr-3">Tampilkan</label>
                        <select name="filter"
                                onchange="this.form.submit()"
                                class="rounded-2xl border-pink-200 focus:border-pink-400 focus:ring-pink-300 text-sm">
                            <option value="semua"    {{ $filter === 'semua' ? 'selected' : '' }}>Semua</option>
                            <option value="aktif"    {{ $filter === 'aktif' ? 'selected' : '' }}>Hanya yang aktif</option>
                            <option value="nonaktif" {{ $filter === 'nonaktif' ? 'selected' : '' }}>Hanya yang nonaktif</option>
                        </select>
                    </form>

                    {{-- TABEL MARGIN --}}
                    <div class="sac-table-wrapper">
                        <table class="sac-table">
                            <thead>
                                <tr class="sac-table-head-row">
                                    <th class="sac-th sac-th-left-rounded w-16">No</th>
                                    <th class="sac-th">Persentase Margin</th>
                                    <th class="sac-th text-center">Status</th>
                                    <th class="sac-th sac-th-right-rounded w-32 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $index => $row)
                                    <tr class="sac-tr">
                                        <td class="sac-td">{{ $index + 1 }}</td>
                                        <td class="sac-td">
                                            {{ $row->persen }}%
                                        </td>
                                        <td class="sac-td text-center">
                                            @if (($row->status ?? 1) == 1)
                                                <span class="sac-badge-aktif">Aktif</span>
                                            @else
                                                <span class="sac-badge-nonaktif">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="sac-td text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('master.margin.edit', $row->idmargin_penjualan) }}"
                                                   class="sac-btn-edit">
                                                    Edit
                                                </a>
                                                <form action="{{ route('master.margin.destroy', $row->idmargin_penjualan) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus margin ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="sac-btn-delete">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="sac-td text-center text-pink-600">
                                            Belum ada data margin penjualan.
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
