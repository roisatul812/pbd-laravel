<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginController extends Controller
{
    /**
     * Tampilkan daftar margin penjualan dengan filter status.
     * Default: margin aktif (v_margin_aktif).
     */
    public function index(Request $request)
    {
        // 1. Ambil filter (default: aktif)
        $filter = $request->query('filter', 'aktif'); // aktif | nonaktif | semua

        if ($filter === 'aktif') {
            // 2a. Margin aktif dari view v_margin_aktif
            $rows = DB::select("
                SELECT *
                FROM v_margin_aktif
                ORDER BY persen ASC
            ");
        } elseif ($filter === 'nonaktif') {
            // 2b. Margin nonaktif dari view v_margin_all
            $rows = DB::select("
                SELECT *
                FROM v_margin_all
                WHERE status = 0
                ORDER BY persen ASC
            ");
        } else {
            // 2c. Semua margin dari view v_margin_all
            $filter = 'semua';

            $rows = DB::select("
                SELECT *
                FROM v_margin_all
                ORDER BY persen ASC
            ");
        }

        // 3. Kirim ke view
        return view('master.margin.index', compact('rows', 'filter'));
    }

    /**
     * Form tambah margin penjualan.
     */
    public function create()
    {
        return view('master.margin.create');
    }

    /**
     * Simpan margin penjualan baru.
     * Jika margin baru aktif → margin lain otomatis nonaktif.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'persen' => 'required|integer|min:0',
            'status' => 'required|in:0,1', // 1 = aktif, 0 = nonaktif
        ]);

        // 2. Jika margin baru di-set aktif, nonaktifkan semua margin lain
        if ((int) $request->status === 1) {
            DB::update("
                UPDATE margin_penjualan
                SET status = 0
            ");
        }

        // 3. Insert margin baru
        DB::insert("
            INSERT INTO margin_penjualan (persen, status, created_at)
            VALUES (?, ?, NOW())
        ", [
            $request->persen,
            $request->status,
        ]);

        // 4. Redirect ke index
        return redirect()
            ->route('master.margin.index')
            ->with('success', 'Data margin penjualan berhasil ditambahkan.');
    }

    /**
     * Form edit margin penjualan.
     */
    public function edit($id)
    {
        // 1. Ambil 1 baris margin berdasarkan id
        $margin = DB::selectOne("
            SELECT
                idmargin_penjualan,
                persen,
                status
            FROM margin_penjualan
            WHERE idmargin_penjualan = ?
            LIMIT 1
        ", [$id]);

        if (! $margin) {
            return redirect()
                ->route('master.margin.index')
                ->with('error', 'Data margin tidak ditemukan.');
        }

        // 2. Kirim ke view edit
        return view('master.margin.edit', compact('margin'));
    }

    /**
     * Update margin penjualan.
     * Jika diubah menjadi aktif → margin lain otomatis nonaktif.
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'persen' => 'required|integer|min:0',
            'status' => 'required|in:0,1', // 1 = aktif, 0 = nonaktif
        ]);

        // 2. Jika margin ini di-set aktif, nonaktifkan semua margin lain
        if ((int) $request->status === 1) {
            DB::update("
                UPDATE margin_penjualan
                SET status = 0
                WHERE idmargin_penjualan <> ?
            ", [$id]);
        }

        // 3. Update margin yang sedang diedit
        DB::update("
            UPDATE margin_penjualan
            SET
                persen = ?,
                status = ?
            WHERE idmargin_penjualan = ?
        ", [
            $request->persen,
            $request->status,
            $id,
        ]);

        // 4. Redirect ke index
        return redirect()
            ->route('master.margin.index')
            ->with('success', 'Data margin penjualan berhasil diperbarui.');
    }

    /**
     * Hapus margin penjualan.
     */
    public function destroy($id)
    {
        // 1. Hapus data margin
        DB::delete("
            DELETE FROM margin_penjualan
            WHERE idmargin_penjualan = ?
        ", [$id]);

        // 2. Redirect ke index
        return redirect()
            ->route('master.margin.index')
            ->with('success', 'Data margin penjualan berhasil dihapus.');
    }
}
