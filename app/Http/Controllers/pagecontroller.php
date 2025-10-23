<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class pagecontroller extends Controller
{

    public function showlogin()
    {
        session()->forget('username');
        return view('login');
    }

    public function proses(Request $data)
    {
         $username = $data->input('username');
        $password = $data->input('password');

        if (trim($username) == '' || trim($password) == '') {
            return redirect()->route('login')->with('error', 'Username dan password wajib diisi!');
        }

        $users = [
            ['username' => 'Roihan Nadzif', 'password' => '123'],
            ['username' => 'admin', 'password' => '321'],
        ];

        foreach ($users as $user) {
            if ($user['username'] === $username && $user['password'] === $password) {
                session(['username' => $username]);
                return redirect()->route('dashboard')->with('success', 'Login berhasil, selamat datang!');
            }
        }

        return redirect()->route('login')->with('error', 'Username atau password kamu salah!');

    }

    public function showdashboard(Request $data)
    {
        return view('dashboard');
    }


    public function showprofile(Request $data)
    {
         return view('profil');
    }


    public function showpengelolaan()
    {
        $data = [
            ['nama' => 'Rico racing mandalika', 'paket' => 'Sepuh', 'status' => 'Aktif'],
            ['nama' => 'King Danang', 'paket' => 'Sesepuh', 'status' => 'Tidak Aktif'],
            ['nama' => 'Dimas Phobia kurniawan', 'paket' => 'Pemula', 'status' => 'Aktif'],
        ];
        return view('pengelolaan', compact('data'));
    }
}
