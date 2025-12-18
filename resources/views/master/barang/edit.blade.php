<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Master Barang
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto">
            <div class="sac-card">
                {{-- HEADER CARD --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Edit Barang</h3>
                        <p class="sac-card-subtitle">
                            Perbarui data barang yang sudah terdaftar.
                        </p>
                    </div>
                </div>

                {{-- BODY FORM --}}
                <div class="sac-card-body">
                    <form action="{{ route('master.barang.update', $barang->idbarang) }}"
                          method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Nama Barang --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Nama Barang
                            </label>
                            <input type="text" name="nama" value="{{ old('nama', $barang->nama) }}"
                                   class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                          bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                   required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Satuan --}}
                            <div>
                                <label class="block text-sm font-medium text-pink-800 mb-1">
                                    Satuan
                                </label>
                                <select name="idsatuan"
                                        class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                               bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                        required>
                                    @foreach ($satuan as $s)
                                        <option value="{{ $s->idsatuan }}"
                                            {{ old('idsatuan', $barang->idsatuan) == $s->idsatuan ? 'selected' : '' }}>
                                            {{ $s->nama_satuan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Vendor --}}
                            <div>
                                <label class="block text-sm font-medium text-pink-800 mb-1">
                                    Vendor
                                </label>
                                <select name="idvendor"
                                        class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                               bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                        required>
                                    @foreach ($vendor as $v)
                                        <option value="{{ $v->idvendor }}"
                                            {{ old('idvendor', $barang->idvendor) == $v->idvendor ? 'selected' : '' }}>
                                            {{ $v->nama_vendor }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Harga --}}
                            <div>
                                <label class="block text-sm font-medium text-pink-800 mb-1">
                                    Harga (Rp)
                                </label>
                                <input type="number" name="harga" value="{{ old('harga', $barang->harga) }}"
                                       class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                              bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                       min="0" required>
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
                                    <option value="1" {{ old('status', $barang->status) == 1 ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('status', $barang->status) == 0 ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-center justify-end gap-3 pt-4">
                            {{-- Batal (abu-abu) --}}
                            <a href="{{ route('master.barang.index') }}"
                            class="sac-secondary-btn">
                                Batal
                            </a>

                            {{-- Simpan Perubahan (pink) --}}
                            <button type="submit" class="sac-primary-btn">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
