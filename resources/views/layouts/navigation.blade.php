<nav class="bg-[#fde2eb]/90 backdrop-blur-md shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16">

            {{-- BRAND --}}
            <div class="flex items-center gap-3">
                <span class="text-pink-500 text-2xl">🌸</span>
                <span class="text-pink-700 font-semibold text-lg tracking-wide">
                    Sakura Art Corner
                </span>
            </div>

            {{-- MENU --}}
            <div class="hidden md:flex items-center space-x-8">

                @php
                    $base = "transition text-sm font-medium tracking-wide";
                    $inactive = "text-pink-700 hover:text-[#b3126f]";
                    $active = "text-[#b3126f] font-semibold border-b-2 border-[#b3126f] pb-1";
                @endphp

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? $active : $inactive }} {{ $base }}">
                    Dashboard
                </a>

                @if(Auth::user()->idrole == 1)
                    <a href="{{ route('barang.index') }}"
                    class="{{ request()->is('master/barang*') ? $active : $inactive }} {{ $base }}">
                        Master Barang
                    </a>

                    <a href="{{ route('vendor.index') }}"
                    class="{{ request()->is('master/vendor*') ? $active : $inactive }} {{ $base }}">
                        Master Vendor
                    </a>

                    <a href="{{ route('satuan.index') }}"
                    class="{{ request()->is('master/satuan*') ? $active : $inactive }} {{ $base }}">
                        Master Satuan
                    </a>

                    <a href="{{ route('margin.index') }}"
                    class="{{ request()->is('master/margin*') ? $active : $inactive }} {{ $base }}">
                        Margin Penjualan
                    </a>

                    <a href="{{ route('user.index') }}"
                    class="{{ request()->is('master/user*') ? $active : $inactive }} {{ $base }}">
                        User Management
                    </a>
                @endif

                <a href="{{ route('pengadaan.index') }}"
                   class="{{ request()->is('transaksi/pengadaan*') ? $active : $inactive }} {{ $base }}">
                    Pengadaan
                </a>

                <a href="{{ route('penerimaan.index') }}"
                   class="{{ request()->is('transaksi/penerimaan*') ? $active : $inactive }} {{ $base }}">
                    Penerimaan
                </a>

                <a href="{{ route('penjualan.index') }}"
                   class="{{ request()->is('transaksi/penjualan*') ? $active : $inactive }} {{ $base }}">
                    Penjualan
                </a>

                <a href="{{ route('laporan.transaksi') }}"
                   class="{{ request()->is('laporan/transaksi') ? $active : $inactive }} {{ $base }}">
                    Laporan
                </a>

                <a href="{{ route('laporan.stok') }}"
                   class="{{ request()->is('laporan/stok-summary') ? $active : $inactive }} {{ $base }}">
                    Stok
                </a>

            </div>

            {{-- DROPDOWN USER (sudah bagus) --}}
            <div class="hidden md:flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 bg-[#fce7f2] hover:bg-[#f9d2e4]
                                     text-pink-800 rounded-xl shadow-sm transition">
                            {{ Auth::user()->username }}
                            <svg class="ml-2 h-4 w-4 text-pink-700" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                class="text-pink-700 hover:bg-pink-100"
                                href="{{ route('logout') }}"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

        </div>
    </div>
</nav>
