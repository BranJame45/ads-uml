---
tipo: auditoria
proyecto: ADS-2026 II
estado: cerrado (100% conforme)
fecha: 2026-12-01
protocolo: _Sistema/Reglas-Auditoria-3-Niveles.md
alcance: UC01 a UC14 (DA, DS/DO Análisis, DS/DO Diseño, bd_cartolimp.sql y APPWEB/)
---
# Informe Oficial de Auditoría de 3 Niveles — CARTOLIMP (`UC01`–`UC14`)

Auditoría integral ejecutada y cerrada conforme a [`Reglas-Auditoria-3-Niveles.md`](Reglas-Auditoria-3-Niveles.md) sobre los **14 Casos de Uso** (`02-Entregables/`), el esquema SQL (`APPWEB/bd_cartolimp.sql`) y los **102 archivos PHP** (`APPWEB/`).

> **Dictamen final:** **100% CONFORME (`0` bloqueantes, `0` desalineaciones pendientes).** Todos los hallazgos de paridad fina y las 3 decisiones de criterio fueron resueltos y verificados mecánicamente en `02-Entregables/` y `APPWEB/`.

---

## NIVEL 1: `D. Actividades.txt` (`DA`) ↔ Código (`APPWEB/`)

### 1.1 Fidelidad literal de mensajes (`<Error>`, `<Aviso>`, `<Éxito>`, `<Confirmación>`)
- **[CONFORME 14/14]:** **100% de los mensajes literales** declarados en `:Mostrar panel <Tipo> "..."` en los 14 `D. Actividades.txt` existen carácter por carácter (mayúsculas, minúsculas, tildes y puntuación) en `APPWEB/`.
- **[RESUELTO] Validación de `username` duplicado en `UC04`:** Se incorporó `"El nombre de usuario ya está en uso"` (`verificarUsernameDuplicado`) en `UC04/D. Actividades.txt` (ramas Agregar y Editar), `UC04/DS. Secuencia.txt`, `UC04/DO. Objetos.txt`, `UC04/DS. Diseno.txt` y `UC04/DO. Diseno.txt`, garantizando paridad 1:1 con `controlGestionarUsuario.php`, `usuario.php` y la restricción `UNIQUE(username)` de `bd_cartolimp.sql`.
- **Nota menor heredada en `UC06`:** `getVenta.php` y `DS` desdoblan `validarCantidad()` (`'La cantidad ingresada debe ser mayor a cero'`) antes de `verificarStockProducto()`.

### 1.2 Títulos de vistas y preguntas de confirmación
- **[CONFORME 14/14]:** Todos los `cabeceraShow('...')` y preguntas de `mensajeConfirmacionShow(...)` en `UC05`, `UC06`, `UC08`, `UC09` y `UC10` coinciden literalmente con su `DA`.

### 1.3 Guardián `isset()` (`R4`) y convención de arranque
- **[CONFORME 14/14]:** Todas las búsquedas/filtros que repintan la misma vista omiten `validarBoton`, y todas las transiciones/DML sí lo validan.
- **[CRITERIO APROBADO] Arranque por menú `GET`:** Se mantiene la navegación inicial por enlaces `<a href="index<CU>.php">` (`GET` → `activar(): void`) en `shared/pantalla.php`, `formLogin.php` y `DS. Diseno.txt` sin alterar los `D. Actividades.txt`, documentado como convención oficial en `Reglas-Auditoria-3-Niveles.md`.

### 1.4 Controles UI, decimales de Stock y consultas SQL
- **[RESUELTO] Decimales de stock (`DECIMAL(10,2)`):** `0` casts `(int)` residuales sobre `stock_minimo`, `stock_fisico` o `stock_separado` en `APPWEB/` (`producto.php`, `formCatalogoCarrito.php`, `formGestionarInsumo.php`, `formEditarInsumo.php`, `controlRegistrarProduccion.php`, `formRegistrarProduccion.php`, `formRegistrarMerma.php`, `formDetalleMovimiento.php`), más inclusión de `<textarea id="descripcion" readonly>` en `formEditarInsumo.php`.
- **[RESUELTO] Búsqueda de catálogo por código en `UC06`:** Implementado `producto::obtenerProductosCatalogoFiltrados(string $textoBusqueda): array` e integrado en `controlRegistrarVenta::buscarItem()`, `UC06/DS. Diseno.txt` y `UC06/DO. Diseno.txt`, preservando intacto `obtenerProductosFiltrados()` para `UC10`.

---

