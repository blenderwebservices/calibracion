<?php

namespace App\Services;

use App\Models\EquipoSensorConfig;
use App\Models\MedicionCanal;
use App\Models\MrcComponente;

class GumCalculatorService
{
    /**
     * Calcula el presupuesto completo de incertidumbre GUM (JCGM 100:2008)
     * para un canal de medición con 3 repeticiones (L1, L2, L3) y 1 lectura de diagnóstico.
     *
     * Corrige los 4 errores detectados en la hoja Excel 5_DatosC:
     * 1. Promedio estricto solo sobre [L1_SI, L2_SI, L3_SI].
     * 2. Contribuciones porcentuales normalizadas estrictamente contra su propia uc^2 (suma = 100.00%).
     * 3. Conversión exacta %LEL -> cmol·mol⁻¹ y resolución equivalente convertida Res_SI.
     * 4. Factor de Student configurable (1.32 para ν=2 o 1.0).
     *
     * @return array<string, float|int>
     */
    public function calculate(
        float $lecturaDiagnosticoCruda,
        float $l1Cruda,
        float $l2Cruda,
        float $l3Cruda,
        float $valorCertificadoMrc,
        float $incertidumbreExpandidaMrc,
        float $factorKMrc = 2.0,
        float $resolucionEquipo = 1.0,
        bool $tieneConversionLel = false,
        float $factorConversion = 1.0,
        bool $usarFactorStudent = false,
        float $factorKFinal = 2.0,
    ): array {
        $factor = $tieneConversionLel ? $factorConversion : 1.0;

        // Conversión a unidades SI
        $diagSi = $lecturaDiagnosticoCruda * $factor;
        $l1Si = $l1Cruda * $factor;
        $l2Si = $l2Cruda * $factor;
        $l3Si = $l3Cruda * $factor;

        $errorInicial = $diagSi - $valorCertificadoMrc;

        // Lectura promedio Lp (estrictamente sobre n = 3)
        $lp = ($l1Si + $l2Si + $l3Si) / 3.0;
        $errorPromedio = $lp - $valorCertificadoMrc;

        // Desviación estándar muestral (n - 1 = 2)
        $varianza = (
            (($l1Si - $lp) ** 2)
            + (($l2Si - $lp) ** 2)
            + (($l3Si - $lp) ** 2)
        ) / 2.0;
        $stdDev = sqrt($varianza);

        // Fuente 1: Incertidumbre típica del MRC (Distribución Normal)
        $kMrcSafe = $factorKMrc > 0 ? $factorKMrc : 2.0;
        $uMrc = $incertidumbreExpandidaMrc / $kMrcSafe;

        // Fuente 2: Incertidumbre típica por repetibilidad (Tipo A, n = 3)
        $fStudent = $usarFactorStudent ? 1.32 : 1.0;
        $uRep = ($fStudent * $stdDev) / sqrt(3.0);

        // Fuente 3: Incertidumbre típica por resolución del instrumento (Distribución Rectangular)
        $resSi = $resolucionEquipo * $factor;
        $uRes = $resSi / sqrt(12.0); // equivalente a Res_SI / (2 * sqrt(3))

        // Incertidumbre estándar combinada uc (ci = 1 para las 3 fuentes)
        $ucSquared = ($uMrc ** 2) + ($uRep ** 2) + ($uRes ** 2);
        $uc = sqrt($ucSquared);

        // Porcentajes de contribución estrictamente normalizados contra su propio uc^2
        if ($ucSquared > 0.0) {
            $contribMrc = round((($uMrc ** 2) / $ucSquared) * 100.0, 2);
            $contribRep = round((($uRep ** 2) / $ucSquared) * 100.0, 2);
            $contribRes = round((($uRes ** 2) / $ucSquared) * 100.0, 2);

            // Ajuste de residuo de redondeo (±0.01) en la fuente dominante para suma exacta 100.00%
            $residual = round(100.0 - ($contribMrc + $contribRep + $contribRes), 2);
            if ($residual !== 0.0) {
                if ($contribMrc >= $contribRep && $contribMrc >= $contribRes) {
                    $contribMrc = round($contribMrc + $residual, 2);
                } elseif ($contribRep >= $contribMrc && $contribRep >= $contribRes) {
                    $contribRep = round($contribRep + $residual, 2);
                } else {
                    $contribRes = round($contribRes + $residual, 2);
                }
            }
        } else {
            $contribMrc = 0.0;
            $contribRep = 0.0;
            $contribRes = 0.0;
        }

        $sumaContrib = round($contribMrc + $contribRep + $contribRes, 2);

        // Incertidumbre expandida U = k * uc
        $uExpandida = $factorKFinal * $uc;

        // Decimales normativos derivados de la resolución (Chk_Decimal)
        $decimalesSugeridos = $resolucionEquipo > 0
            ? max(0, (int) -floor(log10($resolucionEquipo)))
            : 0;

        return [
            'lectura_diagnostico_si' => $diagSi,
            'error_inicial' => $errorInicial,
            'l1_si' => $l1Si,
            'l2_si' => $l2Si,
            'l3_si' => $l3Si,
            'lectura_promedio_lp' => $lp,
            'error_promedio' => $errorPromedio,
            'desviacion_estandar' => $stdDev,
            'u_mrc' => $uMrc,
            'u_repetibilidad' => $uRep,
            'u_resolucion' => $uRes,
            'contribucion_mrc_pct' => round($contribMrc, 2),
            'contribucion_rep_pct' => round($contribRep, 2),
            'contribucion_res_pct' => round($contribRes, 2),
            'suma_contribucion_pct' => round($sumaContrib, 2),
            'incertidumbre_combinada_uc' => $uc,
            'factor_k' => $factorKFinal,
            'incertidumbre_expandida_u' => $uExpandida,
            'decimales_sugeridos' => $decimalesSugeridos,
        ];
    }

