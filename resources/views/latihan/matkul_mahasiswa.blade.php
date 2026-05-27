@extends('layouts.app')

@section('content')
<h2>Query 3 — Mata Kuliah Mahasiswa Tertentu</h2>

{{-- Form pilih mahasiswa --}}
<div class="card mt-3 mb-4">
    <div class="card-body">
        <form action="" method="GET" id="formPilih">
            <label class="form-label fw-bold">Pilih Mahasiswa:</label>
            <select class="form-control" onchange="window.location='/latihan/matkul-mahasiswa/'+this.value">
                <option value="">-- Pilih --</option>
                @foreach($students as $s)
                    <option value="{{ $s->id }}" {{ $s->id == $student->id ? 'selected' : '' }}>
                        {{ $s->nim }} - {{ $s->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>
</div>

{{-- Hasil --}}
<div class="card">
    <div class="card-body">
        <h5>{{ $student->name }} — {{ $student->major->name }}</h5>
        <p class="text-muted">NIM: {{ $student->nim }}</p>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($student->subjects as $index => $subject)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $subject->name }}</td>
                    <td>{{ $subject->sks }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-dark">
                    <th colspan="2">Total SKS</th>
                    <th>{{ $student->subjects->sum('sks') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<a href="{{ route('latihan.jurusan') }}" class="btn btn-secondary mt-3">← Query 2</a>
<a href="{{ route('latihan.sks') }}" class="btn btn-primary mt-3">Lihat Query 4 →</a>
@endsection