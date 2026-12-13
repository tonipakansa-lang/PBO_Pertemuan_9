<?php
namespace App\Models;

use App\Exceptions\NilaiTidakValidException;

class Siswa
{
    public function __construct(
        private string $nama,
        private float $nilai = 0
    ) {
        $this->setNilai($nilai);
    }

    public function setNilai(float $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException($nilai);
        }

        $this->nilai = $nilai;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNilai(): float
    {
        return $this->nilai;
    }
}