    /**
     * Aplica el cálculo GUM y asigna todos los atributos calculados a un modelo MedicionCanal.
     */
    public function hydrateMedicion(
        MedicionCanal $medicion,
        EquipoSensorConfig $sensor,
        MrcComponente $mrc
    ): MedicionCanal {
        $result = $this->calculate(
            lecturaDiagnosticoCruda: (float) $medicion->lectura_diagnostico_cruda,
            l1Cruda: (float) $medicion->l1_cruda,
            l2Cruda: (float) $medicion->l2_cruda,
            l3Cruda: (float) $medicion->l3_cruda,
            valorCertificadoMrc: (float) $mrc->valor_certificado,
            incertidumbreExpandidaMrc: (float) $mrc->incertidumbre_expandida,
            factorKMrc: (float) ($mrc->factor_k ?: 2.0),
            resolucionEquipo: (float) $sensor->resolucion,
            tieneConversionLel: (bool) $sensor->tiene_conversion_lel,
            factorConversion: (float) $sensor->factor_conversion,
            usarFactorStudent: (bool) $sensor->usar_factor_student,
        );

        $medicion->fill([
            'lectura_diagnostico_si' => $result['lectura_diagnostico_si'],
            'error_inicial' => $result['error_inicial'],
            'l1_si' => $result['l1_si'],
            'l2_si' => $result['l2_si'],
            'l3_si' => $result['l3_si'],
            'lectura_promedio_lp' => $result['lectura_promedio_lp'],
            'error_promedio' => $result['error_promedio'],
            'u_mrc' => $result['u_mrc'],
            'u_repetibilidad' => $result['u_repetibilidad'],
            'u_resolucion' => $result['u_resolucion'],
            'contribucion_mrc_pct' => $result['contribucion_mrc_pct'],
            'contribucion_rep_pct' => $result['contribucion_rep_pct'],
            'contribucion_res_pct' => $result['contribucion_res_pct'],
            'incertidumbre_combinada_uc' => $result['incertidumbre_combinada_uc'],
            'factor_k' => $result['factor_k'],
            'incertidumbre_expandida_u' => $result['incertidumbre_expandida_u'],
        ]);

        return $medicion;
    }
}
