<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    /**
     * Tampilkan daftar role dengan filter status.
     * Semua data list diambil dari view v_role_all.
     */
    public function index(Request $request)
    {
        // 1. Ambil filter dari query string (default: semua)
        $filter = $request->get('filter', 'semua');

        // 2. Base query dari view
        $sql = "
            SELECT *
            FROM v_role_all
        ";

        $bindings = [];

        // 3. Tambahkan kondisi filter status
        if ($filter === 'aktif') {
            $sql .= " WHERE status = 1";
        } elseif ($filter === 'nonaktif') {
            $sql .= " WHERE status = 0";
        } else {
            $filter = 'semua';
        }

        // 4. Urutkan berdasarkan nama role
        $sql .= " ORDER BY nama_role";

        // 5. Eksekusi query
        $rows = DB::select($sql, $bindings);

        // 6. Kirim data ke view
        return view('master.role.index', compact('rows', 'filter'));
    }

    /**
     * Form tambah role.
     */
    public function create()
    {
        return view('master.role.create');
    }

    /**
     * Simpan role baru ke tabel role.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nama_role' => 'required|string|max:100',
            'status'    => 'required|in:0,1',
        ]);

        // 2. Insert ke tabel role
        DB::insert("
            INSERT INTO role (nama_role, status, created_at)
            VALUES (?, ?, NOW())
        ", [
            $request->nama_role,
            $request->status,
        ]);

        // 3. Redirect ke index role
        return redirect()
            ->route('master.role.index')
            ->with('success', 'Role baru berhasil ditambahkan.');
    }

    /**
     * Form edit role.
     */
    public function edit($id)
    {
        // 1. Ambil data role berdasarkan idrole
        $role = DB::selectOne("
            SELECT *
            FROM role
            WHERE idrole = ?
            LIMIT 1
        ", [$id]);

        if (! $role) {
            abort(404);
        }

        // 2. Kirim ke view edit
        return view('master.role.edit', compact('role'));
    }

    /**
     * Update data role di tabel role.
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'nama_role' => 'required|string|max:100',
            'status'    => 'required|in:0,1',
        ]);

        // 2. Update data role
        DB::update("
            UPDATE role
            SET
                nama_role = ?,
                status    = ?
            WHERE idrole = ?
        ", [
            $request->nama_role,
            $request->status,
            $id,
        ]);

        // 3. Redirect ke index role
        return redirect()
            ->route('master.role.index')
            ->with('success', 'Data role berhasil diperbarui.');
    }

    /**
     * Hapus role dari tabel role.
     */
    public function destroy($id)
    {
        // (Kalau nanti mau dicek dulu apakah dipakai di user, bisa ditambah di sini.)
        DB::delete("
            DELETE FROM role
            WHERE idrole = ?
        ", [$id]);

        return redirect()
            ->route('master.role.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
