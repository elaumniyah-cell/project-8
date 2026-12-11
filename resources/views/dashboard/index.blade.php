@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-secondary mb-0">Sistem akademik menggunakan Framework Laravel 13.</p>
    </div>

    <div class="alert alert-primary d-flex align-items-center" role="alert">
        <i class="bi bi-info-circle-fill fs-4 me-3"></i>
        <div>Selamat datang, {{ auth()->user()->name }}, di aplikasi Sistem Akademik.</div>
    </div>

    <div class="row g-3">
        @foreach ([
            ['Mahasiswa', $totalMahasiswa, 'people', 'mahasiswa.index'],
            ['Dosen', $totalDosen, 'person-badge', 'dosen.index'],
            ['Matakuliah', $totalMatakuliah, 'journal-bookmark', 'matakuliah.index'],
        ] as [$label, $total, $icon, $route])
            <div class="col-12 col-md-4">
                <a href="{{ route($route) }}" class="card border-0 shadow-sm text-decoration-none text-dark h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-{{ $icon }} text-primary display-6"></i>
                        <div>
                            <div class="text-secondary">{{ $label }}</div>
                            <div class="fs-3 fw-bold">{{ $total }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection
