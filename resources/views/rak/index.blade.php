@extends('layouts.app')

@section('content')

<h2>Data Rak</h2>

<a href="/rak">📄 Data</a> |
<a href="/rak?mode=create">➕ Tambah Rak</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<hr>

{{-- ================ CREATE ================= --}}
@if($mode == 'create')

<h3>Tambah Rak</h3>

<form method="POST" action="/rak/store">
    @csrf

    Nama Rak <br>
    <input type="text" name="nama_rak"><br><br>

    Lokasi <br>
    <input type="text" name="lokasi"><br><br>

    <button type="submit">Simpan</button>
</form>

{{-- ================ EDIT ================= --}}
@elseif($mode == 'edit')

<h3>Edit Rak</h3>

<form method="POST" action="/rak/update/{{ $edit->id_rak }}">
    @csrf

    Nama Rak <br>
    <input type="text" name="nama_rak" value="{{ $edit->nama_rak }}"><br><br>

    Lokasi <br>
    <input type="text" name="lokasi" value="{{ $edit->lokasi }}"><br><br>

    <button type="submit">Update</button>
</form>

{{-- ================ LIST ================= --}}
@else

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Rak</th>
        <th>Lokasi</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $no => $row)
    <tr>
        <td>{{ $no+1 }}</td>
        <td>{{ $row->nama_rak }}</td>
        <td>{{ $row->lokasi }}</td>

        <td>
            <a href="/rak?mode=edit&id={{ $row->id_rak }}">Edit</a> |
            <a href="/rak/delete/{{ $row->id_rak }}" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
    </tr>
    @endforeach

</table>

@endif

@endsection