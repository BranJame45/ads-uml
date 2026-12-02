---
tipo: sistema
proyecto: ADS-2026 II
estado: vigente
fecha: 2026-11-30
referencia: Manual Maestro de Auditoría de 3 Niveles (DA, DS/DO Análisis, DS/DO Diseño y APPWEB)
alcance: UC01 a UC14 — Sistema CARTOLIMP
---
# Manual Maestro de Auditoría de 3 Niveles — CARTOLIMP

Este documento define el protocolo oficial e innegociable de **auditoría en 3 niveles** para garantizar **fidelidad literal, paridad estructural y trazabilidad 1:1** entre todos los artefactos del proyecto (`D. Actividades.txt`, `DS. Secuencia.txt`, `DO. Objetos.txt`, `DS. Diseno.txt`, `DO. Diseno.txt`, `D. Entidades.txt`, `bd_cartolimp.sql` y el código PHP en `APPWEB/`).

> **Regla de Oro para cualquier Agente:**
> Ninguna capa puede inventar validaciones, roles, pantallas, métodos, parámetros o mensajes que contradigan o no existan en su fuente trazable. Si se corrige un artefacto, **es obligatorio auditar en cadena sus artefactos hermanos** antes de dar la tarea por terminada.

---

## NIVEL 1: Diagrama de Actividades (`DA`) ↔ Código (`APPWEB/`)
**Objetivo:** Garantizar que la aplicación web se comporte y hable **exactamente al pie de la letra** como lo dicta `D. Actividades.txt`.

1. **Fidelidad literal de mensajes (case-sensitive, tildes y puntuación):**
   - Todo nodo `:Mostrar panel <Tipo> "Texto exacto";` del `DA` debe coincidir **carácter por carácter** (mayúsculas, minúsculas, tildes y signos) con la llamada en PHP a `ViewMensajeSistema::viewMensajeSistemaShow($tipo, $descripcion, $link)`:
     - `<Error>` → `'Error'`
     - `<Aviso>` → `'Aviso'`
     - `<Éxito>` → `'Éxito'`
     - `"Texto exacto"` → exactamente la misma cadena literal, **sin resumir, sin cambiar sinónimos y sin alterar mayúsculas/minúsculas**.
2. **Fidelidad de títulos, encabezados y preguntas de confirmación:**
   - Cada ventana, formulario o modal nombrado en el `DA` (`<Gestión de ...>`, `<Formulario de ...>`, `<Registro de ...>`, `<Detalle y Kardex>`, etc.) debe reflejar su título fielmente en `$this->cabeceraShow('...')` y en el encabezado principal de su clase `form*.php`.
   - Toda pregunta de `<Confirmación>` del `DA` (ej. `"¿Está seguro de dar de baja este producto?"`) debe pasarse **idéntica** a `mensajeConfirmacionShow(...)`.
3. **Respeto estricto de la regla de `isset()` (`R4` del Manual de Actividades):**
   - **Con `isset()` en el `DA`:** Si una rama interna del `DA` abre con `if (isset(btnX)) then (False) -> "Acceso no permitido"`, el archivo `get*.php` **debe** validar `isset($_POST['btnX'])` y `$this->validarBoton(...)`, mostrando `'Acceso no permitido'` cuando falle.
   - **Sin `isset()` en el `DA` (excepción de búsqueda/filtro en la misma vista):** Si un `case` de búsqueda o filtro en el `DA` (`btnBuscar`, `btnBuscarCliente`, `btnBuscarItem`, `btnBuscarProveedor`, `btnBuscarProducto`, `btnFiltrar`) **no** tiene el rombo `isset(btn...)`, no se debe inventar `validarBoton` para ese botón en los diagramas ni romper su flujo directo.
   - **Convención aprobada de arranque por menú (`GET`) y scripts `index*`:** La apertura inicial de cada módulo desde el menú lateral (`pantalla.php`) o enlace público (`formLogin.php`) se realiza mediante `<a href="index<CU>.php">` (`GET`). Cada `index<CU>.php` es un **script puro de entrada** (no es una clase POO ni declara método `activar()`): en `DS. Diseno.txt` recibe la acción **`Activar`** (sin paréntesis ni `: void`), y en `DO. Diseno.txt` figura sin operaciones.
4. **Orden de validaciones en cascada y reglas de negocio:**
   - El código debe evaluar las validaciones en el **mismo orden** del `DA` (barato → caro):
     `isset(btn)` → campos vacíos / formato → sesión activa (`producto`/`venta`/`receta`/`ítem` seleccionado) → existencia activa en BD → unicidad (`DNI`/`RUC`/nombre duplicado) → reglas de stock o ventas asociadas → DML.
