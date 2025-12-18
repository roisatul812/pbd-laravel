<x-app-layout>
    <x-slot name="header">
        Edit Pengadaan #{{ $header->idpengadaan }}
    </x-slot>

    <div>

        {{-- Info status --}}
        <p>
            Status saat ini: <strong>{{ $header->status }}</strong>
            (hanya DRAFT yang dapat diubah)
        </p>

        {{-- Error validasi --}}
        @if ($errors->any())
            <div>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Flash error --}}
        @if (session('error'))
            <div>{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('transaksi.pengadaan.update', $header->idpengadaan) }}">
            @csrf
            @method('PUT')

            {{-- Pilih vendor --}}
            <div style="margin-bottom: 8px;">
                <label for="idvendor">Pilih Vendor</label><br>
                <select name="idvendor" id="idvendor">
                    <option value="">-- Pilih Vendor --</option>
                    @foreach($vendor as $v)
                        <option value="{{ $v->idvendor }}"
                            {{ $v->idvendor == $header->idvendor ? 'selected' : '' }}>
                            {{ $v->nama_vendor }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol tambah baris --}}
            <div style="margin-bottom: 8px;">
                <button type="button" id="addRow">
                    + Tambah Baris Barang
                </button>
            </div>

            {{-- Tabel detail --}}
            <table border="1" cellpadding="4" cellspacing="0">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="detail-body">
                    @php $grand = 0; @endphp
                    @foreach($detail as $row)
                        @php $grand += $row->sub_total; @endphp
                        <tr>
                            <td>
                                <select name="idbarang[]" class="barangSelect" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barangList as $b)
                                        <option value="{{ $b->idbarang }}"
                                                data-harga="{{ $b->harga }}"
                                                {{ $b->idbarang == $row->idbarang ? 'selected' : '' }}>
                                            {{ $b->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="hargaCell">{{ $row->harga_satuan }}</td>
                            <td>
                                <input type="number"
                                       name="jumlah[]"
                                       class="jumlahInput"
                                       value="{{ $row->jumlah }}"
                                       min="1">
                            </td>
                            <td class="subtotalCell">{{ $row->sub_total }}</td>
                            <td>
                                <button type="button" class="removeRow">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Grand total tampilan saja --}}
            <div style="margin-top: 8px;">
                <strong>Grand Total: </strong>
                <span id="grandTotal">{{ $grand }}</span>
            </div>

            <div style="margin-top: 12px;">
                <a href="{{ route('transaksi.pengadaan.index') }}">Batal</a>
                <button type="submit">Simpan Perubahan Draft</button>
            </div>
        </form>
    </div>
</x-app-layout>

<script>
    // daftar barang untuk vendor saat ini (dari PHP ke JS)
    let barangList = @json($barangList);

    const addRowBtn = document.getElementById('addRow');
    const tbody     = document.getElementById('detail-body');
    const vendorSel = document.getElementById('idvendor');

    // enable/disable tombol tambah baris
    if (addRowBtn) {
        addRowBtn.disabled = (barangList.length === 0);
    }

    // ketika vendor berubah -> load barang baru via AJAX, kosongkan detail
    vendorSel.addEventListener('change', function () {
        const vendorId = this.value;

        if (!vendorId) {
            barangList = [];
            if (addRowBtn) addRowBtn.disabled = true;
            tbody.innerHTML = '';
            updateTotal();
            return;
        }

        fetch('/ajax/barang-by-vendor/' + vendorId)
            .then(res => res.json())
            .then(data => {
                barangList = data;
                if (addRowBtn) addRowBtn.disabled = (barangList.length === 0);
                tbody.innerHTML = '';
                updateTotal();
            })
            .catch(err => {
                console.error(err);
                barangList = [];
                if (addRowBtn) addRowBtn.disabled = true;
                tbody.innerHTML = '';
                updateTotal();
            });
    });

    // tambah baris baru
    addRowBtn.addEventListener('click', function () {
        if (barangList.length === 0) {
            alert('Vendor ini belum memiliki barang.');
            return;
        }

        const rowHtml = `
            <tr>
                <td>
                    <select name="idbarang[]" class="barangSelect" required>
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
                <td class="hargaCell">0</td>
                <td>
                    <input type="number" name="jumlah[]" class="jumlahInput" value="1" min="1">
                </td>
                <td class="subtotalCell">0</td>
                <td>
                    <button type="button" class="removeRow">Hapus</button>
                </td>
            </tr>
        `;

        tbody.insertAdjacentHTML('beforeend', rowHtml);
        updateTotal();
    });

    // event dinamis: ganti barang / jumlah
    document.addEventListener('change', function (e) {
        // pilih barang -> isi harga + subtotal
        if (e.target.classList.contains('barangSelect')) {
            const select = e.target;
            const row    = select.closest('tr');
            const harga  = parseInt(select.selectedOptions[0]?.dataset.harga || '0', 10);

            row.querySelector('.hargaCell').innerText = harga;
            updateSubtotal(row);
        }

        // ubah jumlah -> update subtotal
        if (e.target.classList.contains('jumlahInput')) {
            const row = e.target.closest('tr');
            updateSubtotal(row);
        }
    });

    // hapus baris
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('removeRow')) {
            const row = e.target.closest('tr');
            row.remove();
            updateTotal();
        }
    });

    function updateSubtotal(row) {
        const select       = row.querySelector('.barangSelect');
        const harga        = parseInt(select.selectedOptions[0]?.dataset.harga || '0', 10);
        const jumlahInput  = row.querySelector('.jumlahInput');
        const jumlah       = parseInt(jumlahInput.value || '0', 10);
        const subtotal     = harga * jumlah;

        row.querySelector('.subtotalCell').innerText = subtotal;
        updateTotal();
    }

    function updateTotal() {
        let total = 0;
        document.querySelectorAll('.subtotalCell').forEach(cell => {
            total += parseInt(cell.innerText || '0', 10);
        });
        document.getElementById('grandTotal').innerText = total;
    }

    // saat halaman pertama kali load, hitung ulang total dari data awal
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#detail-body tr').forEach(row => {
            updateSubtotal(row);
        });
    });
</script>
