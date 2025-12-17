<?php $__env->startSection('title', 'Edit Data Pendaftaran'); ?>

<?php $__env->startSection('styles'); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1 class="h3 mb-4">Edit Data Pendaftaran PPDB</h1>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <h5>Terjadi kesalahan:</h5>
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Data Calon Siswa</h5>
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('user.ppdb.update')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <h6 class="section-title">A. DATA DIRI</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap"
                               value="<?php echo e(old('nama_lengkap', $ppdb->nama_lengkap)); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">NIK</label>
                        <input type="text" class="form-control" name="nik" maxlength="16"
                               value="<?php echo e(old('nik', $ppdb->nik)); ?>" required>
                        <small class="text-muted">16 digit</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tempat Lahir</label>
                        <input type="text" class="form-control" name="tempat_lahir"
                               value="<?php echo e(old('tempat_lahir', $ppdb->tempat_lahir)); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Tanggal Lahir</label>
                        <input type="date" class="form-control" name="tanggal_lahir"
                               value="<?php echo e(old('tanggal_lahir', $ppdb->tanggal_lahir->format('Y-m-d'))); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Jenis Kelamin</label>
                        <select class="form-control" name="jenis_kelamin" required>
                            <option value="L" <?php echo e(old('jenis_kelamin', $ppdb->jenis_kelamin) == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                            <option value="P" <?php echo e(old('jenis_kelamin', $ppdb->jenis_kelamin) == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Agama</label>
                        <input type="text" class="form-control" name="agama"
                               value="<?php echo e(old('agama', $ppdb->agama)); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="<?php echo e(old('email', $ppdb->email)); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Alamat</label>
                        <textarea class="form-control" name="alamat" rows="3" required><?php echo e(old('alamat', $ppdb->alamat)); ?></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Telepon/HP</label>
                        <input type="text" class="form-control" name="telepon"
                               value="<?php echo e(old('telepon', $ppdb->telepon)); ?>" required>
                    </div>
                </div>

                <h6 class="section-title">B. DATA SEKOLAH ASAL & JURUSAN</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Sekolah Asal</label>
                        <input type="text" class="form-control" name="sekolah_asal"
                               value="<?php echo e(old('sekolah_asal', $ppdb->sekolah_asal)); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Alamat Sekolah Asal</label>
                        <input type="text" class="form-control" name="alamat_sekolah"
                               value="<?php echo e(old('alamat_sekolah', $ppdb->alamat_sekolah)); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Tahun Lulus</label>
                        <input type="number" class="form-control" name="tahun_lulus"
                               min="2000" max="<?php echo e(date('Y')); ?>"
                               value="<?php echo e(old('tahun_lulus', $ppdb->tahun_lulus)); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Nilai Raport (0-100)</label>
                        <input type="number" step="0.01" class="form-control" name="nilai_raport"
                               min="0" max="100" value="<?php echo e(old('nilai_raport', $ppdb->nilai_raport)); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Pilihan Jurusan</label>
                        <select class="form-control" name="jurusan" required>
                            <option value="">Pilih Jurusan</option>
                            <?php $__currentLoopData = [
                                'Pengembangan Perangkat Lunak dan Gim',
                                'Teknik Jaringan dan Komputer',
                                'Desain Komunikasi Visual',
                                'Manajemen Perkantoran',
                                'Hotel',
                                'Pemasaran, Kuliner'
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jurusan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($jurusan); ?>"
                                    <?php echo e(old('jurusan', $ppdb->jurusan) == $jurusan ? 'selected' : ''); ?>>
                                    <?php echo e($jurusan); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>

                <h6 class="section-title">C. DATA ORANG TUA</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Ayah</label>
                        <input type="text" class="form-control" name="nama_ayah"
                               value="<?php echo e(old('nama_ayah', $ppdb->nama_ayah)); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Nama Ibu</label>
                        <input type="text" class="form-control" name="nama_ibu"
                               value="<?php echo e(old('nama_ibu', $ppdb->nama_ibu)); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Pekerjaan Ayah</label>
                        <input type="text" class="form-control" name="pekerjaan_ayah"
                               value="<?php echo e(old('pekerjaan_ayah', $ppdb->pekerjaan_ayah)); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Pekerjaan Ibu</label>
                        <input type="text" class="form-control" name="pekerjaan_ibu"
                               value="<?php echo e(old('pekerjaan_ibu', $ppdb->pekerjaan_ibu)); ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Alamat Orang Tua</label>
                        <textarea class="form-control" name="alamat_ortu" rows="3" required><?php echo e(old('alamat_ortu', $ppdb->alamat_ortu)); ?></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label required">Telepon Orang Tua</label>
                        <input type="text" class="form-control" name="telepon_ortu"
                               value="<?php echo e(old('telepon_ortu', $ppdb->telepon_ortu)); ?>" required>
                    </div>
                </div>

                <h6 class="section-title">D. PERNYATAAN KEUANGAN ORANG TUA</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Penghasilan Orang Tua per Bulan (Rp)</label>
                        <input type="number" class="form-control" name="penghasilan_ortu"
                               min="0" value="<?php echo e(old('penghasilan_ortu', $ppdb->penghasilan_ortu)); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Jumlah Tanggungan</label>
                        <input type="number" class="form-control" name="jumlah_tanggungan"
                               min="0" value="<?php echo e(old('jumlah_tanggungan', $ppdb->jumlah_tanggungan)); ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label required">Sumber Penghasilan</label>
                        <input type="text" class="form-control" name="sumber_penghasilan"
                               value="<?php echo e(old('sumber_penghasilan', $ppdb->sumber_penghasilan)); ?>" required>
                    </div>
                </div>

                <h6 class="section-title">E. BUKTI PEMBAYARAN</h6>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="form-label">Bukti Pembayaran Saat Ini</label>
                        <?php if($ppdb->bukti_pembayaran): ?>
                            <div class="current-file">
                                <i class="bi bi-file-earmark"></i>
                                File: <?php echo e(basename($ppdb->bukti_pembayaran)); ?>

                                <br>
                                <a href="<?php echo e(Storage::url($ppdb->bukti_pembayaran)); ?>" target="_blank" class="btn btn-sm btn-info mt-2">
                                    <i class="bi bi-eye"></i> Lihat File
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i> Belum ada bukti pembayaran
                            </div>
                        <?php endif; ?>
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
                    <a href="<?php echo e(route('user.dashboard')); ?>" class="btn btn-secondary btn-lg px-5 ms-2">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ppdb-wikramav8\resources\views/user/ppdb/edit.blade.php ENDPATH**/ ?>