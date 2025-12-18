<?php 

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    /**
     * INDEX
     * List semua penjualan:
     *  - ambil header penjualan
     *  - join user & margin_penjualan
     */
    public function index()
    {
        $rows = DB::select("
            SELECT
                p.idpenjualan,
                p.created_at,
                u.username,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai,
                p.idmargin_penjualan,
                m.persen AS margin_persen
            FROM penjualan p
            JOIN user u ON u.iduser = p.iduser
            LEFT JOIN margin_penjualan m
                   ON m.idmargin_penjualan = p.idmargin_penjualan
            ORDER BY p.idpenjualan DESC
        ");

        return view('transaksi.penjualan.index', compact('rows'));
    }

    /**
     * CREATE
     * Form tambah penjualan:
     *  - ambil margin_penjualan yang aktif (status = 1)
     *  - ambil barang aktif
     */
    public function create()
    {
        // margin aktif (wajib ada 1)
        $margin = DB::selectOne("
            SELECT *
            FROM margin_penjualan
            WHERE status = 1
            ORDER BY idmargin_penjualan DESC
            LIMIT 1
        ");

        if (!$margin) {
            return redirect()->route('transaksi.penjualan.index')
                ->with('error', 'Tidak ada margin penjualan yang aktif. Tambahkan / aktifkan margin terlebih dahulu.');
        }

        // barang aktif
        $barang = DB::select("
            SELECT
                b.idbarang,
                b.nama,
                b.harga
            FROM barang b
            WHERE b.status = 1
            ORDER BY b.nama ASC
        ");

        return view('transaksi.penjualan.create', compact('margin', 'barang'));
    }

    /**
     * STORE
     * Simpan penjualan:
     *  - pakai SP:
     *      sp_penjualan_create
     *      sp_penjualan_add_detail
     *      sp_penjualan_update_total
     *  - margin penjualan diambil dari margin aktif
     */
    public function store(Request $request)
    {
        $request->validate([
            'idbarang.*' => 'required|integer',
            'jumlah.*'   => 'required|integer|min:1',
        ]);

        $iduser = Auth::user()->iduser;

        // margin aktif
        $margin = DB::selectOne("
            SELECT *
            FROM margin_penjualan
            WHERE status = 1
            ORDER BY idmargin_penjualan DESC
            LIMIT 1
        ");

        if (!$margin) {
            return redirect()->route('transaksi.penjualan.index')
                ->with('error', 'Tidak ada margin penjualan yang aktif.');
        }

        DB::beginTransaction();

        try {
            // 1) buat header penjualan
            $result = DB::select("CALL sp_penjualan_create(?, ?)", [
                $iduser,
                $margin->idmargin_penjualan,
            ]);

            $idpenjualan = $result[0]->idpenjualan
                            ?? $result[0]->new_idpenjualan
                            ?? null;

            if (!$idpenjualan) {
                throw new \Exception('Gagal membuat header penjualan.');
            }

            // 2) detail penjualan
            foreach ($request->idbarang as $i => $idbarang) {
                $jumlah = (int)($request->jumlah[$i] ?? 0);

                if ($jumlah < 1) {
                    continue;
                }

                // SP akan:
                //  - ambil harga dasar dari barang
                //  - hitung harga jual pakai margin aktif
                //  - isi detail_penjualan
                DB::statement("CALL sp_penjualan_add_detail(?, ?, ?)", [
                    $idpenjualan,
                    $idbarang,
                    $jumlah,
                ]);
            }

            // 3) hitung total + ppn di header
            DB::statement("CALL sp_penjualan_update_total(?)", [
                $idpenjualan,
            ]);

            DB::commit();

            return redirect()->route('transaksi.penjualan.index')
                ->with('success', 'Penjualan berhasil disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->with('error', 'Gagal menyimpan penjualan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * SHOW
     * Tampilkan detail satu penjualan: header + item
     */
    public function show($id)
    {
        $header = DB::selectOne("
            SELECT
                p.idpenjualan,
                p.created_at,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai,

                u.username,
                p.idmargin_penjualan,
                m.persen AS margin_persen
            FROM penjualan p
            JOIN user u ON u.iduser = p.iduser
            LEFT JOIN margin_penjualan m
                   ON m.idmargin_penjualan = p.idmargin_penjualan
            WHERE p.idpenjualan = ?
        ", [$id]);

        if (!$header) {
            return redirect()->route('transaksi.penjualan.index')
                ->with('error', 'Data penjualan tidak ditemukan.');
        }

        $detail = DB::select("
            SELECT
                d.iddetail_penjualan,
                d.idbarang,
                b.nama AS nama_barang,
                d.jumlah,
                d.harga_satuan,
                d.sub_total
            FROM detail_penjualan d
            JOIN barang b ON b.idbarang = d.idbarang
            WHERE d.idpenjualan = ?
        ", [$id]);

        return view('transaksi.penjualan.show', compact('header', 'detail'));
    }
}