## NIVEL 2: `DS. Diseno.txt` ↔ Código (`APPWEB/`)

1. **[CONFORME 14/14] Clases y métodos (`DS. Diseno.txt → APPWEB/`):** `100%` de las clases y métodos invocados existen con el mismo nombre exacto en `APPWEB/`.
2. **[RESUELTO] Firmas unificadas:**
   - `formGestionarUsuarioShow(listadoFiltrado: array, textoBusqueda: String): void` en `UC04/DS. Diseno.txt`.
   - `formPanelPrincipalShow(datosUsuario: array, listadoRoles: array): void` en `UC01`, `UC02`, `UC12` y `UC13` (`DS. Diseno.txt` y `DO. Diseno.txt`).
   - `conectarBD(): PDO` y `desconectarBD(): void` en los 14 `DO. Diseno.txt` y `DS. Diseno.txt`.
3. **[RESUELTO — CRITERIO APROBADO] Recarga post-éxito unificada:** Se agregó la recarga post-éxito (`obtenerProductosActivos()` + `formGestionarProductoShow()`) en las 3 ramas DML de `UC10/DS. Diseno.txt` (`Agregar`, `Editar`, `Dar de Baja`), quedando uniformados todos los CRUDs y módulos operativos (`UC04`–`UC14`).

---

## NIVEL 3: Paridad y Trazabilidad Cruzada entre Diagramas UML

- **3.1 `DA` ↔ `DS de Análisis` (`14/14` OK):** `0` `validarRol*` huérfanos, `14/14` ramas negativas `btnCancelar` en primer lugar, y literal exacto corregido en `UC09/DS. Secuencia.txt`.
- **3.2 `DA` ↔ `DS de Diseño` (`14/14` OK):** `100%` de textos literales del `DA` presentes en `DS. Diseno.txt` sin ramas técnicas inventadas.
- **3.3 `DS de Análisis` ↔ `DS de Diseño` (`14/14` OK):** Actor aislado (`1` única flecha `actor -> idx : activar()`), orden MVC de columnas y `btnCancelar` vía `get*` → `control*::cancelarOperacion()`.
- **3.4 `DO de Análisis` ↔ `DS de Análisis` (`14/14` OK):** `100%` de participantes y métodos declarados; atributos de stock tipados como `DECIMAL(10,2)`.
- **3.5 `DO de Diseño` ↔ `DS de Diseño` (`14/14` OK):** `100%` de clases, paquetes y herencias (`--|> pant`, `--|> db`); `+ procesarPOST(): void` en `14/14` clases `get*`; `label`/`button` en `ViewMensajeSistema` (`0` tipos Swing); y `double` en todos los campos/parámetros de stock.
- **3.6 Checklist Mecánico Final (`14/14` OK):**
  - [x] Balance de bloques `group/alt/break/opt/loop == end` en los 28 `DS`: **100% OK**.
  - [x] Balance de llaves `{ == }` en los 28 `DO`: **100% OK**.
  - [x] `0` `validarRol*` huérfanos y `0` llamadas directas `Vista -> Vista`: **100% OK**.
  - [x] `0` rutas `require_once` rotas y `0` enlaces `#` pendientes en `APPWEB/`: **100% OK**.
  - [x] `0` casts `(int)` sobre stock decimal en `APPWEB/` y `0` tipos `int`/`Swing` residuales en diagramas: **100% OK**.
  - [i] Conteo `activate`/`deactivate` desigual en `UC05`, `UC06`, `UC08`, `UC09`, `UC10`: **no es error**; corresponde al patrón válido de PlantUML en que `b_confirm` (y `get_v` en `UC06`) se activa una vez y se desactiva en cada rama del `alt Cancelar / else Aceptar`.

### Re-auditoría (2026-12-01 18:07)
Script: `scratch/audit.ps1`. Resultados: literales `DA → PHP` `0` faltantes; `DA → DS Análisis/Diseño` `0`; métodos `DS Diseño → clase PHP` `0`; métodos `DS → DO` (ambos niveles) `0`; bloques/llaves/`if-endif` `0` errores; `require_once` rotos `0`; enlaces `#` `0`; `Vista → Vista` `0`; `conectarBD(): void` `0`; `procesarPOST` faltante `0`. Las `8` coincidencias de `validarRol*` son `validarRolesSeleccionados()` de `UC04`, respaldada por el `DA` ("Debe asignar al menos un rol al usuario") — no son huérfanas.


