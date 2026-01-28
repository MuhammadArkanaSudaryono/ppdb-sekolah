<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seleksi;
use App\Models\Pendaftar;

class SeleksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Seleksi::with('pendaftar')->latest()->paginate(20);
        return view('seleksi.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Seleksi $seleksi)
    {
        return view('seleksi.edit', compact('seleksi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Seleksi $seleksi)
    {
        $request->validate(['nilai'=>'nullable|integer']);
        $seleksi->update($request->only('nilai','catatan'));

        // update status pendaftar jika lolos/gagal (contoh)
        if($request->nilai !== null){
            $p = $seleksi->pendaftar;
            if($request->nilai >= 75){
                $p->update(['status'=>'diterima']);
            }else{
                $p->update(['status'=>'ditolak']);
            }
        }

        return redirect()->route('seleksi.index')->with('success','Nilai disimpan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
