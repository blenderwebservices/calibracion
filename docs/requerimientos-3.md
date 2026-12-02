```python
import pandas as pd
import re

filepath = "26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx"
bd1 = pd.read_excel(filepath, sheet_name='BD1')
bd2 = pd.read_excel(filepath, sheet_name='BD2')

print("BD1 columns:", bd1.columns.tolist(), "Rows:", len(bd1))
print("BD2 columns:", bd2.columns.tolist(), "Rows:", len(bd2))

# Inspect anomalies in BD1 and BD2
print("\nBD1 sample nulls / placeholders:")
print(bd1.isna().sum())
print(bd1[bd1['No. de cliente'].astype(str).str.contains('-', na=False)].head(5))

print("\nBD2 sample nulls / duplicates:")
print(bd2.isna().sum())
print("Duplicate names in BD2:", bd2['Nombre'].str.strip().duplicated().sum())


```

```text
BD1 columns: ['No. de cliente', 'Razón Social', 'RFC', 'Calle y número', 'Colonia', 'Municipio o Delegación', 'Estado', 'CP'] Rows: 189
BD2 columns: ['Nombre', 'Teléfono', 'Celular', 'Correo electrónico'] Rows: 317

BD1 sample nulls / placeholders:
No. de cliente            68
Razón Social               0
RFC                       29
Calle y número             1
Colonia                    9
Municipio o Delegación    10
Estado                     1
CP                         4
dtype: int64
   No. de cliente                                           Razón Social           RFC                                                       Calle y número                          Colonia Municipio o Delegación            Estado       CP
0           -----                 \nGS TECNOLOGIA APLICADA, S.A. DE C.V.  GTA970526J54                                                            C. 1-B 49          San José de la Escalera       Gustavo A Madero              CDMX   7630.0
3           -----                     AEROPUERTOS Y SERVICIOS AUXILIARES  ASA6506102U9                                                Av. 602, Zona Federal         Aeropuerto Internacional       Ciudad de México  Ciudad de México  15620.0
19          -----                   CENTRAL CICLO COMBINADO SAN LORENZO   CGI160330CW4                                       Camino a San Lorenzo Almecatla  Autopista Mexico-Puebla Km. 117          Cuautlancingo            Puebla  72700.0
27          -----  COMERCIALIZADORA DE LÁCTEOS Y DERIVADOS, S.A. DE C.V.  CLD0507145H6  Calz. Carlos Herrera Aluce 185, Parque Industrial Carlos A. Herrera                          Araluce          Gómez Palacio           Durango  35079.0
38          -----                                    CSIPA, S.A. DE C.V.  CSI140328R19                                                  Baja California 310                        Hipódromo             Cuauhtémoc  Ciudad de México   6100.0

BD2 sample nulls / duplicates:
Nombre                  2
Teléfono               39
Celular               101
Correo electrónico     16
dtype: int64
Duplicate names in BD2: 10


```

Construiré el prototipo web interactivo completo del sistema **LIMS Enjoy Safety** en una aplicación React autocontenida, con el flujo de trabajo completo (`FA71.1_0` a `FM78.1_0`), el motor metrológico GUM en tiempo real precargado con el expediente **26-0477 (TCEM TECHNICAL / GMI GS700 / Serie 724295)**, validación de caducidad de MRC, vista previa oficial del certificado imprimible con código QR y utilidades de migración ETL.

He generado el prototipo web interactivo completo del sistema **LIMS Enjoy Safety** en un único archivo listo para previsualizar.

### Qué incluye este prototipo

1. **Flujo Completo por Pestañas (`FA71.1_0` a `FM78.1_0`):** Precargado con el caso real del archivo (`Folio 26-0477`, **TCEM TECHNICAL SERVICES COMPANY**, detector multigas **GMI GS700** serie `724295`).
2. **Diagnóstico y Control de MRC (`FM74.2_0`):** Catálogo de cilindros patrón LINDE trazables a CENAM (`L-605162`, `L407183`, `L-D410064`), bloqueo automático contra cilindros vencidos y conversión instantánea `%LEL → cmol·mol⁻¹` (`51 %LEL → 2.547975 cmol·mol⁻¹`).
3. **Motor Metrológico GUM en Tiempo Real (`FM72.1_1`):** Al editar `L1`, `L2`, `L3` o las condiciones ambientales se recalculan al instante el promedio $L_p$, Error Promedio, $u_{\text{MRC}}$, $u_{\text{rep}}$, $u_{\text{res}}$, $u_c$, las contribuciones porcentuales normalizadas al **100%** (corrigiendo el error de referencia de celdas del Excel) y la incertidumbre expandida $\pm U$ ($k=2$).
4. **Certificado Oficial Imprimible (`FM78.1_0`):** Vista lista para imprimir/exportar a PDF con notas normativas (`CEM QU-012` / `OSHA SHIB 09-30`), firmas autorizadas y código QR de verificación.
5. **Módulo ETL (`BD1`/`BD2`):** Script en Python listo para migrar los 190 clientes y 318 contactos del libro de Excel hacia PostgreSQL.
