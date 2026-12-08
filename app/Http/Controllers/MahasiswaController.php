<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.form');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|max:30'
        ]);

        Mahasiswa::simpan(
            $data['nama'],
            $data['nim']
        );

        return redirect()->route('mahasiswa.hasil');
    }

    public function hasil()
    {
        if (!session()->has(['nama', 'nim'])) {
            return redirect()->route('mahasiswa.form');
        }

        $data = Mahasiswa::ambil();

        return view('mahasiswa.hasil', $data);
    }
}