5. **Paridad de controles de interfaz y estados de sólo lectura:**
   - Todo campo que el `DA` o `Flujo-UCXX.md` marque como **sólo lectura al editar** (`DNI`/`RUC` en Cliente, `RUC` en Proveedor, `DNI` en Usuario, `stock_fisico` en Producto/Insumo) o **deshabilitado hasta buscar** (`UC12`, `UC13`) debe renderizarse con `readonly` / `disabled` en el `form*.php` correspondiente.
6. **Paridad de sentencias SQL (`note right:` del `DA` ↔ `APPWEB/Modelos/*.php`):**
   - Las tablas, filtros (`estado = 'Activo'`, `tipo = 'Terminado'` / `'Insumo'`), cálculos (`subtotal`, `IGV`, `saldo`, `costo_estimado`, correlativos) y efectos sobre inventario (`+ stock_fisico`, `- stock_fisico`, `+ stock_separado`, reversión Entrada/Salida en `UC14`) deben coincidir exactamente con los `note right:` del `DA` usando consultas preparadas (`PDO::prepare`).

---

## NIVEL 2: Diagrama de Secuencia de Diseño (`DS. Diseno.txt`) ↔ Código (`APPWEB/`)
**Objetivo:** Garantizar que `DS. Diseno.txt` funcione como un **plano de ingeniería exacto** del código fuente y viceversa.

1. **Correspondencia 1:1 de participantes y archivos `.php`:**
   - Cada participante declarado en `DS. Diseno.txt` debe existir como clase PHP con el **mismo nombre exacto** en su carpeta correspondiente:
     - `shared/`: `pantalla.php`, `ViewMensajeSistema.php`, `mensajeConfirmacion.php`, `libreriaPDF.php`.
     - `ModuloSeguridad/`, `ModuloVentas/`, `ModuloAlmacen/`: `index<CU>.php`, `get<Entidad>.php`, `control<CU>.php`, `form*.php`.
     - `Modelos/`: `conexion.php` y cada modelo de entidad sin prefijo `CE_` (`usuario.php`, `producto.php`, `cliente.php`, `venta.php`, etc.).
2. **Correspondencia 1:1 de métodos, parámetros y retornos:**
   - Todo mensaje `origen -> destino : metodo(param1: Tipo, ...): Retorno` en `DS. Diseno.txt` debe existir como `public function metodo(...)` en la clase PHP `destino`, respetando nombres, cantidad/orden de argumentos y tipo de retorno.
3. **Reflejo exacto de valores y variables por condición:**
   - Bajo cada condición específica (`break si ...`, `alt ...`, `else ...`), el `DS. Diseno.txt` debe mostrar los **valores literales reales** que el código pasa en esa rama:
     - Tipo, mensaje literal y archivo `.php` de retorno en `viewMensajeSistemaShow("Error", "...", "index<CU>.php")`.
     - Título exacto en `cabeceraShow("...")`.
     - Pregunta, identificador y `actionUrl` en `mensajeConfirmacionShow("...", id, "get*.php")`.
     - Estados concretos cuando cambian por rama (ej. `'Activo'` vs `'Inactivo'` en `UC04`).
4. **Protocolo de herencia visual (`pantalla`) y de datos (`conexion`):**
   - **Vistas regulares (`form*`):** heredan de `pantalla` e invocan `cabeceraShow(...)`, `menuShow()` (en vistas internas con menú lateral; vistas públicas de login/recuperación usan diseño centrado sin menú lateral) y `pieShow()`.
   - **Vistas de diálogo (`ViewMensajeSistema`, `mensajeConfirmacion`):** heredan de `pantalla` e invocan **únicamente `cabeceraShow(...)` y `pieShow()`** (nunca `menuShow()`).
   - **Modelos (`Modelos/*.php`):** heredan de `conexion` y en cada operación ejecutan `conectarBD()` al iniciar y `desconectarBD()` en el bloque `finally`, tal como se modela en `DS. Diseno.txt`.
5. **MVC estricto en peticiones `POST`, en `Cancelar` y en recarga post-éxito:**
   - Toda acción de formulario en `form*.php` apunta su `action` a `get*.php` (`method="POST"`).
   - Nunca hay redirección directa Vista → Vista para cancelar o cerrar: `btnCancelar` / `btnCerrar` / `btnFinalizar` viaja por `POST` a `get*.php`, el cual invoca `$control->cancelarOperacion()`, y el controlador renderiza la vista de retorno.
   - **Convención aprobada de recarga post-éxito en CRUDs/operaciones (`UC04`–`UC14`):** Tras `viewMensajeSistemaShow("Éxito", ..., "index<CU>.php")`, los `DS. Diseno.txt` de gestión/operación representan la recarga visual de la grilla/vista principal (`obtener*()` + `form*Show()`) que ocurre al confirmar el mensaje de éxito.

