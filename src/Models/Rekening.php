<?php
namespace App\Models;

use App\Exceptions\SaldoTidakCukupException;
use InvalidArgumentException;

class Rekening
{
    public function __construct(
        private string $nama,
        private float $saldo = 0
    ) {
        if ($saldo < 0) {
            throw new InvalidArgumentException(
                "Saldo awal tidak boleh negatif."
            );
        }
    }

    public function setor(float $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException(
                "Jumlah setor harus lebih dari 0."
            );
        }

        $this->saldo += $jumlah;
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException(
                "Jumlah penarikan harus lebih dari 0."
            );
        }

        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                $this->saldo,
                $jumlah
            );
        }

        $this->saldo -= $jumlah;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}