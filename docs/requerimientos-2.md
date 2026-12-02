```python
import openpyxl
import pandas as pd

filepath = "26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx"
wb_f = openpyxl.load_workbook(filepath, data_only=False)
wb_v = openpyxl.load_workbook(filepath, data_only=True)

ws_f = wb_f['5_DatosC']
ws_v = wb_v['5_DatosC']

print("=== DETALLE COMPLETO DE 5_DatosC (Fórmulas vs Valores) ===")
for r in range(8, 72):
    row_items = []
    for c in range(1, 26):
        f = ws_f.cell(r, c).value
        v = ws_v.cell(r, c).value
        if f is not None or v is not None:
            coord = ws_f.cell(r, c).coordinate
            if isinstance(f, str) and f.startswith('='):
                row_items.append(f"{coord}: {f} => {v}")
            else:
                row_items.append(f"{coord}: {v}")
    if row_items:
        print(f"Row {r:02d}: " + " | ".join(row_items))


```

```text
=== DETALLE COMPLETO DE 5_DatosC (Fórmulas vs Valores) ===
Row 08: B8: ESPECIFICACIONES GAS PATRÓN | F8: ÍTEM | H8: REGISTROS Y MEDICIONES DURANTE CALIBRACIÓN
Row 09: A9: Sensor | B9: Unidades | C9: Valor
certificado | D9: ±U | E9: k | F9: Resolución | G9: Decimales | H9: L1 EX | I9: L2 EX | J9: L3  EX | K9: L1 | L9: L2 | M9: L3 | N9: L1EXC | O9: L2EXC | P9: L3EXC | Q9: L1r | R9: L2r | S9: L3r | T9: Chk_Decimal1 | U9: Chk_Decimal2 | V9: Chk_decimal3 | W9: Lp 
(Lectura
 promedio) | X9: Error
Promedio | Y9: ±U (k=2)
Row 10: A10: ='2_Chk'!D19 => EX %VOL | B10: ='3_Diag'!E19 => cmol·mol⁻¹ | C10: ='3_Diag'!F19 => 2.53 | D10: ='3_Diag'!G19 => 0.05 | E10: 2.0 | F10: ='2_Chk'!E19 => 1 | G10: 3.0 | H10: 52.0 | I10: 53.0 | J10: 52.0 | K10: *** | L10: *** | M10: *** | N10: =(H10*2.516)/50.36 => 2.597934869 | O10: =(I10*2.516)/50.36 => 2.647895155 | P10: =(J10*2.516)/50.36 => 2.597934869 | Q10: =FIXED(N10,$G10) => 2.598 | R10: =FIXED(O10,$G10) => 2.648 | S10: =FIXED(P10,$G10) => 2.598 | T10: =N10-Q10 => -6.513105639e-05 | U10: =O10-R10 => -0.0001048451152 | V10: =P10-S10 => -6.513105639e-05 | W10: =AVERAGE(N10:P11) => 2.614588298 | X10: =AVERAGE(N10:P10)-C10 => 0.08458829759 | Y10: =F30 => 0.07256899543
Row 11: A11: ='2_Chk'!D20 => O₂ | B11: ='3_Diag'!E20 => cmol·mol⁻¹ | C11: ='3_Diag'!F20 => 18.17 | D11: ='3_Diag'!G20 => 0.36 | E11: 2.0 | F11: ='2_Chk'!E20 => 0.1 | G11: =IF(F11=1,0,(IF(F11=0.1,1,(IF(F11=0.01,2,"revisar"))))) => 1 | H11: *** | I11: *** | J11: *** | K11: 18.0 | L11: 18.1 | M11: 18.1 | N11: *** | O11: *** | P11: *** | Q11: =FIXED(K11,$G11) => 18.0 | R11: =FIXED(L11,$G11) => 18.1 | S11: =FIXED(M11,$G11) => 18.1 | T11: =K11-Q11 => 0 | U11: =L11-R11 => 0 | V11: =M11-S11 => 0 | W11: =AVERAGE(K11:M11) => 18.06666667 | X11: =AVERAGE(K11:M11)-C11 => -0.1033333333 | Y11: =F38 => 0.3706450833
Row 12: A12: ='2_Chk'!D21 => H₂S | B12: ='3_Diag'!E21 => µmol·mol⁻¹ | C12: ='3_Diag'!F21 => 27.24 | D12: ='3_Diag'!G21 => 0.54 | E12: 2.0 | F12: ='2_Chk'!E21 => 1 | G12: =IF(F12=1,0,(IF(F12=0.1,1,(IF(F12=0.01,2,"revisar"))))) => 0 | H12: *** | I12: *** | J12: *** | K12: 26.0 | L12: 28.0 | M12: 27.0 | N12: *** | O12: *** | P12: *** | Q12: =FIXED(K12,$G12) => 26 | R12: =FIXED(L12,$G12) => 28 | S12: =FIXED(M12,$G12) => 27 | T12: =K12-Q12 => 0 | U12: =L12-R12 => 0 | V12: =M12-S12 => 0 | W12: =AVERAGE(K12:M12) => 27 | X12: =AVERAGE(K12:M12)-C12 => -0.24 | Y12: =F46 => 1.399380815
Row 13: A13: ='2_Chk'!D22 => CO | B13: ='3_Diag'!E22 => µmol·mol⁻¹ | C13: ='3_Diag'!F22 => 104.1 | D13: ='3_Diag'!G22 => 2 | E13: 2.0 | F13: ='2_Chk'!E22 => 1 | G13: =IF(F13=1,0,(IF(F13=0.1,1,(IF(F13=0.01,2,"revisar"))))) => 0 | H13: *** | I13: *** | J13: *** | K13: 104.0 | L13: 103.0 | M13: 105.0 | N13: *** | O13: *** | P13: *** | Q13: =FIXED(K13,$G13) => 104 | R13: =FIXED(L13,$G13) => 103 | S13: =FIXED(M13,$G13) => 105 | T13: =K13-Q13 => 0 | U13: =L13-R13 => 0 | V13: =M13-S13 => 0 | W13: =AVERAGE(K13:M13) => 104 | X13: =AVERAGE(K13:M13)-C13 => -0.1 | Y13: =F54 => 2.380476143
Row 14: A14: ='2_Chk'!D23 => EX %VOL | B14: ='3_Diag'!E23 => cmol·mol⁻¹ | C14: ='3_Diag'!F23 => 99.9 | D14: ='3_Diag'!G23 => 2 | E14: 2.0 | F14: 1.0 | G14: =IF(F14=1,0,(IF(F14=0.1,1,(IF(F14=0.01,2,"revisar"))))) => 0 | H14: *** | I14: *** | J14: *** | K14: 99.0 | L14: 100.0 | M14: 100.0 | N14: *** | O14: *** | P14: *** | Q14: =FIXED(K14,$G14) => 99 | R14: =FIXED(L14,$G14) => 100 | S14: =FIXED(M14,$G14) => 100 | T14: =K14-Q14 => 0 | U14: =L14-R14 => 0 | V14: =M14-S14 => 0 | W14: =AVERAGE(K14:M14) => 99.66666667 | X14: =AVERAGE(K14:M14)-C14 => -0.2333333333 | Y14: =F61 => 1.092906421
Row 15: A15: ='2_Chk'!D24 => EX ppm | B15: ='3_Diag'!E24 => µmol·mol⁻¹ | C15: ='3_Diag'!F24 => 792 | D15: ='3_Diag'!G24 => 2 | E15: 2.0 | F15: 1.0 | G15: =IF(F15=1,0,(IF(F15=0.1,1,(IF(F15=0.01,2,"revisar"))))) => 0 | H15: *** | I15: *** | J15: *** | K15: 792.0 | L15: 793.0 | M15: 790.0 | N15: *** | O15: *** | P15: *** | Q15: =FIXED(K15,$G15) => 792 | R15: =FIXED(L15,$G15) => 793 | S15: =FIXED(M15,$G15) => 790 | T15: =K15-Q15 => 0 | U15: =L15-R15 => 0 | V15: =M15-S15 => 0 | W15: =AVERAGE(K15:M15) => 791.6666667 | X15: =AVERAGE(K15:M15)-C15 => -0.3333333333 | Y15: =F70 => 1.364225462
Row 17: A17: Condiciones ambientales finales | F17: Responsable: | G17: Luis A. Chávez Almazán - Técnico en Calibración
Row 18: A18: Temperatura | B18: 17.9 | C18: °C
Row 19: A19: Humedad | B19: 59.4 | C19: % | F19: Supervisor | G19: A.S.O.
Row 20: A20: Presión atmosférica | B20: 785.0 | C20: hPa
Row 21: F21: Revisa, confirma y Autoriza: | G21: Miguel Barrera - Gerente Técnico
Row 24: A24: =CONCATENATE("Magnitud: ",A10,"   Unidades:",B10) => Magnitud: EX %VOL   Unidades:cmol·mol⁻¹ | H24: Contribución
Row 25: A25: Fuente
 incertidumbre | B25: Valor
estimado | C25: Incertidumbre
típica (ui) | D25: Distribución  | E25: ci | F25: ci*ui | H25: %
Row 26: A26: MRC | B26: =C10 => 2.53 | C26: =D10/E10 => 0.025 | D26: normal | E26: 1.0 | F26: =C26*E26 => 0.025 | H26: =100*F26^2/F$29^2 => 47.47202812
Row 27: A27: Lectura promedio (Lp) | B27: =AVERAGE(N10:P10) => 2.614588298 | C27: =1.32*STDEV(N10:P10)/SQRT(3) => 0.02198252581 | D27: t  | E27: 1.0 | F27: =C27*E27 => 0.02198252581 | H27: =100*F27^2/F$29^2 => 36.7039625
Row 28: A28: Resolución (Res) | B28: 0.05 | C28: =B28/SQRT(12) => 0.01443375673 | D28: rectangular | E28: 1.0 | F28: =C28*E28 => 0.01443375673 | H28: =100*F28^2/F$29^2 => 15.82400937
Row 29: C29: Incertidumbre combinada: | F29: =SQRT(SUMSQ(F26:F28)) => 0.03628449772 | H29: Suma %: | I29: =SUM(H26:I28) => 100
Row 30: C30: Incertidumbre expandida (k=2): | F30: =2*F29 => 0.07256899543
Row 32: A32: =CONCATENATE("Magnitud: ",A11,"   Unidades:",B11) => Magnitud: O₂   Unidades:cmol·mol⁻¹ | H32: Contribución
Row 33: A33: Fuente
 incertidumbre | B33: Valor
estimado | C33: Incertidumbre
típica (ui) | D33: Distribución  | E33: ci | F33: ci*ui | H33: %
Row 34: A34: MRC | B34: =C11 => 18.17 | C34: =D11/E11 => 0.18 | D34: =D26 => normal | E34: 1.0 | F34: =C34*E34 => 0.18 | H34: =100*F34^2/F$37^2 => 94.33840181
Row 35: A35: Lectura promedio (Lp) | B35: =AVERAGE(K11:M11) => 18.06666667 | C35: =STDEVA(K11:M11)/SQRT(3) => 0.03333333333 | D35: =D27 => t  | E35: 1.0 | F35: =C35*E35 => 0.03333333333 | H35: =100*F35^2/F$37^2 => 3.235198965
Row 36: A36: Resolución (Res) | B36: =F11 => 0.1 | C36: =B36/SQRT(12) => 0.02886751346 | D36: =D28 => rectangular | E36: 1.0 | F36: =C36*E36 => 0.02886751346 | H36: =100*F36^2/F$37^2 => 2.426399224
Row 37: C37: Incertidumbre combinada: | F37: =SQRT(SUMSQ(F34:F36)) => 0.1853225417 | H37: Suma %: | I37: =SUM(H34:I36) => 100
Row 38: C38: Incertidumbre expandida (k=2): | F38: =2*F37 => 0.3706450833
Row 40: A40: =CONCATENATE("Magnitud: ",A12,"   Unidades:",B12) => Magnitud: H₂S   Unidades:µmol·mol⁻¹ | H40: Contribución
Row 41: A41: Fuente
 incertidumbre | B41: Valor
estimado | C41: Incertidumbre
típica (ui) | D41: Distribución  | E41: ci | F41: ci*ui | H41: %
Row 42: A42: MRC | B42: =C12 => 27.24 | C42: =D12/E12 => 0.27 | D42: =D34 => normal | E42: 1.0 | F42: =C42*E42 => 0.27 | H42: =100*F42^2/F$45^2 => 14.89071968
Row 43: A43: Lectura promedio (Lp) | B43: =AVERAGE(K12:M12) => 27 | C43: =STDEVA(K12:M12)/SQRT(3) => 0.5773502692 | D43: =D35 => t  | E43: 1.0 | F43: =C43*E43 => 0.5773502692 | H43: =100*F43^2/F$45^2 => 68.08742425
Row 44: A44: Resolución (Res) | B44: =F12 => 1 | C44: =B44/SQRT(12) => 0.2886751346 | D44: =D36 => rectangular | E44: 1.0 | F44: =C44*E44 => 0.2886751346 | H44: =100*F44^2/F$45^2 => 17.02185606
Row 45: C45: Incertidumbre combinada: | F45: =SQRT(SUMSQ(F42:F44)) => 0.6996904077 | H45: Suma %: | I45: =SUM(H42:I44) => 100
Row 46: C46: Incertidumbre expandida (k=2): | F46: =2*F45 => 1.399380815
Row 48: A48: =CONCATENATE("Magnitud: ",A13,"   Unidades:",B13) => Magnitud: CO   Unidades:µmol·mol⁻¹ | H48: Contribución
Row 49: A49: Fuente
 incertidumbre | B49: Valor
estimado | C49: Incertidumbre
típica (ui) | D49: Distribución  | E49: ci | F49: ci*ui | H49: %
Row 50: A50: MRC | B50: =C13 => 104.1 | C50: =D13/E13 => 1 | D50: =D42 => normal | E50: 1.0 | F50: =C50*E50 => 1 | H50: =100*F50^2/F$53^2 => 70.58823529
Row 51: A51: Lectura promedio (Lp) | B51: =AVERAGE(K13:M13) => 104 | C51: =STDEVA(K13:M13)/SQRT(3) => 0.5773502692 | D51: =D43 => t  | E51: 1.0 | F51: =C51*E51 => 0.5773502692 | H51: =100*F51^2/F$53^2 => 23.52941176
Row 52: A52: Resolución (Res) | B52: =F13 => 1 | C52: =B52/SQRT(12) => 0.2886751346 | D52: =D44 => rectangular | E52: 1.0 | F52: =C52*E52 => 0.2886751346 | H52: =100*F52^2/F$53^2 => 5.882352941
Row 53: C53: Incertidumbre combinada: | F53: =SQRT(SUMSQ(F50:F52)) => 1.190238071 | H53: Suma %: | I53: =SUM(H50:I52) => 100
Row 54: C54: Incertidumbre expandida (k=2): | F54: =2*F53 => 2.380476143
Row 56: A56: =CONCATENATE("Magnitud: ",A14) => Magnitud: EX %VOL | H56: Contribución
Row 57: A57: Fuente
 incertidumbre | B57: Valor
estimado | C57: Incertidumbre
típica (ui) | D57: Distribución 
de probabilidad | E57: ci | F57: ci*ui | H57: %
Row 58: A58: MRC | B58: =C14 => 99.9 | C58: =D14/E14 => 1 | D58: normal | E58: 1.0 | F58: =C58*E58 => 1 | H58: =100*F58^2/F$53^2 => 70.58823529
Row 59: A59: Lectura promedio (Lp) | B59: =AVERAGE(K14:M14) => 99.66666667 | C59: =STDEVA(K14:M14)/SQRT(3) => 0.3333333333 | D59: normal | E59: 1.0 | F59: =C59*E59 => 0.3333333333 | H59: =100*F59^2/F$53^2 => 7.843137255
Row 60: A60: Resolución (Res) | B60: =F14 => 1 | C60: =B60/SQRT(12) => 0.2886751346 | D60: rectangular | E60: 1.0 | F60: =C60*E60 => 0.2886751346 | H60: =100*F60^2/F$53^2 => 5.882352941
Row 61: C61: Incertidumbre combinada: | F61: =SQRT(SUMSQ(F58:F60)) => 1.092906421 | H61: Suma %: | I61: =SUM(H58:I60) => 84.31372549
Row 62: C62: Incertidumbre expandida (k=2): | F62: =2*F61 => 2.185812841
Row 65: A65: =CONCATENATE("Magnitud: ",A15) => Magnitud: EX ppm | H65: Contribución
Row 66: A66: Fuente
 incertidumbre | B66: Valor
estimado | C66: Incertidumbre
típica (ui) | D66: Distribución 
de probabilidad | E66: ci | F66: ci*ui | H66: %
Row 67: A67: MRC | B67: =C15 => 792 | C67: =D15/E15 => 1 | D67: normal | E67: 1.0 | F67: =C67*E67 => 1 | H67: =100*F67^2/F$53^2 => 70.58823529
Row 68: A68: Lectura promedio (Lp) | B68: =AVERAGE(K15:M15) => 791.6666667 | C68: =STDEVA(K15:M15)/SQRT(3) => 0.8819171037 | D68: normal | E68: 1.0 | F68: =C68*E68 => 0.8819171037 | H68: =100*F68^2/F$53^2 => 54.90196078
Row 69: A69: Resolución (Res) | B69: =F15 => 1 | C69: =B69/SQRT(12) => 0.2886751346 | D69: rectangular | E69: 1.0 | F69: =C69*E69 => 0.2886751346 | H69: =100*F69^2/F$53^2 => 5.882352941
Row 70: C70: Incertidumbre combinada: | F70: =SQRT(SUMSQ(F67:F69)) => 1.364225462 | H70: Suma %: | I70: =SUM(H67:I69) => 131.372549
Row 71: C71: Incertidumbre expandida (k=2): | F71: =2*F70 => 2.728450924


```

