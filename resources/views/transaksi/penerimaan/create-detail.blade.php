<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Tambah Detail Penerimaan
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto mt-6 bg-white p-6 rounded-lg shadow">

        {{-- HEADER PENGADAAN --}}
        <div class="mb-6 border-b pb-4">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Informasi Pengadaan</h3>

            <table class="text-sm">
                <tr>
                    <td class="pr-4 text-gray-600">ID Pengadaan</td>
                    <td>: {{ $data->idpengadaan }}</td>
                </tr>

                <tr>
                    <td class="pr-4 text-gray-600">Tanggal Pengadaan</td>
                    <td>:
                        {{ \Carbon\Carbon::parse($data->created_at)->format('d/m/Y H:i') }}
                    </td>
                </tr>

                <tr>
                    <td class="pr-4 text-gray-600">Vendor</td>
                    <td>: {{ $data->nama_vendor }}</td>
                </tr>

                <tr>
                    <td class="pr-4 text-gray-600">Dibuat Oleh</td>
                    <td>: {{ $data->created_by }}</td>
                </tr>
            </table>
        </div>

        {{-- FORM TAMBAH DETAIL --}}
        <form action="{{ route('transaksi.penerimaan.storeDetail', $data->idpengadaan) }}" method="POST">
            @csrf

            {{-- PILIH ITEM --}}
            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Pilih Item Pengadaan</label>
                <select name="iddetail_pengadaan" class="w-full border rounded p-2" required>
                    <option value="">-- Pilih Barang --</option>

                    @foreach ($detail as $d)
                        <option value="{{ $d->iddetail_pengadaan }}"
                            data-harga="{{ $d->harga_satuan }}">
                            {{ $d->nama_barang }}
                            — Pesan: {{ $d->jumlah_pesan }}
                            — Diterima: {{ $d->jumlah_diterima }}
                            — Sisa: {{ $d->sisa_belum_terima }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- INPUT JUMLAH & HARGA --}}
            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block text-gray-700 mb-1">Jumlah Terima</label>
                    <input type="number" name="jumlah_terima" min="1"
                        class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block text-gray-700 mb-1">Harga Satuan</label>
                    <input type="number" name="harga_satuan_terima" min="0"
                        class="w-full border rounded p-2 bg-gray-100" id="hargaField" readonly>
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('transaksi.penerimaan.create') }}"
                    class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg">
                    Batal
                </a>

                <button type="submit"
                    class="px-4 py-2 bg-pink-600 hover:bg-pink-700 text-white rounded-lg">
                    Simpan Detail
                </button>
            </div>

        </form>
    </div>

    {{-- SCRIPT AUTO-HARGA --}}
    <script>
        const selectItem = document.querySelector('select[name="iddetail_pengadaan"]');
        const hargaField = document.querySelector('#hargaField');

        selectItem.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const harga = selected.getAttribute('data-harga') || 0;
            hargaField.value = harga;
        });
    </script>

</x-app-layout>
