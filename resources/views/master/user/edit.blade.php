<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Master User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto">
            <div class="sac-card">
                {{-- HEADER CARD --}}
                <div class="sac-card-header">
                    <div>
                        <h3 class="sac-card-title">Edit User</h3>
                        <p class="sac-card-subtitle">
                            Perbarui data user dan pengaturan akses.
                        </p>
                    </div>
                </div>

                {{-- BODY FORM --}}
                <div class="sac-card-body">
                    <form action="{{ route('master.user.update', $user->iduser) }}"
                          method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Username --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Username
                            </label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                   class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                          bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                   required>
                        </div>

                        {{-- Password Baru (opsional) --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Password Baru (opsional)
                            </label>
                            <input type="password" name="password"
                                   class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                          bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400">
                            <p class="mt-1 text-xs text-pink-600">
                                Kosongkan jika tidak ingin mengubah password.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Role --}}
                            <div>
                                <label class="block text-sm font-medium text-pink-800 mb-1">
                                    Role
                                </label>
                                <select name="idrole"
                                        class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                               bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                        required>
                                    @foreach($roles as $r)
                                        <option value="{{ $r->idrole }}"
                                            {{ old('idrole', $user->idrole) == $r->idrole ? 'selected' : '' }}>
                                            {{ $r->nama_role }}
                                        </option>
                                    @endforeach
                                </select>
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
                                    <option value="1" {{ old('status', $user->status) == 1 ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('status', $user->status) == 0 ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        {{-- TOMBOL --}}
                        <div class="flex items-center justify-end gap-3 pt-4">
                            <a href="{{ route('master.user.index') }}"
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
