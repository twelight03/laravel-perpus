@extends('layouts.app')

@section('content')

<h2>Detail Transaksi</h2>
<a href="/transaksi" class="btn-primary" style="background:#636e72">📄 Kembali</a>

@if(session('success'))
    <div style="background:#dff9fb; color:#10ac84; padding:15px; border-radius:10px; margin-top:20px; font-weight:500;">
        ✔️ {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background:#ff7675; color:white; padding:15px; border-radius:10px; margin-top:20px; font-weight:500;">
        ⚠️ {{ session('error') }}
    </div>
@endif

<div class="card-container" style="display:flex; gap:30px;">
    <div style="flex:1;">
        <h3>Data Transaksi</h3>
        <p><strong>Nama Siswa:</strong> {{ $transaksi->siswa->nama ?? '-' }} ({{ $transaksi->siswa->nis ?? '-' }})</p>
        <p><strong>Tanggal Pinjam:</strong> {{ date('d F Y', strtotime($transaksi->tanggal_pinjam)) }}</p>
        <p><strong>Tenggat Kembali:</strong> {{ date('d F Y', strtotime($transaksi->tgl_kembali)) }}</p>
        <p><strong>Status Transaksi:</strong> 
            @if($transaksi->status == 'P')
                Dipinjam
            @elseif($transaksi->status == 'KS')
                Kembali Sebagian
            @else
                Selesai (Semua Kembali)
            @endif
        </p>
    </div>
    
    <div style="flex:1; border-left:1px solid #dfe6e9; padding-left:30px;">
        <h3>Informasi Denda Keterlambatan</h3>
        @php
            $tgl_kembali_seharusnya = strtotime($transaksi->tgl_kembali);
            $tgl_sekarang = strtotime(date('Y-m-d'));
            $estimasi_denda = 0;
            $belum_kembali = 0;
            
            foreach($transaksi->detail as $dt) {
                if ($dt->status_kembali == 'P') $belum_kembali++;
            }

            if ($tgl_sekarang > $tgl_kembali_seharusnya && $transaksi->status != 'K') {
                $selisih_hari = floor(($tgl_sekarang - $tgl_kembali_seharusnya) / (60 * 60 * 24));
                $estimasi_denda = $selisih_hari * 1000 * $belum_kembali;
            }

            $denda_tersimpan = $transaksi->denda ? $transaksi->denda->jumlah_denda : 0;
            $total_denda = $denda_tersimpan + $estimasi_denda;
            $status_denda = $transaksi->denda ? ($transaksi->denda->status_bayar == 'B' ? 'Belum Dibayar' : 'Lunas') : 'Belum Dibayar';
        @endphp

        @if($total_denda > 0)
            <div style="background:#ffeaa7; padding:15px; border-radius:10px; border-left:5px solid #d63031;">
                <h2 style="margin:0; color:#d63031;">Rp {{ number_format($total_denda, 0, ',', '.') }}</h2>
                <p style="margin:5px 0 0 0;">Status: <strong>{{ $status_denda }}</strong></p>
                @if($estimasi_denda > 0)
                    <p style="margin:5px 0 0 0; font-size:12px; color:#e17055;">(Termasuk estimasi berjalan Rp {{ number_format($estimasi_denda, 0, ',', '.') }} untuk {{ $belum_kembali }} buku)</p>
                @endif
            </div>
            <p style="font-size:13px; color:#636e72;">Denda dihitung secara otomatis sebesar Rp1.000 per buku per hari keterlambatan.</p>
        @else
            <div style="background:#55efc4; padding:15px; border-radius:10px; color:#00b894; font-weight:bold;">
                Siswa ini tidak memiliki denda keterlambatan.
            </div>
        @endif
    </div>
</div>

<div class="card-container">
    <h3>Daftar Buku (Pengembalian via Scan QR)</h3>
    <p>Gunakan kamera kamu untuk scan QR Code atau ketik ISBN manual di kolom bawah:</p>
    
    <div style="display:flex; gap:20px; align-items:flex-start;">
        <div style="flex:1; max-width:300px;">
            <div id="reader" style="width:100%; border-radius:10px; overflow:hidden;"></div>
            <br>
            <input type="text" id="scan_qr_kembali" placeholder="Atau ketik ISBN disini lalu Enter..." style="width:100%; margin:0;">
        </div>
        <div style="flex:2;">
            <table style="margin-top:0;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ISBN</th>
                        <th>Judul Buku</th>
                        <th>Status Pengembalian</th>
                        <th>Aksi Manual</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi->detail as $index => $detail)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="isbn-col">{{ $detail->buku->isbn ?? '-' }}</td>
                        <td>{{ $detail->buku->judul ?? '-' }}</td>
                        <td>
                            @if($detail->status_kembali == 'P')
                                <span style="background:#ffeaa7; color:#d63031; padding:4px 8px; border-radius:4px; font-weight:bold; font-size:12px;">BELUM KEMBALI</span>
                            @else
                                <span style="background:#55efc4; color:#00b894; padding:4px 8px; border-radius:4px; font-weight:bold; font-size:12px;">SUDAH KEMBALI</span>
                            @endif
                        </td>
                        <td>
                            @if($detail->status_kembali == 'P')
                                <form method="POST" action="/transaksi/return/{{ $detail->id_detail }}" style="margin:0;" id="form-kembali-{{ $detail->buku->isbn }}">
                                    @csrf
                                    <button type="submit" class="btn-action btn-edit" onclick="return confirm('Proses pengembalian buku ini?')">Kembalikan</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    let scanInput = document.getElementById('scan_qr_kembali');

    function processIsbn(isbn) {
        let form = document.getElementById('form-kembali-' + isbn);
        if (form) {
            if(confirm('Buku ditemukan di daftar pinjaman ini. Kembalikan sekarang?')) {
                form.submit();
            }
        } else {
            let isExist = false;
            document.querySelectorAll('.isbn-col').forEach(td => {
                if (td.innerText.trim() === isbn) isExist = true;
            });

            if (isExist) {
                alert('Buku dengan ISBN ' + isbn + ' sudah dikembalikan sebelumnya!');
            } else {
                alert('Buku dengan ISBN ' + isbn + ' tidak ada dalam transaksi ini!');
            }
        }
    }
    
    scanInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            let isbn = this.value.trim();
            if (isbn === '') return;
            processIsbn(isbn);
            this.value = '';
        }
    });

    // Webcam Scanner
    function onScanSuccess(decodedText, decodedResult) {
        processIsbn(decodedText);
        html5QrcodeScanner.pause();
        setTimeout(() => { html5QrcodeScanner.resume(); }, 3000);
    }
    
    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { fps: 10, qrbox: {width: 200, height: 200} },
        false);
    html5QrcodeScanner.render(onScanSuccess);
</script>

@endsection
