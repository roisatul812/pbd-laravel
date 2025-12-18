<div class="w-64 h-screen bg-[#f7d3e8]/70 border-r border-pink-300 shadow-lg p-6  
            flex flex-col fixed overflow-y-auto">

    {{-- LOGO --}}
    <div class="flex items-center gap-3 mb-10">
        <span class="text-pink-500 text-4xl">🌸</span>
        <div class="text-pink-700 font-bold text-xl leading-5">
            Sakura Art<br>Corner
        </div>
    </div>

    {{-- MENU --}}
    <nav class="flex flex-col gap-3 text-pink-800 font-semibold">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="px-3 py-2 rounded-lg transition 
           {{ request()->routeIs('dashboard') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
            Dashboard
        </a>

        {{-- MASTER DATA (khusus role 1) --}}
        @if (Auth::user() && Auth::user()->idrole == 1)
            <div class="mt-4">
                <div class="text-sm text-pink-600 font-bold uppercase mb-1">Master Data</div>

                <a href="{{ route('master.barang.index') }}"
                   class="block px-3 py-2 rounded-lg 
                   {{ request()->routeIs('master.barang.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                    • Barang
                </a>

                <a href="{{ route('master.vendor.index') }}"
                   class="block px-3 py-2 rounded-lg
                   {{ request()->routeIs('master.vendor.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                    • Vendor
                </a>

                <a href="{{ route('master.satuan.index') }}"
                   class="block px-3 py-2 rounded-lg
                   {{ request()->routeIs('master.satuan.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                    • Satuan
                </a>

                <a href="{{ route('master.margin.index') }}"
                   class="block px-3 py-2 rounded-lg
                   {{ request()->routeIs('master.margin.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                    • Margin Penjualan
                </a>

                <a href="{{ route('master.user.index') }}"
                   class="block px-3 py-2 rounded-lg
                   {{ request()->routeIs('master.user.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                    • User 
                </a>
                <a href="{{ route('master.role.index') }}"
                   class="block px-3 py-2 rounded-lg
                   {{ request()->routeIs('master.role.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                    • Role 
                </a>
            </div>
        @endif

        {{-- TRANSAKSI --}}
        <div class="mt-4">
            <div class="text-sm text-pink-600 font-bold uppercase mb-1">Transaksi</div>

            <a href="{{ route('transaksi.pengadaan.index') }}"
               class="block px-3 py-2 rounded-lg
               {{ request()->routeIs('transaksi.pengadaan.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                • Pengadaan
            </a>

            <a href="{{ route('transaksi.penerimaan.index') }}"
               class="block px-3 py-2 rounded-lg
               {{ request()->routeIs('transaksi.penerimaan.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                • Penerimaan
            </a>

            {{-- <a href="{{ route('transaksi.retur.index') }}"
               class="block px-3 py-2 rounded-lg
               {{ request()->routeIs('transaksi.retur.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                • Retur
            </a>--}}

            <a href="{{ route('transaksi.penjualan.index') }}"
               class="block px-3 py-2 rounded-lg
               {{ request()->routeIs('transaksi.penjualan.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                • Penjualan
            </a>
        </div>

        {{-- LAPORAN --}}
        <div class="mt-4">
            <div class="text-sm text-pink-600 font-bold uppercase mb-1">Laporan</div>

            {{-- <a href="{{ route('laporan.transaksi.index') }}"
               class="block px-3 py-2 rounded-lg
               {{ request()->routeIs('laporan.transaksi.index') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                • Laporan Transaksi
            </a> --}}

            <a href="{{ route('laporan.stok.index') }}"
                class="block px-3 py-2 rounded-lg
                {{ request()->routeIs('laporan.stok.*') ? 'bg-pink-300/60 text-pink-900' : 'hover:bg-pink-200/60' }}">
                    • Stok Summary
            </a>
        </div>
    </nav>

</div>