### Auditoría puntual `UC01` (2026-12-01 18:11)
- **[RESUELTO]** `getAutenticar.php`: el `username` ya no pasa por `htmlspecialchars()` antes de consultar la BD (sólo `trim()`; la consulta es preparada). Antes, usuarios con `& ' " < >` nunca se encontraban.
- **[RESUELTO]** `UC01/DS. Diseno.txt`: `activar(): void`.
- **[RESUELTO]** `password : VARCHAR(255)` (antes `VARCHAR(8)`) en `DO. Objetos.txt` de `UC01`–`UC04`, igual que `bd_cartolimp.sql`.
- **Notas (sin cambio):** `trim()` sobre contraseñas se mantiene porque `UC02`, `UC03` y `UC04` también lo aplican al guardar; `obtenerUsuarioPorUsername` trae además `pregunta_secreta` (lo usa `UC03`); la carga en sesión ocurre en `formPanelPrincipal`; `indexAutenticarUsuario` tiene ramas de logout y de sesión ya iniciada que no están en los diagramas; `verificarPassword()` acepta contraseñas en texto plano como respaldo (se recomienda guardar todas como hash).

### Auditoría puntual `UC02` (2026-12-01 18:24)
- **[RESUELTO]** `formActualizarClave.php`: `<h1>` cambiado a "Actualizar Clave" (igual que el `DA` y `cabeceraShow`).
- **[RESUELTO]** `UC02/DS. Diseno.txt`: `actualizarPassword(id_usu: int, passwordHash: String): bool`, igual que el PHP y `DO. Diseno.txt`.
- **[RESUELTO]** `indexActualizarClave.php`: sin sesión iniciada redirige a `indexAutenticarUsuario.php` (guardia técnica de sesión, no modelada en diagramas, igual que el logout de `UC01`).
- **Notas (sin cambio):** Cancelar abre el Panel Principal (convención de `UC12`/`UC13`); `verificarPasswordActual()` acepta texto plano como respaldo, igual que `UC01`.

### Auditoría puntual `UC03` (2026-12-01 18:27)
- **[RESUELTO]** `formBuscarUsuario.php`, `formPreguntaSecreta.php`, `formNuevaClave.php`: `<h1>` alineados a "Recuperar Clave", "Pregunta Secreta" y "Nueva Clave" (igual que `cabeceraShow` y el `DA`).
- **[RESUELTO]** `UC03/DS. Diseno.txt`: `actualizarPassword(id_usu: int, passwordHash: String): bool`, y retirado `id_usu: int` de las flechas `POST(...)` en los pasos 2 y 3 (en PHP se lee de `$_SESSION['recuperar_id_usu']`).
- **Nota (sin cambio):** usuarios creados por `UC04` no tienen `pregunta_secreta`/`respuesta_secreta` configuradas (limitación del alcance actual).

### Auditoría puntual `UC04` (2026-12-01 18:28)
- **[RESUELTO]** `getUsuario.php`: retirado `htmlspecialchars()` en los campos de entrada (`documento`, `nombre_completo`, `username`) al agregar y editar para evitar doble escape en BD y desajuste con `UC01` (se mantiene `trim()` + PDO preparado).
- **[RESUELTO]** `formAgregarUsuario.php`: `<h1>` alineado a "Nuevo Usuario".
- **[RESUELTO]** `UC04/DS. Diseno.txt:28`: `Activar` → `activar(): void`.
- **[RESUELTO]** `indexGestionarUsuario.php`: agregada guardia de sesión hacia `indexAutenticarUsuario.php`.

### Auditoría puntual `UC05` (2026-12-01 18:31)
- **[RESUELTO]** `formAgregarCliente.php`, `formEditarCliente.php`, `formHistorialCliente.php`: `<h1>` alineados a "Nuevo Cliente", "Editar Cliente" e "Historial de Compras" (igual que `cabeceraShow` y el `DA`).
- **[RESUELTO]** `indexGestionarCliente.php`: agregada guardia de sesión hacia `../ModuloSeguridad/indexAutenticarUsuario.php`.

### Auditoría puntual `UC06` (2026-12-01 18:32)
- **[RESUELTO]** `formSeleccionCliente.php`, `formCobroReserva.php`, `formCatalogoCarrito.php`, `formCobroFinal.php`: `<h1>` alineados a "Selección de Cliente", "Cobro de Reserva", "Catálogo y Carrito" y "Cobro Final" (igual que `cabeceraShow` y el `DA`).
- **[RESUELTO]** `indexRegistrarVenta.php`: agregada guardia de sesión hacia `../ModuloSeguridad/indexAutenticarUsuario.php`.
- **Notas (sin cambio):** `validarCantidad()` mantiene el mensaje aparte de cantidad > 0 (del `DS`); el éxito de venta completada se muestra como banner en `formVistaComprobanteShow()`.

