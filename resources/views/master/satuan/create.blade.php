<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Master Satuan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto">
            <div class="sac-card">
                {{-- Header card --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Tambah Satuan</h3>
                        <p class="sac-card-subtitle">
                            Tambahkan satuan baru untuk data barang Sakura Art Corner.
                        </p>
                    </div>
                </div>

                {{-- Body form --}}
                <div class="sac-card-body">
                    <form action="{{ route('master.satuan.store') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Nama Satuan --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Nama Satuan
                            </label>
                            <input type="text" name="nama_satuan" value="{{ old('nama_satuan') }}"
                                   class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                          bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                   required>
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Status
                            </label>
                            <select name="status"
                                    class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                           bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                    required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-center justify-end gap-3 pt-4">
                            <a href="{{ route('master.satuan.index') }}" class="sac-secondary-btn">
                                Batal
                            </a>

                            <button type="submit" class="sac-primary-btn">
                                Simpan Satuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
