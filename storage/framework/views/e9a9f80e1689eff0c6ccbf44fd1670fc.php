 

<?php $__env->startSection('title', 'Data Pendaftar'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .dataTables_wrapper {
        padding: 0;
    }
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .badge {
        font-size: 0.75em;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Data Pendaftar PPDB</h1>
        <div class="btn-group">
            <a href="<?php echo e(route('admin.ppdb.export.excel')); ?>" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
            <!-- <a href="<?php echo e(route('admin.ppdb.create')); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
            </a> -->
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table id="ppdbTable" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>                    <!-- Kolom 1: DT_RowIndex -->
                        <th>Nama</th>                   <!-- Kolom 2: nama_lengkap -->
                        <th>NIK</th>                    <!-- Kolom 3: nik -->
                        <th>Jurusan</th>                <!-- Kolom 4: jurusan -->
                        <th>Sekolah Asal</th>           <!-- Kolom 5: sekolah_asal -->
                        <th>Status</th>                 <!-- Kolom 6: status (addColumn) -->
                        <th>Pembayaran</th>             <!-- Kolom 7: payment_status (addColumn) -->
                        <th>Tanggal Daftar</th>         <!-- Kolom 8: created_at -->
                        <th>Aksi</th>                   <!-- Kolom 9: action (addColumn) -->
                    </tr>
                </thead>
                <tbody>
                    <!-- Data akan diisi oleh DataTables -->
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
$(document).ready(function() {
    $('#ppdbTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "<?php echo e(route('admin.ppdb.index')); ?>",
        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'nama_lengkap', // Nama kolom dari database
                name: 'nama_lengkap'  // Nama kolom untuk pencarian dan pengurutan
            },
            {
                data: 'nik',
                name: 'nik'
            },
            {
                data: 'jurusan', // Nama kolom dari database
                name: 'jurusan'  // Nama kolom untuk pencarian dan pengurutan
            },
            {
                data: 'sekolah_asal', // Nama kolom dari database
                name: 'sekolah_asal'  // Nama kolom untuk pencarian dan pengurutan
            },
            {
                data: 'status', // Nama kolom yang sesuai dengan addColumn di controller
                name: 'status', // Nama kolom untuk pencarian dan pengurutan (jika diaktifkan)
                orderable: true,  // Diaktifkan karena controller mengembalikan data ini
                searchable: true  // Diaktifkan karena controller mengembalikan data ini
            },
            {
                data: 'payment_status', // Nama kolom yang sesuai dengan addColumn di controller
                name: 'payment_status', // Nama kolom untuk pencarian dan pengurutan (jika diaktifkan)
                orderable: true,  // Diaktifkan karena controller mengembalikan data ini
                searchable: true  // Diaktifkan karena controller mengembalikan data ini
            },
            {
                data: 'created_at', // Nama kolom dari database
                name: 'created_at'  // Nama kolom untuk pencarian dan pengurutan
            },
            {
                data: 'action', // Nama kolom yang sesuai dengan addColumn di controller
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],
        order: [[8, 'desc']], // Urutkan berdasarkan kolom 'created_at' (indeks 8, karena array dimulai dari 0)
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ppdb-wikramav8\resources\views/admin/ppdb/index.blade.php ENDPATH**/ ?>