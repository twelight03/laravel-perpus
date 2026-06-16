<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BukuTamu;

class BukuTamuController extends Controller
{
    public function publicIndex()
    {
        return view('buku_tamu.public');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'instansi' => 'required',
            'keperluan' => 'required',
        ]);

        BukuTamu::create([
            'tanggal' => date('Y-m-d H:i:s'),
            'nama' => $request->nama,
            'instansi' => $request->instansi,
            'keperluan' => $request->keperluan,
        ]);

        return redirect('/buku-tamu')->with('success', 'Terima kasih telah mengisi buku tamu!');
    }

    public function index()
    {
        if (!session('login')) {
            return redirect('/');
        }
        $data = BukuTamu::orderBy('tanggal', 'desc')->get();
        return view('buku_tamu.index', compact('data'));
    }

    public function delete($id)
    {
        if (!session('login')) {
            return redirect('/');
        }
        BukuTamu::find($id)->delete();
        return redirect('/admin/buku-tamu')->with('success', 'Data buku tamu berhasil dihapus');
    }
}
