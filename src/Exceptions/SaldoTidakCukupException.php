<?php
namespace App\Exceptions;

use Exception;

class SaldoTidakCukupException extends Exception
{
    public function __construct(float $saldo, float $diminta)
    {
        parent::__construct(
            "Saldo Rp{$saldo} tidak cukup untuk Rp{$diminta}."
        );
    }
}