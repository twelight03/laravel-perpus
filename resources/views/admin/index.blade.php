@extends('layouts.app')

@section('content')

<h2>Data Admin</h2>

<a href="/admin">📄 Data</a> |
<a href="/admin?mode=create">➕ Tambah Admin</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<hr>

{{-- ================= MODE CREATE ================= --}}

@if($mode == 'create')

<h3>Tambah Admin</h3>

<form method="POST" action="/admin/store">
    @csrf

    Nama <br>
    <input type="text" name="nama"><br><br>

    Username <br>
    <input type="text" name="username"><br><br>

    Password <br>
    <input type="password" name="password"><br><br>

    Role <br>
    <select name="role">
        <option value="1">Kepala Perpustakaan</option>
        <option value="2">Pustakawan</option>
    </select><br><br>

    <button type="submit">Simpan</button>
</form>

{{-- ================= MODE EDIT ================= --}}

@elseif($mode == 'edit')

<h3>Edit Admin</h3>

<form method="POST" action="/admin/update/{{ $edit->id_admin }}">
    @csrf

    Nama <br>
    <input type="text" name="nama" value="{{ $edit->nama }}"><br><br>

    Username <br>
    <input type="text" name="username" value="{{ $edit->username }}"><br><br>

    Password (kosongkan jika tidak diubah) <br>
    <input type="password" name="password"><br><br>

    Role <br>
    <select name="role">
        <option value="1" {{ $edit->role == 1 ? 'selected' : '' }}>Kepala Perpustakaan</option>
        <option value="2" {{ $edit->role == 2 ? 'selected' : '' }}>Pustakawan</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>

{{-- ================= MODE LIST ================= --}}

@else

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Username</th>
        <th>Role</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $no => $row)
    <tr>
        <td>{{ $no+1 }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->username }}</td>
        <td>
            @if($row->role == 1)
                Kepala Perpustakaan
            @elseif($row->role == 2)
                Pustakawan
            @endif
        </td>

        <td>
            <a href="/admin?mode=edit&id={{ $row->id_admin }}">Edit</a> |
            <a href="/admin/delete/{{ $row->id_admin }}" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
    </tr>
    @endforeach
</table>

@endif

@endsection