<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $data = Siswa::all();
        $mode = $request->mode; // create | edit | null
        $edit = null;

        if ($mode == 'edit') {
            $edit = Siswa::find($request->id);
        }

        return view('siswa.index', compact('data', 'mode', 'edit'));
    }

    public function store(Request $request)
    {
        Siswa::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'status' => $request->status ?? 'A',
            'foto' => '-'
        ]);

        return redirect('/siswa')->with('success', 'Data siswa berhasil ditambah');
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);
        $siswa->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'status' => $request->status
        ]);

        return redirect('/siswa')->with('success', 'Data siswa berhasil diupdate');
    }

    public function delete($id)
    {
        Siswa::find($id)->delete();
        return redirect('/siswa')->with('success', 'Data siswa berhasil dihapus');
    }
}