```python
import openpyxl

filepath = "26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx"
wb_f = openpyxl.load_workbook(filepath, data_only=False)
wb_v = openpyxl.load_workbook(filepath, data_only=True)

ws_f = wb_f['5_DatosC']
ws_v = wb_v['5_DatosC']

lines = []
for r in range(8, 72):
    row_items = []
    for c in range(1, 26):
        f = ws_f.cell(r, c).value
        v = ws_v.cell(r, c).value
        if f is not None or v is not None:
            coord = ws_f.cell(r, c).coordinate
            if isinstance(f, str) and f.startswith('='):
                row_items.append(f"{coord}: {f} => {v}")
            else:
                row_items.append(f"{coord}: {v}")
    if row_items:
        lines.append(f"Row {r:02d}: " + " | ".join(row_items))

print("\n".join(lines))


```

```text
Row 08: B8: ESPECIFICACIONES GAS PATRÓN | F8: ÍTEM | H8: REGISTROS Y MEDICIONES DURANTE CALIBRACIÓN
Row 09: A9: Sensor | B9: Unidades | C9: Valor
certificado | D9: ±U | E9: k | F9: Resolución | G9: Decimales | H9: L1 EX | I9: L2 EX | J9: L3  EX | K9: L1 | L9: L2 | M9: L3 | N9: L1EXC | O9: L2EXC | P9: L3EXC | Q9: L1r | R9: L2r | S9: L3r | T9: Chk_Decimal1 | U9: Chk_Decimal2 | V9: Chk_decimal3 | W9: Lp 
(Lectura
 promedio) | X9: Error
Promedio | Y9: ±U (k=2)
Row 10: A10: ='2_Chk'!D19 => EX %VOL | B10: ='3_Diag'!E19 => cmol·mol⁻¹ | C10: ='3_Diag'!F19 => 2.53 | D10: ='3_Diag'!G19 => 0.05 | E10: 2.0 | F10: ='2_Chk'!E19 => 1 | G10: 3.0 | H10: 52.0 | I10: 53.0 | J10: 52.0 | K10: *** | L10: *** | M10: *** | N10: =(H10*2.516)/50.36 => 2.597934869 | O10: =(I10*2.516)/50.36 => 2.647895155 | P10: =(J10*2.516)/50.36 => 2.597934869 | Q10: =FIXED(N10,$G10) => 2.598 | R10: =FIXED(O10,$G10) => 2.648 | S10: =FIXED(P10,$G10) => 2.598 | T10: =N10-Q10 => -6.513105639e-05 | U10: =O10-R10 => -0.0001048451152 | V10: =P10-S10 => -6.513105639e-05 | W10: =AVERAGE(N10:P11) => 2.614588298 | X10: =AVERAGE(N10:P10)-C10 => 0.08458829759 | Y10: =F30 => 0.07256899543
Row 11: A11: ='2_Chk'!D20 => O₂ | B11: ='3_Diag'!E20 => cmol·mol⁻¹ | C11: ='3_Diag'!F20 => 18.17 | D11: ='3_Diag'!G20 => 0.36 | E11: 2.0 | F11: ='2_Chk'!E20 => 0.1 | G11: =IF(F11=1,0,(IF(F11=0.1,1,(IF(F11=0.01,2,"revisar"))))) => 1 | H11: *** | I11: *** | J11: *** | K11: 18.0 | L11: 18.1 | M11: 18.1 | N11: *** | O11: *** | P11: *** | Q11: =FIXED(K11,$G11) => 18.0 | R11: =FIXED(L11,$G11) => 18.1 | S11: =FIXED(M11,$G11) => 18.1 | T11: =K11-Q11 => 0 | U11: =L11-R11 => 0 | V11: =M11-S11 => 0 | W11: =AVERAGE(K11:M11) => 18.06666667 | X11: =AVERAGE(K11:M11)-C11 => -0.1033333333 | Y11: =F38 => 0.3706450833
Row 12: A12: ='2_Chk'!D21 => H₂S | B12: ='3_Diag'!E21 => µmol·mol⁻¹ | C12: ='3_Diag'!F21 => 27.24 | D12: ='3_Diag'!G21 => 0.54 | E12: 2.0 | F12: ='2_Chk'!E21 => 1 | G12: =IF(F12=1,0,(IF(F12=0.1,1,(IF(F12=0.01,2,"revisar"))))) => 0 | H12: *** | I12: *** | J12: *** | K12: 26.0 | L12: 28.0 | M12: 27.0 | N12: *** | O12: *** | P12: *** | Q12: =FIXED(K12,$G12) => 26 | R12: =FIXED(L12,$G12) => 28 | S12: =FIXED(M12,$G12) => 27 | T12: =K12-Q12 => 0 | U12: =L12-R12 => 0 | V12: =M12-S12 => 0 | W12: =AVERAGE(K12:M12) => 27 | X12: =AVERAGE(K12:M12)-C12 => -0.24 | Y12: =F46 => 1.399380815
Row 13: A13: ='2_Chk'!D22 => CO | B13: ='3_Diag'!E22 => µmol·mol⁻¹ | C13: ='3_Diag'!F22 => 104.1 | D13: ='3_Diag'!G22 => 2 | E13: 2.0 | F13: ='2_Chk'!E22 => 1 | G13: =IF(F13=1,0,(IF(F13=0.1,1,(IF(F13=0.01,2,"revisar"))))) => 0 | H13: *** | I13: *** | J13: *** | K13: 104.0 | L13: 103.0 | M13: 105.0 | N13: *** | O13: *** | P13: *** | Q13: =FIXED(K13,$G13) => 104 | R13: =FIXED(L13,$G13) => 103 | S13: =FIXED(M13,$G13) => 105 | T13: =K13-Q13 => 0 | U13: =L13-R13 => 0 | V13: =M13-S13 => 0 | W13: =AVERAGE(K13:M13) => 104 | X13: =AVERAGE(K13:M13)-C13 => -0.1 | Y13: =F54 => 2.380476143
Row 14: A14: ='2_Chk'!D23 => EX %VOL | B14: ='3_Diag'!E23 => cmol·mol⁻¹ | C14: ='3_Diag'!F23 => 99.9 | D14: ='3_Diag'!G23 => 2 | E14: 2.0 | F14: 1.0 | G14: =IF(F14=1,0,(IF(F14=0.1,1,(IF(F14=0.01,2,"revisar"))))) => 0 | H14: *** | I14: *** | J14: *** | K14: 99.0 | L14: 100.0 | M14: 100.0 | N14: *** | O14: *** | P14: *** | Q14: =FIXED(K14,$G14) => 99 | R14: =FIXED(L14,$G14) => 100 | S14: =FIXED(M14,$G14) => 100 | T14: =K14-Q14 => 0 | U14: =L14-R14 => 0 | V14: =M14-S14 => 0 | W14: =AVERAGE(K14:M14) => 99.66666667 | X14: =AVERAGE(K14:M14)-C14 => -0.2333333333 | Y14: =F61 => 1.092906421
Row 15: A15: ='2_Chk'!D24 => EX ppm | B15: ='3_Diag'!E24 => µmol·mol⁻¹ | C15: ='3_Diag'!F24 => 792 | D15: ='3_Diag'!G24 => 2 | E15: 2.0 | F15: 1.0 | G15: =IF(F15=1,0,(IF(F15=0.1,1,(IF(F15=0.01,2,"revisar"))))) => 0 | H15: *** | I15: *** | J15: *** | K15: 792.0 | L15: 793.0 | M15: 790.0 | N15: *** | O15: *** | P15: *** | Q15: =FIXED(K15,$G15) => 792 | R15: =FIXED(L15,$G15) => 793 | S15: =FIXED(M15,$G15) => 790 | T15: =K15-Q15 => 0 | U15: =L15-R15 => 0 | V15: =M15-S15 => 0 | W15: =AVERAGE(K15:M15) => 791.6666667 | X15: =AVERAGE(K15:M15)-C15 => -0.3333333333 | Y15: =F70 => 1.364225462
Row 17: A17: Condiciones ambientales finales | F17: Responsable: | G17: Luis A. Chávez Almazán - Técnico en Calibración
Row 18: A18: Temperatura | B18: 17.9 | C18: °C
Row 19: A19: Humedad | B19: 59.4 | C19: % | F19: Supervisor | G19: A.S.O.
Row 20: A20: Presión atmosférica | B20: 785.0 | C20: hPa
Row 21: F21: Revisa, confirma y Autoriza: | G21: Miguel Barrera - Gerente Técnico
Row 24: A24: =CONCATENATE("Magnitud: ",A10,"   Unidades:",B10) => Magnitud: EX %VOL   Unidades:cmol·mol⁻¹ | H24: Contribución
Row 25: A25: Fuente
 incertidumbre | B25: Valor
estimado | C25: Incertidumbre
típica (ui) | D25: Distribución  | E25: ci | F25: ci*ui | H25: %
Row 26: A26: MRC | B26: =C10 => 2.53 | C26: =D10/E10 => 0.025 | D26: normal | E26: 1.0 | F26: =C26*E26 => 0.025 | H26: =100*F26^2/F$29^2 => 47.47202812
Row 27: A27: Lectura promedio (Lp) | B27: =AVERAGE(N10:P10) => 2.614588298 | C27: =1.32*STDEV(N10:P10)/SQRT(3) => 0.02198252581 | D27: t  | E27: 1.0 | F27: =C27*E27 => 0.02198252581 | H27: =100*F27^2/F$29^2 => 36.7039625
Row 28: A28: Resolución (Res) | B28: 0.05 | C28: =B28/SQRT(12) => 0.01443375673 | D28: rectangular | E28: 1.0 | F28: =C28*E28 => 0.01443375673 | H28: =100*F28^2/F$29^2 => 15.82400937
Row 29: C29: Incertidumbre combinada: | F29: =SQRT(SUMSQ(F26:F28)) => 0.03628449772 | H29: Suma %: | I29: =SUM(H26:I28) => 100
Row 30: C30: Incertidumbre expandida (k=2): | F30: =2*F29 => 0.07256899543
Row 32: A32: =CONCATENATE("Magnitud: ",A11,"   Unidades:",B11) => Magnitud: O₂   Unidades:cmol·mol⁻¹ | H32: Contribución
Row 33: A33: Fuente
 incertidumbre | B33: Valor
estimado | C33: Incertidumbre
típica (ui) | D33: Distribución  | E33: ci | F33: ci*ui | H33: %
Row 34: A34: MRC | B34: =C11 => 18.17 | C34: =D11/E11 => 0.18 | D34: =D26 => normal | E34: 1.0 | F34: =C34*E34 => 0.18 | H34: =100*F34^2/F$37^2 => 94.33840181
Row 35: A35: Lectura promedio (Lp) | B35: =AVERAGE(K11:M11) => 18.06666667 | C35: =STDEVA(K11:M11)/SQRT(3) => 0.03333333333 | D35: =D27 => t  | E35: 1.0 | F35: =C35*E35 => 0.03333333333 | H35: =100*F35^2/F$37^2 => 3.235198965
Row 36: A36: Resolución (Res) | B36: =F11 => 0.1 | C36: =B36/SQRT(12) => 0.02886751346 | D36: =D28 => rectangular | E36: 1.0 | F36: =C36*E36 => 0.02886751346 | H36: =100*F36^2/F$37^2 => 2.426399224
Row 37: C37: Incertidumbre combinada: | F37: =SQRT(SUMSQ(F34:F36)) => 0.1853225417 | H37: Suma %: | I37: =SUM(H34:I36) => 100
Row 38: C38: Incertidumbre expandida (k=2): | F38: =2*F37 => 0.3706450833
Row 40: A40: =CONCATENATE("Magnitud: ",A12,"   Unidades:",B12) => Magnitud: H₂S   Unidades:µmol·mol⁻¹ | H40: Contribución
Row 41: A41: Fuente
 incertidumbre | B41: Valor
estimado | C41: Incertidumbre
típica (ui) | D41: Distribución  | E41: ci | F41: ci*ui | H41: %
Row 42: A42: MRC | B42: =C12 => 27.24 | C42: =D12/E12 => 0.27 | D42: =D34 => normal | E42: 1.0 | F42: =C42*E42 => 0.27 | H42: =100*F42^2/F$45^2 => 14.89071968
Row 43: A43: Lectura promedio (Lp) | B43: =AVERAGE(K12:M12) => 27 | C43: =STDEVA(K12:M12)/SQRT(3) => 0.5773502692 | D43: =D35 => t  | E43: 1.0 | F43: =C43*E43 => 0.5773502692 | H43: =100*F43^2/F$45^2 => 68.08742425
Row 44: A44: Resolución (Res) | B44: =F12 => 1 | C44: =B44/SQRT(12) => 0.2886751346 | D44: =D36 => rectangular | E44: 1.0 | F44: =C44*E44 => 0.2886751346 | H44: =100*F44^2/F$45^2 => 17.02185606
Row 45: C45: Incertidumbre combinada: | F45: =SQRT(SUMSQ(F42:F44)) => 0.6996904077 | H45: Suma %: | I45: =SUM(H42:I44) => 100
Row 46: C46: Incertidumbre expandida (k=2): | F46: =2*F45 => 1.399380815
Row 48: A48: =CONCATENATE("Magnitud: ",A13,"   Unidades:",B13) => Magnitud: CO   Unidades:µmol·mol⁻¹ | H48: Contribución
Row 49: A49: Fuente
 incertidumbre | B49: Valor
estimado | C49: Incertidumbre
típica (ui) | D49: Distribución  | E49: ci | F49: ci*ui | H49: %
Row 50: A50: MRC | B50: =C13 => 104.1 | C50: =D13/E13 => 1 | D50: =D42 => normal | E50: 1.0 | F50: =C50*E50 => 1 | H50: =100*F50^2/F$53^2 => 70.58823529
Row 51: A51: Lectura promedio (Lp) | B51: =AVERAGE(K13:M13) => 104 | C51: =STDEVA(K13:M13)/SQRT(3) => 0.5773502692 | D51: =D43 => t  | E51: 1.0 | F51: =C51*E51 => 0.5773502692 | H51: =100*F51^2/F$53^2 => 23.52941176
Row 52: A52: Resolución (Res) | B52: =F13 => 1 | C52: =B52/SQRT(12) => 0.2886751346 | D52: =D44 => rectangular | E52: 1.0 | F52: =C52*E52 => 0.2886751346 | H52: =100*F52^2/F$53^2 => 5.882352941
Row 53: C53: Incertidumbre combinada: | F53: =SQRT(SUMSQ(F50:F52)) => 1.190238071 | H53: Suma %: | I53: =SUM(H50:I52) => 100
Row 54: C54: Incertidumbre expandida (k=2): | F54: =2*F53 => 2.380476143
Row 56: A56: =CONCATENATE("Magnitud: ",A14) => Magnitud: EX %VOL | H56: Contribución
Row 57: A57: Fuente
 incertidumbre | B57: Valor
estimado | C57: Incertidumbre
típica (ui) | D57: Distribución 
de probabilidad | E57: ci | F57: ci*ui | H57: %
Row 58: A58: MRC | B58: =C14 => 99.9 | C58: =D14/E14 => 1 | D58: normal | E58: 1.0 | F58: =C58*E58 => 1 | H58: =100*F58^2/F$53^2 => 70.58823529
Row 59: A59: Lectura promedio (Lp) | B59: =AVERAGE(K14:M14) => 99.66666667 | C59: =STDEVA(K14:M14)/SQRT(3) => 0.3333333333 | D59: normal | E59: 1.0 | F59: =C59*E59 => 0.3333333333 | H59: =100*F59^2/F$53^2 => 7.843137255
Row 60: A60: Resolución (Res) | B60: =F14 => 1 | C60: =B60/SQRT(12) => 0.2886751346 | D60: rectangular | E60: 1.0 | F60: =C60*E60 => 0.2886751346 | H60: =100*F60^2/F$53^2 => 5.882352941
Row 61: C61: Incertidumbre combinada: | F61: =SQRT(SUMSQ(F58:F60)) => 1.092906421 | H61: Suma %: | I61: =SUM(H58:I60) => 84.31372549
Row 62: C62: Incertidumbre expandida (k=2): | F62: =2*F61 => 2.185812841
Row 65: A65: =CONCATENATE("Magnitud: ",A15) => Magnitud: EX ppm | H65: Contribución
Row 66: A66: Fuente
 incertidumbre | B66: Valor
estimado | C66: Incertidumbre
típica (ui) | D66: Distribución 
de probabilidad | E66: ci | F66: ci*ui | H66: %
Row 67: A67: MRC | B67: =C15 => 792 | C67: =D15/E15 => 1 | D67: normal | E67: 1.0 | F67: =C67*E67 => 1 | H67: =100*F67^2/F$53^2 => 70.58823529
Row 68: A68: Lectura promedio (Lp) | B68: =AVERAGE(K15:M15) => 791.6666667 | C68: =STDEVA(K15:M15)/SQRT(3) => 0.8819171037 | D68: normal | E68: 1.0 | F68: =C68*E68 => 0.8819171037 | H68: =100*F68^2/F$53^2 => 54.90196078
Row 69: A69: Resolución (Res) | B69: =F15 => 1 | C69: =B69/SQRT(12) => 0.2886751346 | D69: rectangular | E69: 1.0 | F69: =C69*E69 => 0.2886751346 | H69: =100*F69^2/F$53^2 => 5.882352941
Row 70: C70: Incertidumbre combinada: | F70: =SQRT(SUMSQ(F67:F69)) => 1.364225462 | H70: Suma %: | I70: =SUM(H67:I69) => 131.372549
Row 71: C71: Incertidumbre expandida (k=2): | F71: =2*F70 => 2.728450924


```

