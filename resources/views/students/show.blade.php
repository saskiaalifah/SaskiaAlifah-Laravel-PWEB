@extends('layouts.app')

@section('content')
<h2>Detail Mahasiswa</h2>

<div class="card mb-4">
    <div class="card-body">
        <table class="table">
            <tr>
                <th width="200">NIM</th>
                <td>{{ $student->nim }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $student->name }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $student->address }}</td>
            </tr>
            <tr>
                <th>Jurusan</th>
                <td>{{ $student->major->name }}</td>
            </tr>
            <tr>
                <th>Total SKS</th>
                <td>{{ $student->subjects->sum('sks') }} SKS</td>
            </tr>
        </table>
    </div>
</div>

<h4 class="mb-3">Mata Kuliah & Jadwal</h4>

@foreach($student->subjects as $subject)
<div class="card mb-3">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <strong>{{ $subject->name }}</strong>
        <span class="badge bg-light text-dark">{{ $subject->sks }} SKS</span>
    </div>
    <div class="card-body">
        @if($subject->schedules->isEmpty())
            <p class="text-muted mb-0">Belum ada jadwal untuk mata kuliah ini.</p>
        @else
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Ruangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subject->schedules as $schedule)
                <tr>
                    <td><span class="badge bg-secondary">{{ $schedule->hari }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($schedule->jam_mulai)->format('H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($schedule->jam_selesai)->format('H:i') }}</td>
                    <td>{{ $schedule->ruangan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endforeach

<a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">Edit</a>
<a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
@endsection