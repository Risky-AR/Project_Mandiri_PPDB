@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="row align-items-center min-vh-75">
    <div class="col-md-6">
        <h1 class="display-4 fw-bold mb-4">PPDB SMK Wikrama Bogor</h1>
        <p class="lead mb-4">TA 2026-2027</p>
        <p class="mb-4">Ilmu yang Amallah, Amal yang Ilmiah, Akhlakul Karimah</p>

        <div class="d-grid gap-3 d-md-flex">
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">
                    <i class="bi bi-pencil-square"></i> DAFTAR SEKARANG
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">
                    <i class="bi bi-box-arrow-in-right"></i> LOGIN
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-4">
                    <i class="bi bi-speedometer2"></i> DASHBOARD
                </a>
            @endguest
        </div>

        <div class="mt-5">
            <h5 class="mb-3">Pilihan Jurusan:</h5>
            <div class="row">
                @foreach(['Pengembangan Perangkat Lunak dan Gim', 'Teknik Jaringan dan Komputer', 'Desain Komunikasi Visual', 'Manajemen Perkantoran', 'Hotel', 'Pemasaran, Kuliner'] as $jurusan)
                    <div class="col-md-6 mb-2">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span>{{ $jurusan }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center p-5">
                <h3 class="card-title mb-4">Alur Pendaftaran</h3>
                <div class="timeline">
                    @foreach([
                        ['icon' => 'bi-person-plus', 'text' => 'Buat Akun & Login'],
                        ['icon' => 'bi-pencil', 'text' => 'Isi Formulir Pendaftaran'],
                        ['icon' => 'bi-upload', 'text' => 'Upload Bukti Pembayaran'],
                        ['icon' => 'bi-check-circle', 'text' => 'Verifikasi Admin'],
                        ['icon' => 'bi-file-text', 'text' => 'Pengumuman Hasil']
                    ] as $step)
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-primary text-white p-3 me-3">
                                <i class="bi {{ $step['icon'] }} fs-4"></i>
                            </div>
                            <div class="text-start">
                                <h6 class="mb-0">{{ $step['text'] }}</h6>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
