---
tipo: sistema
proyecto: ADS-2026 II
fecha: 2026-10-03
---
# Bitácora de Cambios

- **2026-11-28 (Sesión 10)**:
  - Verificado `Trabajo aplicativo OFICIAL.mdl` (en Descargas) y la nueva carpeta `APPWEB/` (PHP + MySQL) junto con los entregables de Diseño de `UC01` y `UC04` (`DO. Diseno.txt`, `DS. Diseno.txt`).
  - Documentada la metodología completa de Diseño (PlantUML ↔ `Trabajo aplicativo OFICIAL.mdl` `Design Model` ↔ `APPWEB/`) en `_Sistema/Reglas-Diseno-PlantUML-Rose.md` y actualizado `_Sistema/ESTADO.md`.

- **2026-11-25 (Sesión 9)**:
  - Aprobados `UC04` y `UC10` en `Trabajo aplicativo DS.mdl` (orden MVC estricto, `SelfMessView`, barra única en entidades, `cancelarOperacion` enrutado por el controlador, parámetros tipados en `Analysis Model` y `DS`).
  - Investigado `Design Model` de `TrabajoOficialZegarra.mdl` (sin editar el archivo): extraída arquitectura `shared` (`pantalla`, `ViewMensajeSistema`, `mensajeConfirmacion`), `index*`, `get*`, `control*`, `form*` separados, `POST` y `Modelos` heredando de `conexion` (`conectarBD`/`desconectarBD`).
  - Creado manual oficial `_Sistema/Reglas-Diseno-PlantUML-Rose.md`.
  - Creados `UC10/DS. Diseno.txt` y `UC10/DO. Diseno.txt` en PlantUML con trazabilidad 1:1 contra `UC10/D. Actividades.txt` y `UC10/DS. Secuencia.txt`.

- **2026-11-24 (Sesión 8)**:
  - Verificado `Trabajo aplicativo DO.mdl` (en Descargas) contra los 14 `DO. Objetos.txt`: confirmados `UCR01`–`UCR14` completos (incluyendo `UCR08`–`UCR14`, `CI_ModalDetalleIngreso` en `UCR11` y limpieza del `DO_Gestionar proveedores` antiguo en `UCR10`).
  - Sincronizada la rama `boton <Ver Detalle>` en `UC11` (`Flujo-UC11.md`, `DS. Secuencia.txt`, `DO. Objetos.txt` y `D. Entidades.txt`).
  - Actualizado `_Sistema/ESTADO.md` registrando la aprobación de los `DO` (`UCR01`–`UCR14`).

- **2026-11-24 (Sesión 7)**:
  - Limpieza de rezagos en `Reglas-Diagramas-Secuencia.md` (S8, S9, S11, Checklist) y `Reglas-Diagramas-Objetos.md` (Checklist) para alinear al 100% arranque directo `Actor → Controlador` (sin `CI_PanelPrincipal`) y prioridad de camino negativo (`Cancelar` 1º).
  - Ajustes de trazabilidad en `UC10` (`btnGuardarNuevo` / `btnGuardarCambios` en DS y DO) y `UC06` (`CI_VistaComprobante`, `btnModificarCantidad`, validación DNI/RUC en `validarComprobanteCliente`, `INNER JOIN Categoria`).
  - Creados entregables completos (`Flujo + DA + DS + DO`) de `UC01`, `UC02`, `UC03` (con pregunta y respuesta secreta), `UC05`, `UC07`, `UC09`, `UC11` y `UC14`.
  - Creados `DS. Secuencia.txt` y `DO. Objetos.txt` de `UC04`, `UC08`, `UC12` y `UC13`.
  - Actualizado `02-Entregables/D. Entidades.txt` con todos los atributos y métodos acumulados de los 14 CUS (incluyendo `pregunta_secreta` y `respuesta_secreta` en `CE_usuario`).
  - Auditoría de trazabilidad y SQL en los 14 CUS: corregida validación/filtro `estado = 'Activo'` en `UC02`, `UC03`, `UC06`, `UC12` y `UC13`, y añadida la actividad disparadora en el carril del actor en los 8 DA nuevos (en `UC01`: `Colocar URL del sistema en el navegador web`).

