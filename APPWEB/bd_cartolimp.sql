SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET CHARACTER SET utf8mb4;

CREATE DATABASE IF NOT EXISTS cartolimp_bd
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE cartolimp_bd;

ALTER DATABASE cartolimp_bd
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- ============================================================
-- MÓDULO SEGURIDAD (UC01 - UC04)
-- ============================================================
CREATE TABLE IF NOT EXISTS Rol (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Usuario (
    id_usu INT AUTO_INCREMENT PRIMARY KEY,
    documento VARCHAR(8) NOT NULL UNIQUE,
    nombre_completo VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    pregunta_secreta VARCHAR(150) NULL,
    respuesta_secreta VARCHAR(100) NULL,
    token_recuperacion VARCHAR(100) NULL,
    token_expiracion DATETIME NULL,
    estado VARCHAR(10) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Usuario_Rol (
    id_usu INT NOT NULL,
    id_rol INT NOT NULL,
    PRIMARY KEY (id_usu, id_rol),
    FOREIGN KEY (id_usu) REFERENCES Usuario(id_usu),
    FOREIGN KEY (id_rol) REFERENCES Rol(id_rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- MÓDULO ALMACÉN: CATÁLOGOS, PROVEEDORES Y PRODUCTOS (UC08 - UC10)
-- ============================================================
CREATE TABLE IF NOT EXISTS Categoria (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    estado VARCHAR(10) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Unidad_Medida (
    id_unidad INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    abreviatura VARCHAR(10) NOT NULL,
    estado VARCHAR(10) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Proveedor (
    id_prov INT AUTO_INCREMENT PRIMARY KEY,
    razon_social VARCHAR(120) NOT NULL,
    ruc VARCHAR(11) NOT NULL UNIQUE,
    telefono VARCHAR(20) NULL,
    correo VARCHAR(100) NULL,
    direccion VARCHAR(150) NULL,
    estado VARCHAR(10) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Producto (
    id_prod INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NULL,
    nombre VARCHAR(120) NOT NULL,
    descripcion VARCHAR(255) NULL,
    id_categoria INT NOT NULL,
    id_unidad INT NOT NULL,
    id_prov INT NULL,
    costo_unitario DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    precio_venta DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock_minimo INT NOT NULL DEFAULT 0,
    stock_fisico INT NOT NULL DEFAULT 0,
    stock_separado INT NOT NULL DEFAULT 0,
    tipo VARCHAR(20) NOT NULL DEFAULT 'Terminado',
    estado VARCHAR(10) NOT NULL DEFAULT 'Activo',
    FOREIGN KEY (id_categoria) REFERENCES Categoria(id_categoria),
    FOREIGN KEY (id_unidad) REFERENCES Unidad_Medida(id_unidad),
    FOREIGN KEY (id_prov) REFERENCES Proveedor(id_prov)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- MÓDULO VENTAS: CLIENTES, VENTAS Y RECLAMOS (UC05 - UC07)
-- ============================================================
CREATE TABLE IF NOT EXISTS Cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    tipo_documento VARCHAR(10) NOT NULL,
    documento VARCHAR(15) NOT NULL UNIQUE,
    nombre VARCHAR(120) NOT NULL,
    telefono VARCHAR(20) NULL,
    correo VARCHAR(100) NULL,
    direccion VARCHAR(150) NULL,
    estado VARCHAR(10) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Venta (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_usuario INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    num_comprobante VARCHAR(20) NOT NULL,
    tipo_comprobante VARCHAR(20) NOT NULL,
    total DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    adelanto DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    saldo DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    metodo_pago VARCHAR(30) NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'Completada',
    FOREIGN KEY (id_cliente) REFERENCES Cliente(id_cliente),
    FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Detalle_Venta (
    id_detalle_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_prod INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_venta) REFERENCES Venta(id_venta),
    FOREIGN KEY (id_prod) REFERENCES Producto(id_prod)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Reclamo (
    id_reclamo INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_prod INT NOT NULL,
    id_usuario INT NOT NULL,
    motivo VARCHAR(255) NOT NULL,
    cantidad INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tipo_resolucion VARCHAR(30) NOT NULL,
    monto_devuelto DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    estado VARCHAR(20) NOT NULL DEFAULT 'Atendido',
    FOREIGN KEY (id_venta) REFERENCES Venta(id_venta),
    FOREIGN KEY (id_prod) REFERENCES Producto(id_prod),
    FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- MÓDULO ALMACÉN: INGRESOS, RECETAS, PRODUCCIÓN, MERMAS Y KARDEX (UC11 - UC14)
-- ============================================================
CREATE TABLE IF NOT EXISTS Ingreso_Mercancia (
    id_ingreso INT AUTO_INCREMENT PRIMARY KEY,
    id_prov INT NOT NULL,
    id_usuario INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    num_ingreso INT NOT NULL,
    num_comprobante_prov VARCHAR(30) NOT NULL,
    costo_total DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    estado VARCHAR(20) NOT NULL DEFAULT 'Registrado',
    FOREIGN KEY (id_prov) REFERENCES Proveedor(id_prov),
    FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Detalle_Ingreso (
    id_detalle_ingreso INT AUTO_INCREMENT PRIMARY KEY,
    id_ingreso INT NOT NULL,
    id_prod INT NOT NULL,
    cantidad DECIMAL(10, 2) NOT NULL,
    costo_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_ingreso) REFERENCES Ingreso_Mercancia(id_ingreso),
    FOREIGN KEY (id_prod) REFERENCES Producto(id_prod)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Receta (
    id_receta INT AUTO_INCREMENT PRIMARY KEY,
    id_producto_terminado INT NOT NULL,
    id_insumo INT NOT NULL,
    cantidad_unitaria DECIMAL(10, 4) NOT NULL,
    FOREIGN KEY (id_producto_terminado) REFERENCES Producto(id_prod),
    FOREIGN KEY (id_insumo) REFERENCES Producto(id_prod)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Produccion (
    id_produccion INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT NOT NULL,
    id_usuario INT NOT NULL,
    cantidad_producida INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_producto) REFERENCES Producto(id_prod),
    FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Produccion_Detalle (
    id_produccion_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_produccion INT NOT NULL,
    id_insumo INT NOT NULL,
    cantidad_consumida DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_produccion) REFERENCES Produccion(id_produccion),
    FOREIGN KEY (id_insumo) REFERENCES Producto(id_prod)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Merma (
    id_merma INT AUTO_INCREMENT PRIMARY KEY,
    id_prod INT NOT NULL,
    id_usuario INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cantidad DECIMAL(10, 2) NOT NULL,
    motivo VARCHAR(255) NOT NULL,
    costo_estimado DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (id_prod) REFERENCES Producto(id_prod),
    FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Movimiento_Inventario (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_prod INT NOT NULL,
    id_usuario INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tipo_movimiento VARCHAR(30) NOT NULL,
    referencia_origen VARCHAR(80) NOT NULL,
    cantidad DECIMAL(10, 2) NOT NULL,
    stock_resultante DECIMAL(10, 2) NOT NULL,
    motivo_anulacion VARCHAR(255) NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'Vigente',
    FOREIGN KEY (id_prod) REFERENCES Producto(id_prod),
    FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Si las tablas existían previamente con otra colación, convertir a utf8mb4_unicode_ci (insensible a tildes y mayúsculas)
ALTER TABLE Rol CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE Usuario CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE Usuario_Rol CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE Categoria CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE Unidad_Medida CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE Producto CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ============================================================
-- DATOS INICIALES DE PRUEBA (UTF-8 limpio)
-- ============================================================
INSERT INTO Rol (id_rol, nombre_rol) VALUES
(1, 'Administrador'),
(2, 'Vendedor'),
(3, 'Encargado de Almacén')
ON DUPLICATE KEY UPDATE nombre_rol = VALUES(nombre_rol);

-- Clave de prueba para los 4 usuarios: 12345678
INSERT INTO Usuario (id_usu, documento, nombre_completo, username, password, pregunta_secreta, respuesta_secreta, estado) VALUES
(1, '70000001', 'Administrador General', 'admin', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Nombre de la empresa?', 'cartolimp', 'Activo'),
(2, '70000002', 'Carlos Ventas', 'vendedor', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Ciudad principal de operación?', 'lima', 'Activo'),
(3, '70000003', 'Lucía Almacén', 'almacen', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Área asignada?', 'almacen', 'Activo'),
(4, '70000004', 'Usuario Inactivo', 'inactivo', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Estado de prueba?', 'inactivo', 'Inactivo')
ON DUPLICATE KEY UPDATE
    nombre_completo = VALUES(nombre_completo),
    pregunta_secreta = VALUES(pregunta_secreta),
    respuesta_secreta = VALUES(respuesta_secreta),
    estado = VALUES(estado);

INSERT IGNORE INTO Usuario_Rol (id_usu, id_rol) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 2);

INSERT INTO Categoria (id_categoria, nombre, estado) VALUES
(1, 'Detergentes y Jabones', 'Activo'),
(2, 'Desinfectantes', 'Activo'),
(3, 'Limpiadores Multiusos', 'Activo'),
(4, 'Desengrasantes', 'Activo'),
(5, 'Insumos Químicos', 'Activo')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO Unidad_Medida (id_unidad, nombre, abreviatura, estado) VALUES
(1, 'Galón', 'GLN', 'Activo'),
(2, 'Litro', 'LT', 'Activo'),
(3, 'Botella x 1L', 'BOT', 'Activo'),
(4, 'Bidón x 20L', 'BID', 'Activo'),
(5, 'Kilogramo', 'KG', 'Activo'),
(6, 'Unidad', 'UND', 'Activo')
ON DUPLICATE KEY UPDATE
    nombre = VALUES(nombre),
    abreviatura = VALUES(abreviatura);

INSERT IGNORE INTO Proveedor (id_prov, razon_social, ruc, telefono, correo, direccion, estado) VALUES
(1, 'Química Industrial del Pacífico S.A.C.', '20512345678', '987654321', 'ventas@qpacifico.pe', 'Av. Argentina 1420, Callao', 'Activo'),
(2, 'Envases y Polímeros Lima S.R.L.', '20609876543', '912345678', 'contacto@envaseslima.pe', 'Jr. Industrial 450, Ate', 'Activo');

INSERT INTO Producto (id_prod, codigo, nombre, descripcion, id_categoria, id_unidad, id_prov, costo_unitario, precio_venta, stock_minimo, stock_fisico, stock_separado, tipo, estado) VALUES
(1, 'PRD-001', 'Desinfectante de Pino x 1L', 'Desinfectante líquido aroma pino para pisos y superficies', 2, 3, NULL, 4.20, 8.50, 15, 42, 0, 'Terminado', 'Activo'),
(2, 'PRD-002', 'Lejía Concentrada 5% x 1L', 'Hipoclorito de sodio al 5% para desinfección profunda', 2, 3, NULL, 2.80, 6.00, 20, 6, 0, 'Terminado', 'Activo'),
(3, 'PRD-003', 'Detergente Líquido Industrial x Galón', 'Detergente multiusos concentrado de alta espuma', 1, 1, NULL, 13.50, 24.00, 10, 18, 0, 'Terminado', 'Activo'),
(4, 'PRD-004', 'Jabón Líquido Antibacterial Aroma Limón x Galón', 'Jabón líquido suavizante para manos con aroma cítrico', 1, 1, NULL, 11.00, 21.50, 12, 9, 0, 'Terminado', 'Activo'),
(5, 'PRD-005', 'Desengrasante Alcalino Pesado x Bidón', 'Removedor de grasa carbonizada para cocinas industriales', 4, 4, NULL, 42.00, 78.00, 5, 11, 0, 'Terminado', 'Activo'),
(6, 'PRD-006', 'Limpiavidrios Antiempañante x 1L', 'Fórmula de secado rápido sin marcas para cristales y espejos', 3, 3, NULL, 3.60, 7.50, 15, 25, 0, 'Terminado', 'Activo'),
(7, 'INS-001', 'Hipoclorito de Sodio al 10%', 'Materia prima química para elaboración de lejía', 5, 2, 1, 2.10, 0.00, 50, 180, 0, 'Insumo', 'Activo'),
(8, 'INS-002', 'Esencia Aromática de Pino', 'Fragancia concentrada hidrosoluble', 5, 2, 1, 18.00, 0.00, 10, 24, 0, 'Insumo', 'Activo'),
(9, 'INS-003', 'Envase PET 1L con Tapa Rosca', 'Botella plástica transparente capacidad 1 litro', 5, 6, 2, 0.85, 0.00, 100, 350, 0, 'Insumo', 'Activo')
ON DUPLICATE KEY UPDATE
    nombre = VALUES(nombre),
    descripcion = VALUES(descripcion);

INSERT IGNORE INTO Cliente (id_cliente, tipo_documento, documento, nombre, telefono, correo, direccion, estado) VALUES
(1, 'DNI', '45678912', 'María Torres Quispe', '998877665', 'maria.torres@correo.pe', 'Av. Universitaria 890, Los Olivos', 'Activo'),
(2, 'RUC', '20548796321', 'Servicios Generales San Martín S.A.C.', '014567890', 'compras@sanmartin.pe', 'Jr. Las Magnolias 215, San Borja', 'Activo');

INSERT IGNORE INTO Receta (id_receta, id_producto_terminado, id_insumo, cantidad_unitaria) VALUES
(1, 2, 7, 0.5000),
(2, 2, 9, 1.0000),
(3, 1, 8, 0.0500),
(4, 1, 9, 1.0000);

INSERT IGNORE INTO Movimiento_Inventario (id_movimiento, id_prod, id_usuario, fecha, tipo_movimiento, referencia_origen, cantidad, stock_resultante, estado) VALUES
(1, 1, 3, NOW(), 'Ingreso', 'ING-00001', 42.00, 42.00, 'Activo'),
(2, 7, 3, NOW(), 'Ingreso', 'ING-00001', 180.00, 180.00, 'Activo'),
(3, 2, 2, NOW(), 'Venta', 'B001-000001', 4.00, 6.00, 'Activo');
