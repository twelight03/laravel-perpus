<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        if (!session('login')) {
            return redirect('/');
        }
        $admin = Admin::find(session('id_admin'));
        return view('profile.index', compact('admin'));
    }

    public function update(Request $request)
    {
        if (!session('login')) {
            return redirect('/');
        }

        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:tb_admin,username,' . session('id_admin') . ',id_admin',
        ]);

        $admin = Admin::find(session('id_admin'));
        $admin->nama = $request->nama;
        $admin->username = $request->username;
        
        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }
        
        $admin->save();
        
        session(['nama' => $admin->nama]); 
        
        return redirect('/profile')->with('success', 'Profile berhasil diperbarui');
    }
}
