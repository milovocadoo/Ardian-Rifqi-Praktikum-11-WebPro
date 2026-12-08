@extends('mahasiswa.layout')

@section('content')

    <div class="icon">🎓</div>

    <h2>Data Mahasiswa</h2>

    <p class="subtitle">
        Masukkan identitas mahasiswa
    </p>

    <form action="{{ route('mahasiswa.simpan') }}"
          method="POST">

        @csrf

        <label for="nama">Nama Lengkap</label>

        <input type="text"
               id="nama"
               name="nama"
               value="{{ old('nama') }}"
               placeholder="Masukkan nama"
               required>

        @error('nama')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="nim">NIM</label>

        <input type="text"
               id="nim"
               name="nim"
               value="{{ old('nim') }}"
               placeholder="Masukkan NIM"
               required>

        @error('nim')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">
            Simpan Data
        </button>

    </form>

@endsection