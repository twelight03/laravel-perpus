@extends('layouts.app')

@section('content')

<h2>Data Siswa</h2>

<a href="/siswa" class="btn-primary" style="background:#636e72">📄 Kembali ke Data</a>
<a href="/siswa?mode=create" class="btn-primary">➕ Tambah Siswa</a>

@if(session('success'))
    <div style="background:#dff9fb; color:#10ac84; padding:15px; border-radius:10px; margin-top:20px; font-weight:500;">
        ✔️ {{ session('success') }}
    </div>
@endif

<div class="card-container">
    {{-- ================= MODE CREATE ================= --}}
    @if($mode == 'create')
    <h3>Tambah Siswa</h3>
    <form method="POST" action="/siswa/store">
        @csrf
        <label>NIS</label>
        <input type="text" name="nis" required>

        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
            <option value="L">Laki-Laki (L)</option>
            <option value="P">Perempuan (P)</option>
        </select>

        <label>Kelas</label>
        <input type="text" name="kelas" required>

        <label>No Telepon</label>
        <input type="text" name="no_telp">

        <label>Status</label>
        <select name="status">
            <option value="A">Aktif</option>
            <option value="N">Tidak Aktif</option>
        </select>

        <label>Alamat</label>
        <input type="text" name="alamat">

        <br>
        <button type="submit" class="btn-primary">Simpan</button>
    </form>

    {{-- ================= MODE EDIT ================= --}}
    @elseif($mode == 'edit')
    <h3>Edit Siswa</h3>
    <form method="POST" action="/siswa/update/{{ $edit->id_siswa }}">
        @csrf
        <label>NIS</label>
        <input type="text" name="nis" value="{{ $edit->nis }}" required>

        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="{{ $edit->nama }}" required>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
            <option value="L" {{ $edit->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-Laki (L)</option>
            <option value="P" {{ $edit->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
        </select>

        <label>Kelas</label>
        <input type="text" name="kelas" value="{{ $edit->kelas }}" required>

        <label>No Telepon</label>
        <input type="text" name="no_telp" value="{{ $edit->no_telp }}">

        <label>Status</label>
        <select name="status">
            <option value="A" {{ $edit->status == 'A' ? 'selected' : '' }}>Aktif</option>
            <option value="N" {{ $edit->status == 'N' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>

        <label>Alamat</label>
        <input type="text" name="alamat" value="{{ $edit->alamat }}">

        <br>
        <button type="submit" class="btn-primary">Update</button>
    </form>

    {{-- ================= MODE LIST ================= --}}
    @else
    <table>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>L/P</th>
            <th>Kelas</th>
            <th>No Telp</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $no => $row)
        <tr>
            <td>{{ $no+1 }}</td>
            <td>{{ $row->nis }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->jenis_kelamin }}</td>
            <td>{{ $row->kelas }}</td>
            <td>{{ $row->no_telp }}</td>
            <td>
                @if($row->status == 'A')
                    <span style="color: green; font-weight: bold;">Aktif</span>
                @else
                    <span style="color: red;">Tidak Aktif</span>
                @endif
            </td>
            <td>
                <a href="/siswa?mode=edit&id={{ $row->id_siswa }}" class="btn-action btn-edit">Edit</a>
                <a href="/siswa/delete/{{ $row->id_siswa }}" class="btn-action btn-delete" onclick="return confirm('Yakin hapus siswa ini?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </table>
    @endif
</div>

@endsection
