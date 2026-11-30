---
tipo: sistema
proyecto: ADS-2026 II
estado: completado (Análisis, Diseño PlantUML y APPWEB UC01-UC14 al 100%)
fecha: 2026-11-30
---
# Estado del Proyecto

**Dónde quedamos:**
1. **Análisis (`DA` + `DO` + `DS`):**
   - **PlantUML (`02-Entregables/`):** `UC01`–`UC14` completos y auditados (`Flujo`, `DA`, `DS`, `DO`) y `D. Entidades.txt`.
   - **Rational Rose (`Trabajo aplicativo OFICIAL.mdl`):** Consolidado oficial con `Analysis Model` completo (`UC01`–`UC14` DA, DO y DS aprobados).
2. **Diseño (`DS. Diseno.txt` + `DO. Diseno.txt` + `APPWEB/`):**
   - **Manuales oficiales:** `_Sistema/Reglas-Diseno-PlantUML-Rose.md` y `_Sistema/Reglas-Auditoria-3-Niveles.md`.
   - **PlantUML (`02-Entregables/`):** **`UC01`–`UC14` (`14/14`) completos** con `DS. Diseno.txt` y `DO. Diseno.txt` alineados 1:1 a sus `DA` y `DS` de Análisis.
   - **Implementación PHP (`APPWEB/`):** **`UC01`–`UC14` (`14/14`) completos** en `ModuloSeguridad` (`UC01`–`UC04`), `ModuloVentas` (`UC05`–`UC07`) y `ModuloAlmacen` (`UC08`–`UC14`), con `shared/` (`pantalla`, `ViewMensajeSistema`, `mensajeConfirmacion`, `libreriaPDF`) y `Modelos/` (`conexion` + todas las entidades).
3. **Pendiente (en herramienta externa):**
   - Volcar en Rational Rose (`Design Model` de `Trabajo aplicativo OFICIAL.mdl`) los diagramas de diseño de `UC02`, `UC03`, `UC05`–`UC09`, `UC11`–`UC14` tomando como guía directa sus `DO. Diseno.txt` y `DS. Diseno.txt`.
