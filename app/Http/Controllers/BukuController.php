<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Rak;
use App\Models\Kategori;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        // ambil data buku + relasi
        $data = Buku::with(['rak', 'kategori'])->get();

        // dropdown
        $rak = Rak::all();
        $kategori = Kategori::all();

        // mode tampilan
        $mode = $request->mode;
        $edit = null;

        if ($mode == 'edit') {
            $edit = Buku::find($request->id);
        }

        return view('buku.index', compact(
            'data',
            'mode',
            'edit',
            'rak',
            'kategori'
        ));
    }

    public function store(Request $request)
    {
        // nama file QR
        $filename = 'QR_' . $request->isbn . '.png';
        $qrPath = public_path('qr/' . $filename);

        if (!file_exists(public_path('qr'))) {
            mkdir(public_path('qr'), 0777, true);
        }

        file_put_contents(
            $qrPath,
            file_get_contents("https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . $request->isbn)
        );

        // Handle Cover Upload
        $coverName = '-';
        if ($request->hasFile('cover')) {
            $cover = $request->file('cover');
            $coverName = 'COVER_' . time() . '.' . $cover->getClientOriginalExtension();
            if (!file_exists(public_path('covers'))) {
                mkdir(public_path('covers'), 0777, true);
            }
            $cover->move(public_path('covers'), $coverName);
        }

        // simpan ke database
        Buku::create([
            'id_buku' => $request->id_buku,
            'isbn' => $request->isbn,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'jumlah_buku_tersedia' => $request->stok,
            'jumlah_buku_dipinjam' => 0,
            'id_rak' => $request->id_rak,
            'id_kategori' => $request->id_kategori,
            'qr' => $filename,
            'cover' => $coverName
        ]);

        return redirect('/buku')->with('success', 'Buku berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);

        $filename = 'QR_' . $request->isbn . '.png';
        $qrPath = public_path('qr/' . $filename);

        if (!file_exists(public_path('qr'))) {
            mkdir(public_path('qr'), 0777, true);
        }

        file_put_contents(
            $qrPath,
            file_get_contents("https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . $request->isbn)
        );

        $coverName = $buku->cover;
        if ($request->hasFile('cover')) {
            // Hapus cover lama
            if ($buku->cover != '-' && file_exists(public_path('covers/' . $buku->cover))) {
                unlink(public_path('covers/' . $buku->cover));
            }

            $cover = $request->file('cover');
            $coverName = 'COVER_' . time() . '.' . $cover->getClientOriginalExtension();
            if (!file_exists(public_path('covers'))) {
                mkdir(public_path('covers'), 0777, true);
            }
            $cover->move(public_path('covers'), $coverName);
        }

        $buku->update([
            'isbn' => $request->isbn,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'id_rak' => $request->id_rak,
            'id_kategori' => $request->id_kategori,
            'qr' => $filename,
            'cover' => $coverName
        ]);

        return redirect('/buku')->with('success', 'Buku berhasil diupdate');
    }

    public function delete($id)
    {
        $buku = Buku::find($id);

        // hapus file QR (opsional)
        $qrPath = public_path('qr/' . $buku->qr);

        if (file_exists($qrPath)) {
            unlink($qrPath);
        }

        $buku->delete();

        return redirect('/buku')->with('success', 'Buku berhasil dihapus');
    }
}