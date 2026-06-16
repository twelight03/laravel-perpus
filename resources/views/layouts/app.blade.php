<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6c5ce7;
            --primary-light: #a29bfe;
            --sidebar-bg: #ffffff;
            --main-bg: #f5f6fa;
            --text-dark: #2d3436;
            --text-gray: #636e72;
            --shadow-sm: 0 4px 6px rgba(0,0,0,0.02);
            --shadow-md: 0 10px 20px rgba(0,0,0,0.05);
            --shadow-hover: 0 15px 30px rgba(0,0,0,0.08);
            --radius-lg: 20px;
            --radius-md: 12px;
        }

        body {
            margin: 0;
            font-family: 'Outfit', sans-serif;
            background: var(--main-bg);
            color: var(--text-dark);
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
        }

        .sidebar-header h2 {
            margin: 0;
            color: var(--primary);
            font-weight: 700;
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar-menu {
            flex: 1;
            padding: 10px 20px;
            overflow-y: auto;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--text-gray);
            padding: 12px 15px;
            text-decoration: none;
            border-radius: var(--radius-md);
            margin-bottom: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(108, 92, 231, 0.1);
            color: var(--primary);
            transform: translateX(5px);
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid #f1f2f6;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: #ff7675;
            color: white;
            padding: 12px;
            border-radius: var(--radius-md);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: #d63031;
            box-shadow: 0 5px 15px rgba(214, 48, 49, 0.3);
        }

        /* MAIN CONTENT */
        .main-wrapper {
            margin-left: 250px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 5;
            box-shadow: var(--shadow-sm);
        }

        .topbar-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 15px;
        }

        .user-role {
            font-size: 12px;
            color: var(--text-gray);
        }

        .content {
            padding: 40px;
            flex: 1;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* FORM & TABLES (General Styling) */
        h2, h3 {
            color: var(--text-dark);
        }

        .card-container {
            background: white;
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: var(--shadow-sm);
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        table th, table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f1f2f6;
        }

        table th {
            background: #f8f9fa;
            color: var(--text-gray);
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table tr:hover {
            background: #fdfdfd;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            background: var(--primary-light);
            box-shadow: 0 4px 10px rgba(108, 92, 231, 0.3);
            transform: translateY(-2px);
        }

        form label {
            display: block;
            margin-top: 15px;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: var(--text-dark);
        }

        input[type="text"], input[type="password"], input[type="number"], select {
            width: 100%;
            max-width: 400px;
            padding: 12px 15px;
            border: 1px solid #dfe6e9;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            margin-bottom: 15px;
            transition: all 0.3s;
            background: #f8f9fa;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.1);
        }

        a[href*="mode=edit"], a[href*="delete"] {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        a[href*="mode=edit"] {
            background: #e3f2fd;
            color: #1e88e5;
        }
        
        a[href*="delete"] {
            background: #ffebee;
            color: #e53935;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2>📚 PERPUS</h2>
    </div>

    <div class="sidebar-menu">
        <a href="/dashboard">🏠 <span>Dashboard</span></a>
        <a href="/admin">👤 <span>Data Admin</span></a>
        <a href="/buku">📖 <span>Data Buku</span></a>
        <a href="/siswa">🎓 <span>Data Siswa</span></a>
        <a href="/kategori">🏷️ <span>Kategori</span></a>
        <a href="/rak">📚 <span>Rak Buku</span></a>
        <a href="/transaksi">🔁 <span>Transaksi</span></a>
        <a href="/report">📊 <span>Laporan</span></a>
        <a href="/denda">💰 <span>Denda</span></a>
        <a href="/admin/buku-tamu">📝 <span>Buku Tamu</span></a>
    </div>

    <div class="sidebar-footer">
        <a href="/profile" style="color: white; text-decoration: none; display: block; margin-bottom: 10px; font-size: 14px;">⚙️ Profil Saya</a>
        <a href="/logout" class="btn-logout">🚪 Logout</a>
    </div>
</div>

<div class="main-wrapper">
    <div class="topbar">
        <div class="topbar-title">
            Panel Perpustakaan
        </div>
        <div class="user-profile">
            <div class="user-info">
                <span class="user-name">Halo, {{ session('nama') ?? 'Admin' }}</span>
                <span class="user-role">{{ session('role') == 1 ? 'Kepala Perpustakaan' : 'Pustakawan' }}</span>
            </div>
            <div class="avatar">
                {{ substr(session('nama') ?? 'A', 0, 1) }}
            </div>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>
</div>
</body>
</html>