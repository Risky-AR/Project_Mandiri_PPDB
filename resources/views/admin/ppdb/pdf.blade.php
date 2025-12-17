<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Pendaftaran - {{ $ppdb->nama_lengkap }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #2c3e50; }
        .header h3 { margin: 5px 0 20px 0; color: #7f8c8d; }
        .section { margin-bottom: 20px; }
        .section-title {
            background-color: #ecf0f1;
            padding: 8px 10px;
            font-weight: bold;
            border-left: 4px solid #3498db;
            margin-bottom: 10px;
        }
        table { width: 100%; border-collapse: collapse; }
        table.details td { padding: 6px 8px; }
        table.details td:first-child { width: 30%; font-weight: bold; }
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #7f8c8d; }
        .badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background-color: #d4edda; color: #155724; }
        .badge-warning { background-color: #fff3cd; color: #856404; }
        .badge-danger { background-color: #f8d7da; color: #721c24; }
        .watermark {
            position: absolute;
            opacity: 0.1;
            font-size: 80px;
            transform: rotate(-45deg);
            z-index: -1;
            left: 200px;
            top: 300px;
        }
    </style>
</head>
<body>
    <div class="watermark">SMK WIKRAMA</div>

    <div class="header">
        <h1>SMK WIKRAMA BOGOR</h1>
        <h3>Penerimaan Peserta Didik Baru (PPDB) TA 2026-2027</h3>
        <hr>
    </div>

    <div class="section">
        <div class="section-title">INFORMASI PENDAFTARAN</div>
        <table class="details">
            <tr>
                <td>No. Pendaftaran</td>
                <td>: {{ str_pad($ppdb->id, 6, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td>Tanggal Pendaftaran</td>
                <td>: {{ $ppdb->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Status Pendaftaran</td>
                <td>:
                    @if($ppdb->status == 'diterima')
                        <span class="badge badge-success">DITERIMA</span>
                    @elseif($ppdb->status == 'ditolak')
                        <span class="badge badge-danger">DITOLAK</span>
                    @else
                        <span class="badge badge-warning">MENUNGGU</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td>Status Pembayaran</td>
                <td>:
                    @if($ppdb->status_pembayaran == 'verified')
                        <span class="badge badge-success">TERVERIFIKASI</span>
                    @elseif($ppdb->status_pembayaran == 'rejected')
                        <span class="badge badge-danger">DITOLAK</span>
                    @else
                        <span class="badge badge-warning">MENUNGGU</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">DATA DIRI CALON SISWA</div>
        <table class="details">
            <tr>
                <td>Nama Lengkap</td>
                <td>: {{ $ppdb->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>: {{ $ppdb->nik }}</td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>: {{ $ppdb->tempat_lahir }}, {{ date('d/m/Y', strtotime($ppdb->tanggal_lahir)) }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: {{ $ppdb->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <td>Agama</td>
                <td>: {{ $ppdb->agama }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: {{ $ppdb->alamat }}</td>
            </tr>
            <tr>
                <td>Telepon/HP</td>
                <td>: {{ $ppdb->telepon }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>: {{ $ppdb->email }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">DATA SEKOLAH ASAL & JURUSAN</div>
        <table class="details">
            <tr>
                <td>Sekolah Asal</td>
                <td>: {{ $ppdb->sekolah_asal }}</td>
            </tr>
            <tr>
                <td>Alamat Sekolah Asal</td>
                <td>: {{ $ppdb->alamat_sekolah }}</td>
            </tr>
            <tr>
                <td>Tahun Lulus</td>
                <td>: {{ $ppdb->tahun_lulus }}</td>
            </tr>
            <tr>
                <td>Nilai Raport</td>
                <td>: {{ $ppdb->nilai_raport }}</td>
            </tr>
            <tr>
                <td>Jurusan Pilihan</td>
                <td>: {{ $ppdb->jurusan }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">DATA ORANG TUA</div>
        <table class="details">
            <tr>
                <td>Nama Ayah</td>
                <td>: {{ $ppdb->nama_ayah }}</td>
            </tr>
            <tr>
                <td>Nama Ibu</td>
                <td>: {{ $ppdb->nama_ibu }}</td>
            </tr>
            <tr>
                <td>Pekerjaan Ayah</td>
                <td>: {{ $ppdb->pekerjaan_ayah }}</td>
            </tr>
            <tr>
                <td>Pekerjaan Ibu</td>
                <td>: {{ $ppdb->pekerjaan_ibu }}</td>
            </tr>
            <tr>
                <td>Alamat Orang Tua</td>
                <td>: {{ $ppdb->alamat_ortu }}</td>
            </tr>
            <tr>
                <td>Telepon Orang Tua</td>
                <td>: {{ $ppdb->telepon_ortu }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">INFORMASI KEUANGAN ORANG TUA</div>
        <table class="details">
            <tr>
                <td>Penghasilan per Bulan</td>
                <td>: Rp {{ number_format($ppdb->penghasilan_ortu, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Jumlah Tanggungan</td>
                <td>: {{ $ppdb->jumlah_tanggungan }} orang</td>
            </tr>
            <tr>
                <td>Sumber Penghasilan</td>
                <td>: {{ $ppdb->sumber_penghasilan }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">INFORMASI AKUN LOGIN</div>
        <table class="details">
            <tr>
                <td>Email Akun</td>
                <td>: {{ $user->email }}</td>
            </tr>
            <tr>
                <td>Password</td>
                <td>: <em>(password dienkripsi dan aman tersimpan di database)</em></td>
            </tr>
            <tr>
                <td>Catatan Admin</td>
                <td>: {{ $ppdb->catatan_admin ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Dokumen ini dicetak pada {{ date('d/m/Y H:i:s') }}</p>
        <p>SMK Wikrama Bogor - Ilmu yang Amallah, Amal yang Ilmiah, Akhlakul Karimah</p>
    </div>
</body>
</html>
