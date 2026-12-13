<?php
namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\Rekening;
use App\Exceptions\SaldoTidakCukupException;

class RekeningTest extends TestCase
{
    public function testSetorMenambahSaldo(): void
    {
        $rekening = new Rekening("Andi", 100000);
        $rekening->setor(50000);
        $this->assertEquals(150000, $rekening->getSaldo());
    }

    public function testTarikMengurangiSaldo(): void
    {
        $rekening = new Rekening("Budi", 100000);
        $rekening->tarik(40000);
        $this->assertEquals(60000, $rekening->getSaldo());
    }

    public function testTarikMelebihiSaldoGagal(): void
    {
        $this->expectException(SaldoTidakCukupException::class);
        $rekening = new Rekening("Citra", 10000);
        $rekening->tarik(50000);
    }
}