Aquí tienes la especificación técnica completa de los tres entregables solicitados para iniciar el desarrollo del sistema LIMS de **Enjoy Safety**:

1. **Auditoría y Reglas Matemáticas del Motor Metrológico (GUM + Conversión de Unidades)**
2. **Esquema Relacional SQL (PostgreSQL)**
3. **Historias de Usuario Detalladas con Criterios de Aceptación**

---

## 1. Motor Matemático Metrológico y Auditoría de Fórmulas

Al auditar la hoja `5_DatosC` del archivo Excel actual, se identificaron **4 errores de fórmulas heredadas por copiar/pegar bloques** que la aplicación web debe corregir de raíz mediante cálculo dinámico en backend.

### 1.1 Hallazgos y Correcciones Obligatorias respecto al Excel Actual

| Celda / Bloque en Excel | Error Detectado en la Hoja Actual | Corrección en el Motor Web |
| --- | --- | --- |
| **`5_DatosC!W10`** (`Lp` de EX %VOL) | La fórmula dice `=AVERAGE(N10:P11)` (incluye por error la fila 11 que está vacía/`***`, aunque Excel ignora texto, es un bug latente). | Calcular estrictamente sobre el arreglo de lecturas convertidas del propio canal: $\bar{L} = \frac{1}{n}\sum_{i=1}^{n} L_{i,\text{conv}}$. |
| **`5_DatosC!H58:H60`** (Contribución EX %VOL 99.9) | Divide entre `F$53^2` (la incertidumbre combinada del **CO**, fila 53) en lugar de `F$61^2` (su propia $u_c$), arrojando una suma de **84.31%**. | Cada presupuesto calcula su propia contribución contra su propia $u_c^2$, garantizando $\sum \% = 100.00\%$. |
| **`5_DatosC!H67:H69`** (Contribución EX ppm 792) | También divide entre `F$53^2` (CO) en lugar de `F$70^2`, arrojando una suma de **131.37%**. | Mismo ajuste: normalizar estrictamente contra su propia $u_c^2$. |
| **`5_DatosC!C27` vs `C35..C68**` | En el canal 1 (`EX %VOL`) usa factor de cobertura *t*-Student `1.32 * STDEV(N10:P10)/SQRT(3)`, mientras en los demás usa `STDEVA/SQRT(3)` sin el factor `1.32`. | Parametrizar por procedimiento (`CEM QU-012`): permitir configurar si el aporte Tipo A aplica factor de corrección $t_{p,\nu}$ para $n=3$ ($\nu=2$ grados de libertad) o desviación estándar experimental de la media $s/\sqrt{n}$. |

