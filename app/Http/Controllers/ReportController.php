<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        if (!session('login')) {
            return redirect('/');
        }

        $query = Transaksi::with(['siswa', 'admin', 'detail.buku', 'denda']);

        if ($request->tgl_mulai && $request->tgl_selesai) {
            $query->whereBetween('tanggal_pinjam', [$request->tgl_mulai, $request->tgl_selesai]);
        }

        $transaksi = $query->orderBy('tanggal_pinjam', 'desc')->get();

        return view('report.index', compact('transaksi'));
    }

    public function print(Request $request)
    {
        if (!session('login')) {
            return redirect('/');
        }

        $query = Transaksi::with(['siswa', 'admin', 'detail.buku', 'denda']);

        if ($request->tgl_mulai && $request->tgl_selesai) {
            $query->whereBetween('tanggal_pinjam', [$request->tgl_mulai, $request->tgl_selesai]);
        }

        $transaksi = $query->orderBy('tanggal_pinjam', 'desc')->get();
        $tgl_mulai = $request->tgl_mulai;
        $tgl_selesai = $request->tgl_selesai;

        return view('report.print', compact('transaksi', 'tgl_mulai', 'tgl_selesai'));
    }
}
