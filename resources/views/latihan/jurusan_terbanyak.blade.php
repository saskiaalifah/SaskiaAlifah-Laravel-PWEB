@extends('layouts.app')

@section('content')
<h2>Query 2 — Jurusan yang Memiliki Mahasiswa Terbanyak</h2>

<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th>Peringkat</th>
            <th>Jurusan</th>
            <th>Jumlah Mahasiswa</th>
        </tr>
    </thead>
    <tbody>
        @foreach($majors as $index => $major)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $major->name }}</td>
            <td>
                <span class="badge bg-primary">{{ $major->students_count }} mahasiswa</span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('latihan.semua') }}" class="btn btn-secondary mt-3">← Query 1</a>
<a href="{{ route('latihan.matkul', 1) }}" class="btn btn-primary mt-3">Lihat Query 3 →</a>
@endsection