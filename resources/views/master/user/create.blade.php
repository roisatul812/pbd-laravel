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
                        <h3 class="sac-card-title">Tambah User</h3>
                        <p class="sac-card-subtitle">
                            Tambahkan akun baru untuk mengelola Sakura Art Corner.
                        </p>
                    </div>
                </div>

                {{-- BODY FORM --}}
                <div class="sac-card-body">
                    <form action="{{ route('master.user.store') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Username --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Username
                            </label>
                            <input type="text" name="username" value="{{ old('username') }}"
                                   class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                          bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                   required>
                        </div>

                        {{-- Password --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-800 mb-1">
                                Password
                            </label>
                            <input type="password" name="password"
                                   class="w-full rounded-2xl border border-pink-200 px-4 py-2
                                          bg-white/80 focus:ring-2 focus:ring-pink-300 focus:border-pink-400"
                                   required>
                            <p class="mt-1 text-xs text-pink-600">
                                Minimal 6 karakter untuk keamanan akun.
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
                                    <option value="">-- Pilih Role --</option>
                                    @foreach($roles as $r)
                                        <option value="{{ $r->idrole }}" {{ old('idrole') == $r->idrole ? 'selected' : '' }}>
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
                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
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
                                Simpan User
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
