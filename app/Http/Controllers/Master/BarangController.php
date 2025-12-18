<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    /**
     * Tampilkan daftar barang dengan filter status.
     * Default: hanya barang aktif (v_barang_aktif).
     */
    public function index(Request $request)
    {
        // 1. Ambil filter dari query string (default: aktif)
        $filter = $request->query('filter', 'aktif');

        if ($filter === 'aktif') {
            // 2a. Barang aktif dari view v_barang_aktif
            $rows = DB::select("
                SELECT *
                FROM v_barang_aktif
                ORDER BY idbarang ASC
            ");
        } elseif ($filter === 'nonaktif') {
            // 2b. Barang nonaktif langsung dari tabel barang
            $rows = DB::select("
                SELECT 
                    b.idbarang,
                    b.nama,
                    s.nama_satuan AS nama_satuan,
                    v.nama_vendor,
                    b.harga,
                    b.status
                FROM barang b
                JOIN satuan s ON s.idsatuan = b.idsatuan
                JOIN vendor v ON v.idvendor = b.idvendor
                WHERE b.status = 0
                ORDER BY b.idbarang ASC
            ");
        } else {
            // 2c. Semua barang (aktif + nonaktif)
            $filter = 'semua';

            $rows = DB::select("
                SELECT 
                    b.idbarang,
                    b.nama,
                    s.nama_satuan AS nama_satuan,
                    v.nama_vendor,
                    b.harga,
                    b.status
                FROM barang b
                JOIN satuan s ON s.idsatuan = b.idsatuan
                JOIN vendor v ON v.idvendor = b.idvendor
                ORDER BY b.idbarang ASC
            ");
        }

        // 3. Kirim ke view
        return view('master.barang.index', compact('rows', 'filter'));
    }

    /**
     * Form tambah barang.
     * Dropdown satuan & vendor hanya menampilkan data aktif (view).
     */
    public function create()
    {
        // 1. Ambil satuan aktif
        $satuan = DB::select("
            SELECT *
            FROM v_satuan_aktif
            ORDER BY nama_satuan ASC
        ");

        // 2. Ambil vendor aktif
        $vendor = DB::select("
            SELECT *
            FROM v_vendor_aktif
            ORDER BY nama_vendor ASC
        ");

        // 3. Kirim ke view form
        return view('master.barang.create', compact('satuan', 'vendor'));
    }

    /**
     * Simpan barang baru ke tabel barang.
     * Status otomatis = 1 (Aktif).
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nama'      => 'required|string|max:100',
            'idsatuan'  => 'required|integer',
            'idvendor'  => 'required|integer',
            'harga'     => 'required|integer|min:0',
        ]);

        // 2. Insert ke tabel barang
        DB::insert("
            INSERT INTO barang (nama, idsatuan, idvendor, harga, status, created_at)
            VALUES (?, ?, ?, ?, 1, NOW())
        ", [
            $request->nama,
            $request->idsatuan,
            $request->idvendor,
            $request->harga,
        ]);

        // 3. Redirect ke index
        return redirect()
            ->route('master.barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    /**
     * Form edit barang.
     * Data utama dari tabel barang, dropdown dari view aktif.
     */
    public function edit($id)
    {
        // 1. Ambil 1 barang berdasarkan id
        $barang = DB::selectOne("
            SELECT *
            FROM barang
            WHERE idbarang = ?
            LIMIT 1
        ", [$id]);

        if (! $barang) {
            return redirect()
                ->route('master.barang.index')
                ->with('error', 'Data barang tidak ditemukan.');
        }

        // 2. Ambil satuan aktif
        $satuan = DB::select("
            SELECT *
            FROM v_satuan_aktif
            ORDER BY nama_satuan ASC
        ");

        // 3. Ambil vendor aktif
        $vendor = DB::select("
            SELECT *
            FROM v_vendor_aktif
            ORDER BY nama_vendor ASC
        ");

        // 4. Kirim ke view edit
        return view('master.barang.edit', compact('barang', 'satuan', 'vendor'));
    }

    /**
     * Update data barang di tabel barang.
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi
        $request->validate([
            'nama'     => 'required',
            'idsatuan' => 'required|integer',
            'idvendor' => 'required|integer',
            'harga'    => 'required|integer',
            'status'   => 'required|in:0,1', // 1 = aktif, 0 = nonaktif
        ]);

        // 2. Update data barang
        DB::update("
            UPDATE barang
            SET
                nama     = ?,
                idsatuan = ?,
                idvendor = ?,
                harga    = ?,
                status   = ?
            WHERE idbarang = ?
        ", [
            $request->nama,
            $request->idsatuan,
            $request->idvendor,
            $request->harga,
            $request->status,
            $id,
        ]);

        // 3. Redirect kembali ke index
        return redirect()
            ->route('master.barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Hapus barang dari database (hard delete).
     */
    public function destroy($id)
    {
        // 1. Hapus row barang
        DB::delete("
            DELETE FROM barang
            WHERE idbarang = ?
        ", [$id]);

        // 2. Redirect ke index
        return redirect()
            ->route('master.barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
