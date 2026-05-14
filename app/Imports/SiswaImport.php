<?php

namespace App\Imports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithStartRow;

class SiswaImport implements ToModel, WithStartRow, SkipsEmptyRows
{
    protected $kelasDefault;

    public function __construct($kelasDefault = null)
    {
        $this->kelasDefault = $kelasDefault;
    }

    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        // Format Excel:
        // A=NO, B=NIS, C=NAMA, D=L/P, E=KELAS

        $nis = $row[1] ?? null;
        $nama = $row[2] ?? null;
        $jenisKelamin = $row[3] ?? null;
        $kelas = $row[4] ?? $this->kelasDefault;

        if (empty($nis) || empty($nama)) {
            return null;
        }

        return Siswa::updateOrCreate(
            [
                'nis' => trim($nis),
            ],
            [
                'nama' => trim($nama),
                'jenis_kelamin' => $jenisKelamin ? trim($jenisKelamin) : null,
                'kelas' => $kelas ? trim($kelas) : $this->kelasDefault,
            ]
        );
    }
}