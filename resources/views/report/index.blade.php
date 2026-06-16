@extends('layouts.app')

@section('content')

<h2>Laporan Transaksi</h2>

<div class="card-container" style="margin-bottom: 30px;">
    <form method="GET" action="/report" style="display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label>Tanggal Mulai</label>
            <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" style="margin: 0;">
        </div>
        <div style="flex: 1; min-width: 200px;">
            <label>Tanggal Selesai</label>
            <input type="date" name="tgl_selesai" value="{{ request('tgl_selesai') }}" style="margin: 0;">
        </div>
        <div>
            <button type="submit" class="btn-primary" style="margin: 0; background: #0984e3;">🔍 Filter</button>
            <a href="/report" class="btn-primary" style="margin: 0; background: #636e72; text-decoration: none; padding: 12px 20px; display: inline-block;">🔄 Reset</a>
        </div>
        <div>
            @if(request('tgl_mulai') && request('tgl_selesai'))
                <a href="/report/print?tgl_mulai={{ request('tgl_mulai') }}&tgl_selesai={{ request('tgl_selesai') }}" 
                target="_blank" class="btn-primary" style="margin: 0; background: #00b894; text-decoration: none; padding: 12px 20px; display: inline-block;">🖨️ Cetak Report</a>
            @else
                <a href="/report/print" target="_blank" class="btn-primary" style="margin: 0; background: #00b894; text-decoration: none; padding: 12px 20px; display: inline-block;">🖨️ Cetak Semua</a>
            @endif
        </div>
    </form>
</div>

<div class="card-container">
    <h3>Preview Laporan</h3>
    <p style="color: #636e72; font-size: 14px; margin-bottom: 20px;">
        @if(request('tgl_mulai') && request('tgl_selesai'))
            Menampilkan data dari <strong>{{ date('d M Y', strtotime(request('tgl_mulai'))) }}</strong> sampai <strong>{{ date('d M Y', strtotime(request('tgl_selesai'))) }}</strong>
        @else
            Menampilkan semua data transaksi.
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Pinjam</th>
                <th>Siswa</th>
                <th>Buku</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ date('d/m/Y', strtotime($row->tanggal_pinjam)) }}</td>
                <td>
                    <strong>{{ $row->siswa->nama ?? '-' }}</strong><br>
                    <small style="color: #636e72;">{{ $row->siswa->nis ?? '-' }}</small>
                </td>
                <td>
                    <ul style="margin: 0; padding-left: 15px; font-size: 13px;">
                        @foreach($row->detail as $dt)
                            <li>{{ $dt->buku->judul ?? '-' }} ({{ $dt->status_kembali == 'K' ? 'Selesai' : 'Dipinjam' }})</li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    @if($row->status == 'P')
                        <span style="background:#ffeaa7; color:#d63031; padding:4px 8px; border-radius:4px; font-weight:bold; font-size:12px;">DIPINJAM</span>
                    @elseif($row->status == 'KS')
                        <span style="background:#81ecec; color:#0984e3; padding:4px 8px; border-radius:4px; font-weight:bold; font-size:12px;">KEMBALI SEBAGIAN</span>
                    @else
                        <span style="background:#55efc4; color:#00b894; padding:4px 8px; border-radius:4px; font-weight:bold; font-size:12px;">SELESAI</span>
                    @endif
                </td>
                <td>
                    @if($row->denda)
                        <span style="color: #d63031; font-weight: bold;">Rp {{ number_format($row->denda->jumlah_denda, 0, ',', '.') }}</span><br>
                        <small>{{ $row->denda->status_bayar == 'B' ? 'Belum Bayar' : 'Lunas' }}</small>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 30px; color: #636e72;">Tidak ada data ditemukan untuk periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
