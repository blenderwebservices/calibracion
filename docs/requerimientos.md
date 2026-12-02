```python
import pandas as pd

filepath = "26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx"
xls = pd.ExcelFile(filepath)
print("Sheet names:", xls.sheet_names)

for sheet in xls.sheet_names:
    print(f"\n--- SHEET: {sheet} ---")
    df = pd.read_excel(filepath, sheet_name=sheet, header=None)
    print(f"Shape: {df.shape}")
    print(df.dropna(how='all').dropna(axis=1, how='all').head(60).to_string())


```

```text
Sheet names: ['1_App', '2_Chk', '3_Diag', '4_Cot', '5_DatosC', '6_Cert', 'BD1', 'BD2']

--- SHEET: 1_App ---
Shape: (48, 6)
      0                                                                                       1                                             2                                      3                    4    5
0                                                                                           NaN                                           NaN                                    NaN                  NaN  NaN
1   NaN                                                                                     NaN    DATOS Y APROBACIÓN DE SERVICIO\n(FA71.1_0)                                    NaN                  NaN  NaN
3   NaN                                                                       DATOS DEL CLIENTE                                           NaN                                    NaN                  NaN  NaN
4   NaN                                                                         No. de cliente:                                           NaN                                    NaN                  NaN  NaN
5   NaN                                                                           Razón social:                                           NaN        TCEM TECHNICAL SERVICES COMPANY                  NaN  NaN
6   NaN                                                                                    RFC:                                           NaN                           TSE0509073MA                  NaN  NaN
7   NaN                                                                              Dirección:                               Calle y número:       Miguel de Cervantes Saavedra 301                  NaN  NaN
8   NaN                                                                                     NaN                                      Colonia:                                Granada                  NaN  NaN
9   NaN                                                                                     NaN                       Municipio o delegación:                         Miguel Hidalgo                  NaN  NaN
10  NaN                                                                                     NaN                                       Estado:                                    CMX                  NaN  NaN
11  NaN                                                                                     NaN                                           CP:                                  11520                  NaN  NaN
12  NaN                                                                               Contacto:                                       Nombre:                          Gustavo Perez                  NaN  NaN
13  NaN                                                                                     NaN                             Teléfono/celular:                                    NaN                  NaN  NaN
14  NaN                                                                                     NaN                           Correo electrónico:      gustavo_perez_urbano@tcenergy.com                  NaN  NaN
15  NaN                                                                Condiciones comerciales:                                      Contado:                                    NaN                  NaN  0.0
16  NaN                                                                                     NaN                                      Crédito:                                    NaN                  NaN  1.0
17  NaN                                                                                     NaN                                      Anticipo                                    NaN                  NaN  0.0
19  NaN                                                      REQUISITOS DEL CLIENTE (SOLICITUD)                                           NaN                                    NaN                  NaN  NaN
20  NaN                                                                        Datos\ndel\nítem                                  Descripción:                      Detector multigas                  NaN  NaN
21  NaN                                                                                     NaN                                        Marca:                                    GMI                  NaN  NaN
22  NaN                                                                                     NaN                                       Modelo:                                  GS700                  NaN  NaN
23  NaN                                                                                     NaN                                    No. Serie:                                 724295                  NaN  NaN
24  NaN                                                                                     NaN                        Identificación Cliente                                    NaN                  NaN  NaN
25  NaN                                                                  Requisitos de medición              Característica/magnitud a medir:      Fracción de cantidad de sustancia                  NaN  NaN
26  NaN                                                                                     NaN                  Método (o norma) solicitado:  Método de comparación directa con MRC                  NaN  NaN
27  NaN                                                                                     NaN                            Alcance requerido:                                    NaN                  NaN  NaN
28  NaN                                                                                     NaN                      Incertidumbre requerida:                                    NaN                  NaN  NaN
30  NaN                                               VERIFICACIÓN DE CAPACIDAD DEL LABORATORIO                                           NaN                                    NaN                  NaN  NaN
31  NaN                                                                               REQUISITO                                           NaN                             EVALUACIÓN         ALTERNATIVAS  NaN
32  NaN                     ¿El Laboratorio tiene capacidades para aplicar el método requerido?                                           NaN                                   True                  ***  NaN
33  NaN               ¿El Laboratorio cuenta con el equipo necesario para realizar el servicio?                                           NaN                                   True                  ***  NaN
34  NaN  ¿El Laboratorio cuenta con personal competente y disponible para realizar el servicio?                                           NaN                                   True                  ***  NaN
35  NaN                ¿El Laboratorio dispone del tiempo suficiente para realizar el servicio?                                           NaN                                   True         Nueva fecha:  NaN
36  NaN                           ¿Es necesario subcontratar la totalidad o parte del servicio?                                           NaN                                  False           ¿Cuál(es)?  NaN
37  NaN                                           ¿Existen desviaciones al servicio solicitado?                                           NaN                                  False             ¿Cuáles?  NaN
38  NaN                         ¿El método a utilizar es apropiado para el servicio solicitado?                                           NaN                                   True         Otra opción:  NaN
39  NaN                                                                          Observaciones:  Se considera que el Laboratorio Enjoy Safety                                    NaN                  NaN  NaN
40  NaN                                                                                     NaN                                      es capaz                                   True          no es capaz  0.0
41  NaN                                                                                     NaN                                 se recomienda                                    NaN                  NaN  NaN
42  NaN                                                                                     NaN         aprobar  la realización\ndel servicio                                   True  no aprobar servicio  0.0
44  NaN                                  Numero de certifficado\n(Al  concluir la calibración):                                       26-0477                                    NaN                  NaN  NaN
45  NaN                                                                           Aprobado por:                                Miguel Barrera                                    NaN                  NaN  NaN
47  NaN                                                                                     NaN                               Gerente Técnico                                    NaN                  NaN  NaN

--- SHEET: 2_Chk ---
Shape: (43, 8)
                                      0                                                1                                       2               3                                 4                    5                                                                                                                                                                                                                                                                                                                                                                          6                                                                                                                                                                                                          7
0                                                                                    NaN        CHECKLIST DE ENTRADA\n(FM74.1_0)             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN  Laboratorio Enjoy Safety\nRFC: ESA1409194B5\nBugambilias 108, villa de las flores 2da sección, Coacalco, Estado de México C.P. 55710\n(55) 5898 2121\nwww.enjoysafety.com.mx\nservicio@enjoysafety.com.mx
2                     DATOS DEL CLIENTE                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
3                       No. de cliente:                                              NaN                                   RFC:     TSE0509073MA                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                         DATOS DEL CONTACTO                                                                                                                                                                                                        NaN
4                         Razón social:                  TCEM TECHNICAL SERVICES COMPANY                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                                    Nombre:                                                                                                                                                                                              Gustavo Perez
5                            Dirección:                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                          Teléfono/celular:                                                                                                                                                                                                        NaN
6      Miguel de Cervantes Saavedra 301                                              NaN                                 Granada  Miguel Hidalgo                               CMX                11520                                                                                                                                                                                                                                                                                                                                                        Correo electrónico:                                                                                                                                                                          gustavo_perez_urbano@tcenergy.com
7                        Calle y número                                              NaN                                 Colonia       Municipio                            Estado                   CP                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
9                    RECEPCIÓN DEL ÍTEM                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
10                         No. de guía:                                              NaN                     Fecha de recepción:             NaN                               NaN  2026-12-01 00:00:00                                                                                                                                                                                                                                                                                                                                                                   Recibió:                                                                                                                                                                                              Diana Esteves
11                          Paquetería:                                 Entrega Personal  Fecha estimada de término de servicio:             NaN                               NaN  2026-12-08 00:00:00                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
12                            Servicio:                                      Calibración                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
13                Descripción del ítem:                                              NaN                       Detector multigas             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                                     Marca:                                                                                                                                                                                                        GMI
14                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                                    Modelo:                                                                                                                                                                                                      GS700
15                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                              No. de serie:                                                                                                                                                                                                     724295
16                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                                ID Cliente:                                                                                                                                                                                                        NaN
17             Condiciones de recepción                                              NaN                                     NaN        SENSORES                        Resolución        Observaciones                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
18                             Cargador                                              NaN                                   False         EX %VOL                                 1                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
19                           Batería(s)                                              NaN                                   False              O₂                               0.1                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
20            Accesorios de calibración                                              NaN                                   False             H₂S                                 1                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
21  Certificado de calibración anterior                                              NaN                                   False              CO                                 1                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
22     Documentación (manual, software)                                              NaN                                   False         EX %VOL                                 1                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
23                                  NaN                                              NaN                                     NaN          EX ppm                                 1                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN
24                  Reporte fotográfico                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                        INTEGRIDAD DEL ÍTEM                                                                                                                                                                                                        NaN
25                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                            Revisión previa                                                                                                                                                                                                        NaN
26                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                              Fecha de calibración\nvencida                                                                                                                                                                                                       True
27                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                      Tornillos \ncompletos                                                                                                                                                                                                       True
28                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                   Buen estado de \ncarcasa                                                                                                                                                                                                       True
29                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                            Equipo enciende                                                                                                                                                                                                       True
30                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                  Buen estado de \npantalla                                                                                                                                                                                                       True
32                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                            Manejo del ítem                                                                                                                                                                                                        NaN
33                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                Todos los equipos son manejados según las condiciones e instrucciones presentadas en su manual. \nEl servicio es realizado por el Técnico en Calibración en turno y aprobado por la Gerencia de Laboratorio                                                                                                                                                                                                        NaN
35                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                           Transporte y protección del ítem                                                                                                                                                                                                        NaN
36                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                              Enjoy Safety S.A. de C.V. garantiza la protección contra golpes con un espacio de trabajo despejado y el uso de embalaje de relleno al envío.                                                                                                                                                                                                        NaN
38                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN                                                                                                                                                                                                                                                                                                                                                  Almacenaje y conservación                                                                                                                                                                                                        NaN
39                                  NaN                                              NaN                                     NaN             NaN                               NaN                  NaN  Los equipos son etiquetados y resguardados dentro de las instalaciones del laboratorio durante todo el proceso. \nLa documentación generada durante el servicio se almacena por un periodo máximo de dos años. \nLos equipos que por motivos ajenos a la empresa no sean  reclamados por el cliente dentro de ese lapso de tiempo  pasarán a disposición del laboratorio.                                                                                                                                                                                                        NaN
42                       Elaborado por:  Luis A. Chávez Almazán - Técnico en Calibración                                     NaN   Aprobado por:  Miguel Barrera - Gerente Técnico                  NaN                                                                                                                                                                                                                                                                                                                                                                        NaN                                                                                                                                                                                                        NaN

--- SHEET: 3_Diag ---
Shape: (47, 9)
                                   0                                                1                                              2                    3                                 4              5                           6                                      7           8
0                                NaN                                              NaN          DIAGNÓSTICO DE SERVICIO\n(FM74.2_0)\n                  NaN                               NaN            NaN                         NaN                                    NaN         NaN
2                  DATOS DEL CLIENTE                                              NaN                                            NaN                  NaN                               NaN            NaN                         NaN                                    NaN         NaN
3                    No. de cliente:                                              NaN                                          RFC:          TSE0509073MA                               NaN            NaN          DATOS DEL CONTACTO                                    NaN         NaN
4                      Razón social:                  TCEM TECHNICAL SERVICES COMPANY                                            NaN                  NaN                               NaN            NaN                     Nombre:                          Gustavo Perez         NaN
5                         Dirección:                                              NaN                                            NaN                  NaN                               NaN            NaN           Teléfono/celular:                                    NaN         NaN
6   Miguel de Cervantes Saavedra 301                                              NaN                                        Granada       Miguel Hidalgo                               CMX          11520         Correo electrónico:      gustavo_perez_urbano@tcenergy.com         NaN
7                     Calle y número                                              NaN                                        Colonia            Municipio                            Estado             CP                         NaN                                    NaN         NaN
9                        DIAGNÓSTICO                                              NaN                                            NaN                  NaN                               NaN            NaN                         NaN                                    NaN         NaN
10                            Fecha:                              2026-12-01 00:00:00                                      Servicio:  Diagnóstico de ítem                               NaN            NaN                         NaN                                    NaN         NaN
11             Descripción del ítem:                                              NaN                              Detector multigas                  NaN                               NaN         Marca:                         GMI                                    NaN         NaN
12                               NaN                                              NaN                                            NaN                  NaN                               NaN        Modelo:                       GS700                                    NaN         NaN
13                               NaN                                              NaN                                            NaN                  NaN                               NaN  No. de serie:                      724295                                    NaN         NaN
14              Descripción del MRC:                                              NaN  Cilindro certificado con trazabilidad a CENAM                  NaN                               NaN            NaN                         NaN                                    NaN         NaN
16                               NaN                           MATERIAL DE REFERENCIA                                            NaN                  NaN                               NaN            NaN                         NaN                                    NaN         NaN
17              Sensores \nincluidos                                            Marca                                       No. Lote   Fecha de caducidad                          Unidades          Valor  ± Incertidumbre MRC\n(k=2)  Lecturas Presentadas\n1 sola medición         NaN
18                           EX %VOL                                            LINDE                                       L-605162  2027-05-19 00:00:00                        cmol·mol⁻¹           2.53                        0.05                                     51    2.547975
19                                O₂                                            LINDE                                       L-605162  2027-05-19 00:00:00                        cmol·mol⁻¹          18.17                        0.36                                    ***   17.800000
20                               H₂S                                            LINDE                                       L-605162  2027-05-19 00:00:00                        µmol·mol⁻¹          27.24                        0.54                                    ***   28.000000
21                                CO                                            LINDE                                       L-605162  2027-05-19 00:00:00                        µmol·mol⁻¹          104.1                           2                                    ***  103.000000
22                           EX %VOL                                            LINDE                                        L407183  2026-07-19 00:00:00                        cmol·mol⁻¹           99.9                           2                                    ***   99.000000
23                            EX ppm                                            LINDE                                      L-D410064  2026-10-21 00:00:00                        µmol·mol⁻¹            792                           2                                    ***  787.000000
24               Medidas correctivas                                              NaN                                            NaN                  NaN                               NaN            NaN                         NaN                                    NaN         NaN
25            Parte externa del ítem                                              NaN                                         Aplica                False                         No aplica           True                         NaN                                    NaN         NaN
26             Parte interna de ítem                                              NaN                                         Aplica                False                         No aplica           True                         NaN                                    NaN         NaN
28                    Observaciones:                                              NaN                                            NaN                  NaN                               NaN            NaN                         NaN                                    NaN         NaN
46                    Elaborado por:  Luis A. Chávez Almazán - Técnico en Calibración                                            NaN        Aprobado por:  Miguel Barrera - Gerente Técnico            NaN                         NaN                                    NaN         NaN

--- SHEET: 4_Cot ---
Shape: (11, 3)
                     0                                                       1                                2
0                  NaN  COTIZACIÓN\n(CLICK EN EL LINK PARA ACCEDER A FA71.2_0)                              NaN
2           Cotización                                                     NaN                              NaN
3   No. de cotización:                                                     NaN                              NaN
4               Fecha:                                                     NaN                              NaN
5                 URL:                                                     NaN                              NaN
6             Cliente:                                                     NaN  TCEM TECHNICAL SERVICES COMPANY
7         Descripción:                                                     NaN                Detector multigas
8               Marca:                                                     NaN                              GMI
9              Modelo:                                                     NaN                            GS700
10          No. Serie:                                                     NaN                           724295

--- SHEET: 5_DatosC ---
Shape: (71, 25)
                                         0                               1                               2                               3    4                             5                                                6                                           7           8       9    10    11    12        13        14        15     16     17     18            19            20            21                         22               23        24
0                                       NaN  DATOS DE CALIBRACION\nFM72.1_1                             NaN                             NaN  NaN                           NaN                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
2         Condiciones ambientales Iniciales                             NaN             Fecha\nCalibración:             2026-12-01 00:00:00  NaN                           NaN                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
3                               Temperatura                            17.9                              °C                             NaN  NaN                           NaN                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
4                                   Humedad                              60                               %                             NaN  NaN                           NaN                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
5                       Presión atmosférica                             785                             hPa                             NaN  NaN                           NaN                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
7                                       NaN     ESPECIFICACIONES GAS PATRÓN                             NaN                             NaN  NaN                          ÍTEM                                              NaN  REGISTROS Y MEDICIONES DURANTE CALIBRACIÓN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
8                                    Sensor                        Unidades              Valor\ncertificado                              ±U    k                    Resolución                                        Decimales                                       L1 EX       L2 EX  L3  EX   L1    L2    L3     L1EXC     L2EXC     L3EXC    L1r    L2r    L3r  Chk_Decimal1  Chk_Decimal2  Chk_decimal3  Lp \n(Lectura\n promedio)  Error\nPromedio  ±U (k=2)
9                                   EX %VOL                      cmol·mol⁻¹                            2.53                            0.05    2                             1                                                3                                          52          53      52  ***   ***   ***  2.597935  2.647895  2.597935  2.598  2.648  2.598     -0.000065     -0.000105     -0.000065                   2.614588         0.084588  0.072569
10                                       O₂                      cmol·mol⁻¹                           18.17                            0.36    2                           0.1                                                1                                         ***         ***     ***   18  18.1  18.1       ***       ***       ***   18.0   18.1   18.1             0             0             0                  18.066667        -0.103333  0.370645
11                                      H₂S                      µmol·mol⁻¹                           27.24                            0.54    2                             1                                                0                                         ***         ***     ***   26    28    27       ***       ***       ***     26     28     27             0             0             0                         27            -0.24  1.399381
12                                       CO                      µmol·mol⁻¹                           104.1                               2    2                             1                                                0                                         ***         ***     ***  104   103   105       ***       ***       ***    104    103    105             0             0             0                        104             -0.1  2.380476
13                                  EX %VOL                      cmol·mol⁻¹                            99.9                               2    2                             1                                                0                                         ***         ***     ***   99   100   100       ***       ***       ***     99    100    100             0             0             0                  99.666667        -0.233333  1.092906
14                                   EX ppm                      µmol·mol⁻¹                             792                               2    2                             1                                                0                                         ***         ***     ***  792   793   790       ***       ***       ***    792    793    790             0             0             0                 791.666667        -0.333333  1.364225
16          Condiciones ambientales finales                             NaN                             NaN                             NaN  NaN                  Responsable:  Luis A. Chávez Almazán - Técnico en Calibración                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
17                              Temperatura                            17.9                              °C                             NaN  NaN                           NaN                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
18                                  Humedad                            59.4                               %                             NaN  NaN                    Supervisor                                           A.S.O.                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
19                      Presión atmosférica                             785                             hPa                             NaN  NaN                           NaN                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
20                                      NaN                             NaN                             NaN                             NaN  NaN  Revisa, confirma y Autoriza:                 Miguel Barrera - Gerente Técnico                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
23  Magnitud: EX %VOL   Unidades:cmol·mol⁻¹                             NaN                             NaN                             NaN  NaN                           NaN                                              NaN                                Contribución         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
24                   Fuente\n incertidumbre                 Valor\nestimado      Incertidumbre\ntípica (ui)                   Distribución    ci                         ci*ui                                              NaN                                           %         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
25                                      MRC                            2.53                           0.025                          normal    1                         0.025                                              NaN                                   47.472028         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
26                    Lectura promedio (Lp)                        2.614588                        0.021983                              t     1                      0.021983                                              NaN                                   36.703963         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
27                         Resolución (Res)                            0.05                        0.014434                     rectangular    1                      0.014434                                              NaN                                   15.824009         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
28                                      NaN                             NaN        Incertidumbre combinada:                             NaN  NaN                      0.036284                                              NaN                                     Suma %:         100     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
29                                      NaN                             NaN  Incertidumbre expandida (k=2):                             NaN  NaN                      0.072569                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
31       Magnitud: O₂   Unidades:cmol·mol⁻¹                             NaN                             NaN                             NaN  NaN                           NaN                                              NaN                                Contribución         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
32                   Fuente\n incertidumbre                 Valor\nestimado      Incertidumbre\ntípica (ui)                   Distribución    ci                         ci*ui                                              NaN                                           %         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
33                                      MRC                           18.17                            0.18                          normal    1                          0.18                                              NaN                                   94.338402         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
34                    Lectura promedio (Lp)                       18.066667                        0.033333                              t     1                      0.033333                                              NaN                                    3.235199         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
35                         Resolución (Res)                             0.1                        0.028868                     rectangular    1                      0.028868                                              NaN                                    2.426399         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
36                                      NaN                             NaN        Incertidumbre combinada:                             NaN  NaN                      0.185323                                              NaN                                     Suma %:         100     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
37                                      NaN                             NaN  Incertidumbre expandida (k=2):                             NaN  NaN                      0.370645                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
39      Magnitud: H₂S   Unidades:µmol·mol⁻¹                             NaN                             NaN                             NaN  NaN                           NaN                                              NaN                                Contribución         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
40                   Fuente\n incertidumbre                 Valor\nestimado      Incertidumbre\ntípica (ui)                   Distribución    ci                         ci*ui                                              NaN                                           %         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
41                                      MRC                           27.24                            0.27                          normal    1                          0.27                                              NaN                                    14.89072         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
42                    Lectura promedio (Lp)                              27                         0.57735                              t     1                       0.57735                                              NaN                                   68.087424         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
43                         Resolución (Res)                               1                        0.288675                     rectangular    1                      0.288675                                              NaN                                   17.021856         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
44                                      NaN                             NaN        Incertidumbre combinada:                             NaN  NaN                       0.69969                                              NaN                                     Suma %:         100     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
45                                      NaN                             NaN  Incertidumbre expandida (k=2):                             NaN  NaN                      1.399381                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
47       Magnitud: CO   Unidades:µmol·mol⁻¹                             NaN                             NaN                             NaN  NaN                           NaN                                              NaN                                Contribución         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
48                   Fuente\n incertidumbre                 Valor\nestimado      Incertidumbre\ntípica (ui)                   Distribución    ci                         ci*ui                                              NaN                                           %         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
49                                      MRC                           104.1                               1                          normal    1                             1                                              NaN                                   70.588235         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
50                    Lectura promedio (Lp)                             104                         0.57735                              t     1                       0.57735                                              NaN                                   23.529412         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
51                         Resolución (Res)                               1                        0.288675                     rectangular    1                      0.288675                                              NaN                                    5.882353         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
52                                      NaN                             NaN        Incertidumbre combinada:                             NaN  NaN                      1.190238                                              NaN                                     Suma %:         100     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
53                                      NaN                             NaN  Incertidumbre expandida (k=2):                             NaN  NaN                      2.380476                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
55                        Magnitud: EX %VOL                             NaN                             NaN                             NaN  NaN                           NaN                                              NaN                                Contribución         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
56                   Fuente\n incertidumbre                 Valor\nestimado      Incertidumbre\ntípica (ui)  Distribución \nde probabilidad   ci                         ci*ui                                              NaN                                           %         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
57                                      MRC                            99.9                               1                          normal    1                             1                                              NaN                                   70.588235         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
58                    Lectura promedio (Lp)                       99.666667                        0.333333                          normal    1                      0.333333                                              NaN                                    7.843137         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
59                         Resolución (Res)                               1                        0.288675                     rectangular    1                      0.288675                                              NaN                                    5.882353         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
60                                      NaN                             NaN        Incertidumbre combinada:                             NaN  NaN                      1.092906                                              NaN                                     Suma %:   84.313725     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
61                                      NaN                             NaN  Incertidumbre expandida (k=2):                             NaN  NaN                      2.185813                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
64                         Magnitud: EX ppm                             NaN                             NaN                             NaN  NaN                           NaN                                              NaN                                Contribución         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
65                   Fuente\n incertidumbre                 Valor\nestimado      Incertidumbre\ntípica (ui)  Distribución \nde probabilidad   ci                         ci*ui                                              NaN                                           %         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
66                                      MRC                             792                               1                          normal    1                             1                                              NaN                                   70.588235         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
67                    Lectura promedio (Lp)                      791.666667                        0.881917                          normal    1                      0.881917                                              NaN                                   54.901961         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
68                         Resolución (Res)                               1                        0.288675                     rectangular    1                      0.288675                                              NaN                                    5.882353         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
69                                      NaN                             NaN        Incertidumbre combinada:                             NaN  NaN                      1.364225                                              NaN                                     Suma %:  131.372549     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN
70                                      NaN                             NaN  Incertidumbre expandida (k=2):                             NaN  NaN                      2.728451                                              NaN                                         NaN         NaN     NaN  NaN   NaN   NaN       NaN       NaN       NaN    NaN    NaN    NaN           NaN           NaN           NaN                        NaN              NaN       NaN

--- SHEET: 6_Cert ---
Shape: (44, 23)
                                                                                                                                                                                       0                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       2                                                3                                                                              4          5                    6                                       7                                                                9                 10              11                    12                                                           13                                14                                                  15                        16                        17                         18   19   22
0                                                                                                                                                    CERTIFICADO DE CALIBRACIÓN\nFM78.1_0                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     NaN                                              NaN                                                                            NaN        NaN                  NaN                                     NaN                                                              NaN               NaN             NaN                   NaN                                                          NaN                               NaN                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
4                                                                                                                                                                                     NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     NaN                                            Hoja:                                                                         1 de 1        NaN                  NaN                                     NaN                                                              NaN               NaN             NaN                   NaN                                                          NaN               Fecha de recepción:                                                 NaN       2026-12-01 00:00:00                       NaN                        NaN  NaN  NaN
5                                                                                                                                                                                     NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         No. de Informe:                                              NaN                                                                        26-0477        NaN                  NaN                                     NaN                                                              NaN               NaN             NaN                   NaN                                                          NaN                 Fecha de emisión:                                                 NaN       2026-12-01 00:00:00                       NaN                        NaN  NaN  NaN
7                                                                                                                                                                                     NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       DATOS DEL CLIENTE                                              NaN                                                                            NaN        NaN                  NaN                                     NaN  INFORMACIÓN DEL DETECTOR DE GASES CALIBRADO Y DE LA CALIBRACIÓN               NaN             NaN                   NaN                                                          NaN                               NaN                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
8                                                                                                                                                                                     NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           Razón social:                                              NaN                                                TCEM TECHNICAL SERVICES COMPANY        NaN                  NaN                                     NaN                                                              NaN            Marca:             NaN                   GMI                                                          NaN                               NaN                 Fecha de calibración:\n(aaaa-mm-dd)                       NaN                       NaN        2026-12-01 00:00:00  NaN  NaN
9                                                                                                                                                                                     NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              Dirección:                                              NaN    Miguel de Cervantes Saavedra 301\nGranada \nMiguel Hidalgo, CMX \nCP. 11520        NaN                  NaN                                     NaN                                                              NaN           Modelo:             NaN                 GS700                                                          NaN                               NaN  Fecha sugerida próxima \ncalibración (aaaa-mm-dd):                       NaN                       NaN        2027-12-01 00:00:00  NaN     
10                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     NaN                                              NaN                                                                            NaN        NaN                  NaN                                     NaN                                                              NaN            Serie:             NaN                724295                                                          NaN                               NaN                               Lugar de Calibración:                       NaN  Laboratorio Enjoy Safety                        NaN  1.0  NaN
11                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               Contacto:                                              NaN                                                                  Gustavo Perez        NaN                  NaN                                     NaN                                                              NaN       ID Cliente:             NaN                   NaN                                                          NaN                               NaN                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
12                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               Teléfono:                                              NaN                                                                            NaN        NaN                  NaN                                     NaN                                   Temperatura ambiente promedio:               NaN             NaN                  17.9                                                          NaN                                °C                                     Tipo de equipo:                       NaN                       NaN                        NaN  NaN  NaN
13                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     Correo electrónico:                                              NaN                                              gustavo_perez_urbano@tcenergy.com        NaN                  NaN                                     NaN                                    Presión barométrica promedio:               NaN             NaN                   785                                                          NaN                               hPa                                                 NaN                       NaN                       NaN                   Portátil  1.0  NaN
14                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         No. de cliente:                                              NaN                                                                            NaN        NaN                  NaN                                     NaN                                       Humedad relativa promedio:               NaN             NaN                  59.7                                                          NaN                             %H.R.                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
17                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     NaN                                              NaN                                                                 MRC  UTILIZADO        NaN                  NaN                                     NaN                                                              NaN       DIAGNÓSTICO             NaN  DATOS DE CALIBRACIÓN                                                          NaN                               NaN                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
18                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  SENSOR                                UNIDAD DE\nMEDIDA                                                                          MARCA   NO. LOTE        VIGENTE HASTA  TRAZABILIDAD A PATRONES NACIONALES DEL                                               VALOR\nCERTIFICADO  Medición Inicial  Error\nInicial        M1\nMedicion 1                                               M2\nMedicion 2                    M3\nMedicion 3                                          \nPromedio  ERROR PROMEDIO DE MEDIDA                       NaN  ± U  (k=2)\nINCERTIDUMBRE  NaN  NaN
19                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 EX %VOL                                       cmol·mol⁻¹                                                                          LINDE   L-605162  2027-05-19 00:00:00                                   CENAM                                                             2.53          2.547975        0.017975              2.597935                                                     2.647895                          2.597935                                            2.614588                  0.084588                       NaN                   0.072569  NaN  NaN
20                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      O₂                                       cmol·mol⁻¹                                                                          LINDE   L-605162  2027-05-19 00:00:00                                   CENAM                                                            18.17              17.8           -0.37                    18                                                         18.1                              18.1                                           18.066667                 -0.103333                       NaN                   0.370645  NaN  NaN
21                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     H₂S                                       µmol·mol⁻¹                                                                          LINDE   L-605162  2027-05-19 00:00:00                                   CENAM                                                            27.24                28            0.76                    26                                                           28                                27                                                  27                     -0.24                       NaN                   1.399381  NaN  NaN
22                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      CO                                       µmol·mol⁻¹                                                                          LINDE   L-605162  2027-05-19 00:00:00                                   CENAM                                                            104.1               103            -1.1                   104                                                          103                               105                                                 104                      -0.1                       NaN                   2.380476  NaN  NaN
23                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 EX %VOL                                       cmol·mol⁻¹                                                                          LINDE    L407183  2026-07-19 00:00:00                                   CENAM                                                             99.9                99            -0.9                    99                                                          100                               100                                           99.666667                 -0.233333                       NaN                   1.092906  NaN  NaN
24                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  EX ppm                                       µmol·mol⁻¹                                                                          LINDE  L-D410064  2026-10-21 00:00:00                                   CENAM                                                              792               787              -5                   792                                                          793                               790                                          791.666667                 -0.333333                       NaN                   1.364225  NaN  NaN
25                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     NaN                                              NaN  Equivalentes de Unidades de medida : µmol/mol =  ppm          cmol/mol = %VOL        NaN                  NaN                                     NaN                                                              NaN               NaN             NaN                   NaN  Magnitud calibrada: Fracción molar de cantidad de sustancia                               NaN                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
28                                                                                                                                                                                    NaN  Notas:\n \n1) Referencias en sus versiones vigentes: "SHIB 09-30 Calibrating and Testing Direct-Reading Portable Gas Monitors - OSHA" y CEM QU-012 "Procedimiento  para la calibración de detectores de gas de uno o más componentes, edición digital 1"  2) Las unidades de medida son consistentes con el Sistema Internacional de Unidades (SI).  3) El método de calibración utilizado: Comparación Directa, determinando el promedio de 3 mediciones y el error promedio de esas 3 mediciones. 4) Es responsabilidad del usuario la adecuada manipulación del detector de gases, la interpretación y uso de los resultados, la planificación sistemática de la calibración en el periodo de tiempo adecuado al mantenimiento, frecuencia de uso considerando las recomendaciones del fabricante,  y realizar pruebas de verificación antes de cada uso. 5) La incertidumbre ±U se estima con base en las recomendaciones de la guía JGCM-100:2008 "Evaluación de datos de medición - Guía para la expresión de la incertidumbre de medida", usando un factor de cobertura k=2, el cual representa un nivel de confianza del 95,45%  6) Los resultados se relacionan solamente con el equipo sometido a calibración, y son válidos en las condiciones especificadas. 7) La trazabilidad metrológica está referenciada a patrones nacionales reconocidos. 8) Las cifras se redondean para presentar consistencia en los resultados.                                              NaN                                                                            NaN        NaN                  NaN                                     NaN                                                              NaN               NaN             NaN                   NaN                                                          NaN                               NaN                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
40                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     NaN  Luis A. Chávez Almazán - Técnico en Calibración                                                                            NaN        NaN                  NaN                                     NaN                                                              NaN               NaN             NaN                   NaN                                                          NaN  Miguel Barrera - Gerente Técnico                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
41                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     NaN                    RESPONSABLE DE LA CALIBRACIÓN                                                                            NaN        NaN                  NaN                                     NaN                                                              NaN               NaN             NaN                   NaN                                                          NaN                  REVISA Y APRUEBA                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
42                                                                                                                                                                                    NaN                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    El presente documento no debe ser reproducido o alterado en forma parcial o total sin la autorización expresa y por escrito de ENJOY SAFETY SA de CV                                              NaN                                                                            NaN        NaN                  NaN                                     NaN                                                              NaN               NaN             NaN                   NaN                                                          NaN                               NaN                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN
43  \nENJOY SAFETY S.A de C.V\nBUGAMBILIAS 108  COL. VILLA DE LAS FLORES  2DA SEC. CP 55710\nCOACALCO DE BERRIOZABAL . EDO DE MEX. TEL. 55 5898 2121  miguel.barrera@enjoysafety.com.mx\n                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     NaN                                              NaN                                                                            NaN        NaN                  NaN                                     NaN                                                              NaN               NaN             NaN                   NaN                                                          NaN                               NaN                                                 NaN                       NaN                       NaN                        NaN  NaN  NaN

--- SHEET: BD1 ---
Shape: (190, 8)
                 0                                                                              1              2                                                                    3                                     4                            5                  6        7
0   No. de cliente                                                                   Razón Social            RFC                                                       Calle y número                               Colonia       Municipio o Delegación             Estado       CP
1            -----                                         \nGS TECNOLOGIA APLICADA, S.A. DE C.V.   GTA970526J54                                                            C. 1-B 49               San José de la Escalera             Gustavo A Madero               CDMX    07630
2             1764                                        360 TECNOLOGIA INDUSTRIAL, S.A. DE C.V.   TST140725MI8                                                     Vizcaínas No.73                      Misión San Carlos                  Corregidora          Querétaro    76903
3              NaN                                    3L URBANIZACIÓN Y CONSTRUCCIÓN S.A. DE C.V.   LUC140520J69                           Carretera los Reyes-Lechería K.M. 32.5 S/N                  San Miguel Totonilco                      Acolman             México    55885
4            -----                                             AEROPUERTOS Y SERVICIOS AUXILIARES   ASA6506102U9                                                Av. 602, Zona Federal              Aeropuerto Internacional             Ciudad de México   Ciudad de México    15620
5              NaN                                       ALMACENAMIENTOS SUBTERRANEOS DEL SURESTE            NaN                               Carretera  S/N Nanchital - Paso Nuevo   Nanchital de Lazaro Cardenas del rio                          NaN           Veracruz    96361
6             2631                                                               ALUSTRIAL MEXICO   AME151015LV8                                           CARLOS HANK GONZALEZ # 138                  EL CARMEN TOTOLTEPEC                       TOLUCA   ESTADO DE MÉXICO    50240
7             2025                                                       AMTEX CORP, S.A. DE C.V.   INV9901016E6                                             Paseo de las Palmas 1540                  Lomas de Chapultepec               Miguel Hidalgo   Ciudad de México    11000
8             2422                                                             ANTONIO DEANA MATA  DEMA6103107Q8                                Av. Filomeno Escamilla 327 Depto.102                    Manuel Rivera Anaya                        Puebl             Puebla    72309
9              NaN                                 ARELLANO HERNANDEZ CONSTRUCCIONES S.A. DE C.V.   AHC960120KGA                                                      Av. Juárez #365                                Centro                      Nogales           Veracruz    94720
10            1133                                        ARIES EQUIPO DE SEGURIDAD, S.A. DE C.V.   AES120227BJ8                                               Calle de Tintoreto 122                    Campestre Italiana                    Querétaro          Querétaro    76087
11             NaN                                        ARQUITECTURA CONSTRUCCIONES Y SERVICIOS   ACS870716MD6                                    Dr. Rafael Norma No. 2 Depto. 301                              Doctores                    Cuahtémoc               CDMX    06720
12            1754                                                          BACHOCO, S.A. DE C.V.   BAC800208B25                                                  Av. Tecnológico 401                            Industrial                       Celaya         Guanajuato    38010
13            1703                                 BALANCE URBANO CONTROL DE PLAGAS, S.A. DE C.V.   BUC000703MN3                                                        Acueducto 631                           El Lechugal               Santa Catarina         Nuevo León    66376
14             NaN                                                                        BARDAHL            NaN                                       Calle Eje 1 Norte No.16 Mz. 1          Parque Industrial Toluca 2000             Toluca de Lerdo                Mex.    50233
15             NaN                                                              Botanas Metropoli            NaN                                                 Arturo Montiel Rojas                       Zona Industrial                          NaN             Mexico      NaN
16            1137                                               BUNKER TECNOLÓGICO, S.A. DE C.V.     E010216I10                                                           Calle 16 4                   Club de Golf México                      Tlalpan   Ciudad de México    14620
17            1554                                                  CAMSA ARTESANAL, S.A. DE C.V.   CAR151221NK4                                                 Calle 27 Sur 13914 C                  Hacienda Santa Clara                       Puebla             Puebla    72498
18             NaN                                                  CEA Comision Estatal de Aguas            NaN                                                Prol. Av. Zaragoza 10                     Villas Campestre,       San José de los Olvera          Querétaro   76902 
19             NaN                                                                          CEMEX   CEM880726UZA                                     Av. Ricardo Margain Zozaya # 32                San Pedro Garza Garcia                   Nuevo Leon         Nuevo Leon     66265
20           -----                                           CENTRAL CICLO COMBINADO SAN LORENZO    CGI160330CW4                                       Camino a San Lorenzo Almecatla       Autopista Mexico-Puebla Km. 117                Cuautlancingo             Puebla    72700
21             NaN                                                 CERVECERÍA ORIZABA, SA. DE CV.   CCM080101IL8                                              SUR 10 Y PONIENTE 9 S/N                                CENTRO                      ORIZABA           VERACRUZ    94300
22             NaN                                                  CERVEZAS CUAUHTEMOC MOCTEZUMA            NaN                                                     Av. La Palma S/N                                   NaN  Mineral de la Reforma Hidal            Hidalgo    42181
23             NaN                                                            CH4 CONSTRUCCIONES    CCO1908135R8                                                   Sur 105-A No. 717                        Sector Popular                   Iztapalapa                CDMX    09060
24            1104                                                 CLAPP EXTINTORES, S.A. DE C.V.   CEX970619TB7                                           Miguel Lerdo de Tejada 135                             San Mateo                 Azcapotzalco   Ciudad de México    02490
25            2306                                                     COATS MÉXICO, S.A. DE C.V.   CME891127EA1                                          Periférico Sur 3325 Piso 8            Colonia San Jerónimo Lídice          Magdalena Contreras   Ciudad de México    10200
26            2530                                                 COMERCIAL GARLAK, S.A. DE C.V.   CGA160429AY5                                     Km. 44 Carretera Federal Córdoba            La Tinaja. Loc. Palma Sola                  Cuitlahuac            Veracruz    94910
27            1443                                   COMERCIAL MEXICANA DE PINTURAS, S.A. DE C.V.   CMP8011309T6                                               Marcos Achar Lobaton 6                              Tepexpan                      Acolman   Estado de México    55885
28           -----                          COMERCIALIZADORA DE LÁCTEOS Y DERIVADOS, S.A. DE C.V.   CLD0507145H6  Calz. Carlos Herrera Aluce 185, Parque Industrial Carlos A. Herrera                               Araluce                Gómez Palacio            Durango    35079
29            1452          COMPAÑÍA INTERNACIONAL DE CATALIZADORES DE IMPREGNACIÓN, S.A. DE C.V.   CIC910314JX3                                          Av. F. C. de Cuernavaca 211                        Polanco I Secc               Miguel Hidalgo   Ciudad de México    11510
30            1340                                               CONSORCIO MEXI GAS, S.A. DE C.V.   CMG980810NF7                                           Lomas Virreyes III Sección                  Lomas de Chapultepec               Miguel Hidalgo   Ciudad de México    11000
31             NaN                                CONSTRUCCION DE INFRAESTRUCTURA Y MANTENIMIENTO   CIM090923QQ5                                                         Aviacion 100                      Aviacion Autopan                          NaN             Mexico    50295
32            1035         CONSTRUCCIONES INDUSTRIALES Y ARQUITECTÓNICAS DE OCOTLÁN, S.A. DE C.V.   CIA991006EP9                                                           Capulin 11                              Porvenir                      Ocotlán            Jalisco    47882
33            2509                            CONSTRUCCIONES Y PAVIMENTACIONES CRUZ, S.A. DE C.V.   CPC070820AP5                                         Carretera Tampico Oriente 97                         Col. Hercules                    Queretaro          Queretaro    76069
34            2078              CONSULTORÍA DE PROYECTOS INGENIEROS MECÁNICOS, S. DE R.L. DE C.V.   CPI160811HSA                                                         Av. 543, 194                    San Juan de Aragón            Gustavo A. Madero   Ciudad de México    07969
35            1917               COOPERATION MANUFACTURING PLANT AGUASCALIENTES, S.A.P.I. DE C.V.   CMP150625KA9                     Carretera Estatal 2, Aeropuerto El Taray Km. 1.1                              Peñuelas               Aguascalientes     Aguascalientes    20340
36            1060                                                        CR COATZA, S.A. DE C.V.   CRC910211CG1                                                     Goethe 16-Piso 2                               Anzures               Miguel Hidalgo   Ciudad de México    11590
37             NaN                                                  CRHISTIAN ULISES CORTES REYES  CORC851129IR1                                                        Ocotes Num 32                                   NaN                        Lerma             Mexico    52059
38            2212                                               CRISOBA INDUSTRIAL, S.A. DE C.V.   CIN921008RR2                                                 Calle Jaime Balmes 8                   Los Morales Polanco               Miguel Hidalgo   Ciudad de México    11510
39           -----                                                            CSIPA, S.A. DE C.V.   CSI140328R19                                                  Baja California 310                             Hipódromo                   Cuauhtémoc   Ciudad de México    06100
40             NaN                           DESARROLLO INTEGRAL EN INGENIERIA ELECTRICA SA DE CV   DII9201273Z6                                         Andador Puente de Carrizo #7         Cuchilla Gabriel Ramos Millan                    Iztacalco   Ciudad de México    08030
41             NaN  DIACSSO Desarrollos Integrales en calidad , seguridad y salud ocupacional S.C            NaN                                                Dr Garcia Diego  101                              Doctores                   Cuauhtemoc                CDMX    06720
42            1501                          DISTRIBUIDORA DE REPUESTOS INDUSTRIALES, S.A. DE C.V.   DRI850812T5A                                                   Av. Tlatilco 229-3                              Tlatilco                 Azcapotzalco   Ciudad de México    02860
43             NaN                                               ECOGAS MEXICO, S. DE R.L DE C.V.   EME9704037Q8                                             Avenida Tecnologico 4505                   Colonia Las Granjas                    Chihuahua          Chihuahua    31160
44            1675                                                  EDSA INDUSTRIAL, S.A. DE C.V.          -----                                                    Cerrada de Tulias                 El Llano, 1ra Sección              Tula de Allende            Hidalgo    42820
45            1849                                           EL FRESNO CHILES SECOS, S.A. DE C.V.   FCS021107T53                                   Carretera Salida a Durango Km. 2.5                         Plan de Ayala                    Fresnillo          Zacatecas    99014
46            1169                                                        ELIZABETH GARCÍA GARCÍA          -----                                                       Arroyo Viejo 3               Residencial La Escalera            Gustavo A. Madero   Ciudad de México    07320
47             NaN                                                                ENERGIA MAYAKAN            NaN                                               Prol. Paseo Montejo SN                 Col. Gonzalo Guerrero                      Merida            Yucatan    97115 
48             NaN                                                       ENERGIA OCCIDENTE COLIMA   EOM050307CF2                                     Av. de los Diamantes No. 112L-1D                       Esmeralda Norte                          NaN             Colima    28017
49            1028                                                                   ENGIE MÉXICO          -----                                Blvd. Manuel Ávila Camacho 36 Piso 16                  Lomas de Chapultepec               Miguel Hidalgo   Ciudad de México    11000
50            2442                               ENGIE MEXICO MANTENIMIENTO DE ACTIVOS RENOVABLES   TSE990810184                                 Blvd. Manuel Ávila Camacho 36 piso16        Lomas de Chapultepec I Sección              Miguel Hidalgo                CDMX    11000
51            2338                                                         ENGIE MEXICO SERVICIOS   CME110223BGA                                                 Av. Independencia 14             Fracc. Industrial Sahagún                   Tepeapulco            Hidalgo   43998 
52            1824                                      ENGIE SLP REGULATING AND METERING STATION          -----                                 Carretera Federal 70 SLP - Río Verde                                 -----            Villa de Zaragoza    San Luis Potosí    79543
53             NaN                                                      ENJOY SAFETY S.A DE C.V.    ESA1409194B5                                                     Manzana 2 Lote 4                 Villa de las Manzanas                     coacalco             México    55730
54            2157                                                             ENVE, S.A. DE C.V.    EN071210NI1                                                         Calle 55 340                                Obrera            Ciudad del Carmen           Campeche    24117
55            1072                                        EQUIPO ESPECIAL CAM, S. DE R.L. DE C.V.          -----                                                   Av. del Regidor 43                      Exhacienda Coapa                      Tlalpan   Ciudad de México    14390
56             NaN                                  EQUIPO Y SEÑALAMIENTO INDUSTRIAL DE CHIHUAHUA   ESI100531JD9                                                    Av. Mirador 7724                     Colinas del Valle                    Chihuahua   Chihuahua Mexico.    31217
57            1042                         ESCUELA DE BOMBEROS SERGIO ARTURO CAMACHO ARROYO, A.C.   EBS150507964                                          Alfonso García García 10507                           Deportistas                    Chihuahua          Chihuahua    31125
58             NaN                               Especialidades Quimicas en tratamientos de agua    EQT120203G26                                                      Calle 10-A 1939                            Ferrocaril                      Jalisco            Jalisco    44440
59             NaN                                                         ESSILOR TIJUANA OPTICA   ETO141009IN6                                               GEORGE WASHINGTON 9701                                   NaN                    CHIHUAHUA          CHIHUAHUA    31114

--- SHEET: BD2 ---
Shape: (318, 4)
                                  0                      1                  2                                        3
0                            Nombre               Teléfono            Celular                       Correo electrónico
1                    Daniel Collazo  81-83178250 ext. 2117                NaN                     jdc@inova-mexico.com
2                      Abel Arevalo           55 7929 1248                ---         abel_arevalo_mendez@tcenergy.com
3             Abraham Álvarez Trejo         (272) 728 7009     (272) 728 1149                abraham.alvarez@bayer.com
4                   Adelita Barrera           55 3208 2484               ----                    abarrera@safeclimb.mx
5            Adolfo Calderon Laguna                    NaN                NaN              adolfo.calderon@bachoco.net
6                     Adrián Guzmán         (72) 2275 5000          ext. 5082                          aguzman@scj.com
7          Adriana Romina Hernandez                    NaN                NaN                                      NaN
8             Agustín Santos Gamboa         (55) 2626 1512              -----                                    -----
9                  Alberto Castañon                    NaN                NaN          alberto.castanon@bardahl.com.mx
10                Alberto Hernández           55 4325 5258       55 4325 5258                   ahernandez@siprovi.com
11                   Alberto Matiaz             5515878986         5515878986  ventas2lim@laboratoriosmetalplastic.com
12                   Alberto Torres         (444) 144 0810     (444) 428 9642                 alberto.torres@engie.com
13             Alejandro Valenzuela                    NaN                NaN                                      NaN
14              Alessandro Morvillo         (55) 7978 6139              -----           alessandro.morvillo@saipem.com
15  Alma Angélica Martínez Sandoval             3322557624              -----               amsandoval@metrolab.com.mx
16               Alma Delia Medrano                 ------             ------         almacenamiento.medrano@bayer.com
17                     Alma Ornelas           461 109 8386                ---                 alma.ornelas@bachoco.net
18                     Álvaro Ortiz         (72) 2508 9555              -----                  alvaro.ortiz@ciaosa.com
19                   Amayrani López         (272) 728 7276     (272) 117 8234            alopez@hlglobalelectric.com\n
20                     Ana Yerania            55 3825 0381       55 3825 0381                    ana.yerania@engie.com
21                   Andrea Ortega              4421966735                NaN                   copacsa_07@hotmail.com
22                   Andrés Ahumada         (833) 230 3812     (833) 300 7212                 andres.ahumada@engie.com
23                  Angélica Cortes                    NaN                NaN           angelica.cortes@neolpharma.com
24               Antonio Deana Mata             2221741472                ---                antoniodeana@yahoo.com.mx
25                     Antonio Piña             5651070123                NaN                  antonio.pina@alpura.com
26                      ARELI SALAS       (55) 20-90-88-00   (55) 20-90-88-00                    areli.salas@engie.com
27          Ariel Sánchez Hernández           449 968 2100       449 968 2100     Ariel.SanchezHernandez@compas-mx.com
28          Ariel Sánchez Hernández           449968 2100        449968 2100      Ariel.SanchezHernandez@compas-mx.com
29               Arisbeth Hernandez                    NaN      52 7774410323                                      NaN
30               Arisbeth Hernandez                    NaN         5547386900        arisbeth.hernandez@neolpharma.com
31                Armando Gutierrez                    NaN       33 1605 3642             armando.gutierrez@engie.com 
32                     Arturo Perez                    NaN         2722604768         arturo.perezolivera@heineken.com
33                     Arturo Yañez             8711066983               ----                     ayanez@IENova.com.mx
34                  Athena Tiburcio                  -----     (55) 4488 8536            a.tiburcio@questintegrity.com
35                  Aurelio Morales         (55) 5133 1000              -----                                    -----
36                      Belén Duran             5546874275         5546874275       o.salazar@estrategiaypromocion.com
37                 Berenice Almaraz           729 367 9197                NaN                      almaraz_b@htmc.aero
38                 Berenice Almaraz             7293679197                NaN                      almaraz_b@htmc.aero
39                  Bernardo Flores             8445925404                ---               maguilarrebollar@gmail.com
40                   Brayan Sánchez             5591960674               ----                 brayan.sanchez@engie.com
41            Brenda Viridiana Maya                    ---         8682810687                      brenda.maya@iema.mx
42                  Carlos Balderas             6682655210                NaN             carlos_balderas@tcenergy.com
43             Carlos Eduardo Gomez                  -----              -----            carloseduardo.gomez@bayer.com
44           Carlos Eduardo Lechuga             5514772428                NaN                                      NaN
45          Carlos Eduardo Lechuga              5514772428                NaN                                      NaN
46          Carlos Eduardo Lechuga                     NaN     55-14-77-24-28              auxcompras@fuegoygas.com.mx
47                  Carlos Machorro             6188153954               ----            CMachorro@sempraglobal.com.mx
48                     Carmen Reyes           55 4473 0186                NaN                                      NaN
49  Cecilia Elizabeth Vargas Moreno           477 420 1418                ---                 Cecilia.vargas@engie.com
50                   Cecilia Ocampo         (72) 2275 5000              -----                          dccampo@scj.com
51              Celestino Hernandez                    NaN                NaN         celestino_hernandez@tcenergy.com
52                  Celina Bermudez           55 7868 2545                NaN             celina_bermudez@tcenergy.com
53                   César Poblanno         (55) 4171 3105     (55) 3223 9066                  cpoblanno@bunkertec.net
54                  Christian López         (55) 5352 3054     (55) 4866 9467               christianclapp@live.com.mx
55                  Claudia Ramirez             2371196084               ----             cramirez@igsaservices.com.mx
56    Crhistian Ulises Cortes Reyes           722 663 9302       722 663 9302                     ccortes@laycc.com.mx
57                  Cristina Torres         (55) 5367 7028     (55) 1697 3283                  macryfventas1@gmail.com
58                   Daniel Camacho             8111930643               ----                     dcamacho@naturgy.com
59                  Daniel Esquivel         (55) 2237 2306     (55) 4909 7358                        atencion@ieend.mx


```

