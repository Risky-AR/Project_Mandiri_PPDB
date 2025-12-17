<?php $__env->startSection('title', 'Detail Pendaftar - ' . $ppdb->nama_lengkap); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Detail Pendaftar</h3>
                    <a href="<?php echo e(route('admin.ppdb.index')); ?>" class="btn btn-secondary">Kembali</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informasi Pribadi</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nama Lengkap:</strong></td>
                                    <td><?php echo e($ppdb->nama_lengkap); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>NIK:</strong></td>
                                    <td><?php echo e($ppdb->nik); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Tempat, Tanggal Lahir:</strong></td>
                                    <td><?php echo e($ppdb->tempat_lahir); ?>, <?php echo e(\Carbon\Carbon::parse($ppdb->tanggal_lahir)->format('d-m-Y')); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Kelamin:</strong></td>
                                    <td>
                                        <?php if($ppdb->jenis_kelamin == 'L'): ?> Laki-laki <?php else: ?> Perempuan <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Agama:</strong></td>
                                    <td><?php echo e($ppdb->agama); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat:</strong></td>
                                    <td><?php echo e($ppdb->alamat); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Telepon:</strong></td>
                                    <td><?php echo e($ppdb->telepon); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><?php echo e($ppdb->email); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Informasi Sekolah & Orang Tua</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Sekolah Asal:</strong></td>
                                    <td><?php echo e($ppdb->sekolah_asal); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat Sekolah:</strong></td>
                                    <td><?php echo e($ppdb->alamat_sekolah); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Tahun Lulus:</strong></td>
                                    <td><?php echo e($ppdb->tahun_lulus); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Nilai Rata-rata:</strong></td>
                                    <td><?php echo e($ppdb->nilai_raport); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Jurusan:</strong></td>
                                    <td><?php echo e($ppdb->jurusan); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Ayah:</strong></td>
                                    <td><?php echo e($ppdb->nama_ayah); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Ibu:</strong></td>
                                    <td><?php echo e($ppdb->nama_ibu); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Pekerjaan Ayah:</strong></td>
                                    <td><?php echo e($ppdb->pekerjaan_ayah); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Pekerjaan Ibu:</strong></td>
                                    <td><?php echo e($ppdb->pekerjaan_ibu); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat Orang Tua:</strong></td>
                                    <td><?php echo e($ppdb->alamat_ortu); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Telepon Orang Tua:</strong></td>
                                    <td><?php echo e($ppdb->telepon_ortu); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Penghasilan Orang Tua:</strong></td>
                                    <td>Rp <?php echo e(number_format($ppdb->penghasilan_ortu, 0, ',', '.')); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah Tanggungan:</strong></td>
                                    <td><?php echo e($ppdb->jumlah_tanggungan); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Sumber Penghasilan:</strong></td>
                                    <td><?php echo e($ppdb->sumber_penghasilan); ?></td>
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
                                        <?php if($ppdb->status == 'diterima'): ?>
                                            <span class="badge bg-success">Diterima</span>
                                        <?php elseif($ppdb->status == 'ditolak'): ?>
                                            <span class="badge bg-danger">Ditolak</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status Pembayaran:</strong></td>
                                    <td>
                                        <?php if($ppdb->status_pembayaran == 'verified'): ?>
                                            <span class="badge bg-success">Verified</span>
                                        <?php elseif($ppdb->status_pembayaran == 'rejected'): ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Catatan Admin:</strong></td>
                                    <td><?php echo e($ppdb->catatan_admin ?? '-'); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Bukti Pembayaran</h5>
                            <?php if($ppdb->bukti_pembayaran): ?>
                                <a href="<?php echo e(asset('storage/' . $ppdb->bukti_pembayaran)); ?>" target="_blank" class="btn btn-info btn-sm">Lihat Bukti Pembayaran</a>
                            <?php else: ?>
                                <p><em>Belum ada bukti pembayaran yang diunggah.</em></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <a href="<?php echo e(route('admin.ppdb.edit', $ppdb->id)); ?>" class="btn btn-primary me-2">Edit Data</a>
                        <a href="<?php echo e(route('admin.ppdb.index')); ?>" class="btn btn-secondary">Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ppdb-wikramav8\resources\views/admin/ppdb/show.blade.php ENDPATH**/ ?>