### 1.2 Algoritmo Exacto de Conversión de Escala (`%LEL` $\rightarrow$ `cmol·mol⁻¹`)

Cuando un sensor lee en escala relativa (ej. `%LEL` de metano/propano) y el certificado del MRC está expresado en fracción molar (`cmol·mol⁻¹` o `%VOL`):

1. **Parámetros del gas de calibración:**

* $C_{\text{MRC}}$: Valor certificado del cilindro patrón en `cmol·mol⁻¹` (ej. `2.53` o `2.516`).
* $\text{LEL}_{\text{ref}}$: Equivalencia de concentración al $100\%\text{ LEL}$ según norma aplicable (ej. ISO 10156 / IEC 60079-20-1: $5.0\%\text{ VOL}$ para $\text{CH}_4$, o relación específica del cilindro $C_{\text{LEL\_MRC}}$, en el Excel: $50.36\%\text{ LEL}$ equivalente a $2.516\text{ cmol}\cdot\text{mol}^{-1}$).

1. **Fórmula de conversión de cada lectura $L_i$:**

$$L_{i,\text{SI}} = \frac{L_{i,\text{cruda}} \times C_{\text{ref\_SI}}}{L_{\text{ref\_equipo}}}$$

*(Para sensores con lectura directa en unidades SI como $\text{O}_2$, $\text{H}_2\text{S}$ o $\text{CO}$, el factor de conversión es $1$, es decir, $L_{i,\text{SI}} = L_{i,\text{cruda}}$).*
3. **Validación de Resolución y Decimales (`Chk_Decimal`):**

