<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marker;
use Illuminate\Http\Request;

class MarkerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cari = request('q');

        if (!empty($cari)) {
            $data['cari'] = $cari;
        } else {
            $data['cari'] = '';
        }

        $getMarkers = Marker::when($cari, function ($query) use ($cari) {
            return $query->where('name', 'like', '%' . $cari . '%')
                ->orWhere('description', 'like', '%' . $cari . '%');
        })->paginate(10);

        $data['menu_aktif'] = 'admin.marker';
        $data['getMarkers'] = $getMarkers;
        $data['datas'] = $getMarkers;

        return view('page.admin.chatbot.markers.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['menu_aktif'] = 'admin.marker';
        return view('page.admin.chatbot.markers.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validation = $request->validate([
            'name' => 'required|unique:markers,name',
            'description' => 'nullable|string',
        ]);

        Marker::create([
            'name' => $validation['name'],
            'description' => $validation['description'] ?? null,
        ]);

        return redirect()->route('admin.marker.index')->with('success', 'Marker berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Marker  $marker
     * @return \Illuminate\Http\Response
     */
    public function show(Marker $marker)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Marker  $marker
     * @return \Illuminate\Http\Response
     */
    public function edit(Marker $marker)
    {
        $data['menu_aktif'] = 'admin.marker';
        $data['marker'] = $marker;

        return view('page.admin.chatbot.markers.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Marker  $marker
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Marker $marker)
    {
        $validation = $request->validate([
            'name' => 'required|unique:markers,name,' . $marker->id,
            'description' => 'nullable|string',
        ]);

        $marker->update([
            'name' => $validation['name'],
            'description' => $validation['description'] ?? null,
        ]);

        return redirect()->route('admin.marker.index')->with('success', 'Marker berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Marker  $marker
     * @return \Illuminate\Http\Response
     */
    public function destroy(Marker $marker)
    {
        $marker->delete();
        return redirect()->route('admin.marker.index')->with('success', 'Marker berhasil dihapus');
    }
}
