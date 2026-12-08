@extends('mahasiswa.layout')

@section('content')

    <div class="icon">✅</div>

    <h2>Data Mahasiswa</h2>

    <div class="success">
        Data berhasil disimpan ke session!
    </div>

    <div class="data">
        <label>Nama Lengkap</label>
        <p>{{ $nama }}</p>
    </div>

    <div class="data">
        <label>NIM</label>
        <p>{{ $nim }}</p>
    </div>

    <a href="{{ route('mahasiswa.form') }}"
       class="btn">

        Kembali ke Form

    </a>

@endsection