* Número de decimales $d$ derivado de la resolución $\text{Res}$ del instrumento:

$$d = \max\left(0, -\lfloor \log_{10}(\text{Res}) \rfloor\right)$$

*(Para $\text{Res}=1 \rightarrow d=0$; $\text{Res}=0.1 \rightarrow d=1$; $\text{Res}=0.01 \rightarrow d=2$; si hubo conversión de escala, se conserva la resolución equivalente convertida $\text{Res}_{\text{SI}} = \text{Res} \times \text{factor}$).*

### 1.3 Presupuesto de Incertidumbre (JCGM 100:2008 / GUM)

Para cada canal calibrado con $n = 3$ repeticiones ($L_1, L_2, L_3$):

1. **Lectura Promedio ($\bar{L}_p$) y Error Promedio ($E$):**

$$\bar{L}_p = \frac{1}{n}\sum_{i=1}^{n} L_{i,\text{SI}}, \qquad E = \bar{L}_p - C_{\text{MRC}}$$

1. **Fuentes de Incertidumbre Típica ($u_i$) con coeficiente de sensibilidad $c_i = 1$:**

* **Fuente 1 — Material de Referencia Certificado ($u_{\text{MRC}}$) [Distribución Normal]:**

$$u_{\text{MRC}} = \frac{U_{\text{MRC}}}{k_{\text{MRC}}} \quad (\text{típicamente } k_{\text{MRC}} = 2)$$

