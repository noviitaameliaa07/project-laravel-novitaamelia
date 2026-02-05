<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\siswa;
use App\Models\kelas;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $siswa = Siswa::with('kelas')->get();
         return view('siswa.index', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
     $kelas = Kelas::all();
    return view('siswa.create', compact('kelas'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
        'nis' => 'required',
        'id_kelas' => 'required',
        'nama_siswa' => 'required',
        'no_telp' => 'required',
    ]);

    Siswa::create([
        'nis' => $request->nis,
        'id_kelas' => $request->id_kelas,
        'nama_siswa' => $request->nama_siswa,
        'jenis_kelamin' => $request->jenis_kelamin,
        'alamat' => $request->alamat,
        'no_telp' => $request->no_telp,
    ]);

    return redirect()->route('siswa.index');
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
    public function edit($id)
    {
         $siswa = \App\Models\Siswa::findOrFail($id);
         $kelas = \App\Models\Kelas::all();

    return view('siswa.edit', compact('siswa', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $siswa = \App\Models\Siswa::findOrFail($id);

    $siswa->update([
        'nis' => $request->nis,
        'nama_siswa' => $request->nama_siswa,
        'jenis_kelamin' => $request->jenis_kelamin,
        'alamat' => $request->alamat,
        'no_telp' => $request->no_telp,
        'id_kelas' => $request->id_kelas,
    ]);

    return redirect()->route('siswa.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    $siswa = \App\Models\Siswa::findOrFail($id);
    $siswa->delete();

    return redirect()->route('siswa.index')
                     ->with('success', 'Data berhasil dihapus');
    }
}
