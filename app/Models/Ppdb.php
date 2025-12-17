<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ppdb extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppdb';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'telepon',
        'email',
        'sekolah_asal',
        'alamat_sekolah',
        'tahun_lulus',
        'nilai_raport',
        'jurusan',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'alamat_ortu',
        'telepon_ortu',
        'penghasilan_ortu',
        'jumlah_tanggungan',
        'sumber_penghasilan',
        'bukti_pembayaran',
        'status_pembayaran',
        'status',
        'catatan_admin',
    ];


    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
        'penghasilan_ortu' => 'decimal:2',
        'nilai_raport' => 'decimal:2',
        'tahun_lulus' => 'integer',
        'jumlah_tanggungan' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function getJurusanOptions()
    {
        return [
            'Pengembangan Perangkat Lunak dan Gim',
            'Teknik Jaringan dan Komputer',
            'Desain Komunikasi Visual',
            'Manajemen Perkantoran',
            'Hotel',
            'Pemasaran, Kuliner'
        ];
    }

    public function getStatusBadge()
    {
        $badges = [
            'pending' => '<span class="badge bg-warning">Menunggu</span>',
            'diterima' => '<span class="badge bg-success">Diterima</span>',
            'ditolak' => '<span class="badge bg-danger">Ditolak</span>',
        ];

        return $badges[$this->status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

    public function getPembayaranBadge()
    {
        $badges = [
            'pending' => '<span class="badge bg-warning">Menunggu</span>',
            'verified' => '<span class="badge bg-success">Terverifikasi</span>',
            'rejected' => '<span class="badge bg-danger">Ditolak</span>',
        ];

        return $badges[$this->status_pembayaran] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

  
    public function getTanggalLahirAttribute($value)
    {
        return $value ? \Carbon\Carbon::parse($value) : null;
    }

    public function setTanggalLahirAttribute($value)
    {
        $this->attributes['tanggal_lahir'] = $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : null;
    }
}
