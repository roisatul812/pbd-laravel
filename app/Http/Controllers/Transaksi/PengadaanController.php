<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    /** 
     * 📋 INDEX – daftar pengadaan
     * ambil dari VIEW v_pengadaanheader (mode PBD)
     */
    public function index()
    {
        $rows = DB::select("
            SELECT 
                p.idpengadaan,
                p.timestamp,
                v.nama_vendor,
                u.username,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai,
                p.status
            FROM pengadaan p
            JOIN vendor v ON v.idvendor = p.idvendor
            JOIN user   u ON u.iduser   = p.iduser
            ORDER BY p.idpengadaan DESC
        ");

        return view('transaksi.pengadaan.index', compact('rows'));
    }

    public function show(string $id)
{
    // HEADER PENGADAAN
    $header = DB::selectOne("
        SELECT
            p.idpengadaan,
            p.timestamp,
            p.subtotal_nilai,
            p.ppn,
            p.total_nilai,
            p.status,
            v.nama_vendor,
            u.username
        FROM pengadaan p
        JOIN vendor v ON v.idvendor = p.idvendor
        JOIN user   u ON u.iduser   = p.iduser
        WHERE p.idpengadaan = ?
    ", [$id]);

    if (!$header) {
        abort(404, 'Pengadaan tidak ditemukan');
    }

    // DETAIL PENGADAAN
    $detail = DB::select("
        SELECT
            d.iddetail_pengadaan,
            b.nama AS nama_barang,   -- nama barang
            s.nama_satuan,
            d.jumlah,
            d.harga_satuan,
            d.sub_total
        FROM detail_pengadaan d
        JOIN barang b ON b.idbarang = d.idbarang
        JOIN satuan s ON s.idsatuan = b.idsatuan
        WHERE d.idpengadaan = ?
        ORDER BY d.iddetail_pengadaan
    ", [$id]);

    return view('transaksi.pengadaan.show', [
        'header' => $header,
        'detail' => $detail,
    ]);
}

    /**
     * ➕ FORM CREATE – buat pengadaan baru
     */
    public function create()
    {
        // vendor aktif
        $vendorAktif = DB::select("
            SELECT idvendor, nama_vendor
            FROM v_vendor_aktif
            ORDER BY nama_vendor ASC
        ");

        // barang aktif (nanti di-filter di JS pakai data-idvendor)
        $barangAktif = DB::select("
            SELECT 
                b.idbarang,
                b.nama AS nama_barang,
                b.harga,
                b.idvendor
            FROM barang b
            WHERE b.status = 1
            ORDER BY b.nama ASC
        ");

        $userLogin = Auth::user();

        return view('transaksi.pengadaan.create', [
            'vendorAktif' => $vendorAktif,
            'barangAktif' => $barangAktif,
            'userLogin'   => $userLogin,
        ]);
    }

    /**
     * 💾 STORE – simpan pengadaan
     * header insert biasa, detail lewat SP `sp_insert_detail_pengadaan`
     */
    public function store(Request $request)
    {
        // --- 1. VALIDASI DASAR ---
        $request->validate([
            'idvendor' => 'required|integer|exists:vendor,idvendor',
        ], [
            'idvendor.required' => 'Vendor harus dipilih.',
        ]);

        // array detail bisa bernama "items" atau "barang"
        $detail = $request->input('items', $request->input('barang', []));

        if (!is_array($detail) || count($detail) === 0) {
            return back()
                ->withInput()
                ->with('error', 'Minimal 1 barang harus ditambahkan.');
        }

        // filter baris kosong (belum pilih barang)
        $detail = array_filter($detail, function ($row) {
            $idbarang = $row['idbarang'] ?? null;
            $qty      = $row['jumlah']  ?? ($row['qty'] ?? 0);
            return $idbarang && (int)$qty > 0;
        });

        if (count($detail) === 0) {
            return back()
                ->withInput()
                ->with('error', 'Minimal 1 barang valid harus diisi.');
        }

        DB::beginTransaction();

        try {
            // --- 2. INSERT HEADER PENGADAAN ---
            $user = Auth::user();
            $iduser = $user->iduser ?? $user->id ?? 1; // fallback kalau model-nya beda

            $idpengadaan = DB::table('pengadaan')->insertGetId([
                'idvendor'      => $request->idvendor,
                'iduser'        => $iduser,
                'timestamp'     => now(),
                'subtotal_nilai'=> 0,
                'ppn'           => 10,      // PPN 10%
                'total_nilai'   => 0,
                'status'        => 'P',     // P = Proses / Pending
            ]);

            // --- 3. INSERT DETAIL MELALUI STORED PROCEDURE ---
            foreach ($detail as $row) {
                $idbarang = (int)($row['idbarang'] ?? 0);
                $qty      = (int)($row['jumlah']  ?? ($row['qty'] ?? 0));

                if ($idbarang <= 0 || $qty <= 0) {
                    continue;
                }

                // PBD MODE: pakai SP yang baru kamu buat
                DB::statement("CALL sp_insert_detail_pengadaan(?, ?, ?)", [
                    $idpengadaan,
                    $idbarang,
                    $qty,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('transaksi.pengadaan.index')
                ->with('success', "Pengadaan #{$idpengadaan} berhasil disimpan.");

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan pengadaan: ' . $e->getMessage());
        }

        
    }
}
