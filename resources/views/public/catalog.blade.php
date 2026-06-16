<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6c5ce7;
            --secondary: #a29bfe;
            --bg: #f8f9fa;
            --text: #2d3436;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            padding-bottom: 50px;
        }

        header {
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
            padding: 60px 20px;
            text-align: center;
            color: white;
            margin-bottom: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .search-container {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-top: -80px;
            margin-bottom: 40px;
        }

        form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        input, select {
            flex: 1;
            min-width: 200px;
            padding: 15px;
            border: 1px solid #dfe6e9;
            border-radius: 12px;
            font-size: 15px;
            font-family: inherit;
        }

        button {
            padding: 15px 30px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover { filter: brightness(1.1); transform: translateY(-2px); }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .book-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            transition: 0.3s;
            position: relative;
        }

        .book-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }

        .book-cover {
            height: 250px;
            background: #dfe6e9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            position: relative;
        }

        .status-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-available { background: #55efc4; color: #00b894; }
        .status-borrowed { background: #fab1a0; color: #d63031; }

        .book-info { padding: 20px; }
        .book-info h3 { margin: 0 0 10px 0; font-size: 18px; color: var(--text); }
        .book-info p { margin: 5px 0; font-size: 14px; color: #636e72; }

        .pagination {
            margin-top: 50px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .nav-buttons {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 100;
        }

        .nav-btn {
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="nav-buttons">
    <a href="/buku-tamu" class="nav-btn">📝 Buku Tamu</a>
    <a href="/" class="nav-btn">🔑 Login Admin</a>
</div>

<header>
    <h1>📚 Digital Library Catalog</h1>
    <p>Cari buku favoritmu dan cek ketersediaannya secara real-time.</p>
</header>

<div class="container">
    <div class="search-container">
        <form method="GET" action="/catalog">
            <input type="text" name="search" placeholder="Cari Judul, Pengarang, atau ISBN..." value="{{ request('search') }}">
            <select name="kategori">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->id_kategori }}" {{ request('kategori') == $k->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
            <button type="submit">🔍 Cari Buku</button>
        </form>
    </div>

    <div class="book-grid">
        @forelse($buku as $row)
            <div class="book-card">
                <div class="book-cover">
                    @if($row->cover && $row->cover != '-')
                        <img src="{{ asset('covers/' . $row->cover) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        📖
                    @endif
                    
                    @if($row->jumlah_buku_tersedia > 0)
                        <div class="status-badge status-available">Tersedia ({{ $row->jumlah_buku_tersedia }})</div>
                    @else
                        <div class="status-badge status-borrowed">Dipinjam Habis</div>
                    @endif
                </div>
                <div class="book-info">
                    <p style="font-size: 12px; color: var(--primary); font-weight: 600; margin-bottom: 5px;">{{ $row->kategori->nama_kategori ?? 'Umum' }}</p>
                    <h3>{{ $row->judul }}</h3>
                    <p>✍️ {{ $row->pengarang }}</p>
                    <p>🏢 {{ $row->penerbit }} ({{ $row->tahun_terbit }})</p>
                    <p style="margin-top: 15px; font-size: 13px; color: #b2bec3;">📍 Rak: {{ $row->rak->nama_rak ?? '-' }}</p>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 100px; color: #636e72;">
                <h2>Buku tidak ditemukan 🧐</h2>
                <p>Coba gunakan kata kunci lain.</p>
            </div>
        @endforelse
    </div>

    @if($buku->hasPages())
        <div class="pagination">
            {{ $buku->appends(request()->query())->links() }}
        </div>
    @endif
</div>

</body>
</html>