* **Fuente 2 — Repetibilidad de las Lecturas ($u_{\text{rep}}$) [Tipo A]:**

$$s = \sqrt{\frac{1}{n-1}\sum_{i=1}^{n}(L_{i,\text{SI}} - \bar{L}_p)^2}, \qquad u_{\text{rep}} = \frac{f_t \cdot s}{\sqrt{n}}$$

*(Donde $f_t = 1.32$ si aplica corrección de Student para $\nu = 2$, o $f_t = 1$ según regla del método).*

* **Fuente 3 — Resolución del Detector ($u_{\text{res}}$) [Distribución Rectangular]:**

$$u_{\text{res}} = \frac{\text{Res}_{\text{SI}}}{\sqrt{12}} = \frac{\text{Res}_{\text{SI}}}{2\sqrt{3}}$$

1. **Incertidumbre Estándar Combinada ($u_c$):**

$$u_c = \sqrt{(c_1 u_{\text{MRC}})^2 + (c_2 u_{\text{rep}})^2 + (c_3 u_{\text{res}})^2}$$

1. **Porcentaje de Contribución por Fuente ($\%_j$):**

$$\%_j = 100 \times \frac{(c_j u_j)^2}{u_c^2} \quad \Longrightarrow \quad \sum_{j=1}^{3} \%_j = 100\%$$

1. **Incertidumbre Expandida ($U$):**

$$U = k \cdot u_c \quad (\text{con } k = 2 \text{ para nivel de confianza } \approx 95.45\%)$$

---

## 2. Esquema Relacional SQL (PostgreSQL)

