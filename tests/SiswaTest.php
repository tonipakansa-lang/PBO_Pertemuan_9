<?php
namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Models\Siswa;
use App\Exceptions\NilaiTidakValidException;

class SiswaTest extends TestCase
{
    public function testSiswaDenganNilaiValid(): void
    {
        $siswa = new Siswa("Andi", 85);

        $this->assertEquals("Andi", $siswa->getNama());
        $this->assertEquals(85, $siswa->getNilai());
    }

    public function testMengubahNilaiSiswaBerhasil(): void
    {
        $siswa = new Siswa("Budi", 70);
        $siswa->setNilai(90);

        $this->assertEquals(90, $siswa->getNilai());
    }

    public function testNilaiDiAtasSeratusGagal(): void
    {
        $this->expectException(NilaiTidakValidException::class);

        new Siswa("Citra", 120);
    }
}