```python
import openpyxl

wb = openpyxl.load_workbook("26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx", data_only=False)
for name in ['1_App', '2_Chk', '3_Diag', '4_Cot', '5_DatosC', '6_Cert']:
    ws = wb[name]
    print(f"=== FORMULAS IN {name} ===")
    for r in range(1, ws.max_row+1):
        for c in range(1, ws.max_column+1):
            val = ws.cell(r, c).value
            if isinstance(val, str) and val.startswith('='):
                print(f"  {ws.cell(r, c).coordinate}: {val}")


```

```text
=== FORMULAS IN 1_App ===
=== FORMULAS IN 2_Chk ===
  B4: ='1_App'!D5
  D4: ='1_App'!D7
  B5: ='1_App'!D6
  H5: ='1_App'!D13
  H6: ='1_App'!D14
  A7: ='1_App'!D8
  C7: ='1_App'!D9
  D7: ='1_App'!D10
  E7: ='1_App'!D11
  F7: ='1_App'!D12
  H7: ='1_App'!D15
  F12: =F11+7
  C14: ='1_App'!D21
  H14: ='1_App'!D22
  H15: ='1_App'!D23
  H16: ='1_App'!D24
  H17: ='1_App'!D25
=== FORMULAS IN 3_Diag ===
  B4: ='1_App'!D5
  D4: ='1_App'!D7
  B5: ='1_App'!D6
  H5: ='1_App'!D13
  H6: ='1_App'!D14
  A7: ='1_App'!D8
  C7: ='1_App'!D9
  D7: ='1_App'!D10
  E7: ='1_App'!D11
  F7: ='1_App'!D12
  H7: ='1_App'!D15
  C12: ='1_App'!D21
  G12: ='1_App'!D22
  G13: ='1_App'!D23
  G14: ='1_App'!D24
  A19: ='2_Chk'!D19
  I19: =(H19*2.516)/50.36
  A20: ='2_Chk'!D20
  A21: ='2_Chk'!D21
  A22: ='2_Chk'!D22
  A23: ='2_Chk'!D23
  A24: ='2_Chk'!D24
=== FORMULAS IN 4_Cot ===
  C7: ='1_App'!D6
  C8: ='1_App'!D21
  C9: ='1_App'!D22
  C10: ='1_App'!D23
  C11: ='1_App'!D24
=== FORMULAS IN 5_DatosC ===
  A10: ='2_Chk'!D19
  B10: ='3_Diag'!E19
  C10: ='3_Diag'!F19
  D10: ='3_Diag'!G19
  F10: ='2_Chk'!E19
  N10: =(H10*2.516)/50.36
  O10: =(I10*2.516)/50.36
  P10: =(J10*2.516)/50.36
  Q10: =FIXED(N10,$G10)
  R10: =FIXED(O10,$G10)
  S10: =FIXED(P10,$G10)
  T10: =N10-Q10
  U10: =O10-R10
  V10: =P10-S10
  W10: =AVERAGE(N10:P11)
  X10: =AVERAGE(N10:P10)-C10
  Y10: =F30
  A11: ='2_Chk'!D20
  B11: ='3_Diag'!E20
  C11: ='3_Diag'!F20
  D11: ='3_Diag'!G20
  F11: ='2_Chk'!E20
  G11: =IF(F11=1,0,(IF(F11=0.1,1,(IF(F11=0.01,2,"revisar")))))
  Q11: =FIXED(K11,$G11)
  R11: =FIXED(L11,$G11)
  S11: =FIXED(M11,$G11)
  T11: =K11-Q11
  U11: =L11-R11
  V11: =M11-S11
  W11: =AVERAGE(K11:M11)
  X11: =AVERAGE(K11:M11)-C11
  Y11: =F38
  A12: ='2_Chk'!D21
  B12: ='3_Diag'!E21
  C12: ='3_Diag'!F21
  D12: ='3_Diag'!G21
  F12: ='2_Chk'!E21
  G12: =IF(F12=1,0,(IF(F12=0.1,1,(IF(F12=0.01,2,"revisar")))))
  Q12: =FIXED(K12,$G12)
  R12: =FIXED(L12,$G12)
  S12: =FIXED(M12,$G12)
  T12: =K12-Q12
  U12: =L12-R12
  V12: =M12-S12
  W12: =AVERAGE(K12:M12)
  X12: =AVERAGE(K12:M12)-C12
  Y12: =F46
  A13: ='2_Chk'!D22
  B13: ='3_Diag'!E22
  C13: ='3_Diag'!F22
  D13: ='3_Diag'!G22
  F13: ='2_Chk'!E22
  G13: =IF(F13=1,0,(IF(F13=0.1,1,(IF(F13=0.01,2,"revisar")))))
  Q13: =FIXED(K13,$G13)
  R13: =FIXED(L13,$G13)
  S13: =FIXED(M13,$G13)
  T13: =K13-Q13
  U13: =L13-R13
  V13: =M13-S13
  W13: =AVERAGE(K13:M13)
  X13: =AVERAGE(K13:M13)-C13
  Y13: =F54
  A14: ='2_Chk'!D23
  B14: ='3_Diag'!E23
  C14: ='3_Diag'!F23
  D14: ='3_Diag'!G23
  G14: =IF(F14=1,0,(IF(F14=0.1,1,(IF(F14=0.01,2,"revisar")))))
  Q14: =FIXED(K14,$G14)
  R14: =FIXED(L14,$G14)
  S14: =FIXED(M14,$G14)
  T14: =K14-Q14
  U14: =L14-R14
  V14: =M14-S14
  W14: =AVERAGE(K14:M14)
  X14: =AVERAGE(K14:M14)-C14
  Y14: =F61
  A15: ='2_Chk'!D24
  B15: ='3_Diag'!E24
  C15: ='3_Diag'!F24
  D15: ='3_Diag'!G24
  G15: =IF(F15=1,0,(IF(F15=0.1,1,(IF(F15=0.01,2,"revisar")))))
  Q15: =FIXED(K15,$G15)
  R15: =FIXED(L15,$G15)
  S15: =FIXED(M15,$G15)
  T15: =K15-Q15
  U15: =L15-R15
  V15: =M15-S15
  W15: =AVERAGE(K15:M15)
  X15: =AVERAGE(K15:M15)-C15
  Y15: =F70
  A24: =CONCATENATE("Magnitud: ",A10,"   Unidades:",B10)
  B26: =C10
  C26: =D10/E10
  F26: =C26*E26
  H26: =100*F26^2/F$29^2
  B27: =AVERAGE(N10:P10)
  C27: =1.32*STDEV(N10:P10)/SQRT(3)
  F27: =C27*E27
  H27: =100*F27^2/F$29^2
  C28: =B28/SQRT(12)
  F28: =C28*E28
  H28: =100*F28^2/F$29^2
  F29: =SQRT(SUMSQ(F26:F28))
  I29: =SUM(H26:I28)
  F30: =2*F29
  A32: =CONCATENATE("Magnitud: ",A11,"   Unidades:",B11)
  B34: =C11
  C34: =D11/E11
  D34: =D26
  F34: =C34*E34
  H34: =100*F34^2/F$37^2
  B35: =AVERAGE(K11:M11)
  C35: =STDEVA(K11:M11)/SQRT(3)
  D35: =D27
  F35: =C35*E35
  H35: =100*F35^2/F$37^2
  B36: =F11
  C36: =B36/SQRT(12)
  D36: =D28
  F36: =C36*E36
  H36: =100*F36^2/F$37^2
  F37: =SQRT(SUMSQ(F34:F36))
  I37: =SUM(H34:I36)
  F38: =2*F37
  A40: =CONCATENATE("Magnitud: ",A12,"   Unidades:",B12)
  B42: =C12
  C42: =D12/E12
  D42: =D34
  F42: =C42*E42
  H42: =100*F42^2/F$45^2
  B43: =AVERAGE(K12:M12)
  C43: =STDEVA(K12:M12)/SQRT(3)
  D43: =D35
  F43: =C43*E43
  H43: =100*F43^2/F$45^2
  B44: =F12
  C44: =B44/SQRT(12)
  D44: =D36
  F44: =C44*E44
  H44: =100*F44^2/F$45^2
  F45: =SQRT(SUMSQ(F42:F44))
  I45: =SUM(H42:I44)
  F46: =2*F45
  A48: =CONCATENATE("Magnitud: ",A13,"   Unidades:",B13)
  B50: =C13
  C50: =D13/E13
  D50: =D42
  F50: =C50*E50
  H50: =100*F50^2/F$53^2
  B51: =AVERAGE(K13:M13)
  C51: =STDEVA(K13:M13)/SQRT(3)
  D51: =D43
  F51: =C51*E51
  H51: =100*F51^2/F$53^2
  B52: =F13
  C52: =B52/SQRT(12)
  D52: =D44
  F52: =C52*E52
  H52: =100*F52^2/F$53^2
  F53: =SQRT(SUMSQ(F50:F52))
  I53: =SUM(H50:I52)
  F54: =2*F53
  A56: =CONCATENATE("Magnitud: ",A14)
  B58: =C14
  C58: =D14/E14
  F58: =C58*E58
  H58: =100*F58^2/F$53^2
  B59: =AVERAGE(K14:M14)
  C59: =STDEVA(K14:M14)/SQRT(3)
  F59: =C59*E59
  H59: =100*F59^2/F$53^2
  B60: =F14
  C60: =B60/SQRT(12)
  F60: =C60*E60
  H60: =100*F60^2/F$53^2
  F61: =SQRT(SUMSQ(F58:F60))
  I61: =SUM(H58:I60)
  F62: =2*F61
  A65: =CONCATENATE("Magnitud: ",A15)
  B67: =C15
  C67: =D15/E15
  F67: =C67*E67
  H67: =100*F67^2/F$53^2
  B68: =AVERAGE(K15:M15)
  C68: =STDEVA(K15:M15)/SQRT(3)
  F68: =C68*E68
  H68: =100*F68^2/F$53^2
  B69: =F15
  C69: =B69/SQRT(12)
  F69: =C69*E69
  H69: =100*F69^2/F$53^2
  F70: =SQRT(SUMSQ(F67:F69))
  I70: =SUM(H67:I69)
  F71: =2*F70
=== FORMULAS IN 6_Cert ===
  Q5: ='2_Chk'!F11
  E6: ='1_App'!C45
  Q6: =S9
  E9: ='1_App'!D6
  M9: ='1_App'!D22
  S9: ='5_DatosC'!D3
  E10: ='1_App'!D8&"
"&'1_App'!D9&" 
"&'1_App'!D10&", "&'1_App'!D11&" 
"&"CP."&" "&'1_App'!D12

  M10: ='1_App'!D23
  S10: =S9+365
  M11: ='1_App'!D24
  E12: ='1_App'!D13
  M12: ='1_App'!$D$25
  E13: ='1_App'!D14
  M13: =AVERAGE('5_DatosC'!B4,'5_DatosC'!B18)
  E14: ='1_App'!D15
  M14: =AVERAGE('5_DatosC'!B6,'5_DatosC'!B20)
  E15: ='1_App'!D5
  M15: =AVERAGE('5_DatosC'!B5,'5_DatosC'!B19)
  C20: ='2_Chk'!D19
  D20: ='3_Diag'!E19
  E20: ='3_Diag'!B19
  F20: ='3_Diag'!C19
  G20: ='3_Diag'!D19
  J20: ='5_DatosC'!C10
  K20: ='3_Diag'!I19
  L20: =K20-J20
  M20: ='5_DatosC'!N10
  N20: ='5_DatosC'!O10
  O20: ='5_DatosC'!P10
  P20: ='5_DatosC'!W10
  Q20: =IF('5_DatosC'!X10<>P20-J20,"Revisar",P20-J20)
  S20: ='5_DatosC'!Y10
  C21: ='2_Chk'!D20
  D21: ='3_Diag'!E20
  E21: ='3_Diag'!B20
  F21: ='3_Diag'!C20
  G21: ='3_Diag'!D20
  J21: ='5_DatosC'!C11
  K21: ='3_Diag'!I20
  L21: =K21-J21
  M21: ='5_DatosC'!K11
  N21: ='5_DatosC'!L11
  O21: ='5_DatosC'!M11
  P21: =AVERAGE(M21:O21)
  Q21: =IF('5_DatosC'!X11<>P21-J21,"Revisar",P21-J21)
  S21: ='5_DatosC'!Y11
  C22: ='2_Chk'!D21
  D22: ='3_Diag'!E21
  E22: ='3_Diag'!B21
  F22: ='3_Diag'!C21
  G22: ='3_Diag'!D21
  J22: ='5_DatosC'!C12
  K22: ='3_Diag'!I21
  L22: =K22-J22
  M22: ='5_DatosC'!K12
  N22: ='5_DatosC'!L12
  O22: ='5_DatosC'!M12
  P22: =AVERAGE(M22:O22)
  Q22: =IF('5_DatosC'!X12<>P22-J22,"Revisar",P22-J22)
  S22: ='5_DatosC'!Y12
  C23: ='2_Chk'!D22
  D23: ='3_Diag'!E22
  E23: ='3_Diag'!B22
  F23: ='3_Diag'!C22
  G23: ='3_Diag'!D22
  J23: ='5_DatosC'!C13
  K23: ='3_Diag'!I22
  L23: =K23-J23
  M23: ='5_DatosC'!K13
  N23: ='5_DatosC'!L13
  O23: ='5_DatosC'!M13
  P23: =AVERAGE(M23:O23)
  Q23: =IF('5_DatosC'!X13<>P23-J23,"Revisar",P23-J23)
  S23: ='5_DatosC'!Y13
  C24: ='2_Chk'!D23
  D24: ='3_Diag'!E23
  E24: ='3_Diag'!B23
  F24: ='3_Diag'!C23
  G24: ='3_Diag'!D23
  J24: ='5_DatosC'!C14
  K24: ='3_Diag'!I23
  L24: =K24-J24
  M24: ='5_DatosC'!K14
  N24: ='5_DatosC'!L14
  O24: ='5_DatosC'!M14
  P24: =AVERAGE(M24:O24)
  Q24: =IF('5_DatosC'!X14<>P24-J24,"Revisar",P24-J24)
  S24: ='5_DatosC'!Y14
  C25: ='2_Chk'!D24
  D25: ='3_Diag'!E24
  E25: ='3_Diag'!B24
  F25: ='3_Diag'!C24
  G25: ='3_Diag'!D24
  J25: ='5_DatosC'!C15
  K25: ='3_Diag'!I24
  L25: =K25-J25
  M25: ='5_DatosC'!K15
  N25: ='5_DatosC'!L15
  O25: ='5_DatosC'!M15
  P25: =AVERAGE(M25:O25)
  Q25: =IF('5_DatosC'!X15<>P25-J25,"Revisar",P25-J25)
  S25: ='5_DatosC'!Y15
  D41: ='5_DatosC'!G17
  O41: ='5_DatosC'!G21


```

