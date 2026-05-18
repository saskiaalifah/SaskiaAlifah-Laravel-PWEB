<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        input { width: 100%; padding: 8px; margin: 5px 0 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 8px 16px; border-radius: 4px; text-decoration: none; color: white; border: none; cursor: pointer; }
        .btn-warning { background: #ff9800; }
        .btn-danger { background: #f44336; }
        .error { color: red; font-size: 12px; }
    </style>
</head>
<body>
    <h1>Edit Mahasiswa</h1>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama:</label>
        <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}">
        @error('nama') <p class="error">{{ $message }}</p> @enderror

        <label>NIM:</label>
        <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}">
        @error('nim') <p class="error">{{ $message }}</p> @enderror

        <label>Jurusan:</label>
        <input type="text" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}">
        @error('jurusan') <p class="error">{{ $message }}</p> @enderror

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}">
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-danger">Batal</a>
    </form>
</body>
</html>