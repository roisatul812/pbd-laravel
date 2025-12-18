<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokSummaryController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword', '');

        // Catatan:
        // - Sesuaikan nama kolom di kartu_stok kalau berbeda (qty_masuk, qty_keluar, dll)
        // - Di sini diasumsikan:
        //   kartu_stok: idbarang, qty_masuk, qty_keluar
        $rows = DB::select("
            SELECT 
                b.idbarang,
                b.nama AS nama_barang,
                b.idbarang,
                s.nama_satuan,
                b.harga,
                COALESCE(SUM(k.masuk), 0) - COALESCE(SUM(k.keluar), 0) AS stok_akhir
            FROM barang b
            JOIN satuan s ON s.idsatuan = b.idsatuan
            LEFT JOIN kartu_stok k ON k.idbarang = b.idbarang
            WHERE b.status = 1
              AND (
                    b.nama LIKE ?
                 OR b.kode_barang LIKE ?
              )
            GROUP BY 
                b.idbarang,
                b.nama,
                b.kode_barang,
                s.nama_satuan,
                b.harga
            ORDER BY b.nama ASC
        ", ["%{$keyword}%", "%{$keyword}%"]);

        return view('laporan.stoksummary.index', compact('rows', 'keyword'));
    }
}
