@extends('layouts.app')

@section('content')

<h2>Buat Transaksi Peminjaman</h2>
<a href="/transaksi" class="btn-primary" style="background:#636e72">📄 Kembali</a>

@if(session('error'))
    <div style="background:#ff7675; color:white; padding:15px; border-radius:10px; margin-top:20px; font-weight:500;">
        ⚠️ {{ session('error') }}
    </div>
@endif

<div class="card-container">
    <form method="POST" action="/transaksi/store" id="form-transaksi">
        @csrf
        <label>Pilih Siswa (Peminjam)</label>
        <select name="id_siswa" id="id_siswa" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach($siswa as $s)
                <option value="{{ $s->id_siswa }}">{{ $s->nis }} - {{ $s->nama }}</option>
            @endforeach
        </select>

        <div id="info-kuota" style="color:var(--primary); font-weight:bold; margin-bottom:20px; font-size:14px;"></div>

        <label>Scan QR Code Buku (ISBN)</label>
        <div style="display:flex; gap:20px; align-items:flex-start;">
            <div style="flex:1; max-width:300px;">
                <div id="reader" style="width:100%; border-radius:10px; overflow:hidden;"></div>
                <br>
                <input type="text" id="scan_qr" placeholder="Atau ketik ISBN manual lalu Enter..." autocomplete="off" style="width:100%; margin:0;">
            </div>
            
            <div style="flex:2;">
                <table id="tabel-buku-pinjam" style="margin-top:0;">
                    <thead>
                        <tr>
                            <th>ISBN</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Buku hasil scan akan masuk kesini -->
                    </tbody>
                </table>
            </div>
        </div>

        <br>
        <button type="submit" class="btn-primary" id="btn-simpan" style="width:100%; display:none;">Simpan Transaksi Peminjaman</button>
    </form>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    let scanInput = document.getElementById('scan_qr');
    let siswaSelect = document.getElementById('id_siswa');
    let infoKuota = document.getElementById('info-kuota');
    let tbody = document.querySelector('#tabel-buku-pinjam tbody');
    let btnSimpan = document.getElementById('btn-simpan');

    let maksimalBuku = 3;
    let daftarBuku = [];

    siswaSelect.addEventListener('change', function() {
        let id_siswa = this.value;
        if (!id_siswa) {
            infoKuota.innerHTML = '';
            maksimalBuku = 3;
            return;
        }

        fetch('/transaksi/get-quota?id_siswa=' + id_siswa)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    maksimalBuku = data.kuota;
                    infoKuota.innerHTML = `Siswa ini sedang meminjam ${data.dipinjam} buku. Sisa kuota meminjam: ${maksimalBuku} buku lagi.`;
                    
                    if (maksimalBuku === 0) {
                        infoKuota.innerHTML += '<br><span style="color:red">Siswa tidak bisa meminjam buku karena telah mencapai batas maksimal (3 buku)! Harap kembalikan buku sebelumnya.</span>';
                        scanInput.disabled = true;
                    } else {
                        scanInput.disabled = false;
                        scanInput.focus();
                    }

                    renderTable();
                }
            });
    });

    function processIsbn(isbn) {
        if (!siswaSelect.value) {
            alert('Pilih siswa terlebih dahulu!');
            return;
        }

        if (daftarBuku.length >= maksimalBuku) {
            alert(`Maksimal buku yang bisa dipinjam oleh siswa ini adalah ${maksimalBuku} buku!`);
            return;
        }

        if (daftarBuku.find(b => b.isbn === isbn)) {
            alert('Buku ini sudah ada di daftar pinjam!');
            return;
        }

        fetch('/transaksi/get-buku?isbn=' + isbn)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    daftarBuku.push(data.data);
                    renderTable();
                } else {
                    alert(data.message);
                }
            });
    }

    scanInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault(); 
            let isbn = this.value.trim();
            if (isbn === '') return;
            processIsbn(isbn);
            this.value = '';
            this.focus();
        }
    });

    // Webcam Scanner
    function onScanSuccess(decodedText, decodedResult) {
        processIsbn(decodedText);
        html5QrcodeScanner.pause();
        setTimeout(() => { html5QrcodeScanner.resume(); }, 2000);
    }
    
    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { fps: 10, qrbox: {width: 200, height: 200} },
        false);
    html5QrcodeScanner.render(onScanSuccess);

    function renderTable() {
        while(daftarBuku.length > maksimalBuku && daftarBuku.length > 0) {
            daftarBuku.pop();
            alert('Beberapa buku otomatis dihapus dari daftar karena melebihi kuota siswa yang baru dipilih.');
        }

        tbody.innerHTML = '';
        daftarBuku.forEach((buku, index) => {
            let tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${buku.isbn} <input type="hidden" name="id_buku[]" value="${buku.id_buku}"></td>
                <td>${buku.judul}</td>
                <td>${buku.pengarang}</td>
                <td><button type="button" class="btn-action btn-delete" onclick="hapusBuku(${index})">Hapus</button></td>
            `;
            tbody.appendChild(tr);
        });

        if (daftarBuku.length > 0) {
            btnSimpan.style.display = 'block';
        } else {
            btnSimpan.style.display = 'none';
        }
    }

    window.hapusBuku = function(index) {
        daftarBuku.splice(index, 1);
        renderTable();
        scanInput.focus();
    }
</script>

@endsection