- **2026-11-18 (Sesión 6)**:
  - Creado `DS. Secuencia.txt` de **UC06. Registrar venta** en PlantUML (29 bloques `group`/`alt`/`opt`/`break` balanceados con 29 `end`, 100% de paridad 1:1 en los 58 métodos totales contra `DO. Objetos.txt` y `D. Actividades.txt`, e inyección probada del DO de UC06 y métodos de entidad en `Trabajo aplicativo.mdl`).
  - Creado `DO. Objetos.txt` de **UC06. Registrar venta** (actor `Vendedor`, 7 fronteras `CI_*`, controlador `CC_RegistrarVentaController`, 5 entidades `CE_cliente`, `CE_venta`, `CE_detalle_venta`, `CE_pago`, `CE_producto`, relaciones numeradas trazadas 1:1 contra `D. Actividades.txt` y `Flujo-UC06.md`).
  - Creado el **Diagrama de Entidades Consolidado** (`02-Entregables/D. Entidades.txt`) agrupado por módulos (`Seguridad`, `Ventas`, `Inventario y Producción`) con todas las entidades `CE_*`, atributos SQL, relaciones FK y métodos acumulados de `UC04`, `UC06`, `UC08`, `UC10`, `UC12` y `UC13`.
  - Corroborado y sincronizado contra el archivo Rational Rose `02-Entregables/Trabajo aplicativo.mdl` (18 entidades `CE_*`): eliminada `CE_pago` en `UC06/DO. Objetos.txt` (el pago se modela con `metodo_pago` y `registrarPago()` dentro de `CE_venta`), alineados los nombres/tipos de `CE_cliente`, `CE_venta`, `CE_detalle_venta` (`id_detalle_venta`) y `CE_producto`, y completado `02-Entregables/D. Entidades.txt` con las 18 entidades del `.mdl` (`CE_reclamo`, `CE_ingreso_mercancia`, `CE_detalle_ingreso`, `CE_movimiento_inventario`, etc.).
  - Auditoría y ajuste de `Reglas-Diagramas-Objetos.md`, `Reglas-Diagramas-Secuencia.md` y `Guia-de-Estilo.md` tomando como referencia estricta el avance validado de **UC10** (`D. Actividades.txt`, `DS. Secuencia.txt`, `DO. Objetos.txt`):
    - En `Reglas-Diagramas-Objetos.md`: corregida contradicción en checklist O8 (ahora exige nombres **CON** prefijo `CI_/CC_/CE_` igual que O3 y el DS); actualizado O4/O7/O8 para incluir métodos de coordinación sin `isset` en el controlador (`buscar*()`), atributos de `CI_MensajeConfirmacion`/`CI_MensajeSistema`, métodos `CI_*Show()` en fronteras, y tablas maestras (`CE_categoria`, `CE_unidad_medida`) con FK `(FK)`; actualizado O6 con el patrón exacto de búsqueda, re-consulta post-DML y `* CI_MensajeSistemaShow()`.
    - En `Reglas-Diagramas-Secuencia.md`: añadido tipo de retorno `void` en S4; documentado en S6/S11 el patrón `group BUSCAR` sin `isset` (paridad R4), la carga de tablas maestras para combos en `AGREGAR`/`EDITAR`, y la re-consulta `obtener<Entidad>Activos()` antes de re-mostrar la ventana tras DML; unificado S8/S11 al patrón `btnAceptar`/`btnCancelar` (`clickAceptar` / `validarBtnAceptar` / `clickCancelar`) con `deactivate b_confirm` por rama.
    - En `Guia-de-Estilo.md`: actualizadas las referencias de secuencia y objetos como manuales validados con UC10.

