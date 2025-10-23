<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login() {
        return view('login');
    }

    public function verifikasi(Request $request) {
        $username = $request ->input('username');
        $password = $request ->input('password');

        if ($username == 'andre' && $password == '123'){
            session(['nama' => $username]);

            return redirect() -> route('dashboard');
        }
        return back()->with('error', 'Username atau password salah!');
    }

    public function dashboard(){
        $nama = session('nama');
        return view('dashboard', compact('nama'));
    }

    public function pengelolaan(){

        $nama = session('nama');
        $lagufavorit = [
            [
                'judul' => 'Good Days',
                'penyanyi' => 'SZA',
                'foto' => "images/SOS Album.jpeg",
                'genre' => 'R&B',
            ],
            [
                'judul' => 'Introvert',
                'penyanyi' => 'Stand Here Alone',
                'foto' => "images/STAND HERE ALONE _ Rock from Bandung, ID.jpeg",
                'genre' => 'Rock',
            ],
            [
                'judul' => 'Monokrom',
                'penyanyi' => 'Tulus',
                'foto' => "images/Tulus - Baru.jpeg",
                'genre' => 'Pop',
            ],
            [
                'judul' => 'Tarot',
                'penyanyi' => 'Hindia',
                'foto' => "images/Baskara Putra _ Hindia.jpeg",
                'genre' => 'Indie',
            ],
        ];
        return view('pengelolaan', compact('lagufavorit', 'nama'));
    }

    public function profile(){
        $nama = session('nama');
        return view('profile', compact('nama'));
    }
}


