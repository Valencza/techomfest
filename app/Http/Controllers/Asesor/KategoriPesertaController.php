<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriPeserta;

class KategoriPesertaController extends Controller
{
    public function index()
    {
        $datas = KategoriPeserta::all();
        return view('asesor.adaptive.index', [
            'datas' => $datas,
            'menu_aktif' => 'asesor.adaptive' // atau apapun nama menu yang kamu maksud
        ]);    }

    public function edit()
    {
        $datas = KategoriPeserta::all();

        return view('asesor.adaptive.edit', [
            'datas' => $datas,
            'menu_aktif' => 'asesor.adaptive',
        ]);
    }

    public function update(Request $request)
    {
        $kategoriInput = $request->input('kategori', []);

        foreach ($kategoriInput as $id => $data) {
            if (!empty($data['delete'])) {
                KategoriPeserta::where('id', $id)->delete();
                continue;
            }

            KategoriPeserta::where('id', $id)->update([
                'nama'  => $data['nama'] ?? '',
                'step'  => $data['step'] ?? 0,
                'waktu' => $data['waktu'] ?? 0,
                'poin'  => $data['poin'] ?? 0,
            ]);
        }

        $newInput = $request->input('new', []);
        foreach ($newInput as $row) {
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
                'step'  => $row['step'] ?? 0,
                'waktu' => $row['waktu'] ?? 0,
                'poin'  => $row['poin'] ?? 0,
            ]);
        }

        return redirect()->route('asesor.adaptive.index')
            ->with('notif', 'Adaptive Learning settings updated.');
    }
}
