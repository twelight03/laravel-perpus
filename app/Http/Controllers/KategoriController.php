<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $data = Kategori::all();
        $mode = $request->mode; // create | edit | null
        $edit = null;

        if ($mode == 'edit') {
            $edit = Kategori::find($request->id);
        }

        return view('kategori.index', compact('data', 'mode', 'edit'));
    }

    public function store(Request $request)
    {
        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect('/kategori')->with('success', 'Data kategori berhasil ditambah');
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::find($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect('/kategori')->with('success', 'Data kategori berhasil diupdate');
    }

    public function delete($id)
    {
        Kategori::find($id)->delete();
        return redirect('/kategori')->with('success', 'Data kategori berhasil dihapus');
    }
}
