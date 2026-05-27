@extends('layouts.app')

@section('content')
<h2>Query 1 — Semua Mahasiswa beserta Jurusan dan Mata Kuliah</h2>

<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Mata Kuliah</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->nim }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->major->name }}</td>
            <td>
                @foreach($student->subjects as $subject)
                    <span class="badge bg-secondary me-1">{{ $subject->name }}</span>
                @endforeach
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('latihan.jurusan') }}" class="btn btn-primary mt-3">Lihat Query 2 →</a>
@endsection