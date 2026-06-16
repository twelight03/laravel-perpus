@extends('layouts.app')

@section('content')

<h2>Data Denda Keterlambatan</h2>

@if(session('success'))
    <div style="background:#dff9fb; color:#10ac84; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:500;">
        ✔️ {{ session('success') }}
    </div>
@endif

<div class="card-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Siswa</th>
                <th>ID Transaksi</th>
                <th>Jumlah Denda</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($denda as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>
                    <strong>{{ $row->transaksi->siswa->nama ?? '-' }}</strong><br>
                    <small style="color: #636e72;">{{ $row->transaksi->siswa->nis ?? '-' }}</small>
                </td>
                <td>#{{ $row->id_transaksi }}</td>
                <td style="color: #d63031; font-weight: bold;">Rp {{ number_format($row->jumlah_denda, 0, ',', '.') }}</td>
                <td>
                    @if($row->status_bayar == 'B')
                        <span style="background:#ffeaa7; color:#d63031; padding:4px 8px; border-radius:4px; font-weight:bold; font-size:12px;">BELUM BAYAR</span>
                    @else
                        <span style="background:#55efc4; color:#00b894; padding:4px 8px; border-radius:4px; font-weight:bold; font-size:12px;">LUNAS</span>
                    @endif
                </td>
                <td>
                    @if($row->status_bayar == 'B')
                        <a href="/denda/bayar/{{ $row->id_denda }}" class="btn-primary" style="padding: 6px 12px; font-size: 13px; text-decoration: none; background: #00b894;" onclick="return confirm('Apakah denda ini sudah dibayar lunas?')">💰 Bayar Lunas</a>
                    @else
                        <span style="color: #00b894;">✅ Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 30px; color: #636e72;">Tidak ada data denda.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
