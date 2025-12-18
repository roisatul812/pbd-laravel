<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Master Role
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 lg:px-0">
            <div class="sac-card">
                {{-- HEADER CARD --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Daftar Role</h3>
                        <p class="sac-card-subtitle">
                            Kelola hak akses pengguna di Sakura Art Corner.
                        </p>
                    </div>

                    <a href="{{ route('master.role.create') }}" class="sac-primary-btn">
                        + Tambah Role
                    </a>
                </div>

                {{-- BODY CARD --}}
                <div class="sac-card-body">

                    {{-- Filter status --}}
                    <form method="GET" action="{{ route('master.role.index') }}" class="inline-block">
                        <label class="text-sm text-pink-700 mr-3">Tampilkan</label>
                        <select name="filter"
                                onchange="this.form.submit()"
                                class="rounded-2xl border-pink-200 focus:border-pink-400 focus:ring-pink-300 text-sm">
                            <option value="semua"    {{ ($filter ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua</option>
                            <option value="aktif"    {{ ($filter ?? 'semua') === 'aktif' ? 'selected' : '' }}>Hanya yang aktif</option>
                            <option value="nonaktif" {{ ($filter ?? 'semua') === 'nonaktif' ? 'selected' : '' }}>Hanya yang nonaktif</option>
                        </select>
                    </form>

                    {{-- Tabel data role --}}
                    <div class="sac-table-wrapper mt-4">
                        <table class="sac-table">
                            <thead>
                                <tr class="sac-table-head-row">
                                    <th class="sac-th sac-th-left-rounded w-16">No</th>
                                    <th class="sac-th">Nama Role</th>
                                    <th class="sac-th text-center">Status</th>
                                    <th class="sac-th sac-th-right-rounded w-40 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $index => $row)
                                    <tr class="sac-tr">
                                        {{-- No --}}
                                        <td class="sac-td">
                                            {{ $index + 1 }}
                                        </td>

                                        {{-- Nama Role --}}
                                        <td class="sac-td font-medium">
                                            {{ $row->nama_role }}
                                        </td>

                                        {{-- Status --}}
                                        <td class="sac-td text-center">
                                            @if(($row->status ?? 1) == 1)
                                                <span class="sac-badge-aktif">Aktif</span>
                                            @else
                                                <span class="sac-badge-nonaktif">Nonaktif</span>
                                            @endif
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="sac-td text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('master.role.edit', $row->idrole) }}"
                                                   class="sac-btn-edit">
                                                    Edit
                                                </a>

                                                <form action="{{ route('master.role.destroy', $row->idrole) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus role ini?');">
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
                                            Belum ada data role.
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
