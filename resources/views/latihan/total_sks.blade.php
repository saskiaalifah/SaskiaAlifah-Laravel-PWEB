@extends('layouts.app')

@section('content')
<h2>Query 4 — Total SKS Setiap Mahasiswa</h2>

<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jumlah Mata Kuliah</th>
            <th>Total SKS</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->nim }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->subjects->count() }} mata kuliah</td>
            <td><strong>{{ $student->subjects->sum('sks') }} SKS</strong></td>
            <td>
                @if($student->subjects->sum('sks') >= 10)
                    <span class="badge bg-success">Normal</span>
                @else
                    <span class="badge bg-warning text-dark">Sedikit</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('latihan.matkul', 1) }}" class="btn btn-secondary mt-3">← Query 3</a>
@endsection