# Documento de Requerimientos de Software (SRS)

**Proyecto:** Plataforma Web de Gestión Integral de Laboratorio de Calibración (LIMS) — **Enjoy Safety S.A. de C.V.**

**Versión:** 1.0

**Basado en:** Flujo operativo y metrológico actual (`FA71.1_0`, `FM74.1_0`, `FM74.2_0`, `FA71.2_0`, `FM72.1_1`, `FM78.1_0` y catálogos `BD1`/`BD2`).

---

## 1. Propósito y Problemática Actual

Actualmente, el Laboratorio de Calibración de Detectores de Gas de **Enjoy Safety** opera mediante un libro de Excel por cada equipo/orden de servicio (ej. `26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx`), lo cual genera las siguientes problemáticas críticas:

1. **Duplicidad y captura manual propensa a error:** Los datos del cliente, contacto y del detector (marca, modelo, serie, sensores) se repiten o enlazan manualmente a través de 6 pestañas distintas.
2. **Desconexión comercial (Cotización externa):** La etapa de cotización (`4_Cot` / `FA71.2_0`) depende de una URL externa fuera del flujo central.
3. **Riesgo metrológico y normativo (ISO/IEC 17025):**

* Control manual de fechas de caducidad de los Materiales de Referencia Certificados (MRC / cilindros patrón), con riesgo de usar gases vencidos.
* Cálculos de incertidumbre (GUM / JCGM-100:2008) y conversiones de unidades (`%LEL` a `%VOL` / `cmol·mol⁻¹`, `ppm` a `µmol·mol⁻¹`) implementados en bloques de celdas estáticos que deben editarse manualmente si cambia el número o tipo de sensores.
* Falta de validación automática de redondeo respecto a la resolución del instrumento (`Chk_Decimal`).

