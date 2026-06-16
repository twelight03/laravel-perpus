<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Siswa;
use App\Models\Buku;
use App\Models\Denda;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $data = Transaksi::with(['siswa', 'admin'])->orderBy('id_transaksi', 'desc')->get();
        return view('transaksi.index', compact('data'));
    }

    public function create()
    {
        $siswa = Siswa::where('status', 'A')->get();
        return view('transaksi.create', compact('siswa'));
    }

    // API Endpoint: Get Book Info by ISBN (For QR Scanner)
    public function getBuku(Request $request)
    {
        $buku = Buku::where('isbn', $request->isbn)->first();
        if ($buku) {
            if ($buku->jumlah_buku_tersedia < 1) {
                return response()->json(['success' => false, 'message' => 'Stok buku ini sedang kosong!']);
            }
            return response()->json(['success' => true, 'data' => $buku]);
        }
        return response()->json(['success' => false, 'message' => 'Buku tidak ditemukan di sistem!']);
    }

    // API Endpoint: Get Student Quota
    public function getSiswaQuota(Request $request)
    {
        $id_siswa = $request->id_siswa;
        
        $dipinjam = DetailTransaksi::whereHas('transaksi', function($q) use($id_siswa) {
            $q->where('id_siswa', $id_siswa);
        })->where('status_kembali', 'P')->sum('jumlah');

        $kuota = 3 - $dipinjam;
        if ($kuota < 0) $kuota = 0;

        return response()->json(['success' => true, 'kuota' => $kuota, 'dipinjam' => $dipinjam]);
    }

    public function store(Request $request)
    {
        if (!$request->id_siswa || !$request->id_buku) {
            return redirect('/transaksi/create')->with('error', 'Pilih siswa dan scan minimal 1 buku!');
        }

        $id_buku_array = $request->id_buku; // array of buku
        if (count($id_buku_array) > 3) {
            return redirect('/transaksi/create')->with('error', 'Siswa maksimal meminjam 3 buku!');
        }

        DB::beginTransaction();
        try {
            $dipinjam = DetailTransaksi::whereHas('transaksi', function($q) use($request) {
                $q->where('id_siswa', $request->id_siswa);
            })->where('status_kembali', 'P')->sum('jumlah');

            $kuota = 3 - $dipinjam;
            if (count($id_buku_array) > $kuota) {
                return redirect('/transaksi/create')->with('error', 'Gagal! Siswa masih memiliki tunggakan '.$dipinjam.' buku. Kuota tersisa hanya '.$kuota.' buku.');
            }

            // Create Transaction Master
            $transaksi = Transaksi::create([
                'id_siswa' => $request->id_siswa,
                'id_admin' => session('id_admin') ?? 1,
                'tanggal_pinjam' => date('Y-m-d'),
                'tgl_kembali' => date('Y-m-d', strtotime('+14 days')),
                'status' => 'P'
            ]);

            // Create Details & Update Books
            foreach ($id_buku_array as $id_buku) {
                $buku = Buku::find($id_buku);
                if ($buku->jumlah_buku_tersedia < 1) {
                    DB::rollBack();
                    return redirect('/transaksi/create')->with('error', 'Buku ' . $buku->judul . ' sudah habis dipinjam orang lain!');
                }

                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_buku' => $id_buku,
                    'jumlah' => 1,
                    'status_kembali' => 'P'
                ]);

                $buku->update([
                    'jumlah_buku_tersedia' => $buku->jumlah_buku_tersedia - 1,
                    'jumlah_buku_dipinjam' => $buku->jumlah_buku_dipinjam + 1
                ]);
            }

            DB::commit();
            return redirect('/transaksi')->with('success', 'Transaksi peminjaman berhasil disimpan! Tenggat waktu kembali adalah 14 hari dari sekarang.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/transaksi/create')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['siswa', 'detail.buku', 'denda'])->find($id);
        return view('transaksi.show', compact('transaksi'));
    }

    public function returnBook(Request $request, $id_detail)
    {
        $detail = DetailTransaksi::with(['transaksi', 'buku'])->find($id_detail);
        if (!$detail || $detail->status_kembali == 'K') {
            return redirect()->back()->with('error', 'Buku sudah dikembalikan sebelumnya!');
        }

        DB::beginTransaction();
        try {
            $detail->update(['status_kembali' => 'K']);

            $buku = $detail->buku;
            $buku->update([
                'jumlah_buku_tersedia' => $buku->jumlah_buku_tersedia + 1,
                'jumlah_buku_dipinjam' => $buku->jumlah_buku_dipinjam - 1
            ]);

            $transaksi = $detail->transaksi;

            // Hitung Denda (1000/hari)
            $tgl_kembali_seharusnya = strtotime($transaksi->tgl_kembali);
            $tgl_dikembalikan = strtotime(date('Y-m-d'));
            
            if ($tgl_dikembalikan > $tgl_kembali_seharusnya) {
                $selisih_hari = floor(($tgl_dikembalikan - $tgl_kembali_seharusnya) / (60 * 60 * 24));
                $nominal_denda = $selisih_hari * 1000;
                
                $denda = Denda::where('id_transaksi', $transaksi->id_transaksi)->first();
                if ($denda) {
                    $denda->update(['jumlah_denda' => $denda->jumlah_denda + $nominal_denda]);
                } else {
                    Denda::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'jumlah_denda' => $nominal_denda,
                        'status_bayar' => 'B'
                    ]);
                }
            }

            // Update status transaksi master
            $sisa_pinjam = DetailTransaksi::where('id_transaksi', $transaksi->id_transaksi)
                                            ->where('status_kembali', 'P')
                                            ->count();
            
            if ($sisa_pinjam == 0) {
                $transaksi->update(['status' => 'K']); 
            } else {
                $transaksi->update(['status' => 'KS']); 
            }

            DB::commit();
            return redirect()->back()->with('success', 'Satu buku berhasil dikembalikan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengembalikan buku: ' . $e->getMessage());
        }
    }
}
