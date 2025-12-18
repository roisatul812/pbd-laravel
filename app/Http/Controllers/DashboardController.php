<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Semua pakai RAW SQL (mode PBD)

        $vendorAktif = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM vendor
            WHERE status = 1
        ");

        $barangAktif = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM barang
            WHERE status = 1
        ");

        $pengadaanApprove = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM pengadaan
            WHERE status = 'A'
        ");

        $penerimaanDiterima = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM penerimaan
            WHERE status = 'diterima'
        ");

        $penjualan = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM penjualan
        ");

        // opsional: jumlah barang yang muncul di kartu_stok
        $barangDalamStok = DB::selectOne("
            SELECT COUNT(DISTINCT idbarang) AS total
            FROM kartu_stok
        ");

        $stats = [
            'vendor_aktif'        => $vendorAktif->total        ?? 0,
            'barang_aktif'        => $barangAktif->total        ?? 0,
            'pengadaan_approve'   => $pengadaanApprove->total   ?? 0,
            'penerimaan_diterima' => $penerimaanDiterima->total ?? 0,
            'penjualan'           => $penjualan->total          ?? 0,
            'barang_dalam_stok'   => $barangDalamStok->total    ?? 0,
        ];

        return view('dashboard', compact('stats'));
    }
}