1. **Falta de trazabilidad centralizada:** No existe un repositorio relacional único para historial de calibraciones por número de serie, control de resguardo (plazo de 2 años) ni alertas de recalibración para clientes.

**Objetivo del Sistema:** Desarrollar una aplicación web centralizada tipo **LIMS (Laboratory Information Management System)** que digitalice de extremo a extremo el ciclo de vida de calibración de detectores de gas portátiles y fijos, garantizando integridad de datos, cumplimiento metrológico y generación automatizada de formatos controlados.

---

## 2. Roles y Perfiles de Usuario

| Rol | Responsabilidades en el Sistema | Formatos / Módulos Asociados |
| --- | --- | --- |
| **Recepción / Atención a Clientes** | Alta de clientes/contactos, registro de solicitud, checklist de recepción, carga de evidencia fotográfica, entrega de equipo. | Solicitud (`FA71.1_0`), Checklist (`FM74.1_0`) |
| **Ejecutivo Comercial / Ventas** | Generación, envío y seguimiento de aprobación de cotizaciones vinculadas al diagnóstico. | Cotización (`FA71.2_0`) |
| **Técnico en Calibración** | Ejecución de diagnóstico inicial, selección de cilindros MRC vigentes, captura de condiciones ambientales y lecturas de calibración. | Diagnóstico (`FM74.2_0`), Datos de Calibración (`FM72.1_1`) |
| **Supervisor de Laboratorio** | Revisión técnica intermedia de hojas de trabajo y cálculos metrológicos. | Datos de Calibración (`FM72.1_1`) |
| **Gerente Técnico** | Revisión de capacidad técnica, aprobación de diagnóstico, autorización de resultados y firma de certificados. | Todos los formatos (`FA71.1_0` a `FM78.1_0`) |
| **Administrador del Sistema** | Gestión de usuarios, catálogos de MRC, procedimientos, plantillas de formatos y parámetros de cálculo. | Catálogos Maestros y Auditoría |

