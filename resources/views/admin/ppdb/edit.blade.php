@extends('admin.layouts.app')

@section('title', 'Edit Pendaftar - ' . $ppdb->nama_lengkap)

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Edit Data Pendaftar</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.ppdb.update', $ppdb->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $ppdb->nama_lengkap) }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" class="form-control" id="nik" name="nik" value="{{ old('nik', $ppdb->nik) }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $ppdb->email) }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status Pendaftaran</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="pending" {{ old('status', $ppdb->status) == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diterima" {{ old('status', $ppdb->status) == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="ditolak" {{ old('status', $ppdb->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status_pembayaran" class="form-label">Status Pembayaran</label>
                            <select class="form-select" id="status_pembayaran" name="status_pembayaran" required>
                                <option value="">-- Pilih Status Pembayaran --</option>
                                <option value="pending" {{ old('status_pembayaran', $ppdb->status_pembayaran) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="verified" {{ old('status_pembayaran', $ppdb->status_pembayaran) == 'verified' ? 'selected' : '' }}>Verified</option>
                                <option value="rejected" {{ old('status_pembayaran', $ppdb->status_pembayaran) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label">Catatan Admin</label>
                            <textarea class="form-control" id="catatan_admin" name="catatan_admin" rows="3">{{ old('catatan_admin', $ppdb->catatan_admin) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="{{ route('admin.ppdb.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
