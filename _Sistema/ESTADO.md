---
tipo: sistema
proyecto: ADS-2026 II
estado: completado y auditado en 3 niveles (UC01-UC14 al 100%)
fecha: 2026-12-01
---
# Estado del Proyecto

**Dónde quedamos:**
1. **Análisis (`DA` + `DO` + `DS`):**
   - **PlantUML (`02-Entregables/`):** `UC01`–`UC14` completos y auditados (`Flujo`, `DA`, `DS`, `DO`) y `D. Entidades.txt`.
   - **Rational Rose (`Trabajo aplicativo OFICIAL.mdl`):** Consolidado oficial con `Analysis Model` completo (`UC01`–`UC14` DA, DO y DS aprobados; nota: incorporar el rombo de `username` duplicado en `UC04` si se reexporta Rose).
2. **Diseño (`DS. Diseno.txt` + `DO. Diseno.txt` + `APPWEB/`):**
   - **Manuales e informes oficiales:** `_Sistema/Reglas-Diseno-PlantUML-Rose.md`, `_Sistema/Reglas-Auditoria-3-Niveles.md` y `_Sistema/Observaciones.md` (**100% conforme**).
   - **PlantUML (`02-Entregables/`):** **`UC01`–`UC14` (`14/14`) completos y auditados en 3 niveles**, con `DS. Diseno.txt` y `DO. Diseno.txt` alineados 1:1 a sus `DA`, `DS/DO` de Análisis, `bd_cartolimp.sql` y `APPWEB/`.
   - **Implementación PHP (`APPWEB/`):** **`UC01`–`UC14` (`14/14`) completos** (`102` archivos PHP, `0` `require_once` rotos, soporte decimal `DECIMAL(10,2)` en stock y paridad literal `100%` con los `DA`).
3. **Pendiente (en herramienta externa):**
   - Volcar en Rational Rose (`Design Model` de `Trabajo aplicativo OFICIAL.mdl`) los diagramas de diseño de `UC02`, `UC03`, `UC05`–`UC09`, `UC11`–`UC14` tomando como guía directa sus `DO. Diseno.txt` y `DS. Diseno.txt`.
