<?php

namespace App\Exceptions;

use Exception;

class NilaiTidakValidException extends Exception
{
    public function __construct(float $nilai)
    {
        parent::__construct(
            "Nilai {$nilai} tidak valid. Nilai harus antara 0 sampai 100."
        );
    }
}