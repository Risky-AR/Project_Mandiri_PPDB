@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="container">
    <h1 class="h3 mb-4">Dashboard Calon Siswa</h1>

    @if($ppdb)
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Status Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Nama Lengkap</th>
                                        <td>{{ $ppdb->nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jurusan</th>
                                        <td>{{ $ppdb->jurusan }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status Pendaftaran</th>
                                        <td>{!! $ppdb->getStatusBadge() !!}</td>
                                    </tr>
                                    <tr>
                                        <th>Status Pembayaran</th>
                                        <td>{!! $ppdb->getPembayaranBadge() !!}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Tanggal Daftar</th>
                                        <td>{{ $ppdb->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>No. Pendaftaran</th>
                                        <td>{{ str_pad($ppdb->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Sekolah Asal</th>
                                        <td>{{ $ppdb->sekolah_asal }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if($ppdb->catatan_admin)
                            <div class="alert alert-info mt-3">
                                <strong>Catatan Admin:</strong> {{ $ppdb->catatan_admin }}
                            </div>
                        @endif
                    </div>
                </div>

                @if($ppdb->status_pembayaran != 'verified')
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Update Data</h5>
                        </div>
                        <div class="card-body">
                            <p>Anda dapat mengubah data pendaftaran selama pembayaran belum diverifikasi.</p>
                            <a href="{{ route('user.ppdb.edit') }}" class="btn btn-primary">
                                <i class="bi bi-pencil-square me-2"></i>Edit Data Pendaftaran
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if($ppdb->bukti_pembayaran)
                                <a href="{{ Storage::url($ppdb->bukti_pembayaran) }}" target="_blank" class="btn btn-info">
                                    <i class="bi bi-file-earmark-pdf me-2"></i>Lihat Bukti Pembayaran
                                </a>
                            @endif

                            @if($ppdb->status == 'diterima')
                                <button class="btn btn-success" disabled>
                                    <i class="bi bi-trophy me-2"></i>Selamat! Anda Diterima
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informasi Akun</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Email Login:</strong> {{ auth()->user()->email }}</p>
                        <p><strong>Tanggal Bergabung:</strong> {{ auth()->user()->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-file-earmark-text display-1 text-muted mb-4"></i>
                <h3 class="card-title mb-3">Anda Belum Mengisi Formulir Pendaftaran</h3>
                <p class="card-text mb-4">Silakan isi formulir pendaftaran untuk mengikuti seleksi PPDB SMK Wikrama Bogor.</p>
                <a href="{{ route('user.ppdb.create') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-pencil-square me-2"></i>Isi Formulir Pendaftaran
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
