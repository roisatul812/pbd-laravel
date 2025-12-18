<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan daftar user dengan filter status.
     * List diambil dari view v_user_all.
     */
    public function index(Request $request)
    {
        // 1. Ambil filter (default: aktif)
        $filter = $request->get('filter', 'aktif');

        // 2. Base query dari view
        $sql = "
            SELECT *
            FROM v_user_all
        ";

        $params = [];

        // 3. Tambahkan kondisi WHERE sesuai filter
        if ($filter === 'aktif') {
            $sql .= " WHERE status = 1";
        } elseif ($filter === 'nonaktif') {
            $sql .= " WHERE status = 0";
        } else {
            $filter = 'semua';
        }

        // 4. Urutkan berdasarkan username
        $sql .= " ORDER BY username";

        // 5. Eksekusi query
        $rows = DB::select($sql, $params);

        // 6. Kirim data ke view
        return view('master.user.index', compact('rows', 'filter'));
    }

    /**
     * Form tambah user.
     * Dropdown role diambil dari view v_role_all (hanya yang aktif).
     */
    public function create()
    {
        $roles = DB::select("
            SELECT *
            FROM v_role_all
            WHERE status = 1
            ORDER BY nama_role
        ");

        return view('master.user.create', compact('roles'));
    }

    /**
     * Simpan user baru (password di-hash).
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'username' => 'required|string|max:100|unique:user,username',
            'password' => 'required|string|min:6',
            'idrole'   => 'required|integer',
            'status'   => 'required|in:0,1',
        ]);

        // 2. Insert user baru
        DB::insert("
            INSERT INTO user (username, password, idrole, status, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ", [
            $request->username,
            Hash::make($request->password),
            (int) $request->idrole,
            (int) $request->status,
        ]);

        // 3. Redirect ke index user
        return redirect()
            ->route('master.user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Form edit user.
     * Password boleh dikosongkan (artinya tidak diubah).
     */
    public function edit($id)
    {
        // 1. Ambil data user
        $rows = DB::select("
            SELECT *
            FROM user
            WHERE iduser = ?
            LIMIT 1
        ", [$id]);

        if (count($rows) === 0) {
            return redirect()
                ->route('master.user.index')
                ->with('error', 'Data user tidak ditemukan.');
        }

        $user = $rows[0];

        // 2. Ambil daftar role aktif
        $roles = DB::select("
            SELECT *
            FROM v_role_all
            WHERE status = 1
            ORDER BY nama_role
        ");

        // 3. Kirim ke view edit
        return view('master.user.edit', compact('user', 'roles'));
    }

    /**
     * Update user.
     * Jika password diisi → di-hash.
     * Jika kosong → pakai password lama.
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'username' => 'required|string|max:100|unique:user,username,' . $id . ',iduser',
            'password' => 'nullable|string|min:6',
            'idrole'   => 'required|integer',
            'status'   => 'required|in:0,1',
        ]);

        // 2. Ambil user lama
        $old = DB::selectOne("
            SELECT *
            FROM user
            WHERE iduser = ?
        ", [$id]);

        if (! $old) {
            return redirect()
                ->route('master.user.index')
                ->with('error', 'Data user tidak ditemukan.');
        }

        // 3. Tentukan password final
        $passwordFinal = $old->password;
        if ($request->filled('password')) {
            $passwordFinal = Hash::make($request->password);
        }

        // 4. Update user
        DB::update("
            UPDATE user
            SET
                username   = ?,
                password   = ?,
                idrole     = ?,
                status     = ?,
                updated_at = NOW()
            WHERE iduser = ?
        ", [
            $request->username,
            $passwordFinal,
            (int) $request->idrole,
            (int) $request->status,
            $id,
        ]);

        // 5. Redirect
        return redirect()
            ->route('master.user.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Hapus user.
     */
    public function destroy($id)
    {
        DB::delete("
            DELETE FROM user
            WHERE iduser = ?
        ", [$id]);

        return redirect()
            ->route('master.user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
