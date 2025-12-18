<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Pengadaan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            {{-- CARD UTAMA --}}
            <div class="bg-white/80 shadow-xl rounded-3xl border border-pink-100 overflow-hidden">

                {{-- HEADER CARD --}}
                <div class="px-8 pt-6 pb-4 bg-gradient-to-r from-pink-100 to-pink-50 border-b border-pink-100">
                    <h3 class="text-xl font-semibold text-pink-700">
                        Buat Pengadaan
                    </h3>
                    <p class="text-sm text-pink-500 mt-1">
                        Buat data pengadaan baru untuk Sakura Art Corner.
                    </p>
                </div>

                {{-- FORM --}}
                <form action="{{ route('transaksi.pengadaan.store') }}" method="POST" class="px-8 pb-8 pt-6 space-y-8">
                    @csrf

                    {{-- ALERT ERROR --}}
                    @if(session('error'))
                        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- INFORMASI HEADER PENGADAAN --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- VENDOR --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-700 mb-1">
                                Vendor <span class="text-red-500">*</span>
                            </label>
                            <select
                                name="idvendor"
                                id="idvendor"
                                class="w-full rounded-full border-pink-200 focus:ring-pink-400 focus:border-pink-400 text-sm"
                                required
                            >
                                <option value="">-- Pilih Vendor --</option>
                                @foreach($vendorAktif as $v)
                                    <option value="{{ $v->idvendor }}">
                                        {{ $v->nama_vendor }}
                                    </option>
                                @endforeach
                            </select>
                            @error('idvendor')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- TANGGAL + USER --}}
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-pink-700 mb-1">
                                    Tanggal Pengadaan
                                </label>
                                <input
                                    type="text"
                                    class="w-full rounded-full border-pink-200 bg-pink-50 text-sm text-pink-700"
                                    value="{{ now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}"
                                    readonly
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-pink-700 mb-1">
                                    Dibuat oleh
                                </label>
                                <input
                                    type="text"
                                    class="w-full rounded-full border-pink-200 bg-pink-50 text-sm text-pink-700"
                                    value="{{ $userLogin->username ?? 'user' }}"
                                    readonly
                                >
                            </div>
                        </div>
                    </div>

                    {{-- DETAIL BARANG PENGADAAN --}}
                    <div>
                        <div class="mb-3">
                            <h4 class="text-sm font-semibold text-pink-700">
                                Detail Barang Pengadaan
                            </h4>
                            <p class="text-xs text-pink-500">
                                Tambahkan satu atau lebih barang yang akan dipesan dari vendor ini.
                            </p>
                        </div>

                        <div class="bg-pink-50 rounded-3xl border border-pink-100 overflow-hidden">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="bg-pink-100 text-pink-700">
                                        <th class="px-6 py-3 text-left">Barang</th>
                                        <th class="px-4 py-3 text-center w-32">Jumlah</th>
                                        <th class="px-4 py-3 text-center w-40">Harga (Rp)</th>
                                        <th class="px-4 py-3 text-center w-40">Sub Total</th>
                                        <th class="px-4 py-3 text-center w-24">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="detail-body">
                                    {{-- baris detail + baris tombol akan diisi JS --}}
                                </tbody>
                                <tfoot>
                                    <tr class="bg-pink-100/70">
                                        <td colspan="3" class="px-6 py-3 text-right font-semibold text-pink-700">
                                            Grand Total
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-pink-700">
                                            <span id="grand-total-display">Rp0</span>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- ACTION BUTTONS --}}
                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-2">
                        <a href="{{ route('transaksi.pengadaan.index') }}"
                           class="inline-flex items-center justify-center px-6 py-2 rounded-full border border-pink-200 text-sm text-pink-600 bg-white hover:bg-pink-50 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center px-6 py-2 rounded-full text-sm font-semibold text-white bg-pink-500 hover:bg-pink-600 shadow-md shadow-pink-200 transition">
                            Simpan Pengadaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===================== JS LOGIC ===================== --}}
    <script>
        // data barang dari PHP
        const barangAktif = @json($barangAktif);
        let rowCounter = 0;

        const tbody = document.getElementById('detail-body');
        const grandTotalDisplay = document.getElementById('grand-total-display');

        function formatRupiah(angka) {
            const n = Math.floor(angka || 0);
            return 'Rp' + n.toLocaleString('id-ID');
        }

        function hitungGrandTotal() {
            let total = 0;
            document.querySelectorAll('.subtotal-input').forEach((el) => {
                const val = parseInt(el.value || '0', 10);
                if (!isNaN(val)) total += val;
            });
            grandTotalDisplay.textContent = formatRupiah(total);
        }

        function buildOptionsBarang() {
            const idvendor = document.getElementById('idvendor').value;
            const allSelect = document.querySelectorAll('.select-barang');

            allSelect.forEach(select => {
                const current = select.value || '';
                select.innerHTML = '<option value="">-- Pilih Barang --</option>';

                barangAktif
                    .filter(b => !idvendor || String(b.idvendor) === String(idvendor))
                    .forEach(b => {
                        const opt = document.createElement('option');
                        opt.value = b.idbarang;
                        opt.textContent = b.nama_barang;
                        opt.dataset.harga = b.harga;
                        if (String(b.idbarang) === String(current)) {
                            opt.selected = true;
                        }
                        select.appendChild(opt);
                    });
            });
        }

        function addDetailRow() {
            rowCounter++;

            const tr = document.createElement('tr');
            tr.id = `row-${rowCounter}`;
            tr.className = "border-t border-pink-100";

            tr.innerHTML = `
                <td class="px-6 py-3">
                    <select
                        name="items[${rowCounter}][idbarang]"
                        class="select-barang w-full rounded-full border-pink-200 focus:ring-pink-400 focus:border-pink-400 text-sm bg-white"
                        required
                        data-row="${rowCounter}"
                    >
                        <option value="">-- Pilih Barang --</option>
                    </select>
                </td>
                <td class="px-4 py-3 text-center">
                    <input
                        type="number"
                        min="1"
                        value="1"
                        name="items[${rowCounter}][jumlah]"
                        class="jumlah-input w-20 text-center rounded-full border-pink-200 focus:ring-pink-400 focus:border-pink-400 text-sm"
                        data-row="${rowCounter}"
                    >
                </td>
                <td class="px-4 py-3 text-center">
                    <input
                        type="text"
                        class="harga-display w-full text-center rounded-full border-pink-200 bg-pink-50 text-sm"
                        value="0"
                        readonly
                        data-row="${rowCounter}"
                    >
                </td>
                <td class="px-4 py-3 text-right">
                    <input
                        type="hidden"
                        class="subtotal-input"
                        name="items[${rowCounter}][subtotal]"
                        value="0"
                        data-row="${rowCounter}"
                    >
                    <span class="subtotal-display text-pink-700 font-medium" data-row="${rowCounter}">Rp0</span>
                </td>
                <td class="px-4 py-3 text-center">
                    <button type="button"
                        class="text-xs text-pink-500 hover:text-pink-700"
                        onclick="hapusRow(${rowCounter})">
                        Hapus
                    </button>
                </td>
            `;

            let trButton = document.getElementById('row-add-button');
            if (!trButton) {
                trButton = document.createElement('tr');
                trButton.id = 'row-add-button';
                trButton.innerHTML = `
                    <td class="px-6 pb-4 pt-0" colspan="5">
                        <button type="button"
                            class="mt-2 w-full sm:w-auto inline-flex items-center justify-center px-6 py-2 rounded-full border border-pink-300 bg-white text-sm font-medium text-pink-600 hover:bg-pink-50 transition"
                            onclick="addDetailRow()">
                            + Tambah Barang
                        </button>
                    </td>
                `;
            }

            tbody.appendChild(tr);
            tbody.appendChild(trButton);

            buildOptionsBarang();
            attachRowEvents(rowCounter);
        }

        function hapusRow(rowId) {
            const tr = document.getElementById(`row-${rowId}`);
            if (tr) tr.remove();
            hitungGrandTotal();

            if (document.querySelectorAll('#detail-body tr[id^="row-"]').length === 0) {
                let btnRow = document.getElementById('row-add-button');
                if (!btnRow) {
                    btnRow = document.createElement('tr');
                    btnRow.id = 'row-add-button';
                    btnRow.innerHTML = `
                        <td class="px-6 pb-4 pt-3" colspan="5">
                            <button type="button"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2 rounded-full border border-pink-300 bg-white text-sm font-medium text-pink-600 hover:bg-pink-50 transition"
                                onclick="addDetailRow()">
                                + Tambah Barang
                            </button>
                        </td>
                    `;
                }
                tbody.appendChild(btnRow);
            }
        }

        function hitungSubtotal(rowId) {
            const hargaInput = document.querySelector(`.harga-display[data-row="${rowId}"]`);
            const jumlahInput = document.querySelector(`.jumlah-input[data-row="${rowId}"]`);
            const subtotalHidden = document.querySelector(`.subtotal-input[data-row="${rowId}"]`);
            const subtotalLabel = document.querySelector(`.subtotal-display[data-row="${rowId}"]`);

            const harga = parseInt(hargaInput.dataset.raw || '0', 10);
            const qty   = parseInt(jumlahInput.value || '0', 10);

            const subtotal = (isNaN(harga) ? 0 : harga) * (isNaN(qty) ? 0 : qty);

            subtotalHidden.value = subtotal;
            subtotalLabel.textContent = formatRupiah(subtotal);

            hitungGrandTotal();
        }

        function attachRowEvents(rowId) {
            const selectBarang = document.querySelector(`.select-barang[data-row="${rowId}"]`);
            const jumlahInput  = document.querySelector(`.jumlah-input[data-row="${rowId}"]`);
            const hargaDisplay = document.querySelector(`.harga-display[data-row="${rowId}"]`);

            selectBarang.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                const harga = parseInt(opt.dataset.harga || '0', 10);
                hargaDisplay.value = formatRupiah(harga);
                hargaDisplay.dataset.raw = harga;
                hitungSubtotal(rowId);
            });

            jumlahInput.addEventListener('input', function () {
                if (this.value === '' || parseInt(this.value, 10) < 1) {
                    this.value = 1;
                }
                hitungSubtotal(rowId);
            });
        }

        document.getElementById('idvendor').addEventListener('change', function () {
            buildOptionsBarang();
            document.querySelectorAll('.harga-display').forEach(el => {
                el.value = 'Rp0';
                el.dataset.raw = '0';
            });
            document.querySelectorAll('.subtotal-input').forEach(el => el.value = '0');
            document.querySelectorAll('.subtotal-display').forEach(el => el.textContent = 'Rp0');
            hitungGrandTotal();
        });

        document.addEventListener('DOMContentLoaded', function () {
            addDetailRow();
        });
    </script>
</x-app-layout>