```sql
-- Extensiones recomendadas
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- 1. CATÁLOGO DE USUARIOS Y ROLES
CREATE TABLE usuarios (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    nombre_completo VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    puesto VARCHAR(100) NOT NULL, -- Ej: Técnico en Calibración, Gerente Técnico
    rol VARCHAR(30) NOT NULL CHECK (rol IN ('RECEPCION', 'VENTAS', 'TECNICO', 'SUPERVISOR', 'GERENTE_TECNICO', 'ADMIN')),
    firma_digital_url TEXT,
    activo BOOLEAN DEFAULT TRUE,
    creado_en TIMESTAMPTZ DEFAULT NOW()
);

-- 2. CLIENTES Y CONTACTOS (Migración de BD1 y BD2)
CREATE TABLE clientes (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    numero_cliente VARCHAR(20) UNIQUE, -- Ej: '1764', nullable para clientes sin número asignado
    razon_social VARCHAR(255) NOT NULL,
    rfc VARCHAR(13),
    calle_numero VARCHAR(255),
    colonia VARCHAR(150),
    municipio_delegacion VARCHAR(150),
    estado VARCHAR(100),
    codigo_postal VARCHAR(10),
    activo BOOLEAN DEFAULT TRUE,
    creado_en TIMESTAMPTZ DEFAULT NOW()
);

CREATE TABLE contactos_cliente (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    cliente_id UUID NOT NULL REFERENCES clientes(id) ON DELETE CASCADE,
    nombre VARCHAR(150) NOT NULL,
    telefono VARCHAR(50),
    celular VARCHAR(50),
    email VARCHAR(150),
    es_principal BOOLEAN DEFAULT FALSE
);

-- 3. PADRÓN DE EQUIPOS DETECTORES Y SENSORES
CREATE TABLE equipos (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    cliente_id UUID NOT NULL REFERENCES clientes(id),
    descripcion VARCHAR(100) NOT NULL DEFAULT 'Detector multigas',
    marca VARCHAR(80) NOT NULL,   -- Ej: GMI
    modelo VARCHAR(80) NOT NULL,  -- Ej: GS700
    numero_serie VARCHAR(80) NOT NULL,
    id_interno_cliente VARCHAR(80),
    tipo_equipo VARCHAR(20) NOT NULL CHECK (tipo_equipo IN ('PORTATIL', 'FIJO')),
    UNIQUE (marca, modelo, numero_serie)
);

CREATE TABLE equipo_sensores_config (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    equipo_id UUID NOT NULL REFERENCES equipos(id) ON DELETE CASCADE,
    orden_canal SMALLINT NOT NULL, -- 1..6
    nombre_sensor VARCHAR(30) NOT NULL, -- Ej: EX %VOL, O2, H2S, CO, EX ppm
    unidad_lectura_equipo VARCHAR(20) NOT NULL, -- Ej: %LEL, %VOL, ppm
    unidad_si VARCHAR(20) NOT NULL, -- Ej: cmol·mol⁻¹, µmol·mol⁻¹
    resolucion NUMERIC(10, 4) NOT NULL,
    decimales_reporte SMALLINT NOT NULL,
    factor_conversion NUMERIC(14, 8) NOT NULL DEFAULT 1.0 -- Ej: 2.516 / 50.36
);

-- 4. CATÁLOGO DE CILINDROS MRC (Gases Patrón)
CREATE TABLE cilindros_mrc (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    marca VARCHAR(80) NOT NULL, -- Ej: LINDE
    numero_lote VARCHAR(60) NOT NULL, -- Ej: L-605162
    fecha_caducidad DATE NOT NULL,
    trazabilidad VARCHAR(100) NOT NULL DEFAULT 'CENAM',
    certificado_mrc_url TEXT,
    activo BOOLEAN DEFAULT TRUE,
    UNIQUE (marca, numero_lote)
);

CREATE TABLE mrc_componentes (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    cilindro_mrc_id UUID NOT NULL REFERENCES cilindros_mrc(id) ON DELETE CASCADE,
    gas_analito VARCHAR(30) NOT NULL, -- Ej: CH4, O2, H2S, CO
    unidad_si VARCHAR(20) NOT NULL,   -- cmol·mol⁻¹, µmol·mol⁻¹
    valor_certificado NUMERIC(14, 6) NOT NULL,
    incertidumbre_expandida NUMERIC(14, 6) NOT NULL,
    factor_k NUMERIC(4, 2) NOT NULL DEFAULT 2.00
);

-- 5. ORDEN DE SERVICIO Y FORMATO FA71.1_0 (1_App)
CREATE TABLE ordenes_servicio (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    folio_certificado VARCHAR(20) UNIQUE NOT NULL, -- Ej: '26-0477'
    cliente_id UUID NOT NULL REFERENCES clientes(id),
    contacto_id UUID NOT NULL REFERENCES contactos_cliente(id),
    equipo_id UUID NOT NULL REFERENCES equipos(id),
    estatus VARCHAR(30) NOT NULL DEFAULT 'SOLICITUD' CHECK (
        estatus IN ('SOLICITUD', 'RECEPCIONADO', 'EN_DIAGNOSTICO', 'COTIZADO', 'APROBADO_CALIBRACION', 'EN_REVISION', 'CERTIFICADO_EMITIDO', 'RECHAZADO', 'ENTREGADO')
    ),
    -- Condiciones comerciales (FA71.1_0)
    condicion_pago VARCHAR(20) NOT NULL CHECK (condicion_pago IN ('CONTADO', 'CREDITO', 'ANTICIPO')),
    -- Requisitos de medición
    magnitud_medir VARCHAR(100) DEFAULT 'Fracción de cantidad de sustancia',
    metodo_solicitado VARCHAR(150) DEFAULT 'Método de comparación directa con MRC',
    alcance_requerido VARCHAR(100),
    incertidumbre_requerida VARCHAR(100),
    -- Verificación de capacidad del laboratorio
    cap_metodo BOOLEAN NOT NULL DEFAULT TRUE,
    cap_equipo BOOLEAN NOT NULL DEFAULT TRUE,
    cap_personal BOOLEAN NOT NULL DEFAULT TRUE,
    cap_tiempo BOOLEAN NOT NULL DEFAULT TRUE,
    nueva_fecha_propuesta DATE,
    requiere_subcontratacion BOOLEAN NOT NULL DEFAULT FALSE,
    detalle_subcontratacion TEXT,
    existen_desviaciones BOOLEAN NOT NULL DEFAULT FALSE,
    detalle_desviaciones TEXT,
    metodo_apropiado BOOLEAN NOT NULL DEFAULT TRUE,
    observaciones_capacidad TEXT,
    es_capaz BOOLEAN,
    servicio_aprobado BOOLEAN,
    aprobado_por_id UUID REFERENCES usuarios(id),
    fecha_aprobacion_solicitud TIMESTAMPTZ,
    creado_en TIMESTAMPTZ DEFAULT NOW()
);

-- 6. CHECKLIST DE ENTRADA FM74.1_0 (2_Chk)
CREATE TABLE checklists_recepcion (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    orden_id UUID UNIQUE NOT NULL REFERENCES ordenes_servicio(id) ON DELETE CASCADE,
    metodo_recepcion VARCHAR(30) NOT NULL CHECK (metodo_recepcion IN ('ENTREGA_PERSONAL', 'PAQUETERIA')),
    paqueteria_nombre VARCHAR(100),
    numero_guia VARCHAR(100),
    fecha_recepcion DATE NOT NULL,
    fecha_estimada_termino DATE NOT NULL, -- Default: fecha_recepcion + 7 días
    fecha_limite_resguardo DATE NOT NULL, -- Default: fecha_recepcion + 2 años
    recibido_por_id UUID NOT NULL REFERENCES usuarios(id),
    -- Accesorios
    incluye_cargador BOOLEAN DEFAULT FALSE,
    incluye_baterias BOOLEAN DEFAULT FALSE,
    incluye_accesorios_cal BOOLEAN DEFAULT FALSE,
    incluye_certificado_anterior BOOLEAN DEFAULT FALSE,
    incluye_documentacion BOOLEAN DEFAULT FALSE,
    -- Integridad física
    calibracion_vencida BOOLEAN DEFAULT TRUE,
    tornillos_completos BOOLEAN DEFAULT TRUE,
    buen_estado_carcasa BOOLEAN DEFAULT TRUE,
    equipo_enciende BOOLEAN DEFAULT TRUE,
    buen_estado_pantalla BOOLEAN DEFAULT TRUE,
    observaciones_recepcion TEXT,
    elaborado_por_id UUID REFERENCES usuarios(id),
    aprobado_por_id UUID REFERENCES usuarios(id)
);

CREATE TABLE evidencias_fotograficas (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    checklist_id UUID NOT NULL REFERENCES checklists_recepcion(id) ON DELETE CASCADE,
    archivo_url TEXT NOT NULL,
    descripcion VARCHAR(255),
    subido_en TIMESTAMPTZ DEFAULT NOW()
);

-- 7. COTIZACIONES FA71.2_0 (4_Cot)
CREATE TABLE cotizaciones (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    orden_id UUID NOT NULL REFERENCES ordenes_servicio(id) ON DELETE CASCADE,
    numero_cotizacion VARCHAR(30) UNIQUE NOT NULL,
    fecha_emision DATE NOT NULL DEFAULT CURRENT_DATE,
    subtotal NUMERIC(12, 2) NOT NULL,
    iva NUMERIC(12, 2) NOT NULL,
    total NUMERIC(12, 2) NOT NULL,
    estatus VARCHAR(20) NOT NULL DEFAULT 'PENDIENTE' CHECK (estatus IN ('PENDIENTE', 'APROBADA', 'RECHAZADA')),
    pdf_url TEXT,
    creado_por_id UUID REFERENCES usuarios(id)
);

-- 8. HOJA DE TRABAJO METROLÓGICA: DIAGNÓSTICO (FM74.2_0) + CALIBRACIÓN (FM72.1_1)
CREATE TABLE sesiones_calibracion (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    orden_id UUID UNIQUE NOT NULL REFERENCES ordenes_servicio(id) ON DELETE CASCADE,
    fecha_diagnostico DATE NOT NULL,
    fecha_calibracion DATE NOT NULL,
    -- Condiciones ambientales iniciales y finales
    temp_inicial_c NUMERIC(5, 2) NOT NULL,
    humedad_inicial_pct NUMERIC(5, 2) NOT NULL,
    presion_inicial_hpa NUMERIC(6, 2) NOT NULL,
    temp_final_c NUMERIC(5, 2) NOT NULL,
    humedad_final_pct NUMERIC(5, 2) NOT NULL,
    presion_final_hpa NUMERIC(6, 2) NOT NULL,
    -- Medidas correctivas (Diagnóstico)
    requiere_correccion_externa BOOLEAN DEFAULT FALSE,
    requiere_correccion_interna BOOLEAN DEFAULT FALSE,
    observaciones_diagnostico TEXT,
    -- Firmas técnicas
    tecnico_id UUID NOT NULL REFERENCES usuarios(id),
    supervisor_id UUID REFERENCES usuarios(id),
    gerente_autoriza_id UUID REFERENCES usuarios(id),
    fecha_autorizacion TIMESTAMPTZ
);

CREATE TABLE mediciones_canal (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    sesion_id UUID NOT NULL REFERENCES sesiones_calibracion(id) ON DELETE CASCADE,
    sensor_config_id UUID NOT NULL REFERENCES equipo_sensores_config(id),
    mrc_componente_id UUID NOT NULL REFERENCES mrc_componentes(id),
    -- Diagnóstico (As-Found)
    lectura_diagnostico_cruda NUMERIC(14, 6) NOT NULL,
    lectura_diagnostico_si NUMERIC(14, 6) NOT NULL,
    error_inicial NUMERIC(14, 6) NOT NULL,
    -- Calibración (3 repeticiones)
    l1_cruda NUMERIC(14, 6) NOT NULL,
    l2_cruda NUMERIC(14, 6) NOT NULL,
    l3_cruda NUMERIC(14, 6) NOT NULL,
    l1_si NUMERIC(14, 6) NOT NULL,
    l2_si NUMERIC(14, 6) NOT NULL,
    l3_si NUMERIC(14, 6) NOT NULL,
    lectura_promedio_lp NUMERIC(14, 6) NOT NULL,
    error_promedio NUMERIC(14, 6) NOT NULL,
    -- Resultados GUM
    u_mrc NUMERIC(14, 8) NOT NULL,
    u_repetibilidad NUMERIC(14, 8) NOT NULL,
    u_resolucion NUMERIC(14, 8) NOT NULL,
    contribucion_mrc_pct NUMERIC(6, 2) NOT NULL,
    contribucion_rep_pct NUMERIC(6, 2) NOT NULL,
    contribucion_res_pct NUMERIC(6, 2) NOT NULL,
    incertidumbre_combinada_uc NUMERIC(14, 8) NOT NULL,
    factor_k NUMERIC(4, 2) NOT NULL DEFAULT 2.00,
    incertidumbre_expandida_u NUMERIC(14, 8) NOT NULL
);

-- 9. CERTIFICADOS EMITIDOS FM78.1_0 (6_Cert) Y AUDITORÍA
CREATE TABLE certificados_emitidos (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    orden_id UUID UNIQUE NOT NULL REFERENCES ordenes_servicio(id),
    folio_certificado VARCHAR(20) UNIQUE NOT NULL,
    fecha_emision DATE NOT NULL,
    fecha_proxima_sugerida DATE NOT NULL, -- +365 días
    hash_sha256 VARCHAR(64) NOT NULL, -- Integridad del documento
    codigo_qr_token UUID UNIQUE NOT NULL DEFAULT uuid_generate_v4(),
    pdf_final_url TEXT NOT NULL,
    emitido_en TIMESTAMPTZ DEFAULT NOW()
);

CREATE TABLE audit_log (
    id BIGSERIAL PRIMARY KEY,
    tabla_afectada VARCHAR(60) NOT NULL,
    registro_id UUID NOT NULL,
    accion VARCHAR(20) NOT NULL, -- INSERT, UPDATE, DELETE, APPROVE
    usuario_id UUID REFERENCES usuarios(id),
    datos_anteriores JSONB,
    datos_nuevos JSONB,
    fecha_evento TIMESTAMPTZ DEFAULT NOW()
);

```

