<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    /**
     * Tampilkan daftar vendor dengan filter status.
     * Default: vendor aktif (v_vendor_aktif).
     */
    public function index(Request $request)
    {
        // 1. Ambil filter (default: aktif)
        $filter = $request->get('filter', 'aktif');

        if ($filter === 'aktif') {
            // 2a. Vendor aktif dari view v_vendor_aktif
            $rows = DB::select("
                SELECT *
                FROM v_vendor_aktif
                ORDER BY nama_vendor ASC
            ");
        } elseif ($filter === 'nonaktif') {
            // 2b. Vendor nonaktif dari view v_vendor_all
            $rows = DB::select("
                SELECT *
                FROM v_vendor_all
                WHERE status = 0
                ORDER BY nama_vendor ASC
            ");
        } else {
            // 2c. Semua vendor dari view v_vendor_all
            $filter = 'semua';

            $rows = DB::select("
                SELECT *
                FROM v_vendor_all
                ORDER BY nama_vendor ASC
            ");
        }

        // 3. Kirim ke view
        return view('master.vendor.index', compact('rows', 'filter'));
    }

    /**
     * Form tambah vendor.
     */
    public function create()
    {
        return view('master.vendor.create');
    }

    /**
     * Simpan vendor baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'status'      => 'required|in:0,1',
        ]);

        // 2. Insert ke tabel vendor
        DB::insert("
            INSERT INTO vendor (nama_vendor, status)
            VALUES (?, ?)
        ", [
            $request->nama_vendor,
            $request->status,
        ]);

        // 3. Redirect ke index
        return redirect()
            ->route('master.vendor.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    /**
     * Form edit vendor.
     */
    public function edit($id)
    {
        // 1. Ambil data vendor
        $vendor = DB::selectOne("
            SELECT *
            FROM vendor
            WHERE idvendor = ?
            LIMIT 1
        ", [$id]);

        if (! $vendor) {
            abort(404);
        }

        // 2. Kirim ke view edit
        return view('master.vendor.edit', compact('vendor'));
    }

    /**
     * Update vendor.
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'status'      => 'required|in:0,1',
        ]);

        // 2. Update data vendor
        DB::update("
            UPDATE vendor
            SET nama_vendor = ?, status = ?
            WHERE idvendor = ?
        ", [
            $request->nama_vendor,
            $request->status,
            $id,
        ]);

        // 3. Redirect ke index
        return redirect()
            ->route('master.vendor.index')
            ->with('success', 'Vendor berhasil diperbarui.');
    }

    /**
     * Hapus vendor.
     */
    public function destroy($id)
    {
        // 1. Hapus vendor
        DB::delete("
            DELETE FROM vendor
            WHERE idvendor = ?
        ", [$id]);

        // 2. Redirect ke index
        return redirect()
            ->route('master.vendor.index')
            ->with('success', 'Vendor berhasil dihapus.');
    }
}
