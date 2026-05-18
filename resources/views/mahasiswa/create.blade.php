<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        input { width: 100%; padding: 8px; margin: 5px 0 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 8px 16px; border-radius: 4px; text-decoration: none; color: white; border: none; cursor: pointer; }
        .btn-primary { background: #4CAF50; }
        .btn-danger { background: #f44336; }
        .error { color: red; font-size: 12px; }
    </style>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <label>Nama:</label>
        <input type="text" name="nama" value="{{ old('nama') }}">
        @error('nama') <p class="error">{{ $message }}</p> @enderror

        <label>NIM:</label>
        <input type="text" name="nim" value="{{ old('nim') }}">
        @error('nim') <p class="error">{{ $message }}</p> @enderror

        <label>Jurusan:</label>
        <input type="text" name="jurusan" value="{{ old('jurusan') }}">
        @error('jurusan') <p class="error">{{ $message }}</p> @enderror

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-danger">Batal</a>
    </form>
</body>
</html>