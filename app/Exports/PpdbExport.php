<?php

namespace App\Exports;

use App\Models\Ppdb;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PpdbExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Ppdb::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'NIK',
            'Email',
            'Telepon',
            'Jurusan',
            'Sekolah Asal',
            'Nilai Raport',
            'Nama Ayah',
            'Nama Ibu',
            'Status Pendaftaran',
            'Status Pembayaran',
            'Tanggal Daftar',
            'Email Login',
            'Password Login'
        ];
    }

    public function map($ppdb): array
    {
        return [
            $ppdb->id,
            $ppdb->nama_lengkap,
            $ppdb->nik,
            $ppdb->email,
            $ppdb->telepon,
            $ppdb->jurusan,
            $ppdb->sekolah_asal,
            $ppdb->nilai_raport,
            $ppdb->nama_ayah,
            $ppdb->nama_ibu,
            ucfirst($ppdb->status),
            ucfirst($ppdb->status_pembayaran),
            $ppdb->created_at->format('d/m/Y H:i'),
            $ppdb->user->email,
            '(Password terenkripsi - lihat PDF untuk detail)'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => ['font' => ['bold' => true]],
        ];
    }
}