---

## 3. Requerimientos Funcionales (Módulos del Flujo Operativo)

### Módulo 1: Gestión de Clientes, Contactos y Equipos (Catálogos Maestros)

* **RF-1.1 Directorio de Clientes (Migración de `BD1`):** CRUD de empresas con No. de Cliente autogenerado o editable, Razón Social, validación de RFC (SAT), y dirección desglosada (Calle y número, Colonia, Municipio/Delegación, Estado, CP).
* **RF-1.2 Agenda de Contactos (Migración de `BD2`):** Relación *1 a N* entre Clientes y Contactos (Nombre, Teléfono, Celular, Correo electrónico), permitiendo seleccionar el contacto solicitante con autocompletado y evitar duplicados detectados en el Excel actual.
* **RF-1.3 Padrón de Detectores de Gas:** Registro histórico por **Número de Serie** (único por marca/modelo), almacenando descripción, marca (ej. GMI, MSA, BW, Dräger), modelo (ej. GS700), tipo de equipo (Portátil / Fijo), ID interno del cliente y configuración de sensores instalados (ej. `EX %VOL`, `O₂`, `H₂S`, `CO`, `EX ppm`) con su resolución y decimales.

### Módulo 2: Solicitud y Revisión de Capacidad del Laboratorio (`FA71.1_0` — Hoja `1_App`)

