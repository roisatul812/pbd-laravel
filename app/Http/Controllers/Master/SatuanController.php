<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    /**
     * Tampilkan daftar satuan dengan filter status.
     * Default: satuan aktif (v_satuan_aktif).
     */
    public function index(Request $request)
    {
        // 1. Ambil filter dari query string (default: aktif)
        $filter = $request->query('filter', 'aktif');

        if ($filter === 'aktif') {
            // 2a. Satuan aktif dari view v_satuan_aktif
            $rows = DB::select("
                SELECT *
                FROM v_satuan_aktif
                ORDER BY nama_satuan
            ");
        } elseif ($filter === 'nonaktif') {
            // 2b. Satuan nonaktif dari view v_satuan_all
            $rows = DB::select("
                SELECT *
                FROM v_satuan_all
                WHERE status = 0
                ORDER BY nama_satuan
            ");
        } else {
            // 2c. Semua satuan dari view v_satuan_all
            $filter = 'semua';

            $rows = DB::select("
                SELECT *
                FROM v_satuan_all
                ORDER BY nama_satuan
            ");
        }

        // 3. Kirim ke view
        return view('master.satuan.index', compact('rows', 'filter'));
    }

    /**
     * Form tambah satuan.
     */
    public function create()
    {
        // Tidak perlu data tambahan, langsung ke view
        return view('master.satuan.create');
    }

    /**
     * Simpan satuan baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nama_satuan' => 'required',
            'status'      => 'required|in:0,1', // 1 = aktif, 0 = nonaktif
        ]);

        // 2. Insert ke tabel satuan
        DB::insert("
            INSERT INTO satuan (nama_satuan, status, created_at)
            VALUES (?, ?, NOW())
        ", [
            $request->nama_satuan,
            $request->status,
        ]);

        // 3. Redirect ke index
        return redirect()
            ->route('master.satuan.index')
            ->with('success', 'Data satuan berhasil ditambahkan.');
    }

    /**
     * Form edit satuan.
     */
    public function edit($id)
    {
        // 1. Ambil 1 baris data satuan
        $satuan = DB::selectOne("
            SELECT *
            FROM satuan
            WHERE idsatuan = ?
            LIMIT 1
        ", [$id]);

        if (! $satuan) {
            return redirect()
                ->route('master.satuan.index')
                ->with('error', 'Data satuan tidak ditemukan.');
        }

        // 2. Kirim ke view edit
        return view('master.satuan.edit', compact('satuan'));
    }

    /**
     * Update data satuan di tabel satuan.
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'nama_satuan' => 'required',
            'status'      => 'required|in:0,1', // 1 = aktif, 0 = nonaktif
        ]);

        // 2. Update data satuan
        DB::update("
            UPDATE satuan
            SET
                nama_satuan = ?,
                status      = ?
            WHERE idsatuan = ?
        ", [
            $request->nama_satuan,
            $request->status,
            $id,
        ]);

        // 3. Redirect ke index
        return redirect()
            ->route('master.satuan.index')
            ->with('success', 'Data satuan berhasil diperbarui.');
    }

    /**
     * Hapus satuan.
     * Dicek dulu apakah masih digunakan di tabel barang.
     */
    public function destroy($id)
    {
        // 1. Cek apakah satuan dipakai barang
        $count = DB::selectOne("
            SELECT COUNT(*) AS jml
            FROM barang
            WHERE idsatuan = ?
        ", [$id]);

        if ($count && $count->jml > 0) {
            return redirect()
                ->route('master.satuan.index')
                ->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh barang.');
        }

        // 2. Hapus satuan
        DB::delete("
            DELETE FROM satuan
            WHERE idsatuan = ?
        ", [$id]);

        // 3. Redirect ke index
        return redirect()
            ->route('master.satuan.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }
}
