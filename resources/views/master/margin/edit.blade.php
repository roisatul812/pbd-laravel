<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Margin Penjualan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto">
            <div class="sac-card">
                {{-- HEADER CARD --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Edit Margin Penjualan</h3>
                        <p class="sac-card-subtitle">
                            Perbarui persentase margin dan status aktif/nonaktif.
                        </p>
                    </div>
                </div>

                {{-- BODY FORM --}}
                <div class="sac-card-body">
                    <form action="{{ route('master.margin.update', $margin->idmargin_penjualan) }}"
                          method="POST"
                          class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Persentase Margin --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Persentase Margin (%)
                            </label>
                            <input  type="number"
                                    name="persen"
                                    value="{{ old('persen', $margin->persen) }}"
                                    class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                           bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                    min="0"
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
                                <option value="1" {{ old('status', $margin->status) == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status', $margin->status) == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            <p class="mt-1 text-xs text-pink-500">
                                Jika diubah menjadi <span class="font-semibold">Aktif</span>, margin lain akan otomatis menjadi nonaktif.
                            </p>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-center justify-end gap-3 pt-4">
                            <a href="{{ route('master.margin.index') }}"
                               class="sac-secondary-btn">
                                Batal
                            </a>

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
