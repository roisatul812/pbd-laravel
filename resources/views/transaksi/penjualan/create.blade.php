<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Penjualan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            {{-- CARD UTAMA --}}
            <div class="bg-white/80 shadow-xl rounded-3xl border border-pink-100 overflow-hidden">

                {{-- HEADER CARD --}}
                <div class="px-8 pt-6 pb-4 bg-gradient-to-r from-pink-100 to-pink-50 border-b border-pink-100">
                    <h3 class="text-xl font-semibold text-pink-700">
                        Buat Penjualan
                    </h3>
                    <p class="text-sm text-pink-500 mt-1">
                        Catat transaksi penjualan untuk Sakura Art Corner.
                    </p>

                    <div class="mt-3 inline-flex items-center px-4 py-1.5 rounded-full bg-pink-50 border border-pink-200 text-xs text-pink-700">
                        <span class="font-semibold mr-1">Margin aktif:</span>
                        <span>{{ $margin->persen }}%</span>
                    </div>
                </div>

                {{-- FORM --}}
                <form method="POST"
                      action="{{ route('transaksi.penjualan.store') }}"
                      class="px-8 pb-8 pt-6 space-y-8">
                    @csrf

                    {{-- ALERT ERROR --}}
                    @if (session('error'))
                        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- DETAIL BARANG PENJUALAN --}}
                    <div>
                        <div class="mb-3">
                            <h4 class="text-sm font-semibold text-pink-700">
                                Detail Barang Penjualan
                            </h4>
                            <p class="text-xs text-pink-500">
                                Tambahkan barang yang akan dijual. Harga jual dihitung dari harga dasar + margin aktif.
                            </p>
                        </div>

                        <div class="bg-pink-50 rounded-3xl border border-pink-100 overflow-hidden">
                            <div class="px-6 pt-4 pb-2">
                                <button type="button"
                                        id="addRow"
                                        class="inline-flex items-center justify-center px-5 py-2 rounded-full border border-pink-300 bg-white text-sm font-medium text-pink-600 hover:bg-pink-50 transition">
                                    + Tambah Barang
                                </button>
                            </div>

                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="bg-pink-100 text-pink-700">
                                        <th class="px-6 py-3 text-left">Barang</th>
                                        <th class="px-4 py-3 text-right w-32">Harga Dasar</th>
                                        <th class="px-4 py-3 text-right w-40">Harga Jual (±)</th>
                                        <th class="px-4 py-3 text-center w-24">Jumlah</th>
                                        <th class="px-4 py-3 text-right w-40">Subtotal (±)</th>
                                        <th class="px-4 py-3 text-center w-24">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="penjualan-body">
                                    {{-- baris akan diisi dengan JS --}}
                                </tbody>
                                <tfoot>
                                    <tr class="bg-pink-100/70">
                                        <td colspan="4" class="px-6 py-3 text-right font-semibold text-pink-700">
                                            Perkiraan Grand Total
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-pink-700">
                                            <span id="grandTotal">Rp0</span>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="px-6 pt-0 pb-4 text-xs text-pink-500">
                                            PPN 10% akan dihitung otomatis di database melalui Stored Procedure.
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- ACTION BUTTONS --}}
                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-2">
                        <a href="{{ route('transaksi.penjualan.index') }}"
                           class="inline-flex items-center justify-center px-6 py-2 rounded-full border border-pink-200 text-sm text-pink-600 bg-white hover:bg-pink-50 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center px-6 py-2 rounded-full text-sm font-semibold text-white bg-pink-500 hover:bg-pink-600 shadow-md shadow-pink-200 transition">
                            Simpan Penjualan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===================== JS LOGIC ===================== --}}
    <script>
        // data barang + margin untuk JS
        let barangList   = @json($barang);
        let marginPersen = {{ (int) $margin->persen }};

        const tbody     = document.getElementById('penjualan-body');
        const addRowBtn = document.getElementById('addRow');
        const grandSpan = document.getElementById('grandTotal');

        function formatRupiah(angka) {
            const n = Math.floor(angka || 0);
            return 'Rp' + n.toLocaleString('id-ID');
        }

        addRowBtn.addEventListener('click', function () {
            if (barangList.length === 0) {
                alert('Belum ada barang aktif.');
                return;
            }

            const rowHtml = `
                <tr class="border-t border-pink-100">
                    <td class="px-6 py-3">
                        <select name="idbarang[]" class="barangSelect w-full rounded-full border-pink-200 focus:ring-pink-400 focus:border-pink-400 text-sm bg-white" required>
                            <option value="">-- Pilih Barang --</option>
                            ${
                                barangList.map(b => `
                                    <option value="${b.idbarang}" data-harga="${b.harga}">
                                        ${b.nama}
                                    </option>
                                `).join('')
                            }
                        </select>
                    </td>
                    <td class="px-4 py-3 text-right hargaDasarCell">Rp0</td>
                    <td class="px-4 py-3 text-right hargaJualCell">Rp0</td>
                    <td class="px-4 py-3 text-center">
                        <input type="number" name="jumlah[]" class="jumlahInput w-20 text-center rounded-full border-pink-200 focus:ring-pink-400 focus:border-pink-400 text-sm" min="1" value="1">
                    </td>
                    <td class="px-4 py-3 text-right subtotalCell">Rp0</td>
                    <td class="px-4 py-3 text-center">
                        <button type="button" class="removeRow text-xs text-pink-500 hover:text-pink-700">
                            Hapus
                        </button>
                    </td>
                </tr>
            `;

            tbody.insertAdjacentHTML('beforeend', rowHtml);
            updateTotal();
        });

        document.addEventListener('change', function (e) {
            // pilih barang
            if (e.target.classList.contains('barangSelect')) {
                const select = e.target;
                const row    = select.closest('tr');
                const harga  = parseInt(select.selectedOptions[0]?.dataset.harga || '0', 10);

                const hargaDasarCell = row.querySelector('.hargaDasarCell');
                const hargaJualCell  = row.querySelector('.hargaJualCell');

                // harga dasar
                hargaDasarCell.innerText = formatRupiah(harga);
                hargaDasarCell.dataset.raw = harga;

                // harga jual ≈ harga dasar + margin
                const marginValue = Math.floor(harga * (marginPersen / 100));
                const hargaJual   = harga + marginValue;

                hargaJualCell.innerText = formatRupiah(hargaJual);
                hargaJualCell.dataset.raw = hargaJual;

                updateSubtotal(row);
            }

            // ubah jumlah
            if (e.target.classList.contains('jumlahInput')) {
                const row = e.target.closest('tr');
                updateSubtotal(row);
            }
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('removeRow')) {
                const row = e.target.closest('tr');
                row.remove();
                updateTotal();
            }
        });

        function updateSubtotal(row) {
            const hargaJualCell = row.querySelector('.hargaJualCell');
            const jumlahInput   = row.querySelector('.jumlahInput');

            const hargaJual = parseInt(hargaJualCell?.dataset.raw || '0', 10);
            const jumlah    = parseInt(jumlahInput?.value || '0', 10);

            const subtotal  = (isNaN(hargaJual) ? 0 : hargaJual) * (isNaN(jumlah) ? 0 : jumlah);

            const subtotalCell = row.querySelector('.subtotalCell');
            subtotalCell.innerText = formatRupiah(subtotal);
            subtotalCell.dataset.raw = subtotal;

            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            document.querySelectorAll('.subtotalCell').forEach(cell => {
                total += parseInt(cell.dataset.raw || '0', 10);
            });
            grandSpan.innerText = formatRupiah(total);
        }
    </script>
</x-app-layout>
