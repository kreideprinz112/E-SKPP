<?php

namespace App\Http\Controllers;

use App\Models\Resident; 
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index()
    {
        $residents = Resident::all();

        return view('page.resident.index', [
            'residents' => $residents,
        ]);
    }

    public function create()
    {
        return view('page.resident.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'jabatan' => 'required',
            'unit_kerja' => 'required',
            'nomor_skpp' => 'required',
            'tanggal_terbit' => 'required',
            'kategori' => 'required',
            'status' => 'required',
        ]);

        Resident::create($validated);

        return redirect()->route('resident.index')
            ->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $resident = Resident::findOrFail($id);

        return view('page.resident.edit', [
            'resident' => $resident,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'jabatan' => 'required',
            'unit_kerja' => 'required',
            'nomor_skpp' => 'required',
            'tanggal_terbit' => 'required',
            'kategori' => 'required',
            'status' => 'required',
        ]);

        Resident::findOrFail($id)->update($validated);

        return redirect()->route('resident.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $resident = Resident::findOrFail($id);
        $resident->delete();

        return redirect()->route('resident.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
