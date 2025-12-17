@extends('layouts.app')

@section('title', 'PPDB SMK Wikrama Bogor')

@section('content')
    <div class="container-fluid p-0">

        <div class="hero-section position-relative"
            style="background: linear-gradient(135deg, #636ea1 0%, #39343e 100%); color: white; padding: 120px 20px;">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold">PPDB SMK Wikrama Bogor</h1>
                    <p class="lead mt-3">Tahun Ajaran 2026-2027</p>
                    <p class="mt-4 fs-5">Ilmu yang Amallah, Amal yang Ilmiah, Akhlakul Karimah</p>
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg mt-4">DASHBOARD</a>
                </div>
                <div class="col-md-6 text-center">
                    <img src="{{ asset('images/Siswa.png') }}" alt="Logo SMK Wikrama" width="500" class="img-fluid mt-4">
                </div>
            </div>
        </div>

        <!-- Jurusan & Alur Section -->
        <div class="container py-5">
            <div class="row">
                <!-- Pilihan Jurusan -->
                <div class="col-md-6 mb-5 mb-md-0">
                    <h2 class="mb-4 text-primary">Pilihan Jurusan:</h2>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-0"></i> -Pengembangan
                                    Perangkat Lunak dan Gim</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-0"></i> -Desain Komunikasi
                                    Visual</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-0"></i> -Hotel</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> -Teknik Jaringan dan
                                    Komputer</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> -Manajemen
                                    Perkantoran</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> -Pemasaran
                                </li>
                                 <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> -Kuliner
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Alur Pendaftaran -->
                <div class="col-md-6">
                    <div class="card shadow border-0">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0">Alur Pendaftaran</h3>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 50px; height: 50px;">
                                    <i class="fas fa-user-plus text-white"></i>
                                </div>
                                <div>
                                    <h5>Buat Akun & Login</h5>
                                    <p class="mb-0">Daftar atau login ke akun Anda.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 50px; height: 50px;">
                                    <i class="fas fa-pencil-alt text-white"></i>
                                </div>
                                <div>
                                    <h5>Isi Formulir Pendaftaran</h5>
                                    <p class="mb-0">Lengkapi data diri dan informasi sekolah.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 50px; height: 50px;">
                                    <i class="fas fa-upload text-white"></i>
                                </div>
                                <div>
                                    <h5>Upload Bukti Pembayaran</h5>
                                    <p class="mb-0">Unggah bukti pembayaran pendaftaran.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 50px; height: 50px;">
                                    <i class="fas fa-check-circle text-white"></i>
                                </div>
                                <div>
                                    <h5>Verifikasi Admin</h5>
                                    <p class="mb-0">Admin akan memverifikasi data Anda.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 50px; height: 50px;">
                                    <i class="fas fa-file-alt text-white"></i>
                                </div>
                                <div>
                                    <h5>Pengumuman Hasil</h5>
                                    <p class="mb-0">Cek hasil penerimaan Anda.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .hero-section {

            background: url('{{ asset('images/hero.jpg') }}') no-repeat center center;
            background-size: cover;
            padding: 120px 20px;
        }

        .card {
            border: none;
        }

        .card-header {
            border-bottom: none;
        }

        .img-fluid {
            max-width: 100%;
            height: auto;
        }
    </style>
@endsection