---

## NIVEL 3: Paridad y Trazabilidad Cruzada entre Diagramas UML (Subniveles 3.1 a 3.6)

### 3.1 `DA` ↔ `DS de Análisis` (`D. Actividades.txt` ↔ `DS. Secuencia.txt`)
- **Paridad de ramas:** Cada `case (boton <X>)` del `DA` tiene su `group <RAMA>` equivalente en `DS. Secuencia.txt` en el mismo orden.
- **Prohibición de `validarRol*` sin respaldo:** Si `D. Actividades.txt` no valida el rol del actor en el arranque, está **estrictamente prohibido** incluir `validarRol*()` / `[Error] Privilegios insuficientes` en `DS. Secuencia.txt`.
- **Prioridad de rama negativa:** En todo bloque `alt / else` de decisión del usuario, **el camino negativo (`btnCancelar`) se coloca siempre en la primera rama (`alt`)** y la acción afirmativa (`btnGuardar*`, `btnConfirmar*`, `btnAceptar`) en el `else`.
- **Validaciones fallidas con `break`:** Toda condición de error o aviso que en el `DA` termina en `stop` se modela con `break si <condición>` mostrando el mensaje a través de `CI_MensajeSistema`.

### 3.2 `DA` ↔ `DS de Diseño` (`D. Actividades.txt` ↔ `DS. Diseno.txt`)
- **Misma lógica de negocio de punta a punta:** `DS. Diseno.txt` conserva exactamente las mismas ramas, validaciones `isset()` (incluyendo las omisiones deliberadas por `R4` en búsquedas), consultas a BD y textos literales del `DA`.
- **Sin ramas técnicas artificiales:** Aunque `conexion` declare `beginTransaction()`, `commit()` y `rollBack()`, **no** se agregan bloques `alt`/`break` de excepciones técnicas SQL en `DS. Diseno.txt` que no existan en el `DA`, preservando la trazabilidad 1:1.

### 3.3 `DS de Análisis` ↔ `DS de Diseño` (`DS. Secuencia.txt` ↔ `DS. Diseno.txt`)
- **Regla de transformación arquitectónica:**
  | Elemento en Análisis (`DS. Secuencia.txt`) | Desdoblamiento en Diseño (`DS. Diseno.txt`) |
  | :--- | :--- |
  | `Actor` interactuando en cada rama | **Actor aislado:** 1 única acción inicial `actor -> idx : Activar` (sin `()` ni `: void`, cero flechas de retorno al Actor) |
  | `CC_<CU>Controller` único | `index<CU>` (script puro de arranque, sin clase ni `activar()`) + `get<Entidad>` (receptor directo HTTP `POST` con métodos `validar*`, sin `procesarPOST()`) + `control<CU>` (negocio y modelos) |
  | `CI_Ventana*` / `CI_Formulario*` | Vistas concretas separadas (`formGestionar*`, `formAgregar*`, `formEditar*`, etc.) `--|> pantalla` |
  | `CI_MensajeSistema` / `CI_MensajeConfirmacion` | `ViewMensajeSistema` / `mensajeConfirmacion` (`shared`) `--|> pantalla` |
  | `CE_<entidad>` | `<entidad>` (sin prefijo `CE_`, paquete `Modelos`) `--|> conexion` con `conectarBD()` y `desconectarBD()` |
  | `clickCancelar` en modal de Análisis | Flujo MVC completo: `form* -> get* : POST(btnCancelar)` → `get* -> ctrl : cancelarOperacion()` → `ctrl -> formDestino : form*Show()` |

### 3.4 `DO de Análisis` ↔ `DS de Análisis` (`DO. Objetos.txt` ↔ `DS. Secuencia.txt`)
- **Exactitud de clases:** Todas las clases participantes del `DS. Secuencia.txt` (`<<Agente>>`, `<<Frontera>>`, `<<Controlador>>`, `<<Entidad>>`) deben existir en `DO. Objetos.txt`, sin clases faltantes ni clases huérfanas.
- **Exactitud de métodos y atributos:**
  - Cada método invocado en `DS. Secuencia.txt` debe figurar en su clase dentro de `DO. Objetos.txt` (si se elimina o renombra un método en el `DS`, se actualiza de inmediato en el `DO`).
  - Cada input/botón/grilla usado en las fronteras del `DS` debe listarse como atributo `+` en su `<<Frontera>>`.
  - Cada columna usada por las consultas de la entidad debe listarse como atributo `-` tipado (`INT`, `VARCHAR`, `DECIMAL`, etc.) en su `<<Entidad>>`.
