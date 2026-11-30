# Observaciones de Auditoría de 3 Niveles — CARTOLIMP

**Fecha:** 2026-11-30  
**Alcance:** `UC01`–`UC14` (`02-Entregables/` vs `APPWEB/` vs `APPWEB/bd_cartolimp.sql`) según [`Reglas-Auditoria-3-Niveles.md`](Reglas-Auditoria-3-Niveles.md).  
**Estado de ejecución:** **0 errores bloqueantes** en ejecución PHP ni en importación de `bd_cartolimp.sql`.

---

## 1. Tabla Resumen (`UC01`–`UC14`)

| UC | Estado | Sev. máx. | Resumen de hallazgos |
| :--- | :--- | :--- | :--- |
| **UC01 Autenticar** | Observaciones | P2 | Falta `procesarPOST()` en `DO. Diseno.txt:56-59`; `conectarBD(): void` vs `PDO`. |
| **UC02 Actualizar clave** | Observaciones | P2 | `formPanelPrincipalShow(): void` en DS/DO vs 2 params en PHP (`formPanelPrincipal.php:10`); entrada GET sin `isset(btnActualizarClave)`; validación de sesión (`getActualizarClave.php:79-87`) no modelada. |
| **UC03 Recuperar clave** | Observaciones | P2 | Entrada GET sin `isset(btnRecuperarClave)`; `id_usu` manejado por `$_SESSION` en vez de `POST` del DS (`DS. Diseno.txt:156,236`). |
| **UC04 Gestionar usuarios** | Observaciones | P2 | `verificarUsernameDuplicado()` (`usuario.php:89-101`) no figura en DA/DS/DO; recarga post-éxito en DS (`DS. Diseno.txt:243-258,425-440,527-542`); falta `textoBusqueda` en DS (`DS. Diseno.txt:85`). |
| **UC05 Gestionar clientes** | Observaciones | P2 | Entrada GET sin `isset`; recarga post-éxito en DS; `id_prod` en `mensajeConfirmacion.php:13,26` vs `id_cliente`/`id`. |
| **UC06 Registrar venta** | Observaciones | P2 | `obtenerProductosFiltrados()` (`producto.php:46-54`) sin `p.codigo` afecta columna Código en `formCatalogoCarrito.php:61`; `formCatalogoCarritoShow` 1 param en DS/DO vs 4 en PHP; `registrarPago` en DS no llamado en Venta Total; falta `btnCancelar` en DS/DO. |
| **UC07 Atender reclamo** | Observaciones | P2 | Entrada GET sin `isset`; `cantidadVendida`/`precio_unitario` por sesión en vez de `POST`; recarga post-éxito en DS; `lblMontoDevuelto` en DO sin uso. |
| **UC08 Proveedores** | Observaciones | P2 | Entrada GET sin `isset`; recarga post-éxito en DS; `id_prod` en `mensajeConfirmacion.php` vs `id_prov`; `conectarBD(): void` vs `PDO`. |
| **UC09 Insumos** | Observaciones | P2 | `(int)` en `formGestionarInsumo.php:74` y `formEditarInsumo.php:32`; `stock_minimo`/`stock_fisico` `int` en DS/DO vs `float`/`DECIMAL`; recarga post-éxito en DS; `txtDescripcion` en DO no existe en vista. |
| **UC10 Productos** | Observaciones | P2 | Entrada GET sin `isset`; `stock_minimo`/`stock_fisico` `int` en DS/DO y propiedades de `producto.php:16-18` vs `float`/`DECIMAL`. |
| **UC11 Ingreso** | Observaciones | P2 | Entrada GET sin `isset`; recarga post-éxito en DS; `formRegistrarIngresoShow` pasa params parciales en DS vs `datos: array` en DO/PHP. |
| **UC12 Producción** | Observaciones | P2 | `(int)` en `controlRegistrarProduccion.php:87` y `formRegistrarProduccion.php:43,89`; `formPanelPrincipalShow(): void` en DS/DO; recarga post-éxito en DS. |
| **UC13 Merma** | Observaciones | P2 | `(int)` en `formRegistrarMerma.php:56`; `getMerma.php:69` prioriza `$_POST['id_prod']` sobre sesión; `formPanelPrincipalShow(): void` en DS/DO; recarga post-éxito en DS. |
| **UC14 Movimientos** | Observaciones | P2 | Entrada GET sin `isset`; recarga post-éxito en DS; `anularMovimiento()` reconsulta `obtenerDatosAnulacion` sin modelar en DS. |

---

## 2. Patrones Transversales Pendientes (P2 / P3)

1. **Entrada por menú GET vs `isset(btn...)` (`UC02`–`UC14`):**  
   `APPWEB/shared/pantalla.php` y `formLogin.php` enlazan por `<a href>` (GET), mientras los `D. Actividades.txt` modelan `isset(btn...)`. Ajustar los DA o convertir los menús a `POST`.
2. **Recarga post-éxito dibujada en `DS. Diseno.txt` (`UC04, 05, 07, 08, 09, 11, 12, 13, 14`):**  
   Los DS dibujan la recarga del listado después de `viewMensajeSistemaShow("Éxito", ...)`, pero los controladores PHP terminan ahí (el usuario vuelve al listado al hacer clic en `Aceptar`).
3. **Stock decimal en vistas y diagramas (`UC06, 07, 09, 10, 11, 12, 13, 14`):**  
   Quitar `(int)` al mostrar stock en `formGestionarInsumo.php:74`, `formEditarInsumo.php:32`, `formRegistrarProduccion.php:43,89`, `controlRegistrarProduccion.php:87`, `formRegistrarMerma.php:56`, y cambiar `int` a `float`/`double` en `producto.php:16-18` y en `DS. Diseno.txt` / `DO. Diseno.txt`.
4. **Firmas desfasadas en `DS/DO`:**  
   - `conectarBD(): void` en UML vs `conectarBD(): PDO` en `APPWEB/Modelos/conexion.php:14`.  
   - `formPanelPrincipalShow(): void` en `UC02, 12, 13` vs `(array $datosUsuario, array $listadoRoles): void` en `formPanelPrincipal.php:10`.  
   - Retornos `: array` / `: String` en UML vs `: ?array` / `: ?string` en modelos PHP.  
   - `ViewMensajeSistema` en `DO. Diseno.txt` con tipos Swing (`JLabel`, `JButton`) en vez de controles web/PHP.
5. **UC06 (`producto.php:46-54`):**  
   `obtenerProductosFiltrados()` fue alineado a UC10 quitando `p.codigo`, lo que deja sin código a `formCatalogoCarrito.php:61` tras buscar en UC06. Conviene crear un método separado para UC06 si se requiere buscar por código en ventas.
