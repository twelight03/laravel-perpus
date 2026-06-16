<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;

class PublicController extends Controller
{
    public function catalog(Request $request)
    {
        $query = Buku::with(['kategori', 'rak']);

        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('pengarang', 'like', '%' . $request->search . '%')
                  ->orWhere('isbn', 'like', '%' . $request->search . '%');
        }

        if ($request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }

        $buku = $query->orderBy('judul', 'asc')->paginate(12);
        $kategori = Kategori::all();

        return view('public.catalog', compact('buku', 'kategori'));
    }
}
