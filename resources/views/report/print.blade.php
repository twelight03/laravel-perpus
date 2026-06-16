<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi Perpustakaan</title>
    <style>
        body { font-family: 'Arial', sans-serif; padding: 30px; color: #2d3436; }
        .header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid #2d3436; padding-bottom: 20px; }
        .header h1 { margin: 0; text-transform: uppercase; }
        .header p { margin: 5px 0; color: #636e72; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #dfe6e9; padding: 12px; text-align: left; font-size: 13px; }
        th { background-color: #f1f2f6; }
        .footer { margin-top: 50px; text-align: right; }
        .signature { display: inline-block; text-align: center; width: 200px; margin-top: 10px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #00b894; color: white; border: none; border-radius: 5px; cursor: pointer;">🖨️ Cetak Sekarang</button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #636e72; color: white; border: none; border-radius: 5px; cursor: pointer;">❌ Tutup</button>
    </div>

    <div class="header">
        <h1>Laporan Transaksi Perpustakaan</h1>
        <p>Laporan Peminjaman dan Pengembalian Buku</p>
        @if($tgl_mulai && $tgl_selesai)
            <p>Periode: <strong>{{ date('d M Y', strtotime($tgl_mulai)) }}</strong> s/d <strong>{{ date('d M Y', strtotime($tgl_selesai)) }}</strong></p>
        @else
            <p>Periode: Semua Data</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Pinjam</th>
                <th>Nama Siswa</th>
                <th>Daftar Buku</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ date('d/m/Y', strtotime($row->tanggal_pinjam)) }}</td>
                <td>{{ $row->siswa->nama ?? '-' }} ({{ $row->siswa->nis ?? '-' }})</td>
                <td>
                    @foreach($row->detail as $dt)
                        • {{ $dt->buku->judul ?? '-' }} ({{ $dt->status_kembali == 'K' ? 'Kembali' : 'Pinjam' }})<br>
                    @endforeach
                </td>
                <td>
                    @if($row->status == 'P') DIPINJAM
                    @elseif($row->status == 'KS') KEMBALI SEBAGIAN
                    @else SELESAI
                    @endif
                </td>
                <td>
                    @if($row->denda)
                        Rp {{ number_format($row->denda->jumlah_denda, 0, ',', '.') }} ({{ $row->denda->status_bayar == 'B' ? 'Belum Bayar' : 'Lunas' }})
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>{{ date('d F Y') }}</p>
        <div class="signature">
            <p>Kepala Perpustakaan</p>
            <br><br><br>
            <p><strong>( ________________ )</strong></p>
        </div>
    </div>

    <script>
        // window.print();
    </script>
</body>
</html>
