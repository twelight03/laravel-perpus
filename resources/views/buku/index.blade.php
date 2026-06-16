@extends('layouts.app')

@section('content')

<h2>Data Buku</h2>

<a href="/buku">📄 Data</a> |
<a href="/buku?mode=create">➕ Tambah Buku</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<hr>

{{-- ==================== CREATE ==================== --}}
@if($mode == 'create')

<h3>Tambah Buku</h3>

<form method="POST" action="/buku/store" enctype="multipart/form-data">
    @csrf

    ID Buku <br>
    <input type="text" name="id_buku"><br><br>

    ISBN <br>
    <input type="text" name="isbn" id="isbn"><br><br>

    <div id="preview"></div><br>

    Judul <br>
    <input type="text" name="judul"><br><br>

    Pengarang <br>
    <input type="text" name="pengarang"><br><br>

    Penerbit <br>
    <input type="text" name="penerbit"><br><br>

    Tahun <br>
    <input type="number" name="tahun_terbit"><br><br>

    Stok <br>
    <input type="number" name="stok"><br><br>

    Rak <br>
    <select name="id_rak">
        @foreach($rak as $r)
            <option value="{{ $r->id_rak }}">
                {{ $r->nama_rak }} ({{ $r->lokasi }})
            </option>
        @endforeach
    </select><br><br>

    Kategori <br>
    <select name="id_kategori">
        @foreach($kategori as $k)
            <option value="{{ $k->id_kategori }}">
                {{ $k->nama_kategori }}
            </option>
        @endforeach
    </select><br><br>

    Foto Cover <br>
    <input type="file" name="cover" accept="image/*"><br><br>

    <button type="submit">Simpan</button>
</form>

{{-- ==================== EDIT ==================== --}}
@elseif($mode == 'edit')

<h3>Edit Buku</h3>

<form method="POST" action="/buku/update/{{ $edit->id_buku }}" enctype="multipart/form-data">
    @csrf

    ISBN <br>
    <input type="text" name="isbn" id="isbn" value="{{ $edit->isbn }}"><br><br>

    <div id="preview"></div><br>

    Judul <br>
    <input type="text" name="judul" value="{{ $edit->judul }}"><br><br>

    Pengarang <br>
    <input type="text" name="pengarang" value="{{ $edit->pengarang }}"><br><br>

    Penerbit <br>
    <input type="text" name="penerbit" value="{{ $edit->penerbit }}"><br><br>

    Tahun <br>
    <input type="number" name="tahun_terbit" value="{{ $edit->tahun_terbit }}"><br><br>

    Stok <br>
    <input type="number" name="stok" value="{{ $edit->stok }}"><br><br>

    Rak <br>
    <select name="id_rak">
        @foreach($rak as $r)
            <option value="{{ $r->id_rak }}"
                {{ $edit->id_rak == $r->id_rak ? 'selected' : '' }}>
                {{ $r->nama_rak }} ({{ $r->lokasi }})
            </option>
        @endforeach
    </select><br><br>

    Kategori <br>
    <select name="id_kategori">
        @foreach($kategori as $k)
            <option value="{{ $k->id_kategori }}"
                {{ $edit->id_kategori == $k->id_kategori ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
        @endforeach
    </select><br><br>

    Foto Cover (Biarkan kosong jika tidak ingin ganti) <br>
    <input type="file" name="cover" accept="image/*"><br><br>
    @if($edit->cover != '-')
        <img src="{{ asset('covers/'.$edit->cover) }}" width="100"><br><br>
    @endif

    <button type="submit">Update</button>
</form>

{{-- ==================== LIST ==================== --}}
@else

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>ID</th>
        <th>Judul</th>
        <th>Kategori</th>
        <th>Pengarang</th>
        <th>Stok</th>
        <th>Rak</th>
        <th>Cover</th>
        <th>QR</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $no => $row)
    <tr>
        <td>{{ $no+1 }}</td>
        <td>{{ $row->id_buku }}</td>
        <td>{{ $row->judul }}</td>
        <td>{{ $row->kategori->nama_kategori ?? '-' }}</td>
        <td>{{ $row->pengarang }}</td>
        <td>{{ $row->stok }}</td>
        <td>{{ $row->rak->nama_rak ?? '-' }}</td>

        <td>
            @if($row->cover && $row->cover != '-')
                <img src="{{ asset('covers/'.$row->cover) }}" width="60" style="border-radius: 5px;">
            @else
                <div style="width:60px; height:80px; background:#eee; display:flex; align-items:center; justify-content:center; font-size:10px;">No Cover</div>
            @endif
        </td>

        <td>
            <img src="{{ asset('qr/'.$row->qr) }}" width="80">
        </td>

        <td>
            <a href="/buku?mode=edit&id={{ $row->id_buku }}">Edit</a> |
            <a href="/buku/delete/{{ $row->id_buku }}" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
    </tr>
    @endforeach

</table>

@endif

{{-- ==================== SCRIPT QR ==================== --}}
<script>
let isbnInput = document.getElementById('isbn');
let preview = document.getElementById('preview');

if (isbnInput) {

    function tampilQR(isbn) {
        if (isbn.length > 3) {
            preview.innerHTML =
                '<img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' + isbn + '">';
        } else {
            preview.innerHTML = '';
        }
    }

    // saat ketik
    isbnInput.addEventListener('keyup', function () {
        tampilQR(this.value);
    });

    // saat pertama load (edit mode)
    tampilQR(isbnInput.value);
}
</script>

@endsection