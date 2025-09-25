<?php

namespace App\Http\Controllers;

use App\Models\Checkup;
use App\Models\Cow;
use Illuminate\Http\Request;

class CheckupController extends Controller
{
    /**
     * Form pemeriksaan kesehatan
     */
    public function create()
    {
        $cows = Cow::all();
        return view('cows.checkup', compact('cows'));
    }

    /**
     * Simpan hasil pemeriksaan kesehatan
     */
    public function store(Request $request)
    {
        $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'status_pmk' => 'required|in:sehat,suspect',
            'gejala' => 'nullable|array',
        ]);

        Checkup::create([
            'cow_id' => $request->cow_id,
            'status_pmk' => $request->status_pmk,
            'gejala' => $request->gejala, // otomatis cast ke JSON
        ]);

        // update status sapi terakhir
        $cow = Cow::find($request->cow_id);
        $cow->status_pmk = $request->status_pmk;
        $cow->save();

        return redirect()->route('cows.index')->with('success', 'Pemeriksaan berhasil disimpan!');
    }
}
