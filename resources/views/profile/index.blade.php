@extends('layouts.app')

@section('content')

<h2>Pengaturan Profil</h2>

@if(session('success'))
    <div style="background:#dff9fb; color:#10ac84; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:500;">
        ✔️ {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background:#ff7675; color:white; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:500;">
        ⚠️ {{ $errors->first() }}
    </div>
@endif

<div class="card-container" style="max-width: 600px;">
    <form method="POST" action="/profile/update">
        @csrf
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="width: 100px; height: 100px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin: 0 auto 15px;">
                {{ substr($admin->nama, 0, 1) }}
            </div>
            <h3>{{ $admin->nama }}</h3>
            <p style="color: #636e72;">{{ $admin->role == 1 ? 'Kepala Perpustakaan' : 'Pustakawan' }}</p>
        </div>

        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="{{ $admin->nama }}" required>

        <label>Username</label>
        <input type="text" name="username" value="{{ $admin->username }}" required>

        <hr style="border: 0; border-top: 1px solid #dfe6e9; margin: 30px 0;">
        
        <h3 style="margin-bottom: 20px;">Ganti Password</h3>
        <p style="color: #636e72; font-size: 14px; margin-bottom: 15px;">Kosongkan jika tidak ingin mengganti password.</p>

        <label>Password Baru</label>
        <input type="password" name="password" placeholder="Masukkan password baru...">

        <button type="submit" class="btn-primary" style="width: 100%; margin-top: 20px;">Simpan Perubahan</button>
    </form>
</div>

@endsection