* **RF-2.1 Captura de Solicitud:** Selección de cliente/equipo, condiciones comerciales (*Contado, Crédito, Anticipo*) y requisitos de medición (magnitud: *Fracción de cantidad de sustancia*, método: *Comparación directa con MRC*, alcance e incertidumbre requerida).
* **RF-2.2 Matriz de Verificación de Capacidad:** Formulario booleano (Sí/No + campo de alternativas/observaciones) sobre capacidad de método, equipo, personal competente, tiempo de entrega, subcontratación y desviaciones.
* **RF-2.3 Dictamen y Asignación de Folio:** Solo el rol *Gerente Técnico* podrá emitir el dictamen final (*Es capaz / No es capaz* y *Se recomienda aprobar / No aprobar*), asignando automáticamente el **No. de Certificado / Informe** consecutivo (formato `AA-NNNN`, ej. `26-0477`).

### Módulo 3: Recepción y Checklist de Entrada (`FM74.1_0` — Hoja `2_Chk`)

* **RF-3.1 Logística de Entrada:** Registro de método de envío (*Entrega Personal* o *Paquetería* con No. de guía), fecha de recepción, fecha estimada de término (calculada por SLA configurable, ej. +7 días) y usuario que recibe.
* **RF-3.2 Checklist de Accesorios e Integridad Física:**
* Accesorios recibidos: Cargador, Batería(s), Accesorios de calibración, Certificado anterior, Documentación (manual/software).
* Revisión previa: Fecha de calibración vencida, Tornillos completos, Buen estado de carcasa, Equipo enciende, Buen estado de pantalla.

