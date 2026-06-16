@extends('layouts.app')

@section('content')

<h2>Log Buku Tamu (Kunjungan)</h2>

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
                <th>Waktu Kunjungan</th>
                <th>Nama Tamu</th>
                <th>Instansi</th>
                <th>Keperluan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $no => $row)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ date('d/m/Y H:i', strtotime($row->tanggal)) }}</td>
                <td><strong>{{ $row->nama }}</strong></td>
                <td>{{ $row->instansi }}</td>
                <td>{{ $row->keperluan }}</td>
                <td>
                    <a href="/admin/buku-tamu/delete/{{ $row->id_tamu }}" class="btn-primary" style="background: #ff7675; padding: 6px 12px; font-size: 12px; text-decoration: none;" onclick="return confirm('Hapus data kunjungan ini?')">🗑️ Hapus</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 30px; color: #636e72;">Belum ada kunjungan hari ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