- **Relaciones numeradas:** La sección inferior de `DO. Objetos.txt` debe reflejar el orden secuencial del `DS`, priorizando las ramas `-cancel` antes de la rama positiva.

### 3.5 `DO de Diseño` ↔ `DS de Diseño` (`DO. Diseno.txt` ↔ `DS. Diseno.txt`)
- **Estructura de 3 paquetes:** `package "shared"`, `package "Módulo <Seguridad | Ventas | Almacén>"` y `package "Modelos"`.
- **Sincronización estricta de firmas y tipos:**
  - Todas las clases usadas en `DS. Diseno.txt` deben estar en `DO. Diseno.txt` con sus herencias `--|> pant` (vistas) y `--|> db` (modelos).
  - Todos los métodos llamados en `DS. Diseno.txt` deben declararse con sus **parámetros tipados y tipo de retorno** en `DO. Diseno.txt` (`get*` solo declara sus métodos `validar*` — **sin `procesarPOST()`**; `index*` no declara `+ activar(): void`; y `conexion` declara `conectarBD(): PDO`, `desconectarBD(): void`, `beginTransaction(): void`, `commit(): void` y `rollBack(): void`).
  - Los controles de las vistas `form*` usan tipos UI reales (`input[text]`, `input[password]`, `input[number]`, `textarea`, `select`, `checkbox[]`, `button`, `table`, `label`, `nav`), y las llaves primarias/foráneas de los modelos indican `(PK)` / `(FK)`.

### 3.6 Criterios Transversales Consolidados (Estética, Sintaxis, BD y Rational Rose)
1. **Orden inamovible de columnas MVC en Diagramas de Secuencia (Izquierda → Derecha):**
   - `Actor` → `Boundaries / Vistas` (`form*`, `mensajeConfirmacion`, `ViewMensajeSistema`, `pantalla`) → `Controladores` (`index*`, `get*`, `control*`, `libreriaPDF`) → `Entidades / Modelos` → `database "conexion"`.
   - **`index<CU>` es siempre `control`**, jamás `boundary`.
2. **Estética, espaciado y legibilidad en PlantUML:**
   - Cabecera estándar (`!pragma teoz true`, colores `#8B0000` / `#FFFFE0`, `DefaultFontName Arial`, `shadowing false`).
   - Dejar líneas en blanco entre bloques lógicos, antes y después de `group`, `break`, `alt` y `else`, y separar visualmente los tramos `form* -> get* -> control* -> form*` para que ninguna flecha quede amontonada.
3. **Frontera de responsabilidad PlantUML vs Rational Rose (`.mdl`):**
   - El agente se encarga del flujo lógico completo en PlantUML y código PHP; **no** genera cuadros/rectángulos visuales de texto (`BREAK`, `ALT`, `GROUP`) en Rational Rose, los cuales coloca manualmente el usuario.
   - **Prohibido editar archivos `.mdl` maestros** (`Trabajo aplicativo OFICIAL.mdl`, `TrabajoOficialZegarra.mdl`, etc.) salvo instrucción explícita y creando respaldo previo en `scratch/`.
4. **Consistencia con el Modelo de Datos (`D. Entidades.txt` y `APPWEB/bd_cartolimp.sql`):**
   - Nombres de tablas y columnas (`id_usu`, `id_cliente`, `id_prov`, `id_prod`, `id_venta`, `id_ingreso`, `id_produccion`, `id_merma`, `id_movimiento`, `stock_fisico`, `stock_separado`, etc.) deben coincidir entre `DO. Diseno.txt`, `APPWEB/Modelos/*.php` y `APPWEB/bd_cartolimp.sql`.
5. **Verificación mecánica obligatoria (criterio de cierre):**
   Antes de dar por auditado o editado cualquier Caso de Uso, ejecutar comprobación automática de:
   - [ ] `aperturas (group|alt|break|opt|loop) == cierres (end)` en `DS. Secuencia.txt` y `DS. Diseno.txt`.
   - [ ] `activate == deactivate` por cada participante (considerando ramas mutuamente excluyentes `alt`/`else`).
   - [ ] `{ == }` en `DO. Objetos.txt` y `DO. Diseno.txt`.
   - [ ] `0` métodos `validarRol*` sin respaldo en `D. Actividades.txt` y `0` llamadas directas `Vista -> Vista`.
   - [ ] `0` rutas `require_once` rotas y `0` enlaces `#` pendientes en `APPWEB/`.