---

## 3. Historias de Usuario Detalladas (Backlog Inicial)

### Épica 1: Recepción y Revisión de Capacidad (`FA71.1_0` y `FM74.1_0`)

* **HU-01 — Registro de Solicitud y Validación de Capacidad**
* **Como** Ejecutivo de Recepción, **quiero** seleccionar un cliente existente (de `BD1`/`BD2`) o dar de alta uno nuevo junto con los datos de serie del detector multigas, **para** generar la solicitud de servicio y enviarla a revisión técnica.
* **Criterios de Aceptación:**
* Al buscar por Razón Social o RFC, se autocompletan dirección y contactos asociados.
* Si el número de serie ya existe en el sistema, se precarga la configuración de sus sensores (`EX %VOL`, `O₂`, `H₂S`, `CO`, `EX ppm`) y sus resoluciones.
* El folio de informe (`AA-NNNN`) no se libera hasta que el *Gerente Técnico* marca `Es capaz = Sí` y `Aprobar servicio = Sí`.

* **HU-02 — Checklist de Entrada y Evidencia Fotográfica**
* **Como** Técnico o Recepcionista, **quiero** completar el checklist físico y subir fotos del detector desde una tablet al recibirlo, **para** dejar constancia legal de accesorios e integridad física.
* **Criterios de Aceptación:**
* Si se selecciona *Paquetería*, el campo *No. de guía* es obligatorio.
* La *Fecha estimada de término* se calcula automáticamente sumando 7 días naturales a la fecha de recepción (editable manualmente).
* Se calcula y muestra la alerta de fecha límite de resguardo (+2 años).

### Épica 2: Control de MRC y Diagnóstico (`FM74.2_0`)

* **HU-03 — Selección Segura de Cilindros Patrón (MRC)**
* **Como** Técnico en Calibración, **quiero** elegir el lote de gas patrón para cada sensor del detector, **para** asegurar trazabilidad a CENAM sin riesgo de usar cilindros vencidos.
* **Criterios de Aceptación:**
* El selector muestra únicamente cilindros con `fecha_caducidad > fecha_actual`.
* Si un cilindro vence en menos de 30 días, se muestra una advertencia visual amarilla; si está vencido, queda deshabilitado.
* Al elegir el lote (ej. `L-605162`), se heredan automáticamente el valor certificado, unidades SI y $\pm U$ ($k=2$).

* **HU-04 — Ejecución de Diagnóstico Inicial (As-Found)**
* **Como** Técnico en Calibración, **quiero** capturar la lectura inicial de cada sensor y registrar si requiere mantenimiento interno/externo, **para** determinar si el equipo pasa directo a calibración o requiere cotización correctiva.
* **Criterios de Aceptación:**
* Para canales en `%LEL`, al ingresar `51`, el sistema convierte y muestra automáticamente `2.547975 cmol·mol⁻¹` y el error inicial (`+0.017975`).
* Si se marca *Medidas correctivas: Aplica*, la orden cambia a estatus `COTIZADO` y notifica al área de Ventas.

### Épica 3: Calibración, Incertidumbre GUM y Certificación (`FM72.1_1` y `FM78.1_0`)

* **HU-05 — Captura de Mediciones y Cálculo Automático de Incertidumbre**
* **Como** Técnico en Calibración, **quiero** registrar condiciones ambientales iniciales/finales y las 3 lecturas ($L_1, L_2, L_3$) por sensor, **para** que el sistema calcule el error promedio y el presupuesto de incertidumbre sin hojas de cálculo manuales.
* **Criterios de Aceptación:**
* El sistema calcula en tiempo real $L_p$, Error Promedio, $u_{\text{MRC}}$, $u_{\text{rep}}$, $u_{\text{res}}$, $u_c$ y $U$ ($k=2$).
* El sistema valida que la suma de porcentajes de contribución de cada magnitud sea exactamente `100.0%`.
* Al finalizar, el técnico firma electrónicamente y bloquea la edición de lecturas para revisión del *Supervisor* y *Gerente Técnico*.

* **HU-06 — Emisión y Validación QR del Certificado (`FM78.1_0`)**
* **Como** Gerente Técnico, **quiero** autorizar la hoja de datos de calibración y generar el Certificado PDF oficial con código QR, **para** entregar un documento trazable y protegido contra alteraciones al cliente.
* **Criterios de Aceptación:**
* Solo el rol `GERENTE_TECNICO` puede ejecutar la acción *Autorizar y Emitir Certificado*.
* El PDF generado replica fielmente el diseño de `FM78.1_0` (incluyendo notas `SHIB 09-30` y `CEM QU-012`, promedios ambientales, resultados de diagnóstico y calibración, y firmas).
* Escanear el QR abre una vista pública de solo lectura mostrando: Folio (`26-0477`), Cliente, Marca/Modelo/Serie, Fecha de calibración y Estado (*Vigente / Vencido*).

---
