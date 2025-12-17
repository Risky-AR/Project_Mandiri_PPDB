<?php $__env->startSection('title', 'Formulir Pendaftaran'); ?>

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
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h1 class="h3 mb-4">Formulir Pendaftaran PPDB</h1>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Data Calon Siswa</h5>
            </div>
            <div class="card-body">

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5 class="alert-heading">
                            <i class="bi bi-exclamation-triangle-fill"></i> Terjadi Kesalahan!
                        </h5>
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>



                <form action="<?php echo e(route('user.ppdb.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>

                    <h6 class="section-title">A. DATA DIRI</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_lengkap" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">NIK</label>
                            <input type="text" class="form-control" name="nik" maxlength="16" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Tempat Lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tanggal_lahir" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Jenis Kelamin</label>
                            <select class="form-control" name="jenis_kelamin" required>
                                <option value="">Pilih</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Agama</label>
                            <input type="text" class="form-control" name="agama" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo e(auth()->user()->email); ?>"
                                required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Telepon/HP</label>
                            <input type="text" class="form-control" name="telepon" required>
                        </div>
                    </div>

                    <h6 class="section-title">B. DATA SEKOLAH ASAL</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Nama Sekolah Asal</label>
                            <input type="text" class="form-control" name="sekolah_asal" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Alamat Sekolah Asal</label>
                            <input type="text" class="form-control" name="alamat_sekolah" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Tahun Lulus</label>
                            <input type="number" class="form-control" name="tahun_lulus" min="2000"
                                max="<?php echo e(date('Y')); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Nilai Raport (0-100)</label>
                            <input type="number" step="0.01" class="form-control" name="nilai_raport" min="0"
                                max="100" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Pilihan Jurusan</label>
                            <select class="form-control" name="jurusan" required>
                                <option value="">Pilih Jurusan</option>
                                <?php $__currentLoopData = ['Pengembangan Perangkat Lunak dan Gim', 'Teknik Jaringan dan Komputer', 'Desain Komunikasi Visual', 'Manajemen Perkantoran', 'Hotel', 'Pemasaran, Kuliner']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jurusan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($jurusan); ?>"><?php echo e($jurusan); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <h6 class="section-title">C. DATA ORANG TUA</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Nama Ayah</label>
                            <input type="text" class="form-control" name="nama_ayah" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Nama Ibu</label>
                            <input type="text" class="form-control" name="nama_ibu" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Pekerjaan Ayah</label>
                            <input type="text" class="form-control" name="pekerjaan_ayah" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Pekerjaan Ibu</label>
                            <input type="text" class="form-control" name="pekerjaan_ibu" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Alamat Orang Tua</label>
                            <textarea class="form-control" name="alamat_ortu" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Telepon Orang Tua</label>
                            <input type="text" class="form-control" name="telepon_ortu" required>
                        </div>
                    </div>

                    <h6 class="section-title">D. PERNYATAAN KEUANGAN ORANG TUA</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Penghasilan Orang Tua per Bulan (Rp)</label>
                            <input type="number" class="form-control" name="penghasilan_ortu" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Jumlah Tanggungan</label>
                            <input type="number" class="form-control" name="jumlah_tanggungan" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label required">Sumber Penghasilan</label>
                            <input type="text" class="form-control" name="sumber_penghasilan" required>
                        </div>
                    </div>

                    <h6 class="section-title">E. BUKTI PEMBAYARAN</h6>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label required">Upload Bukti Pembayaran Ke NO BANK BNI ini->(502 602 2021) (JPG/PNG/PDF, max 2MB)</label>
                            <input type="file" class="form-control" name="bukti_pembayaran"
                                accept=".jpg,.jpeg,.png,.pdf" required>
                            <small class="text-muted">Format: JPG, PNG, atau PDF dengan ukuran maksimal 2MB</small>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Perhatian:</strong> Pastikan data yang diisi benar. Data tidak dapat diubah setelah
                        pembayaran diverifikasi oleh admin.
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-send-check me-2"></i>Kirim Pendaftaran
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ppdb-wikramav8\resources\views/user/ppdb/create.blade.php ENDPATH**/ ?>