<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriPeserta;

class KategoriPesertaController extends Controller
{
    public function index()
    {
        $datas = KategoriPeserta::all();

        return view('admin.adaptive.index', [
            'datas'      => $datas,
            'menu_aktif' => 'admin.adaptive'
        ]);
    }

    public function edit()
    {
        $datas = KategoriPeserta::all();

        return view('admin.adaptive.edit', [
            'datas'      => $datas,
            'menu_aktif' => 'admin.adaptive'
        ]);
    }

    public function update(Request $request)
    {
        // ==== DATA LAMA ====
        $kategoriInput = $request->input('kategori', []);

        foreach ($kategoriInput as $id => $data) {

            // jika ditandai delete, hapus
            if (!empty($data['delete'])) {
                KategoriPeserta::where('id', $id)->delete();
                continue;
            }

            // jika bukan delete, update
            KategoriPeserta::where('id', $id)->update([
                'nama'  => $data['nama']  ?? '',
                'step'  => $data['step']  ?? 0,
                'waktu' => $data['waktu'] ?? 0,
                'poin'  => $data['poin']  ?? 0,
            ]);
        }

        // ==== DATA BARU ====
        $newInput = $request->input('new', []);

        foreach ($newInput as $row) {
            // skip jika semua field kosong
            if (
                empty($row['nama']) &&
                empty($row['step']) &&
                empty($row['waktu']) &&
                empty($row['poin'])
            ) {
                continue;
            }

            KategoriPeserta::create([
                'nama'  => $row['nama'],
                'step'  => $row['step']  ?? 0,
                'waktu' => $row['waktu'] ?? 0,
                'poin'  => $row['poin']  ?? 0,
            ]);
        }

        return redirect()
            ->route('admin.adaptive.index')
            ->with('notif', 'Adaptive Learning settings updated.');
    }
}
