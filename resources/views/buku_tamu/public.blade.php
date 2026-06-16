<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6c5ce7;
            --secondary: #a29bfe;
            --background: #f0f2f5;
            --card: #ffffff;
            --text: #2d3436;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--background);
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .guestbook-card {
            background: var(--card);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        h1 { margin-bottom: 10px; color: var(--primary); }
        p { color: #636e72; margin-bottom: 30px; }

        label { display: block; text-align: left; margin-bottom: 8px; font-weight: 500; font-size: 14px; }
        input, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #dfe6e9;
            border-radius: 10px;
            margin-bottom: 20px;
            box-sizing: border-box;
            font-family: inherit;
            transition: all 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.1);
        }

        button {
            width: 100%;
            padding: 15px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        button:hover { transform: translateY(-2px); filter: brightness(1.1); }

        .alert-success {
            background: #dff9fb;
            color: #10ac84;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="guestbook-card">
        <h1>👋 Selamat Datang</h1>
        <p>Silakan isi buku tamu kunjungan perpustakaan hari ini.</p>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="/buku-tamu/store">
            @csrf
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama kamu..." required>

            <label>Instansi / Sekolah / Kelas</label>
            <input type="text" name="instansi" placeholder="Asal instansi atau kelas..." required>

            <label>Keperluan Kunjungan</label>
            <textarea name="keperluan" rows="3" placeholder="Contoh: Membaca buku, Mengerjakan tugas..." required></textarea>

            <button type="submit">Kirim Kunjungan</button>
        </form>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <a href="/" style="display: inline-block; padding: 10px 20px; color: #636e72; text-decoration: none; font-size: 14px; border: 1px solid #dfe6e9; border-radius: 8px; transition: all 0.3s;">🔑 Login Admin</a>
        </div>
    </div>
</body>
</html>
