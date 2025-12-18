<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Master User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 lg:px-0">
            <div class="sac-card">
                {{-- HEADER CARD --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Daftar User</h3>
                        <p class="sac-card-subtitle">
                            Kelola akun pengguna yang dapat mengakses Sakura Art Corner.
                        </p>
                    </div>

                    <a href="{{ route('master.user.create') }}" class="sac-primary-btn">
                        + Tambah User
                    </a>
                </div>

                {{-- BODY CARD --}}
                <div class="sac-card-body">

                    {{-- Filter status --}}
                    <form method="GET" action="{{ route('master.user.index') }}" class="inline-block">
                        <label class="text-sm text-pink-700 mr-3">Tampilkan</label>
                        <select name="filter"
                                onchange="this.form.submit()"
                                class="rounded-2xl border-pink-200 focus:border-pink-400 focus:ring-pink-300 text-sm">
                            <option value="semua"    {{ ($filter ?? 'aktif') === 'semua' ? 'selected' : '' }}>Semua</option>
                            <option value="aktif"    {{ ($filter ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Hanya yang aktif</option>
                            <option value="nonaktif" {{ ($filter ?? 'aktif') === 'nonaktif' ? 'selected' : '' }}>Hanya yang nonaktif</option>
                        </select>
                    </form>

                    {{-- Tabel data user --}}
                    <div class="sac-table-wrapper mt-4">
                        <table class="sac-table">
                            <thead>
                                <tr class="sac-table-head-row">
                                    <th class="sac-th sac-th-left-rounded w-16">No</th>
                                    <th class="sac-th">Username</th>
                                    <th class="sac-th">Role</th>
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

                                        {{-- Username --}}
                                        <td class="sac-td font-medium">
                                            {{ $row->username }}
                                        </td>

                                        {{-- Role --}}
                                        <td class="sac-td">
                                            {{ $row->role ?? '-' }}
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
                                                <a href="{{ route('master.user.edit', $row->iduser) }}"
                                                   class="sac-btn-edit">
                                                    Edit
                                                </a>

                                                <form action="{{ route('master.user.destroy', $row->iduser) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus user ini?');">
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
                                        <td colspan="5" class="sac-td text-center text-pink-600">
                                            Belum ada data user.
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
