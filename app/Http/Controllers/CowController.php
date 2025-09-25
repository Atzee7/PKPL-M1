<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CowController extends Controller
{
    /**
     * Tampilkan daftar semua sapi
     */
    public function index()
    {
        // ambil data urut dari id ASC (1,2,3,...)
        $cows = Cow::orderBy('id', 'asc')->get();

        return view('cows.index', compact('cows'));
    }

    /**
     * Form tambah sapi baru
     */
    public function create()
    {
        return view('cows.create');
    }

    /**
     * Simpan sapi baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_sapi' => 'required|string|max:255|unique:cows,kode_sapi',
            'pemilik' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // max 2MB
        ]);

        $fotoName = null;
        
        // Handle upload foto
if ($request->hasFile('foto')) {
    $foto = $request->file('foto');
    $fotoName = time() . '_' . Str::random(10) . '.' . $foto->getClientOriginalExtension();

    // Simpan ke storage/app/public/cows
    $foto->storeAs('cows', $fotoName, 'public');

    // Simpan nama ke database
    $path = 'cows/' . $fotoName;
} else {
    $path = null;
}

Cow::create([
    'kode_sapi' => $request->kode_sapi,
    'pemilik' => $request->pemilik,
    'foto' => $path,
]);


        return redirect()->route('cows.index')->with('success', 'Data sapi berhasil ditambahkan.');
    }

    /**
     * Form edit sapi
     */
    public function edit(Cow $cow)
    {
        return view('cows.edit', compact('cow'));
    }

    public function update(Request $request, Cow $cow)
    {
        $request->validate([
            'kode_sapi' => 'required|string|max:255|unique:cows,kode_sapi,' . $cow->id,
            'pemilik' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:', // max 2MB
        ]);

        $fotoName = $cow->foto; // Keep existing foto if no new foto uploaded
        
        // Handle upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($cow->foto) {
                Storage::delete('storage/app/public/cows/' . $cow->foto);
            }
            
            $foto = $request->file('foto');
            $fotoName = time() . '_' . Str::random(10) . '.' . $foto->getClientOriginalExtension();
            
            // Simpan foto baru
            $foto->storeAs('storage/app/public/cows', $fotoName);
        }

        $cow->update([
            'kode_sapi' => $request->kode_sapi,
            'pemilik' => $request->pemilik,
            'foto' => $fotoName,
        ]);

        return redirect()->route('cows.index')->with('success', 'Data sapi berhasil diperbarui!');
    }

    /**
     * Hapus data sapi
     */
    public function destroy(Cow $cow)
    {
        // Hapus foto jika ada
        if ($cow->foto) {
            Storage::delete('storage/app/public/cows/' . $cow->foto);
        }
        
        $cow->delete();
        return redirect()->route('cows.index')->with('success', 'Data sapi berhasil dihapus!');
    }

    /**
     * Form pemeriksaan kesehatan sapi
     */
    public function checkup()
    {
        $cows = Cow::all();
        return view('cows.checkup', compact('cows'));
    }

    /**
     * Simpan hasil pemeriksaan kesehatan
     */
    public function storeCheckup(Request $request)
    {
        $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'status_pmk' => 'required|in:sehat,suspect',
            'gejala' => 'nullable|array',
        ]);

        \App\Models\Checkup::create([
            'cow_id' => $request->cow_id,
            'status_pmk' => $request->status_pmk,
            'gejala' => $request->gejala ? json_encode($request->gejala) : null,
        ]);

        // update status sapi terakhir sesuai checkup
        $cow = \App\Models\Cow::find($request->cow_id);
        $cow->status_pmk = $request->status_pmk;
        $cow->save();

        return redirect()->route('cows.index')->with('success', 'Pemeriksaan berhasil disimpan!');
    }

    public function show(Cow $cow)
    {
        $cow->load(['checkups' => function ($q) {
            $q->latest();
        }]);

        return view('cows.show', compact('cow'));
    }
}