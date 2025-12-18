{{-- resources/views/transaksi/penerimaan/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Buat Penerimaan Baru
        </h2>
        <p class="mt-1 text-sm text-pink-400">
            Form penerimaan barang dari transaksi pengadaan.
        </p>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('transaksi.penerimaan.store') }}" method="POST">
                @csrf

                {{-- ============================
                     INFORMASI PENERIMAAN
                ============================= --}}
                <div class="bg-white/80 rounded-3xl shadow-sm border border-pink-100 mb-6">
                    <div class="px-8 py-6 border-b border-pink-100 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-pink-700">
                            Informasi Penerimaan
                        </h3>
                    </div>

                    <div class="px-8 py-6 grid grid-cols-1 md:grid-cols-3 gap-6">

                        {{-- PILIH PENGADAAN --}}
                        <div class="md:col-span-1">
                            <label for="idpengadaan" class="block text-sm font-medium text-pink-700 mb-1">
                                Pilih Pengadaan <span class="text-red-500">*</span>
                            </label>
                            <select id="idpengadaan" name="idpengadaan"
                                    class="w-full rounded-2xl border-pink-200 focus:border-pink-400 focus:ring-pink-300 text-sm">
                                <option value="">-- Pilih Pengadaan --</option>
                                @foreach ($pengadaan as $p)
                                    <option value="{{ $p->idpengadaan }}">
                                        #{{ $p->idpengadaan }} - {{ $p->nama_vendor }}
                                        ({{ \Carbon\Carbon::parse($p->tanggal_pengadaan)->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('idpengadaan')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- USER --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-700 mb-1">
                                User <span class="ml-2 text-[10px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 align-middle">AUTO</span>
                            </label>
                            <input type="text"
                                   class="w-full rounded-2xl border-pink-100 bg-pink-50 text-sm text-slate-600"
                                   value="{{ auth()->user()->username ?? auth()->user()->name }}"
                                   readonly>
                        </div>

                        {{-- TANGGAL --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-700 mb-1">
                                Tanggal <span class="ml-2 text-[10px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 align-middle">AUTO</span>
                            </label>
                            <input type="text"
                                   class="w-full rounded-2xl border-pink-100 bg-pink-50 text-sm text-slate-600"
                                   value="{{ now()->format('d/m/Y H:i') }}"
                                   readonly>
                        </div>

                    </div>
                </div>

                {{-- ============================
                     DETAIL BARANG DITERIMA
                ============================= --}}
                <div class="bg-white/80 rounded-3xl shadow-sm border border-pink-100">
                    <div class="px-8 py-4 border-b border-pink-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-pink-700">
                                Detail Barang yang Diterima
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">
                                Daftar barang akan muncul otomatis setelah pengadaan dipilih.
                            </p>
                        </div>

                        <span id="badgeJumlahBarang"
                              class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-pink-50 text-pink-600 border border-pink-200">
                            0 item
                        </span>
                    </div>

                    <div class="px-6 py-4 overflow-x-auto">
                        <table class="min-w-full text-xs md:text-sm border-separate border-spacing-y-1">
                            <thead>
                                <tr class="bg-pink-50 text-pink-700">
                                    <th class="px-3 py-2 text-center rounded-l-2xl">NO</th>
                                    <th class="px-3 py-2 text-left">NAMA BARANG</th>
                                    <th class="px-3 py-2 text-center">SATUAN</th>
                                    <th class="px-3 py-2 text-right">HARGA</th>
                                    <th class="px-3 py-2 text-center">DIPESAN</th>
                                    <th class="px-3 py-2 text-center">SUDAH DITERIMA</th>
                                    <th class="px-3 py-2 text-center">SISA</th>
                                    <th class="px-3 py-2 text-center">
                                        TERIMA SEKARANG <span class="text-red-500">*</span>
                                    </th>
                                    <th class="px-3 py-2 text-right rounded-r-2xl">SUBTOTAL</th>
                                </tr>
                            </thead>

                            <tbody id="barangContainer">
                                <tr>
                                    <td colspan="9" class="text-center py-6 text-slate-500">
                                        Pilih pengadaan terlebih dahulu.
                                    </td>
                                </tr>
                            </tbody>

                            <tfoot id="tableFooter" style="display: none;">
                                <tr>
                                    <td colspan="8" class="px-3 pt-4 pb-1 text-right text-xs font-medium text-slate-500">
                                        Total Penerimaan
                                    </td>
                                    <td class="px-3 pt-4 pb-1 text-right text-sm font-semibold text-pink-700">
                                        <span id="grandTotalDisplay">Rp 0</span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>

                        <p class="mt-4 text-xs text-slate-500">
                            Masukkan jumlah barang yang benar-benar diterima pada penerimaan ini.
                            Kolom boleh diisi <strong>0</strong> jika barang belum diambil.
                        </p>
                    </div>

                    <div class="px-8 py-5 border-t border-pink-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div class="text-xs text-slate-500">
                            Pastikan data sudah benar sebelum menyimpan penerimaan.
                        </div>

                        <div class="flex items-center gap-3 justify-end">
                            <a href="{{ route('transaksi.penerimaan.index') }}"
                               class="inline-flex items-center justify-center px-4 py-2 rounded-full border border-pink-200 text-sm font-medium text-pink-600 bg-white hover:bg-pink-50">
                                Batal
                            </a>
                            <button type="submit" id="btnSubmit"
                                    class="inline-flex items-center justify-center px-5 py-2 rounded-full text-sm font-semibold text-white bg-pink-500 hover:bg-pink-600 disabled:bg-pink-200 disabled:cursor-not-allowed"
                                    disabled>
                                Simpan Penerimaan
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- ============================
         SCRIPT: FILTER & PERHITUNGAN
    ============================= --}}
    <script>
        // Konversi data PHP ke JavaScript
        const allDetailsData = @json($allDetails ?? []);
        let detailBarang = [];

        const badgeJumlahBarang  = document.getElementById('badgeJumlahBarang');
        const tbodyBarang        = document.getElementById('barangContainer');
        const tableFooter        = document.getElementById('tableFooter');
        const grandTotalDisplay  = document.getElementById('grandTotalDisplay');
        const btnSubmit          = document.getElementById('btnSubmit');

        function formatNumber(num) {
            num = Number(num) || 0;
            return num.toLocaleString('id-ID');
        }

        function resetForm() {
            detailBarang = [];
            renderTable();
            grandTotalDisplay.textContent = 'Rp 0';
            btnSubmit.disabled = true;
        }

        // Hitung subtotal per baris & total keseluruhan
        function calculateTotal() {
            let grandTotal = 0;

            document.querySelectorAll('.jumlah-terima').forEach((input) => {
                const rowIndex = input.dataset.row;
                const harga    = Number(input.dataset.harga || 0);
                let qty        = Number(input.value || 0);

                const max = Number(input.getAttribute('max') || 0);
                if (qty < 0) qty = 0;
                if (qty > max) qty = max;
                input.value = qty;

                const subtotal = qty * harga;
                grandTotal += subtotal;

                const spanSubtotal = document.querySelector(`.subtotal-display[data-row="${rowIndex}"]`);
                if (spanSubtotal) {
                    spanSubtotal.textContent = 'Rp ' + formatNumber(subtotal);
                }
            });

            grandTotalDisplay.textContent = 'Rp ' + formatNumber(grandTotal);
            btnSubmit.disabled = (grandTotal === 0);
        }

        function renderTable() {
            if (!detailBarang || detailBarang.length === 0) {
                const isPengadaanSelected = document.getElementById('idpengadaan').value;
                tbodyBarang.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center py-6 text-slate-500">
                            ${isPengadaanSelected 
                                ? 'Tidak ada barang yang perlu diterima untuk pengadaan ini.' 
                                : 'Pilih pengadaan terlebih dahulu.'}
                        </td>
                    </tr>
                `;
                tableFooter.style.display = 'none';
                badgeJumlahBarang.textContent = '0 item';
                grandTotalDisplay.textContent = 'Rp 0';
                btnSubmit.disabled = true;
                return;
            }

            let html = '';
            detailBarang.forEach((item, index) => {
                html += `
                    <tr class="bg-pink-50/60 hover:bg-pink-50">
                        <td class="px-3 py-2 text-center rounded-l-2xl">${index + 1}</td>

                        <td class="px-3 py-2">
                            <div class="font-semibold text-slate-800 text-sm">
                                ${item.nama_barang || '-'}
                            </div>

                            <input type="hidden" name="barang[${index}][iddetail_pengadaan]" value="${item.iddetail_pengadaan}">
                            <input type="hidden" name="barang[${index}][idbarang]" value="${item.idbarang}">
                        </td>

                        <td class="px-3 py-2 text-center text-slate-700">
                            ${item.nama_satuan || '-'}
                        </td>

                        <td class="px-3 py-2 text-right text-slate-700">
                            Rp ${formatNumber(item.harga_satuan)}
                        </td>

                        <td class="px-3 py-2 text-center text-slate-700">
                            ${formatNumber(item.jumlah_pesan)}
                        </td>

                        <td class="px-3 py-2 text-center text-slate-700">
                            ${formatNumber(item.jumlah_diterima)}
                        </td>

                        <td class="px-3 py-2 text-center text-pink-600 font-semibold">
                            ${formatNumber(item.sisa_belum_terima)}
                        </td>

                        <td class="px-3 py-2 text-center">
                            <input
                                type="number"
                                name="barang[${index}][jumlah_terima]"
                                class="jumlah-terima w-24 rounded-2xl border-pink-200 text-center text-sm focus:border-pink-400 focus:ring-pink-300"
                                min="0"
                                max="${item.sisa_belum_terima}"
                                value="0"
                                data-row="${index}"
                                data-harga="${item.harga_satuan}"
                                step="0.01"
                            >
                        </td>

                        <td class="px-3 py-2 text-right text-slate-800 font-semibold rounded-r-2xl">
                            <span class="subtotal-display" data-row="${index}">Rp 0</span>
                        </td>
                    </tr>
                `;
            });

            tbodyBarang.innerHTML = html;
            tableFooter.style.display = '';
            badgeJumlahBarang.textContent = detailBarang.length + ' item';

            // Attach event listener untuk perhitungan
            document.querySelectorAll('.jumlah-terima').forEach((input) => {
                input.addEventListener('input', calculateTotal);
            });

            calculateTotal();
        }

        // ===========================
        // Event: ketika pengadaan dipilih
        // ===========================
        document.getElementById('idpengadaan').addEventListener('change', function () {
            const idpengadaan = this.value;

            if (!idpengadaan) {
                resetForm();
                return;
            }

            // Filter detail berdasarkan idpengadaan yang dipilih
            detailBarang = allDetailsData.filter(item => 
                item.idpengadaan == idpengadaan
            );

            if (detailBarang.length === 0) {
                // Tampilkan pesan tidak ada barang
                tbodyBarang.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center py-6 text-amber-600">
                            <svg class="w-12 h-12 mx-auto mb-2 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <div class="font-medium">Tidak ada barang yang perlu diterima</div>
                            <div class="text-xs text-slate-500 mt-1">Semua barang dari pengadaan ini sudah diterima lengkap.</div>
                        </td>
                    </tr>
                `;
                tableFooter.style.display = 'none';
                badgeJumlahBarang.textContent = '0 item';
                btnSubmit.disabled = true;
            } else {
                renderTable();
                btnSubmit.disabled = false;
            }
        });

        // Debug: Log data yang tersedia
        console.log('Total pengadaan tersedia:', {{ count($pengadaan ?? []) }});
        console.log('Total detail barang tersedia:', allDetailsData.length);
    </script>
</x-app-layout>