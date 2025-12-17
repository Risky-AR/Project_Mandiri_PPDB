<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Data Diri
            $table->string('nama_lengkap');
            $table->string('nik', 16)->unique();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('agama');
            $table->string('alamat');
            $table->string('telepon', 15);
            $table->string('email')->unique();

            // Data Sekolah Asal
            $table->string('sekolah_asal');
            $table->string('alamat_sekolah');
            $table->string('tahun_lulus');
            $table->decimal('nilai_raport', 4, 2);

            // Pilihan Jurusan
            $table->enum('jurusan', [
                'Pengembangan Perangkat Lunak dan Gim',
                'Teknik Jaringan dan Komputer',
                'Desain Komunikasi Visual',
                'Manajemen Perkantoran',
                'Hotel',
                'Pemasaran, Kuliner'
            ]);

            // Data Orang Tua
            $table->string('nama_ayah');
            $table->string('nama_ibu');
            $table->string('pekerjaan_ayah');
            $table->string('pekerjaan_ibu');
            $table->string('alamat_ortu');
            $table->string('telepon_ortu', 15);

            // Pernyataan Keuangan
            $table->decimal('penghasilan_ortu', 15, 2);
            $table->integer('jumlah_tanggungan');
            $table->text('sumber_penghasilan');

            // Bukti Pembayaran
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status_pembayaran', ['pending', 'verified', 'rejected'])->default('pending');

            // Status Pendaftaran
            $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();

            $table->timestamps();
            $table->softDeletes(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb');
    }
};
