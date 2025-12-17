@extends('admin.layouts.app')

@section('title', 'Detail Pendaftar - ' . $ppdb->nama_lengkap)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Detail Pendaftar</h3>
                    <a href="{{ route('admin.ppdb.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informasi Pribadi</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nama Lengkap:</strong></td>
                                    <td>{{ $ppdb->nama_lengkap }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NIK:</strong></td>
                                    <td>{{ $ppdb->nik }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tempat, Tanggal Lahir:</strong></td>
                                    <td>{{ $ppdb->tempat_lahir }}, {{ \Carbon\Carbon::parse($ppdb->tanggal_lahir)->format('d-m-Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Kelamin:</strong></td>
                                    <td>
                                        @if($ppdb->jenis_kelamin == 'L') Laki-laki @else Perempuan @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Agama:</strong></td>
                                    <td>{{ $ppdb->agama }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat:</strong></td>
                                    <td>{{ $ppdb->alamat }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Telepon:</strong></td>
                                    <td>{{ $ppdb->telepon }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $ppdb->email }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Informasi Sekolah & Orang Tua</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Sekolah Asal:</strong></td>
                                    <td>{{ $ppdb->sekolah_asal }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat Sekolah:</strong></td>
                                    <td>{{ $ppdb->alamat_sekolah }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tahun Lulus:</strong></td>
                                    <td>{{ $ppdb->tahun_lulus }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nilai Rata-rata:</strong></td>
                                    <td>{{ $ppdb->nilai_raport }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jurusan:</strong></td>
                                    <td>{{ $ppdb->jurusan }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Ayah:</strong></td>
                                    <td>{{ $ppdb->nama_ayah }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Ibu:</strong></td>
                                    <td>{{ $ppdb->nama_ibu }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Pekerjaan Ayah:</strong></td>
                                    <td>{{ $ppdb->pekerjaan_ayah }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Pekerjaan Ibu:</strong></td>
                                    <td>{{ $ppdb->pekerjaan_ibu }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat Orang Tua:</strong></td>
                                    <td>{{ $ppdb->alamat_ortu }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Telepon Orang Tua:</strong></td>
                                    <td>{{ $ppdb->telepon_ortu }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Penghasilan Orang Tua:</strong></td>
                                    <td>Rp {{ number_format($ppdb->penghasilan_ortu, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah Tanggungan:</strong></td>
                                    <td>{{ $ppdb->jumlah_tanggungan }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Sumber Penghasilan:</strong></td>
                                    <td>{{ $ppdb->sumber_penghasilan }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Status & Catatan</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Status Pendaftaran:</strong></td>
                                    <td>
                                        @if($ppdb->status == 'diterima')
                                            <span class="badge bg-success">Diterima</span>
                                        @elseif($ppdb->status == 'ditolak')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status Pembayaran:</strong></td>
                                    <td>
                                        @if($ppdb->status_pembayaran == 'verified')
                                            <span class="badge bg-success">Verified</span>
                                        @elseif($ppdb->status_pembayaran == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Catatan Admin:</strong></td>
                                    <td>{{ $ppdb->catatan_admin ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Bukti Pembayaran</h5>
                            @if($ppdb->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $ppdb->bukti_pembayaran) }}" target="_blank" class="btn btn-info btn-sm">Lihat Bukti Pembayaran</a>
                            @else
                                <p><em>Belum ada bukti pembayaran yang diunggah.</em></p>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <a href="{{ route('admin.ppdb.edit', $ppdb->id) }}" class="btn btn-primary me-2">Edit Data</a>
                        <a href="{{ route('admin.ppdb.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
