@extends('layouts.app')

@section('title', 'Edit Data Pendaftaran')

@section('styles')
<style>
    .required::after {
        content: " *";
        color: #dc3545;
    }
    .section-title {
        background-color: #f8f9fa;
        padding: 10px 15px;
        border-radius: 5px;
        margin: 30px 0 20px;
        border-left: 4px solid #3498db;
    }
    .current-file {
        background-color: #e7f3ff;
        padding: 10px;
        border-radius: 5px;
        margin: 10px 0;
    }
</style>
@endsection

@section('content')
<div class="container">
    <h1 class="h3 mb-4">Edit Data Pendaftaran PPDB</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <h5>Terjadi kesalahan:</h5>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Data Calon Siswa</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('user.ppdb.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h6 class="section-title">A. DATA DIRI</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap"
                               value="{{ old('nama_lengkap', $ppdb->nama_lengkap) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">NIK</label>
                        <input type="text" class="form-control" name="nik" maxlength="16"
                               value="{{ old('nik', $ppdb->nik) }}" required>
                        <small class="text-muted">16 digit</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tempat Lahir</label>
                        <input type="text" class="form-control" name="tempat_lahir"
                               value="{{ old('tempat_lahir', $ppdb->tempat_lahir) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tanggal Lahir</label>
                        <input type="date" class="form-control" name="tanggal_lahir"
                               value="{{ old('tanggal_lahir', $ppdb->tanggal_lahir->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Jenis Kelamin</label>
                        <select class="form-control" name="jenis_kelamin" required>
                            <option value="L" {{ old('jenis_kelamin', $ppdb->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $ppdb->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Agama</label>
                        <input type="text" class="form-control" name="agama"
                               value="{{ old('agama', $ppdb->agama) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="{{ old('email', $ppdb->email) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Alamat</label>
                        <textarea class="form-control" name="alamat" rows="3" required>{{ old('alamat', $ppdb->alamat) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Telepon/HP</label>
                        <input type="text" class="form-control" name="telepon"
                               value="{{ old('telepon', $ppdb->telepon) }}" required>
                    </div>
                </div>

                <h6 class="section-title">B. DATA SEKOLAH ASAL & JURUSAN</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Sekolah Asal</label>
                        <input type="text" class="form-control" name="sekolah_asal"
                               value="{{ old('sekolah_asal', $ppdb->sekolah_asal) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Alamat Sekolah Asal</label>
                        <input type="text" class="form-control" name="alamat_sekolah"
                               value="{{ old('alamat_sekolah', $ppdb->alamat_sekolah) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Tahun Lulus</label>
                        <input type="number" class="form-control" name="tahun_lulus"
                               min="2000" max="{{ date('Y') }}"
                               value="{{ old('tahun_lulus', $ppdb->tahun_lulus) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Nilai Raport (0-100)</label>
                        <input type="number" step="0.01" class="form-control" name="nilai_raport"
                               min="0" max="100" value="{{ old('nilai_raport', $ppdb->nilai_raport) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Pilihan Jurusan</label>
                        <select class="form-control" name="jurusan" required>
                            <option value="">Pilih Jurusan</option>
                            @foreach([
                                'Pengembangan Perangkat Lunak dan Gim',
                                'Teknik Jaringan dan Komputer',
                                'Desain Komunikasi Visual',
                                'Manajemen Perkantoran',
                                'Hotel',
                                'Pemasaran, Kuliner'
                            ] as $jurusan)
                                <option value="{{ $jurusan }}"
                                    {{ old('jurusan', $ppdb->jurusan) == $jurusan ? 'selected' : '' }}>
                                    {{ $jurusan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <h6 class="section-title">C. DATA ORANG TUA</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Ayah</label>
                        <input type="text" class="form-control" name="nama_ayah"
                               value="{{ old('nama_ayah', $ppdb->nama_ayah) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Ibu</label>
                        <input type="text" class="form-control" name="nama_ibu"
                               value="{{ old('nama_ibu', $ppdb->nama_ibu) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Pekerjaan Ayah</label>
                        <input type="text" class="form-control" name="pekerjaan_ayah"
                               value="{{ old('pekerjaan_ayah', $ppdb->pekerjaan_ayah) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Pekerjaan Ibu</label>
                        <input type="text" class="form-control" name="pekerjaan_ibu"
                               value="{{ old('pekerjaan_ibu', $ppdb->pekerjaan_ibu) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Alamat Orang Tua</label>
                        <textarea class="form-control" name="alamat_ortu" rows="3" required>{{ old('alamat_ortu', $ppdb->alamat_ortu) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Telepon Orang Tua</label>
                        <input type="text" class="form-control" name="telepon_ortu"
                               value="{{ old('telepon_ortu', $ppdb->telepon_ortu) }}" required>
                    </div>
                </div>

                <h6 class="section-title">D. PERNYATAAN KEUANGAN ORANG TUA</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Penghasilan Orang Tua per Bulan (Rp)</label>
                        <input type="number" class="form-control" name="penghasilan_ortu"
                               min="0" value="{{ old('penghasilan_ortu', $ppdb->penghasilan_ortu) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Jumlah Tanggungan</label>
                        <input type="number" class="form-control" name="jumlah_tanggungan"
                               min="0" value="{{ old('jumlah_tanggungan', $ppdb->jumlah_tanggungan) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Sumber Penghasilan</label>
                        <input type="text" class="form-control" name="sumber_penghasilan"
                               value="{{ old('sumber_penghasilan', $ppdb->sumber_penghasilan) }}" required>
                    </div>
                </div>

                <h6 class="section-title">E. BUKTI PEMBAYARAN</h6>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="form-label">Bukti Pembayaran Saat Ini</label>
                        @if($ppdb->bukti_pembayaran)
                            <div class="current-file">
                                <i class="bi bi-file-earmark"></i>
                                File: {{ basename($ppdb->bukti_pembayaran) }}
                                <br>
                                <a href="{{ Storage::url($ppdb->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-info mt-2">
                                    <i class="bi bi-eye"></i> Lihat File
                                </a>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i> Belum ada bukti pembayaran
                            </div>
                        @endif
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Upload Bukti Pembayaran Baru (Opsional)</label>
                        <input type="file" class="form-control" name="bukti_pembayaran"
                               accept=".jpg,.jpeg,.png,.pdf">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah file. Format: JPG, PNG, atau PDF (max 5MB)</small>
                    </div>
                </div>

                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Perhatian:</strong> Anda hanya dapat mengubah data sebelum pembayaran diverifikasi oleh admin.
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-secondary btn-lg px-5 ms-2">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