* **RF-3.3 Reporte Fotográfico:** Carga directa de fotografías (desde cámara móvil o archivo) del estado físico al ingreso, vinculadas al folio de servicio.
* **RF-3.4 Control de Almacenaje (Regla de 2 años):** Registro de ubicación física en laboratorio y generación de alertas automáticas de vencimiento de resguardo (máximo 2 años antes de pasar a disposición del laboratorio).

### Módulo 4: Inventario de Gases Patrón (MRC) y Diagnóstico (`FM74.2_0` — Hoja `3_Diag`)

* **RF-4.1 Catálogo de Cilindros MRC:** Administración de lotes de gas patrón (Marca ej. LINDE, No. Lote ej. `L-605162`, Fecha de caducidad, Componentes/gases en el cilindro, Valor certificado, Incertidumbre expandida $\pm U$ con $k=2$, Unidades y Trazabilidad a CENAM).
* **RF-4.2 Bloqueo por Caducidad:** El sistema debe **impedir seleccionar** cilindros MRC cuya fecha de caducidad sea menor o igual a la fecha actual de prueba.
* **RF-4.3 Registro de Diagnóstico Inicial:**
* Ejecución de 1 lectura inicial (*As-Found*) por cada sensor contra el MRC seleccionado.
* Conversión automática de lectura cruda a unidades SI cuando aplique (ej. lectura `51 %LEL` convertida a `2.547975 cmol·mol⁻¹`) y cálculo inmediato del **Error Inicial** ($\text{Lectura Inicial} - \text{Valor Certificado}$).
* Registro de medidas correctivas requeridas (Parte externa / Parte interna: Aplica / No aplica) y observaciones técnicas.

