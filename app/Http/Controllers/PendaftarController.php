<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;
use App\Models\Berkas;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Exports\PendaftarExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PendaftarController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'siswa') {
        $pendaftar = Pendaftar::where('user_id', auth()->id())->get();
    } else {
        // untuk panitia/admin
        $pendaftar = Pendaftar::with('user')->latest()->paginate(20);
    }

    return view('pendaftar.index', compact('pendaftar'));
    }

    public function create()
    {
        return view('pendaftar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'nisn' => 'required|unique:pendaftar,nisn',
            'email' => 'required|email|unique:users,email',
            'asal_sekolah' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'jurusan_pilihan' => 'required',
            'foto' => 'nullable|image|max:2048',
            'bukti_transfer' => 'nullable|image|max:2048',
            'password' => 'required|confirmed|min:6',
        ]);

        DB::transaction(function() use($request) {

            $user = User::create([
                'name' => $request->nama_lengkap,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => 'siswa'
            ]);

            $pendaftar = Pendaftar::create([
                'user_id' => $user->id,
                'nama_lengkap' => $request->nama_lengkap,
                'nisn' => $request->nisn,
                'asal_sekolah' => $request->asal_sekolah,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'jurusan_pilihan' => $request->jurusan_pilihan,
                'status' => 'pending'
            ]);

            if($request->hasFile('foto')){
                $path = $request->file('foto')->store('pendaftar/foto','public');
                $pendaftar->update(['foto' => $path]);
            }

            if($request->hasFile('berkas')){
                foreach($request->file('berkas') as $file){
                    $savePath = $file->store('pendaftar/berkas','public');

                    Berkas::create([
                        'pendaftar_id' => $pendaftar->id,
                        'nama_berkas' => $file->getClientOriginalName(),
                        'file_path' => $savePath
                    ]);
                }
            }

            if ($request->hasFile('bukti_transfer')) {
                $path = $request->file('bukti_transfer')
                    ->store('pendaftar/bukti_transfer', 'public');

                $pendaftar->update([
                    'bukti_transfer' => $path
                ]);
    }

        });

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan login dengan EMAIL dan password Anda.');
    }

    public function show(Pendaftar $pendaftar)
    {
        $pendaftar->load('berkas', 'user');
        return view('pendaftar.show', compact('pendaftar'));
    }

    public function edit(Pendaftar $pendaftar)
    {
        return view('pendaftar.edit', compact('pendaftar'));
    }

    public function update(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'asal_sekolah' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'jurusan_pilihan' => 'required'
        ]);

        $pendaftar->update([
            'nama_lengkap' => $request->nama_lengkap,
            'asal_sekolah' => $request->asal_sekolah,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'jurusan_pilihan' => $request->jurusan_pilihan,
            'status' => $request->status ?? $pendaftar->status
        ]);

        if($request->hasFile('foto')){
            $path = $request->file('foto')->store('pendaftar/foto','public');
            $pendaftar->update(['foto' => $path]);
        }

        if (auth()->user()->role === 'siswa') {
            return redirect()->route('siswa.pendaftar')
                ->with('success', 'Data pendaftar berhasil diperbarui.');
        }

        if (auth()->user()->role === 'panitia') {
            return redirect()->route('panitia.pendaftar.index')
                ->with('success', 'Data pendaftar berhasil diperbarui.');
        }

        return redirect()->route('admin.pendaftar.index')
            ->with('success', 'Data pendaftar berhasil diperbarui.');

    }

    public function destroy(Pendaftar $pendaftar)
    {
        $pendaftar->delete();
        return redirect()->back()->with('success','Data dihapus sementara.');
    }

    public function indexSiswa()
    {
        $pendaftar = Pendaftar::where('user_id', auth()->id())->first();
        return view('pendaftar.index_siswa', compact('pendaftar'));
    }

        public function showSiswa()
    {
        $pendaftar = Pendaftar::with('berkas')
            ->where('user_id', auth()->id())
            ->first();

        if (!$pendaftar) {
            abort(404);
        }
        return view('pendaftar.show_siswa', compact('pendaftar'));
    }

        public function exportExcel()
    {
        return Excel::download(
            new PendaftarExport,
            'data-pendaftar.xlsx'
        );
    }

        public function exportPdf()
    {
        $pendaftar = Pendaftar::latest()->get();

        $pdf = Pdf::loadView('pendaftar.export_pdf', [
            'pendaftar' => $pendaftar
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-pendaftar.pdf');
    }

    public function trash()
    {
        $pendaftar = Pendaftar::onlyTrashed()->get();
        return view('pendaftar.trash', compact('pendaftar'));
    }

    public function restore($id)
    {
        $pendaftar = Pendaftar::onlyTrashed()->findOrFail($id);
        $pendaftar->restore();
        return redirect()->back()->with('success', 'Data berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $pendaftar = Pendaftar::onlyTrashed()->findOrFail($id);
        $pendaftar->forceDelete();

        return redirect()->back()->with('success', 'Data dihapus permanen.');
    }

    
}