- **2026-10-06 (Sesión 2)**:
  - Revisión de UC04: detectada inconsistencia de `isset()` al abrir `<Editar Usuario>` (hace SELECT de precarga pero no validaba) frente a UC06. Aplicada Opción A: se añadió `isset(btnEditarUsuario)` envolviendo el case; diagrama re-balanceado (17 if/17 endif).
  - Actualizado `Flujo-UC04.md`: corregido el criterio de `isset` (Nuevo = modal vacío sin isset; Editar = acceso a datos con isset).
  - Creado `Reglas-Diagramas-Actividades.md`: manual oficial de construcción (R1–R12 + checklist) derivado de los ejemplos validados UC06/UC12/UC04. Enlazado desde `Guia-de-Estilo.md`.
  - Refinamiento del criterio R4 de `isset()` tras observación del usuario: el guardián aplica a TODA petición al controlador, siendo la **transición entre interfaces** la razón principal (no solo el acceso a datos). Se añadió `isset(btnNuevoUsuario)` al abrir `<Nuevo Usuario>` en UC04 (antes carecía; abrir un formulario es cambiar de interfaz). Diagrama re-balanceado (18 if/18 endif, 6 isset). Corregidos R4 del manual y la tabla de `Flujo-UC04.md`; descartado el patrón "modal vacío puro JS sin isset" por contradecir MVC.
  - Verificación de UC04 contra la matriz (RF-021..029): detectados RF-025 y RF-028 parcialmente cubiertos (la grilla listaba solo activos y `<Eliminar>` era unidireccional, dejando imposible la reactivación). Aplicada Opción A: grilla lista TODOS los usuarios con columna Estado (SELECT sin `WHERE estado`); case `<Eliminar Usuario>` reemplazado por `<Cambiar Estado>` que alterna 'Activo'↔'Inactivo' leyendo el estado actual. Actualizados diagrama (19 if/19 endif) y `Flujo-UC04.md`. UC04 ahora cumple 9/9 RF.
  - Decisión de diseño "Identidad por DNI/RUC": el identificador formal de una entidad es su documento (DNI usuarios, RUC proveedores), único e inmutable; la validación de duplicado va por ese campo, editable solo al crear, read-only al editar. Aplicada a UC04 (DNI; se quitó validación por username) y a UC08 (RUC). Registrada en `Memoria-Negocio.md`. Ripple abierto: RF-022 (dice username) y login UC01.

- **2026-11-04 (Sesión 5)**:
  - Auditoría de DS y DO de UC10: DS corregido (buscarProductos: void; se agregaron las ramas alt/else btnCancelar en los 3 modales/confirmación → 22 end = 15 breaks + 3 alts + 4 groups). DO corregido (métodos Show con prefijo CI_ para paridad exacta con DS; 3 relaciones -cancel agregadas con patrón actor→frontera; 33 relaciones numeradas totales). Manual S6 y O6 actualizados con las nuevas convenciones (alt/else en DS, -cancel en DO).
  - 2a auditoría del DO: corregida mi regla O3 (los nombres de clase SÍ llevan prefijo CI_/CC_/CE_ para paridad exacta con lifelines del DS; antes yo los omitía) y completada la regla O4 de boundaries (toda frontera lleva TODOS los métodos que recibe del DS: Show + click* + ingresar/modificar). DO de UC10: 5 CI_ + 1 CC_ + 1 CE_ en nombres de clase; 8 métodos click agregados (clickGestionarProductos, clickBuscar, clickNuevoProducto, clickEditarProducto, clickDarBajaProducto, clickCancelar×2, clickAceptar) + ingresarDatos/modificarDatos en formulario. Paridad DO↔DS ahora exacta en nombres y en conjunto de métodos.
  - 3a observación del usuario: UC10 tenía una sola entidad `producto`, pero cboCategoria y cboUnidad son maestros. Aplicada Opción B: Categoria y Unidad_Medida como tablas maestras (FK id_categoria, id_unidad en Producto). DA: SELECT inicial y de búsqueda usan INNER JOIN; cases Nuevo y Editar cargan categorías y unidades activas antes de mostrar el modal; INSERT/UPDATE con id_categoria/id_unidad (17/17 if, 21 stops). DS: añadidas entidades CE_categoria y CE_unidad_medida; 2 mensajes nuevos (obtenerCategoriasActivas, obtenerUnidadesActivas) en Agregar y Editar antes de CI_FormularioProductoShow; firmas de ingresarDatos/modificarDatos/validarCampos/registrarProducto/actualizarProducto actualizadas con id_categoria/id_unidad. DO: 2 entidades nuevas, atributos producto.categoria/unidad → FK INT, renumeración rama Agregar 5b-13b, Editar 5c-14c. Flujo-UC10 documenta los maestros y marca el gap de "gestionar categorías/unidades" (no cubierto en RF).
  - Construidos DS y DO de UC10 (Gestionar productos de limpieza) siguiendo el flujo DA→DS→DO con paridad de flujo. Actor: Encargado de Almacén. `DS. Secuencia.txt`: 4 groups (BUSCAR, AGREGAR, EDITAR, DAR DE BAJA) alineados a los 4 cases del DA; BUSCAR sin validarBoton (por R4: sin isset en DA); doble isset en DAR DE BAJA (validarBtnDarBajaProducto + validarBtnAceptar) por la confirmación. 9 mensajes a entidad = 9 operaciones SQL del DA. `DO. Objetos.txt`: VOPC con estereotipos <<Agente>>/<<Frontera>>/<<Controlador>>/<<Entidad>>; métodos del controlador solo validar*/buscar*; métodos de producto = los 9 del DS; atributos de producto con tipos SQL; relaciones numeradas 1-4 (flujo inicial) + ramas 5a-7a (buscar), 5b-11b (agregar), 5c-12c (editar), 5d-11d (baja). Paridad DA↔DS↔DO verificada.

