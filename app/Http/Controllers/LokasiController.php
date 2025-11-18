<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index() {
        return Lokasi::all();
    }

    public function store(Request $request) {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'required',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        return Lokasi::create($request->all());
    }

    public function show($id) {
        return Lokasi::find($id);
    }

    public function update(Request $request, $id) {
        $lokasi = Lokasi::find($id);

        $request->validate([
            'nama_lokasi' => 'string|max:255',
            'alamat' => 'string',
            'latitude' => 'numeric|between:-90,90',
            'longitude' => 'numeric|between: -180,180',
        ]);

        $lokasi->update($request->all());

        return $lokasi;
    }

    public function destroy($id)
     {
        return Lokasi::destroy($id);
     }
}
