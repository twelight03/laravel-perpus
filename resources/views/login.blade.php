<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        h2 {
            margin: 0 0 5px 0;
            color: #2c3e50;
            font-weight: 700;
            font-size: 28px;
        }

        p.subtitle {
            color: #7f8c8d;
            margin-bottom: 30px;
            font-size: 15px;
        }

        .input-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: 500;
            font-size: 14px;
        }

        .input-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid #dfe6e9;
            border-radius: 12px;
            box-sizing: border-box;
            font-size: 15px;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .input-group input:focus {
            outline: none;
            border-color: #74b9ff;
            background: white;
            box-shadow: 0 0 0 4px rgba(116, 185, 255, 0.2);
        }

        button {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
            color: white;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(108, 92, 231, 0.2);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(108, 92, 231, 0.3);
            background: linear-gradient(135deg, #5f4cd6, #918af5);
        }

        .alert-error {
            background: #ffeaa7;
            color: #d63031;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            border-left: 4px solid #d63031;
            text-align: left;
        }

        .btn-guestbook:hover {
            background: rgba(108, 92, 231, 0.05);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo-icon">📚</div>
    <h2>Selamat Datang</h2>
    <p class="subtitle">Sistem Manajemen Perpustakaan</p>

    @if(session('error'))
        <div class="alert-error">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required autocomplete="off">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit">Login ke Dashboard</button>
    </form>

    <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee;">
        <p style="color: #7f8c8d; font-size: 14px; margin-bottom: 15px;">Akses Publik:</p>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <a href="/catalog" class="btn-guestbook" style="display: block; padding: 14px; border: 2px solid #6c5ce7; border-radius: 12px; color: #6c5ce7; text-decoration: none; font-weight: 600; font-size: 14px; transition: all 0.3s ease;">📚 Cari Buku</a>
            <a href="/buku-tamu" class="btn-guestbook" style="display: block; padding: 14px; border: 2px solid #6c5ce7; border-radius: 12px; color: #6c5ce7; text-decoration: none; font-weight: 600; font-size: 14px; transition: all 0.3s ease;">📝 Buku Tamu</a>
        </div>
    </div>
</div>

</body>
</html>