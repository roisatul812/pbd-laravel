{{-- resources/views/master/satuan/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Master Satuan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 lg:px-0">
            <div class="sac-card">
                {{-- HEADER CARD --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Daftar Satuan</h3>
                        <p class="sac-card-subtitle">
                            Kelola data satuan barang Sakura Art Corner.
                        </p>
                    </div>

                    <a href="{{ route('master.satuan.create') }}" class="sac-primary-btn">
                        + Tambah Satuan
                    </a>
                </div>

                {{-- BODY --}}
                <div class="sac-card-body">

                    {{-- FILTER STATUS (SAMA POLA DENGAN BARANG/VENDOR) --}}
                    <form method="GET" action="{{ route('master.satuan.index') }}" class="inline-block">
                        <label class="text-sm text-pink-700 mr-3">Tampilkan</label>
                        <select name="filter"
                                onchange="this.form.submit()"
                                class="rounded-2xl border-pink-200 focus:border-pink-400 focus:ring-pink-300 text-sm">
                            <option value="semua"    {{ $filter === 'semua' ? 'selected' : '' }}>Semua</option>
                            <option value="aktif"    {{ $filter === 'aktif' ? 'selected' : '' }}>Hanya yang aktif</option>
                            <option value="nonaktif" {{ $filter === 'nonaktif' ? 'selected' : '' }}>Hanya yang nonaktif</option>
                        </select>
                    </form>

                    <div class="sac-table-wrapper">
                        <table class="sac-table">
                            <thead>
                                <tr class="sac-table-head-row">
                                    <th class="sac-th sac-th-left-rounded w-16">No</th>
                                    <th class="sac-th">Nama Satuan</th>
                                    <th class="sac-th text-center">Status</th>
                                    <th class="sac-th sac-th-right-rounded w-32 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $index => $row)
                                    <tr class="sac-tr">
                                        <td class="sac-td">{{ $index + 1 }}</td>
                                        <td class="sac-td font-medium">
                                            {{ $row->nama_satuan }}
                                        </td>
                                        <td class="sac-td text-center">
                                            @if(($row->status ?? 1) == 1)
                                                <span class="sac-badge-aktif">Aktif</span>
                                            @else
                                                <span class="sac-badge-nonaktif">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="sac-td text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('master.satuan.edit', $row->idsatuan) }}"
                                                   class="sac-btn-edit">
                                                    Edit
                                                </a>
                                                <form action="{{ route('master.satuan.destroy', $row->idsatuan) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus satuan ini?');">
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
                                            Belum ada data satuan.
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
