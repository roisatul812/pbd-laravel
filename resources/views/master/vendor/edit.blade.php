{{-- resources/views/master/vendor/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Master Vendor
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto">
            <div class="sac-card">
                {{-- HEADER CARD --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Edit Vendor</h3>
                        <p class="sac-card-subtitle">
                            Perbarui data vendor yang sudah terdaftar.
                        </p>
                    </div>
                </div>

                {{-- BODY FORM --}}
                <div class="sac-card-body">
                    <form action="{{ route('master.vendor.update', $vendor->idvendor) }}"
                          method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Nama Vendor --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Nama Vendor
                            </label>
                            <input type="text" name="nama_vendor" value="{{ old('nama_vendor', $vendor->nama_vendor) }}"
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
                                <option value="1" {{ old('status', $vendor->status) == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status', $vendor->status) == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>


                        {{-- Tombol --}}
                        <div class="flex items-center justify-end gap-3 pt-4">
                            <a href="{{ route('master.vendor.index') }}" class="sac-secondary-btn">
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