- **2026-10-13 (Sesión 4)**:
  - Creado entregable UC13. Registrar merma o pérdida (actor: Encargado de Almacén): `Flujo-UC13.md` + `D. Actividades.txt` (7 if/7 endif, 2 isset). Flujo transaccional (molde UC12): ítem polimórfico insumo/producto (tipo sobre Producto), guardián de stock re-verificado en BD al confirmar (RF-117/118), INSERT Merma + UPDATE descuento de stock al confirmar (RF-119/120), Cancelar sin afectar stock (RF-121). Costo estimado = cantidad x costo_unitario (asume campo costo_unitario en Producto). Cumple 6/6 RF (116-121).
  - Creado entregable UC10. Gestionar productos de limpieza (actor: Encargado de Almacén): `Flujo-UC10.md` + `D. Actividades.txt` (17 if/17 endif, 7 isset). CRUD con: unicidad por **nombre** (editable → chequeo de duplicado contra otros en Editar), **dos estados** separados (registro Activo/Inactivo vs stock Normal/Crítico calculado con CASE, RF-092/093), stock inicial 0 y stock no editable aquí (RF-091/095), scope `tipo='Terminado'` (consistencia con UC12), y baja lógica con confirmación (RF-097). Cumple 9/9 RF (089-097).

- **2026-10-07 (Sesión 3)**:
  - Creado entregable UC08. Gestionar proveedores (actor: Encargado de Almacén): `Flujo-UC08.md` + `D. Actividades.txt` (15 if/15 endif, 6 isset). CRUD con identidad por RUC y **borrado físico condicionado** (RF-079): `DELETE` solo si `COUNT(*)` de `Ingreso_Mercancia` del proveedor es 0 — distinto del borrado lógico de UC04. Cumple 8/8 RF (072-079).
  - Revisión de UC08: detectado que el `SELECT` de existencia en `<Editar>` traía solo `id_prov` pero el paso "Cargar datos" necesita la fila completa. Fix: una sola consulta que verifica y trae todos los campos. Alineado el mismo patrón en UC04 `<Editar Usuario>` (ahora `SELECT` con GROUP_CONCAT de roles en una consulta). De paso, en UC04 se quitó el filtro `AND estado='Activo'` del Editar: como la grilla ahora lista inactivos (fix RF-025), editar debe funcionar sobre cualquier usuario existente; mensaje de error simplificado a "no existe".
  - Corrección de criterio en UC08 (indicación del usuario): el "eliminar" es **borrado lógico** (`UPDATE estado='Inactivo'`), no `DELETE` físico. Añadido: grilla y búsqueda filtran `estado='Activo'`; `INSERT` fija `estado='Activo'`; el case `<Eliminar>` ahora muestra `<Confirmación>` "¿Está seguro…?" con `<Aceptar>` (isset) / `<Cancelar>`, luego verifica existencia activa, aplica el guardián `COUNT` de `Ingreso_Mercancia` (RF-079) y recién hace el UPDATE. Búsqueda con `AND (… OR …)` entre paréntesis. Diagrama 17 if/17 endif, 7 isset, 0 DELETE. Flujo-UC08 actualizado.
  - Ajuste final UC08 (indicación del usuario): eliminado el guardián de ingresos (`COUNT Ingreso_Mercancia`) y su condición; tras `¿Existe proveedor?` (SI) se hace directamente el `UPDATE estado='Inactivo'`. Diagrama 16 if/16 endif, 7 isset. RF-079 queda como borrado lógico simple con confirmación.

- **2026-10-03 (Sesión 1)**:
  - Inicialización del Vault. Creación de `00-Fuentes` y `_Sistema`.
  - Migración de archivos huérfanos a `00-Fuentes/A-Negocio`.
  - Lectura de archivos A y B, y generación de las notas del sistema.
  - Refinamiento iterativo del negocio CARTOLIMP: definición de 14 CUS definitivos y 4 actores del sistema.
  - Generación de `Matriz_Requerimientos_V3.csv`: 128 RFs con trazabilidad completa BUC → CUS → RF → Actor.
  - Detección de GAP: `BUC-08 Registrar producción interna` no existía en los BUC originales del negocio.
  - Decisiones clave: Reservas como estado de venta / Sin guías de remisión / Sin APIs externas / MVC puro.
