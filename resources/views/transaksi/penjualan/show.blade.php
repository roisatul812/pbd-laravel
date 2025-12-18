<x-app-layout>
    <x-slot name="header">
        Detail Penjualan #{{ $header->idpenjualan }}
    </x-slot>

    <div>

        <div style="margin-bottom: 12px;">
            <p><strong>ID Penjualan:</strong> {{ $header->idpenjualan }}</p>
            <p><strong>Tanggal:</strong> {{ $header->created_at }}</p>
            <p><strong>User:</strong> {{ $header->username }}</p>
            <p>
                <strong>Margin:</strong>
                @if ($header->idmargin_penjualan)
                    {{ $header->nama_margin }} ({{ $header->margin_persen }}%)
                @else
                    -
                @endif
            </p>
            <p><strong>Subtotal:</strong> {{ $header->subtotal_nilai }}</p>
            <p><strong>PPN:</strong> {{ $header->ppn }}</p>
            <p><strong>Total:</strong> {{ $header->total_nilai }}</p>
        </div>

        <table border="1" cellpadding="4" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detail as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $row->nama_barang }}</td>
                        <td>{{ $row->jumlah }}</td>
                        <td>{{ $row->harga_satuan }}</td>
                        <td>{{ $row->sub_total }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Tidak ada detail penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 12px;">
            <a href="{{ route('transaksi.penjualan.index') }}">Kembali</a>
        </div>

    </div>
</x-app-layout>
