<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Penerimaan;
use App\Models\DetailPenerimaan;
use App\Models\DetailPengadaan;

class PenerimaanController extends Controller
{
    // HALAMAN DAFTAR PENERIMAAN
    public function index()
    {
        // pakai view v_penerimaanheader yang sudah ada di SQL kamu
        $data = DB::table('v_penerimaanheader')
            ->orderByDesc('idpenerimaan')
            ->get();

        return view('transaksi.penerimaan.index', [
            'penerimaan' => $data,
        ]);
    }

    // FORM BUAT PENERIMAAN BARU
    public function create()
    {
        // view pengadaan yang belum selesai (dari SQL dump)
        $pengadaan = DB::table('v_pengadaan_belum_selesai')->get();

        // semua detail pengadaan + info barang/satuan
        $allDetails = DB::table('v_detailpengadaanlengkap')->get();

        return view('transaksi.penerimaan.create', [
            'pengadaan'   => $pengadaan,
            'allDetails'  => $allDetails,
        ]);
    }

    // SIMPAN PENERIMAAN
    public function store(Request $request)
    {
        // ===== 1. VALIDASI INPUT DARI FORM =====
        $data = $request->validate([
            'idpengadaan' => ['required', 'exists:pengadaan,idpengadaan'],

            'barang' => ['required', 'array'],

            'barang.*.iddetail_pengadaan' => ['required', 'exists:detail_pengadaan,iddetail_pengadaan'],
            'barang.*.idbarang'           => ['required', 'exists:barang,idbarang'],
            'barang.*.jumlah_terima'      => ['nullable', 'integer', 'min:0'],
        ]);

        // Ambil baris yang jumlah_terima > 0
        $barangAktif = collect($data['barang'])
            ->filter(function ($row) {
                return (int) ($row['jumlah_terima'] ?? 0) > 0;
            });

        if ($barangAktif->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['barang' => 'Minimal satu barang harus memiliki jumlah diterima lebih dari 0.']);
        }

        DB::beginTransaction();

        try {
            // ===== 2. INSERT HEADER PENERIMAAN =====
            $penerimaan = Penerimaan::create([
                'idpengadaan' => $data['idpengadaan'],
                'iduser'      => Auth::id(),
                // status dibiarkan default 'S' dari DB
            ]);

            // ===== 3. INSERT DETAIL PENERIMAAN =====
            foreach ($barangAktif as $row) {
                $detailPeng = DetailPengadaan::findOrFail($row['iddetail_pengadaan']);

                $qty   = (int) $row['jumlah_terima'];
                $harga = (int) $detailPeng->harga_satuan;
                $subtotal = $qty * $harga;

                DetailPenerimaan::create([
                    'idpenerimaan'        => $penerimaan->idpenerimaan,
                    'iddetail_pengadaan'  => $detailPeng->iddetail_pengadaan,
                    'idbarang'            => $detailPeng->idbarang,
                    'jumlah_terima'       => $qty,
                    'harga_satuan_terima' => $harga,
                    'sub_total_terima'    => $subtotal,
                ]);
                // Di sini trigger MySQL kamu akan jalan:
                // - update sudah_diterima
                // - update stok barang
                // - insert kartu_stok
                // - update status pengadaan
            }

            DB::commit();

            return redirect()
                ->route('transaksi.penerimaan.index')
                ->with('success', 'Penerimaan berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();

            // sementara untuk debug. Kalau sudah beres, boleh diganti message umum
            return back()
                ->withInput()
                ->withErrors(['general' => $e->getMessage()]);
        }
    }
}
