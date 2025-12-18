<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-pink-700">
            Detail Transaksi #{{ $header->idpenjualan }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white shadow rounded-lg mb-6">

        <div class="mb-4">
            <p><strong>Tanggal:</strong> {{ $header->created_at }}</p>
            <p><strong>Kasir:</strong> {{ $header->username }}</p>
            <p><strong>Status:</strong> {{ $header->status }}</p>
        </div>

        <table class="w-full border-collapse">
            <thead class="bg-pink-200 text-pink-900">
                <tr>
                    <th class="p-2 border">Barang</th>
                    <th class="p-2 border">Qty</th>
                    <th class="p-2 border">Harga</th>
                    <th class="p-2 border">Total</th>
                    <th class="p-2 border">PPN</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($detail as $d)
                    <tr class="hover:bg-pink-50">
                        <td class="p-2 border">{{ $d->nama_barang }}</td>
                        <td class="p-2 border text-center">{{ $d->qty }}</td>
                        <td class="p-2 border text-right">{{ number_format($d->harga_satuan) }}</td>
                        <td class="p-2 border text-right">{{ number_format($d->total_per_item) }}</td>
                        <td class="p-2 border text-right">{{ number_format($d->ppn_per_item) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 text-right font-semibold text-pink-700">
            <p>Subtotal: {{ number_format($header->subtotal_nilai) }}</p>
            <p>PPN: {{ number_format($header->ppn) }}</p>
            <p>Total: {{ number_format($header->total_nilai) }}</p>
        </div>

    </div>

</x-app-layout>
