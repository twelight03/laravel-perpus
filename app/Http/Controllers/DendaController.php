<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Denda;

class DendaController extends Controller
{
    public function index()
    {
        if (!session('login')) {
            return redirect('/');
        }
        $denda = Denda::with('transaksi.siswa')->orderBy('status_bayar', 'asc')->get();
        return view('denda.index', compact('denda'));
    }

    public function bayar($id)
    {
        if (!session('login')) {
            return redirect('/');
        }
        $denda = Denda::find($id);
        if ($denda) {
            $denda->status_bayar = 'L';
            $denda->save();
            return redirect('/denda')->with('success', 'Denda berhasil dibayarkan (Lunas)');
        }
        return redirect('/denda')->with('error', 'Data denda tidak ditemukan');
    }
}