### Módulo 5: Cotización Integrada (`FA71.2_0` — Hoja `4_Cot`)

* **RF-5.1 Generación de Cotización Nativa:** Reemplazar el enlace externo actual por un módulo interno donde Ventas genere el No. de Cotización a partir de los hallazgos del Diagnóstico (calibración estándar + mantenimientos correctivos o reemplazo de sensores).
* **RF-5.2 Flujo de Aprobación:** Envío de cotización en PDF al correo del contacto y cambio de estatus de la orden (*Pendiente de aprobación* $\rightarrow$ *Aprobada* / *Rechazada*) para habilitar la fase de calibración.

### Módulo 6: Ejecución de Calibración y Motor Metrológico (`FM72.1_1` — Hoja `5_DatosC`)

* **RF-6.1 Condiciones Ambientales (Iniciales y Finales):** Registro de Temperatura ($^\circ\text{C}$), Humedad Relativa ($\%$) y Presión Atmosférica ($\text{hPa}$), calculando automáticamente los promedios para el certificado.
* **RF-6.2 Captura de Mediciones (3 repeticiones por sensor):**
* Captura de $L_1, L_2, L_3$ por cada canal/sensor activo.
* Soporte para sensores de explosividad con conversión entre escala de lectura del equipo (ej. `%LEL`) y fracción molar (`cmol·mol⁻¹`), manteniendo validación automática de redondeo acorde a la resolución del instrumento (`Chk_Decimal`).

* **RF-6.3 Motor de Cálculo de Incertidumbre (Guía GUM / JCGM-100:2008):**
* Cálculo dinámico por cada sensor evaluando las fuentes de incertidumbre:

1. **MRC:** Distribución Normal ($u_i = U_{\text{MRC}} / k$).
2. **Repetibilidad / Lectura Promedio ($L_p$):** Distribución *t*-Student o Normal según grados de libertad ($u_i = s / \sqrt{3}$).
3. **Resolución del Ítem ($\text{Res}$):** Distribución Rectangular ($u_i = \text{Res} / (2\sqrt{3})$).

* Cálculo automático de: Lectura Promedio ($L_p$), Error Promedio ($L_p - \text{Valor Certificado}$), Incertidumbre Combinada ($u_c = \sqrt{\sum (c_i \cdot u_i)^2}$), Porcentaje de Contribución por fuente (validando que la suma sea exactamente $100\%$) e Incertidumbre Expandida ($U = k \cdot u_c$, con $k=2$ para $95.45\%$ de confianza).

* **RF-6.4 Flujo de Firmas y Aprobación Técnica:** Flujo secuencial de validación electrónica: *Técnico Responsable* $\rightarrow$ *Supervisor* $\rightarrow$ *Gerente Técnico*.

### Módulo 7: Emisión de Certificado de Calibración (`FM78.1_0` — Hoja `6_Cert`)

* **RF-7.1 Generación de PDF No Editable:** Una vez autorizado por el Gerente Técnico, generar el Certificado `FM78.1_0` bloqueado contra edición, consolidando: encabezado institucional, datos del cliente, datos del detector, promedios ambientales, tabla de trazabilidad de MRC, resultados de diagnóstico (medición y error inicial) y resultados de calibración ($M_1, M_2, M_3$, promedio, error promedio e incertidumbre $\pm U$), notas normativas (`SHIB 09-30` OSHA y `CEM QU-012`) y firmas digitales.
* **RF-7.2 Verificación por Código QR:** Incluir un código QR único en el certificado que dirija a una URL pública de validación de autenticidad en el dominio de Enjoy Safety.
* **RF-7.3 Notificaciones de Recalibración:** Cálculo automático de la *Fecha sugerida próxima calibración* (+1 año por defecto, configurable) con envío automático de recordatorios por correo electrónico al cliente 30 y 15 días antes del vencimiento.

---

## 4. Requerimientos No Funcionales y Arquitectura Sugerida

* **RNF-01 Integridad y Pista de Auditoría (ISO/IEC 17025):** Todo cambio en lecturas, parámetros de MRC o aprobaciones debe quedar registrado en una bitácora inmutable (*Audit Log*) con usuario, fecha/hora exacta, valor anterior y valor nuevo.
* **RNF-02 Precisión Numérica:** Los cálculos intermedios de incertidumbre deben ejecutarse en punto flotante de doble precisión (`float64` / `Decimal`) sin truncamiento intermedio, aplicando redondeo normativo únicamente en la presentación final del certificado.
* **RNF-03 Disponibilidad y Diseño Responsivo:** Interfaz optimizada tanto para escritorio (gerencia y análisis) como para tablets en mesa de laboratorio (captura de checklist y lecturas en tiempo real).
* **RNF-04 Seguridad y Control de Acceso (RBAC):** Autenticación segura, cierre de sesión por inactividad y separación estricta de permisos (un técnico no puede auto-aprobar sus propios certificados).
* **RNF-05 Stack Tecnológico Recomendado:**
* **Frontend:** React / Next.js o Vue.js + Tailwind CSS (formularios reactivos con validación en tiempo real).
* **Backend:** Node.js (NestJS) o Python (FastAPI) — ideal para el motor matemático/metrológico y generación de PDFs con WeasyPrint/Puppeteer.
* **Base de Datos:** PostgreSQL (integridad referencial estricta) + almacenamiento de objetos (S3/MinIO) para fotografías de recepción y certificados PDF firmados.

---

## 5. Modelo de Datos Entidad-Relación (Resumen)

```text
[Clientes] 1 ──< [Contactos]
[Clientes] 1 ──< [Equipos_Detectores] 1 ──< [Sensores_Equipo]
                                                   │
[Ordenes_Servicio] >── [Clientes]                  │
        │                                          │
        ├── 1:1 [Revision_Capacidad_FA71_1]        │
        ├── 1:1 [Checklist_Recepcion_FM74_1] ──< [Evidencia_Fotografica]
        ├── 1:N [Cotizaciones_FA71_2]              │
        ├── 1:N [Mediciones_Canal] >───────────────┘
        │          ├── > [Cilindros_MRC]
        │          └── 1:1 [Presupuesto_Incertidumbre_GUM]
        └── 1:1 [Certificado_Calibracion_FM78_1]

```

---

## 6. Fases de Implementación Recomendadas

1. **Fase 1 (MVP — Núcleo Operativo y Metrológico):** Migración de catálogos (`BD1`/`BD2`), gestión de órdenes, inventario de MRC con alerta de caducidad, captura de diagnóstico/calibración, motor GUM y generación automática del Certificado PDF (`FM78.1_0`).
2. **Fase 2 (Flujo Comercial y Recepción Móvil):** Módulo de cotizaciones internas (`FA71.2_0`), captura fotográfica desde tablet para el checklist `FM74.1_0` y firma electrónica avanzada.
3. **Fase 3 (Portal de Clientes y BI):** Portal de autogestión para que clientes como *TCEM Technical Services* descarguen certificados, consulten estatus en vivo y reciban alertas automáticas de recalibración.

---