### Auditoría puntual `UC07` (2026-12-01 18:34)
- **[RESUELTO]** `formRegistrarReclamo.php`: `<h1>` alineado a "Registrar Reclamo".
- **[RESUELTO]** `UC07/DS. Diseno.txt:167`: retirados `cantidadVendida` y `precio_unitario` de la flecha `POST(...)` (en PHP se leen desde `$_SESSION['reclamo_detalle']`).
- **[RESUELTO]** `indexAtenderReclamo.php`: agregada guardia de sesión hacia `../ModuloSeguridad/indexAutenticarUsuario.php`.

### Auditoría puntual `UC08` (2026-12-01 18:36)
- **[RESUELTO]** `formAgregarProveedor.php`, `formEditarProveedor.php`: `<h1>` alineados a "Nuevo Proveedor" y "Editar Proveedor".
- **[RESUELTO]** `indexGestionarProveedor.php`: agregada guardia de sesión hacia `../ModuloSeguridad/indexAutenticarUsuario.php`.

### Auditoría puntual `UC09`–`UC14` (2026-12-01 18:37)
- **[RESUELTO]** `formGestionarInsumo.php`, `formAgregarInsumo.php`, `formEditarInsumo.php`, `formAgregarProducto.php`, `formEditarProducto.php`, `formRegistrarMerma.php`: `<h1>` alineados exactamente a `cabeceraShow(...)`.
- **[RESUELTO]** `indexGestionarInsumo.php`, `indexGestionarProducto.php`, `indexRegistrarIngreso.php`, `indexRegistrarProduccion.php`, `indexRegistrarMerma.php`, `indexGestionarMovimientos.php`: agregada guardia de sesión hacia `../ModuloSeguridad/indexAutenticarUsuario.php` (`12/12` módulos internos protegidos).
- **Cierre puntual `14/14` (`UC01`–`UC14`):** 100% auditados y conformes en PlantUML + `APPWEB/`.

### Estandarización de recepción HTTP `POST` sin `procesarPOST()` (`UC01`–`UC14`, 2026-12-01 19:27)
- **[RESUELTO]** Refactorizados los **14 archivos `get*.php`** (`APPWEB/`) para que cada clase `get*` contenga exclusivamente sus métodos de validación (`validarBoton`, `validarCampos`, etc.) y la recepción HTTP `POST` se ejecute directamente en el archivo receptor (`0` errores de sintaxis con PHP 8.5.13).
- **[RESUELTO]** Retirado `+ procesarPOST(): void` de los **14 `DO. Diseno.txt`** para lograr correspondencia 1:1 exacta con el `DS. Diseno.txt` (`POST(...)`) y el estilo estándar del modelo en Rational Rose.

### Estandarización de scripts `index*.php` sin clase ni `activar()` (`UC01`–`UC14`, 2026-12-01 19:33)
- **[RESUELTO]** Convertidos los **14 `index*.php`** en scripts puros de entrada (sin `class index*` ni método `activar()`, `0` errores de sintaxis en PHP 8.5.13).
- **[RESUELTO]** En los **14 `DS. Diseno.txt`**, la flecha inicial del actor usa la acción **`Activar`** (sin `(): void`), y en los **14 `DO. Diseno.txt`** las cajas `index*` quedan sin operación `+ activar(): void` (reflejando que son scripts disparadores y no clases POO).

### Edición de `descripcion` habilitada en `UC09` y `UC10` + `TA_ADS_V1.mdl` en repo (2026-12-02 01:28)
- **[RESUELTO]** `UC10` (Productos de limpieza) y `UC09` (Insumos químicos): campo `descripcion` habilitado como editable en `formEditarProducto.php` y `formEditarInsumo.php`, procesado en `getProducto.php` / `getInsumo.php` / `controlGestionarProducto.php` / `controlGestionarInsumo.php` y persistido en `UPDATE Producto SET nombre = ?, descripcion = ?, ...` en `producto.php`.
- **[RESUELTO]** Actualizados `D. Actividades.txt`, `DS. Secuencia.txt`, `DS. Diseno.txt` y `DO. Diseno.txt` de `UC09` y `UC10`, y actualizado e incluido [TA_ADS_V1.mdl](../02-Entregables/TA_ADS_V1.mdl) dentro del repositorio.
