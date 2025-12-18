<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Master Role
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto">
            <div class="sac-card">
                {{-- HEADER CARD --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Edit Role</h3>
                        <p class="sac-card-subtitle">
                            Perbarui nama dan status role.
                        </p>
                    </div>
                </div>

                {{-- BODY FORM --}}
                <div class="sac-card-body">
                    <form action="{{ route('master.role.update', $role->idrole) }}"
                          method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Nama Role --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Nama Role
                            </label>
                            <input type="text" name="nama_role" value="{{ old('nama_role', $role->nama_role) }}"
                                   class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                          bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                   required>
                        </div>

                        {{-- Status --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-pink-800 mb-1">
                                    Status
                                </label>
                                <select name="status"
                                        class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                               bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                        required>
                                    <option value="1" {{ old('status', $role->status) == 1 ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('status', $role->status) == 0 ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        {{-- TOMBOL --}}
                        <div class="flex items-center justify-end gap-3 pt-4">
                            <a href="{{ route('master.role.index') }}"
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
