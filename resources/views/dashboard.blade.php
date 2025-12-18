<x-app-layout>

    {{-- Header (judul halaman) --}}
    <x-slot name="header">
        Dashboard
    </x-slot>

    {{-- Background Section --}}
    <div class="py-10">

        {{-- Container --}}
        <div class="max-w-5xl mx-auto space-y-8">

            {{-- Glass Card Welcome --}}
            <div class="rounded-2xl p-8 shadow-lg border border-pink-200/40 
                        bg-white/60 backdrop-blur-xl">

                {{-- Title --}}
                <h1 class="text-3xl font-bold text-pink-700 mb-2">
                    Welcome Back, {{ Auth::user()->username }}! 🌸
                </h1>

                {{-- Subtitle --}}
                <p class="text-pink-600 text-lg">
                    Kamu berhasil login ke sistem Sakura Art Corner.
                </p>

                {{-- Divider aesthetic --}}
                <div class="mt-6 h-[1px] bg-pink-200/60"></div>

                {{-- Info section --}}
                <div class="mt-6 flex items-center gap-4">

                    {{-- Icon --}}
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-300 to-pink-500 
                                flex items-center justify-center text-white text-2xl shadow-md">
                        ✨
                    </div>

                    <div>
                        <p class="text-lg text-pink-700 font-medium">
                            Sistem siap digunakan.
                        </p>
                        <p class="text-pink-500 text-sm">
                            Akses menu di samping untuk mulai mengelola data.
                        </p>
                    </div>

                </div>

            </div> 

            {{-- STATISTIK RINGKAS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                {{-- Vendor Aktif --}}
                <div class="rounded-xl p-5 bg-white/70 border border-pink-200 shadow-sm">
                    <p class="text-sm text-pink-500 font-semibold uppercase tracking-wide">
                        Vendor Aktif
                    </p>
                    <p class="mt-2 text-3xl font-bold text-pink-700">
                        {{ $stats['vendor_aktif'] ?? 0 }}
                    </p>
                    <p class="text-xs text-pink-500 mt-1">
                        Total vendor yang masih berstatus aktif.
                    </p>
                </div>

                {{-- Barang Aktif --}}
                <div class="rounded-xl p-5 bg-white/70 border border-pink-200 shadow-sm">
                    <p class="text-sm text-pink-500 font-semibold uppercase tracking-wide">
                        Barang Aktif
                    </p>
                    <p class="mt-2 text-3xl font-bold text-pink-700">
                        {{ $stats['barang_aktif'] ?? 0 }}
                    </p>
                    <p class="text-xs text-pink-500 mt-1">
                        Item yang siap dijual / dikelola stoknya.
                    </p>
                </div>

                {{-- Pengadaan Approved --}}
                <div class="rounded-xl p-5 bg-white/70 border border-pink-200 shadow-sm">
                    <p class="text-sm text-pink-500 font-semibold uppercase tracking-wide">
                        Pengadaan Disetujui
                    </p>
                    <p class="mt-2 text-3xl font-bold text-pink-700">
                        {{ $stats['pengadaan_approve'] ?? 0 }}
                    </p>
                    <p class="text-xs text-pink-500 mt-1">
                        Pengadaan dengan status A (approved).
                    </p>
                </div>

                {{-- Penerimaan Diterima --}}
                <div class="rounded-xl p-5 bg-white/70 border border-pink-200 shadow-sm">
                    <p class="text-sm text-pink-500 font-semibold uppercase tracking-wide">
                        Penerimaan Diterima
                    </p>
                    <p class="mt-2 text-3xl font-bold text-pink-700">
                        {{ $stats['penerimaan_diterima'] ?? 0 }}
                    </p>
                    <p class="text-xs text-pink-500 mt-1">
                        Barang yang sudah benar-benar diterima.
                    </p>
                </div>

                {{-- Penjualan --}}
                <div class="rounded-xl p-5 bg-white/70 border border-pink-200 shadow-sm">
                    <p class="text-sm text-pink-500 font-semibold uppercase tracking-wide">
                        Transaksi Penjualan
                    </p>
                    <p class="mt-2 text-3xl font-bold text-pink-700">
                        {{ $stats['penjualan'] ?? 0 }}
                    </p>
                    <p class="text-xs text-pink-500 mt-1">
                        Total transaksi penjualan yang tercatat.
                    </p>
                </div>

                {{-- Barang tercatat di kartu stok (opsional) --}}
                <div class="rounded-xl p-5 bg-white/70 border border-pink-200 shadow-sm">
                    <p class="text-sm text-pink-500 font-semibold uppercase tracking-wide">
                        Barang di Kartu Stok
                    </p>
                    <p class="mt-2 text-3xl font-bold text-pink-700">
                        {{ $stats['barang_dalam_stok'] ?? 0 }}
                    </p>
                    <p class="text-xs text-pink-500 mt-1">
                        Jumlah barang yang punya histori di kartu stok.
                    </p>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
