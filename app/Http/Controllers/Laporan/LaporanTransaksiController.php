<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanTransaksiController extends Controller
{
    public function index(Request $request)
    {
        // ================================
        // 🎯 FILTER TANGGAL
        // ================================
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        // Default: bulan ini
        if (!$startDate || !$endDate) {
            $startDate = date('Y-m-01');       // tgl 1 bulan ini
            $endDate   = date('Y-m-d');        // hari ini
        }

        // ================================
        // 📦 PENGADAAN (final/approved)
        // ================================
        $pengadaan = DB::select("
            SELECT 
                p.idpengadaan,
                p.created_at,
                v.nama_vendor,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai
            FROM pengadaan p
            JOIN vendor v ON v.idvendor = p.idvendor
            WHERE DATE(p.created_at) BETWEEN ? AND ?
              AND p.status = 'A'         -- hanya yang sudah approve (bukan draft)
            ORDER BY p.created_at DESC
        ", [$startDate, $endDate]);

        // ================================
        // 📥 PENERIMAAN
        // ================================
        $penerimaan = DB::select("
            SELECT 
                r.idpenerimaan,
                r.created_at,
                r.status,
                p.idpengadaan,
                v.nama_vendor
            FROM penerimaan r
            JOIN pengadaan p ON p.idpengadaan = r.idpengadaan
            JOIN vendor v ON v.idvendor = p.idvendor
            WHERE DATE(r.created_at) BETWEEN ? AND ?
            ORDER BY r.created_at DESC
        ", [$startDate, $endDate]);

        // ================================
        // 🛒 PENJUALAN
        // ================================
        $penjualan = DB::select("
            SELECT 
                j.idpenjualan,
                j.created_at,
                u.username,
                j.subtotal_nilai,
                j.ppn,
                j.total_nilai
            FROM penjualan j
            JOIN user u ON u.iduser = j.iduser
            WHERE DATE(j.created_at) BETWEEN ? AND ?
            ORDER BY j.created_at DESC
        ", [$startDate, $endDate]);

        return view('laporan.transaksi.index', compact(
            'startDate',
            'endDate',
            'pengadaan',
            'penerimaan',
            'penjualan'
        ));
    }
}
