<?php

namespace App\Models;

class Mahasiswa
{
    public static function simpan($nama, $nim)
    {
        session([
            'nama' => $nama,
            'nim' => $nim
        ]);
    }

    public static function ambil()
    {
        return [
            'nama' => session('nama'),
            'nim' => session('nim')
        ];
    }
}