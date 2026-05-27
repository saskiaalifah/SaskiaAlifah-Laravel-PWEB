@extends('layouts.app')

@section('content')
<h2>Edit Jadwal</h2>

<div class="card mt-3">
    <div class="card-body">
        <form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Mata Kuliah</label>
                <select class="form-control @error('subject_id') is-invalid @enderror" name="subject_id">
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}"
                            {{ old('subject_id', $schedule->subject_id) == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }} ({{ $subject->sks }} SKS)
                        </option>
                    @endforeach
                </select>
                @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Hari</label>
                <select class="form-control @error('hari') is-invalid @enderror" name="hari">
                    <option value="">-- Pilih Hari --</option>
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                        <option value="{{ $hari }}"
                            {{ old('hari', $schedule->hari) == $hari ? 'selected' : '' }}>
                            {{ $hari }}
                        </option>
                    @endforeach
                </select>
                @error('hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jam Mulai</label>
                <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror"
                    name="jam_mulai" value="{{ old('jam_mulai', $schedule->jam_mulai) }}">
                @error('jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jam Selesai</label>
                <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror"
                    name="jam_selesai" value="{{ old('jam_selesai', $schedule->jam_selesai) }}">
                @error('jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ruangan</label>
                <input type="text" class="form-control @error('ruangan') is-invalid @enderror"
                    name="ruangan" value="{{ old('ruangan', $schedule->ruangan) }}">
                @error('ruangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection