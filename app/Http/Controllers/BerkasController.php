<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berkas;

class BerkasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $berkas = Berkas::latest()->paginate(20);
        return view('berkas.index', compact('berkas'));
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
    public function show(Berkas $berkas)
    {
        return view('berkas.show', compact('berkas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Berkas $berkas)
    {
        // hapus file fisik
        if(\Storage::disk('public')->exists($berkas->file_path)){
            \Storage::disk('public')->delete($berkas->file_path);
        }
        $berkas->delete();
        return redirect()->back()->with('success','Berkas dihapus.');
    }
}
