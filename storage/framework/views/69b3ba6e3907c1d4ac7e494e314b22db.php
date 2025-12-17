<!-- resources/views/admin/ppdb/trash.blade.php (Sementara) -->
 

<?php $__env->startSection('title', 'Trash Data Pendaftar'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Trash Data Pendaftar</h3>
                </div>
                <div class="card-body">
                    <a href="<?php echo e(route('admin.ppdb.index')); ?>" class="btn btn-secondary mb-3">Kembali ke Daftar</a>

                    <?php if($trashed->isEmpty()): ?>
                        <div class="alert alert-info">
                            Tidak ada data di trash.
                        </div>
                    <?php else: ?>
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
                                <?php $__currentLoopData = $trashed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($item->id); ?></td>
                                        <td><?php echo e($item->nama_lengkap); ?></td>
                                        <td><?php echo e($item->nik); ?></td>
                                        <td><?php echo e($item->email); ?></td>
                                        <td>
                                            <?php if($item->status == 'diterima'): ?>
                                                <span class="badge bg-success">Diterima</span>
                                            <?php elseif($item->status == 'ditolak'): ?>
                                                <span class="badge bg-danger">Ditolak</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($item->deleted_at->format('d-m-Y H:i:s')); ?></td>
                                        <td>
                                            <form action="<?php echo e(route('admin.ppdb.restore', $item->id)); ?>" method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Yakin ingin memulihkan data ini?')">Restore</button>
                                            </form>
                                            <form action="<?php echo e(route('admin.ppdb.forceDelete', $item->id)); ?>" method="POST" style="display:inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus permanen?')">Hapus Permanen</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ppdb-wikramav8\resources\views/admin/ppdb/trash.blade.php ENDPATH**/ ?>