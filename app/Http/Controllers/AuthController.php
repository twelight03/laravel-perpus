<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{

    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = Admin::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'login' => true,
                'id_admin' => $user->id_admin,
                'nama' => $user->nama,
                'role' => $user->role
            ]);

            return redirect('/dashboard');
        }

        return redirect('/')->with('error', 'Username atau password salah');
    }
    public function logout()
    {
        session()->flush();
        return redirect('/');
    }

    public function dashboard()
    {
        if (!session('login')) {
            return redirect('/');
        }

        $jumlahBuku = DB::table('tb_buku')->count();
        $jumlahSiswa = DB::table('tb_siswa')->count();
        $jumlahKategori = DB::table('tb_kategori')->count();
        $jumlahTransaksi = DB::table('tb_transaksi')->count();

        // Data Chart Buku (Per Kategori)
        $chartBuku = DB::table('tb_buku')
            ->join('tb_kategori', 'tb_buku.id_kategori', '=', 'tb_kategori.id_kategori')
            ->select('tb_kategori.nama_kategori', DB::raw('count(*) as total'))
            ->groupBy('tb_kategori.nama_kategori')
            ->get();

        // Data Chart Peminjaman (All Time - Monthly)
        $chartPeminjaman = DB::table('tb_transaksi')
            ->select(DB::raw("DATE_FORMAT(tanggal_pinjam, '%Y-%m') as bulan"), DB::raw('count(*) as total'))
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        // Data Chart Buku Tamu (All Time - Monthly)
        $chartBukuTamu = DB::table('tb_buku_tamu')
            ->select(DB::raw("DATE_FORMAT(tanggal, '%Y-%m') as bulan"), DB::raw('count(*) as total'))
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        return view('dashboard', compact(
            'jumlahBuku',
            'jumlahSiswa',
            'jumlahKategori',
            'jumlahTransaksi',
            'chartBuku',
            'chartPeminjaman',
            'chartBukuTamu'
        ));
    }
}