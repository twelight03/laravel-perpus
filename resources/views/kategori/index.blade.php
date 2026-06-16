@extends('layouts.app')

@section('content')

<h2>Data Kategori</h2>

<a href="/kategori" class="btn-primary" style="background:#636e72">📄 Kembali ke Data</a>
<a href="/kategori?mode=create" class="btn-primary">➕ Tambah Kategori</a>

@if(session('success'))
    <div style="background:#dff9fb; color:#10ac84; padding:15px; border-radius:10px; margin-top:20px; font-weight:500;">
        ✔️ {{ session('success') }}
    </div>
@endif

<div class="card-container">
    {{-- ================= MODE CREATE ================= --}}
    @if($mode == 'create')
    <h3>Tambah Kategori</h3>
    <form method="POST" action="/kategori/store">
        @csrf
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" required>
        <button type="submit" class="btn-primary">Simpan</button>
    </form>

    {{-- ================= MODE EDIT ================= --}}
    @elseif($mode == 'edit')
    <h3>Edit Kategori</h3>
    <form method="POST" action="/kategori/update/{{ $edit->id_kategori }}">
        @csrf
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="{{ $edit->nama_kategori }}" required>
        <button type="submit" class="btn-primary">Update</button>
    </form>

    {{-- ================= MODE LIST ================= --}}
    @else
    <table>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $no => $row)
        <tr>
            <td>{{ $no+1 }}</td>
            <td>{{ $row->nama_kategori }}</td>
            <td>
                <a href="/kategori?mode=edit&id={{ $row->id_kategori }}" class="btn-action btn-edit">Edit</a>
                <a href="/kategori/delete/{{ $row->id_kategori }}" class="btn-action btn-delete" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </table>
    @endif
</div>

@endsection
