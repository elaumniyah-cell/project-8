@extends('layouts.dashboard')

@section('title', 'Edit Matakuliah')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Matakuliah</h2>
        <p class="text-secondary mb-0">Perbarui data matakuliah.</p>
    </div>

    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('matakuliah.update', $matakuliah) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode', $matakuliah->kode) }}">
                            @error('kode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Matakuliah</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $matakuliah->nama) }}">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="sks" class="form-label">SKS</label>
                            <input type="number" class="form-control @error('sks') is-invalid @enderror" id="sks" name="sks" value="{{ old('sks', $matakuliah->sks) }}">
                            @error('sks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="dosen_id" class="form-label">Dosen Pengampu</label>
                            <select class="form-select @error('dosen_id') is-invalid @enderror" id="dosen_id" name="dosen_id">
                                <option value="">- Belum ditentukan -</option>
                                @foreach ($dosen as $d)
                                    <option value="{{ $d->id }}" @selected((string) old('dosen_id', $matakuliah->dosen_id) === (string) $d->id)>{{ $d->nama }} ({{ $d->nidn }})</option>
                                @endforeach
                            </select>
                            @error('dosen_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy me-1"></i> Simpan
                            </button>
                            <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
