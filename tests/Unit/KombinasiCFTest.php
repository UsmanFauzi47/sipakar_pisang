<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Controllers\DiagnosisController;
use ReflectionMethod;

class KombinasiCFTest extends TestCase
{
    private function callKombinasiCF(array $cfValues): float
    {
        $controller = new DiagnosisController();
        $method = new ReflectionMethod(DiagnosisController::class, 'kombinasikanCF');
        $method->setAccessible(true);
        return $method->invoke($controller, $cfValues);
    }

    /**
     * Path 1: Array kosong → return 0
     */
    public function test_path1_array_kosong_return_nol(): void
    {
        $result = $this->callKombinasiCF([]);
        $this->assertEquals(0.0, $result);
    }

    /**
     * Path 2: Array 1 elemen → return nilai itu sendiri
     */
    public function test_path2_satu_elemen_return_nilai_itu(): void
    {
        $result = $this->callKombinasiCF([0.7]);
        $this->assertEquals(0.7, $result);
    }

    /**
     * Path 3: Array 2 elemen → return CF gabungan
     * CF = 0.7 + 0.8 × (1 - 0.7) = 0.7 + 0.24 = 0.94
     */
    public function test_path3_dua_elemen_return_cf_gabungan(): void
    {
        $result = $this->callKombinasiCF([0.7, 0.8]);
        $this->assertEquals(0.94, $result);
    }

    /**
     * Path 3 (extended): Array 3 elemen
     * Step 1: CF = 0.7
     * Step 2: CF = 0.7 + 0.8 × 0.3 = 0.94
     * Step 3: CF = 0.94 + 0.6 × 0.06 = 0.976
     */
    public function test_path3_tiga_elemen_return_cf_gabungan(): void
    {
        $result = $this->callKombinasiCF([0.7, 0.8, 0.6]);
        $this->assertEquals(0.976, $result);
    }

    /**
     * Edge case: Semua nilai negatif → return 0 (max constraint)
     */
    public function test_edge_case_nilai_negatif_return_nol(): void
    {
        $result = $this->callKombinasiCF([-0.5]);
        $this->assertEquals(0.0, $result);
    }
        /**
     * Skenario nyata: ID diagnosis 91, empat gejala Black Sigatoka
     * G2=0,6503  G3=0,5690  G7=0,5690  G1=0,3252
     * Hasil disesuaikan toleransi kecil karena presisi pembulatan bertahap
     */
    public function test_skenario_nyata_id91_black_sigatoka(): void
    {
        $result = $this->callKombinasiCF([0.6503, 0.5690, 0.5690, 0.3252]);
        $this->assertEqualsWithDelta(0.956, $result, 0.001);
    }
}