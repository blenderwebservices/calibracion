<?php

namespace Tests\Unit;

use App\Services\GumCalculatorService;
use Tests\TestCase;

class GumCalculatorServiceTest extends TestCase
{
    public function test_calculates_ex_vol_lel_channel_matching_5_datosc_and_100_percent_sum(): void
    {
        $gum = new GumCalculatorService;

        $res = $gum->calculate(
            lecturaDiagnosticoCruda: 51.0,
            l1Cruda: 52.0,
            l2Cruda: 53.0,
            l3Cruda: 52.0,
            valorCertificadoMrc: 2.53,
            incertidumbreExpandidaMrc: 0.05,
            factorKMrc: 2.0,
            resolucionEquipo: 1.0,
            tieneConversionLel: true,
            factorConversion: 2.516 / 50.36,
            usarFactorStudent: true,
        );

        $this->assertEqualsWithDelta(2.547975, $res['lectura_diagnostico_si'], 0.0001);
        $this->assertEqualsWithDelta(2.614588, $res['lectura_promedio_lp'], 0.0001);
        $this->assertEqualsWithDelta(0.084588, $res['error_promedio'], 0.0001);
        $this->assertEqualsWithDelta(0.072569, $res['incertidumbre_expandida_u'], 0.0005);
        $this->assertSame(100.0, $res['suma_contribucion_pct']);
    }

    public function test_fixes_excel_bug_for_high_ch4_and_ppm_channels_so_contributions_sum_100_percent(): void
    {
        $gum = new GumCalculatorService;

        $highCh4 = $gum->calculate(
            lecturaDiagnosticoCruda: 99.0,
            l1Cruda: 99.0,
            l2Cruda: 100.0,
            l3Cruda: 100.0,
            valorCertificadoMrc: 99.9,
            incertidumbreExpandidaMrc: 2.0,
            factorKMrc: 2.0,
            resolucionEquipo: 1.0,
        );

        $this->assertEqualsWithDelta(99.666667, $highCh4['lectura_promedio_lp'], 0.0001);
        $this->assertEqualsWithDelta(2.185813, $highCh4['incertidumbre_expandida_u'], 0.0001);
        $this->assertSame(100.0, $highCh4['suma_contribucion_pct']);

        $ppmCh4 = $gum->calculate(
            lecturaDiagnosticoCruda: 787.0,
            l1Cruda: 792.0,
            l2Cruda: 793.0,
            l3Cruda: 790.0,
            valorCertificadoMrc: 792.0,
            incertidumbreExpandidaMrc: 2.0,
            factorKMrc: 2.0,
            resolucionEquipo: 1.0,
        );

        $this->assertEqualsWithDelta(791.666667, $ppmCh4['lectura_promedio_lp'], 0.0001);
        $this->assertEqualsWithDelta(2.728451, $ppmCh4['incertidumbre_expandida_u'], 0.0001);
        $this->assertSame(100.0, $ppmCh4['suma_contribucion_pct']);
    }
}
