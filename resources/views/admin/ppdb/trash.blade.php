<!-- resources/views/admin/ppdb/trash.blade.php (Sementara) -->
@extends('layouts.app') {{-- Ganti sementara ke layout utama --}}

@section('title', 'Trash Data Pendaftar')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Trash Data Pendaftar</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.ppdb.index') }}" class="btn btn-secondary mb-3">Kembali ke Daftar</a>

                    @if($trashed->isEmpty())
                        <div class="alert alert-info">
                            Tidak ada data di trash.
                        </div>
                    @else
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Lengkap</th>
                                    <th>NIK</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Tanggal Dihapus</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trashed as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->nama_lengkap }}</td>
                                        <td>{{ $item->nik }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>
                                            @if($item->status == 'diterima')
                                                <span class="badge bg-success">Diterima</span>
                                            @elseif($item->status == 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->deleted_at->format('d-m-Y H:i:s') }}</td>
                                        <td>
                                            <form action="{{ route('admin.ppdb.restore', $item->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Yakin ingin memulihkan data ini?')">Restore</button>
                                            </form>
                                            <form action="{{ route('admin.ppdb.forceDelete', $item->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus permanen?')">Hapus Permanen</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
