<?php $__env->startSection('title', 'Edit Pendaftar - ' . $ppdb->nama_lengkap); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Edit Data Pendaftar</h4>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('admin.ppdb.update', $ppdb->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo e(old('nama_lengkap', $ppdb->nama_lengkap)); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" class="form-control" id="nik" name="nik" value="<?php echo e(old('nik', $ppdb->nik)); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo e(old('email', $ppdb->email)); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status Pendaftaran</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="pending" <?php echo e(old('status', $ppdb->status) == 'pending' ? 'selected' : ''); ?>>Menunggu</option>
                                <option value="diterima" <?php echo e(old('status', $ppdb->status) == 'diterima' ? 'selected' : ''); ?>>Diterima</option>
                                <option value="ditolak" <?php echo e(old('status', $ppdb->status) == 'ditolak' ? 'selected' : ''); ?>>Ditolak</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status_pembayaran" class="form-label">Status Pembayaran</label>
                            <select class="form-select" id="status_pembayaran" name="status_pembayaran" required>
                                <option value="">-- Pilih Status Pembayaran --</option>
                                <option value="pending" <?php echo e(old('status_pembayaran', $ppdb->status_pembayaran) == 'pending' ? 'selected' : ''); ?>>Pending</option>
                                <option value="verified" <?php echo e(old('status_pembayaran', $ppdb->status_pembayaran) == 'verified' ? 'selected' : ''); ?>>Verified</option>
                                <option value="rejected" <?php echo e(old('status_pembayaran', $ppdb->status_pembayaran) == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label">Catatan Admin</label>
                            <textarea class="form-control" id="catatan_admin" name="catatan_admin" rows="3"><?php echo e(old('catatan_admin', $ppdb->catatan_admin)); ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="<?php echo e(route('admin.ppdb.index')); ?>" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ppdb-wikramav8\resources\views/admin/ppdb/edit.blade.php ENDPATH**/ ?>