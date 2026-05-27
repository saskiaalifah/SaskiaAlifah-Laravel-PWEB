@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Jadwal Mata Kuliah</h2>
    <a href="{{ route('schedules.create') }}" class="btn btn-primary">Tambah Jadwal</a>
</div>

@foreach($subjects as $subject)
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <strong>{{ $subject->name }}</strong>
        <span class="badge bg-light text-dark ms-2">{{ $subject->sks }} SKS</span>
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subject->schedules as $schedule)
                <tr>
                    <td>
                        <span class="badge bg-secondary">{{ $schedule->hari }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($schedule->jam_mulai)->format('H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($schedule->jam_selesai)->format('H:i') }}</td>
                    <td>{{ $schedule->ruangan }}</td>
                    <td>
                        <a href="{{ route('schedules.edit', $schedule->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus jadwal ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endforeach
@endsection