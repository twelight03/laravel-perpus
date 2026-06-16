@extends('layouts.app')

@section('content')

<h2>Data Transaksi</h2>
<a href="/transaksi/create" class="btn-primary">➕ Peminjaman Baru (Scan QR)</a>

@if(session('success'))
    <div style="background:#dff9fb; color:#10ac84; padding:15px; border-radius:10px; margin-top:20px; font-weight:500;">
        ✔️ {{ session('success') }}
    </div>
@endif

<div class="card-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Pinjam</th>
                <th>Tenggat Kembali</th>
                <th>Peminjam (Siswa)</th>
                <th>Admin</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $no => $row)
            <tr>
                <td>{{ $no+1 }}</td>
                <td>{{ date('d-m-Y', strtotime($row->tanggal_pinjam)) }}</td>
                <td>
                    {{ date('d-m-Y', strtotime($row->tgl_kembali)) }}
                    @if(strtotime(date('Y-m-d')) > strtotime($row->tgl_kembali) && $row->status != 'K')
                        <br><span style="color:red; font-size:12px; font-weight:bold;">(Terlambat)</span>
                    @endif
                </td>
                <td>{{ $row->siswa->nama ?? 'Siswa Tidak Diketahui' }}</td>
                <td>{{ $row->admin->nama ?? 'Admin' }}</td>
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
                    <a href="/transaksi/show/{{ $row->id_transaksi }}" class="btn-primary" style="padding:6px 12px; font-size:13px; text-decoration:none;">Detail / Pengembalian</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
