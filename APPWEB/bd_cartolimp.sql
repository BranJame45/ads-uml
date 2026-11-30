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
    stock_minimo DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock_fisico DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock_separado DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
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

-- Clave de prueba para todos los usuarios: 12345678
INSERT INTO Usuario (id_usu, documento, nombre_completo, username, password, pregunta_secreta, respuesta_secreta, estado) VALUES
(1, '70000001', 'Administrador General', 'admin', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Nombre de la empresa?', 'cartolimp', 'Activo'),
(2, '70000002', 'Carlos Ventas', 'vendedor', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Ciudad principal de operación?', 'lima', 'Activo'),
(3, '70000003', 'Lucía Almacén', 'almacen', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Área asignada?', 'almacen', 'Activo'),
(4, '70000004', 'Usuario Inactivo', 'inactivo', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Estado de prueba?', 'inactivo', 'Inactivo'),
(5, '70000005', 'Sofía Mendoza Paredes', 'smendoza', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Color favorito?', 'azul', 'Activo'),
(6, '70000006', 'Diego Rojas Huamán', 'drojas', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Mascota de infancia?', 'rocky', 'Activo'),
(7, '70000007', 'Valeria Castro Quispe', 'vcastro', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Distrito de residencia?', 'surco', 'Activo'),
(8, '70000008', 'Jorge Paredes Díaz', 'jparedes', '$2y$10$s4/mu9yvYQyBuk9fl/7cN.W/3.F7WXHC3a0Q9emOMnJOOOCvee7Uy', '¿Deporte favorito?', 'futbol', 'Inactivo')
ON DUPLICATE KEY UPDATE
    nombre_completo = VALUES(nombre_completo),
    pregunta_secreta = VALUES(pregunta_secreta),
    respuesta_secreta = VALUES(respuesta_secreta),
    estado = VALUES(estado);

INSERT IGNORE INTO Usuario_Rol (id_usu, id_rol) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 2),
(5, 2),
(6, 3),
(7, 2),
(7, 3),
(8, 3);

INSERT INTO Categoria (id_categoria, nombre, estado) VALUES
(1, 'Detergentes y Jabones', 'Activo'),
(2, 'Desinfectantes', 'Activo'),
(3, 'Limpiadores Multiusos', 'Activo'),
(4, 'Desengrasantes', 'Activo'),
(5, 'Insumos Químicos', 'Activo'),
(6, 'Aromatizantes y Ambientadores', 'Activo'),
(7, 'Ceras y Abrillantadores', 'Activo'),
(8, 'Envases y Embalaje', 'Activo')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO Unidad_Medida (id_unidad, nombre, abreviatura, estado) VALUES
(1, 'Galón', 'GLN', 'Activo'),
(2, 'Litro', 'LT', 'Activo'),
(3, 'Botella x 1L', 'BOT', 'Activo'),
(4, 'Bidón x 20L', 'BID', 'Activo'),
(5, 'Kilogramo', 'KG', 'Activo'),
(6, 'Unidad', 'UND', 'Activo'),
(7, 'Frasco x 500ml', 'FRS', 'Activo'),
(8, 'Saco x 25kg', 'SAC', 'Activo')
ON DUPLICATE KEY UPDATE
    nombre = VALUES(nombre),
    abreviatura = VALUES(abreviatura);

INSERT IGNORE INTO Proveedor (id_prov, razon_social, ruc, telefono, correo, direccion, estado) VALUES
(1, 'Química Industrial del Pacífico S.A.C.', '20512345678', '987654321', 'ventas@qpacifico.pe', 'Av. Argentina 1420, Callao', 'Activo'),
(2, 'Envases y Polímeros Lima S.R.L.', '20609876543', '912345678', 'contacto@envaseslima.pe', 'Jr. Industrial 450, Ate', 'Activo'),
(3, 'Distribuidora Química Andina S.A.', '20487654321', '945112233', 'pedidos@quimicaandina.pe', 'Av. Nicolás Ayllón 2890, Santa Anita', 'Activo'),
(4, 'Aromas y Esencias del Sur S.A.C.', '20599887766', '966334455', 'comercial@aromasdelsur.pe', 'Calle Los Talleres 185, Villa El Salvador', 'Activo'),
(5, 'Plásticos Industriales Perú E.I.R.L.', '20601122334', '933889900', 'ventas@plasticosperu.pe', 'Mz. B Lt. 14, Parque Industrial, S.J.L.', 'Activo'),
(6, 'Insumos Químicos del Norte S.A.C.', '20533445566', '977554433', 'info@iqnorte.pe', 'Av. Túpac Amaru 1120, Independencia', 'Inactivo');

INSERT INTO Producto (id_prod, codigo, nombre, descripcion, id_categoria, id_unidad, id_prov, costo_unitario, precio_venta, stock_minimo, stock_fisico, stock_separado, tipo, estado) VALUES
(1, 'PRD-001', 'Desinfectante de Pino x 1L', 'Desinfectante líquido aroma pino para pisos y superficies', 2, 3, NULL, 4.20, 8.50, 15.00, 42.00, 0.00, 'Terminado', 'Activo'),
(2, 'PRD-002', 'Lejía Concentrada 5% x 1L', 'Hipoclorito de sodio al 5% para desinfección profunda', 2, 3, NULL, 2.80, 6.00, 20.00, 6.00, 0.00, 'Terminado', 'Activo'),
(3, 'PRD-003', 'Detergente Líquido Industrial x Galón', 'Detergente multiusos concentrado de alta espuma', 1, 1, NULL, 13.50, 24.00, 10.00, 18.00, 2.00, 'Terminado', 'Activo'),
(4, 'PRD-004', 'Jabón Líquido Antibacterial Aroma Limón x Galón', 'Jabón líquido suavizante para manos con aroma cítrico', 1, 1, NULL, 11.00, 21.50, 12.00, 9.00, 0.00, 'Terminado', 'Activo'),
(5, 'PRD-005', 'Desengrasante Alcalino Pesado x Bidón', 'Removedor de grasa carbonizada para cocinas industriales', 4, 4, NULL, 42.00, 78.00, 5.00, 11.00, 1.00, 'Terminado', 'Activo'),
(6, 'PRD-006', 'Limpiavidrios Antiempañante x 1L', 'Fórmula de secado rápido sin marcas para cristales y espejos', 3, 3, NULL, 3.60, 7.50, 15.00, 25.00, 0.00, 'Terminado', 'Activo'),
(7, 'INS-001', 'Hipoclorito de Sodio al 10%', 'Materia prima química para elaboración de lejía', 5, 2, 1, 2.10, 0.00, 50.00, 180.00, 0.00, 'Insumo', 'Activo'),
(8, 'INS-002', 'Esencia Aromática de Pino', 'Fragancia concentrada hidrosoluble', 5, 2, 4, 18.00, 0.00, 10.00, 24.00, 0.00, 'Insumo', 'Activo'),
(9, 'INS-003', 'Envase PET 1L con Tapa Rosca', 'Botella plástica transparente capacidad 1 litro', 8, 6, 2, 0.85, 0.00, 100.00, 350.00, 0.00, 'Insumo', 'Activo'),
(10, 'PRD-007', 'Aromatizante Ambiental Lavanda x 500ml', 'Splash desodorizante de larga duración para oficinas y hogares', 6, 7, NULL, 3.90, 9.00, 20.00, 36.00, 0.00, 'Terminado', 'Activo'),
(11, 'PRD-008', 'Cera AutobriIlante para Pisos x Galón', 'Cera polimérica antideslizante de alto tráfico', 7, 1, NULL, 16.00, 32.00, 8.00, 14.00, 0.00, 'Terminado', 'Activo'),
(12, 'PRD-009', 'Limpiador Multiusos Cítrico x Bidón', 'Limpiador desinfectante neutro para todo tipo de pisos', 3, 4, NULL, 28.00, 54.00, 6.00, 4.00, 0.00, 'Terminado', 'Activo'),
(13, 'PRD-010', 'Alcohol Isopropílico 70% x 1L', 'Desinfectante evaporación rápida para superficies y equipos', 2, 3, NULL, 6.50, 13.00, 15.00, 28.00, 0.00, 'Terminado', 'Activo'),
(14, 'PRD-011', 'Suavizante Textil Industrial x Galón', 'Suavizante perfumado para lavanderías y hoteles', 1, 1, NULL, 12.00, 23.00, 10.00, 21.00, 0.00, 'Terminado', 'Activo'),
(15, 'PRD-012', 'Desincrustante Ácido para Baños x 1L', 'Elimina sarro, óxido y manchas difíciles en sanitarios', 4, 3, NULL, 4.80, 10.50, 12.00, 19.00, 0.00, 'Terminado', 'Activo'),
(16, 'INS-004', 'Lauril Éter Sulfato de Sodio (LESS)', 'Tensoactivo aniónico base para detergentes y jabones', 5, 5, 3, 7.20, 0.00, 40.00, 125.50, 0.00, 'Insumo', 'Activo'),
(17, 'INS-005', 'Amonio Cuaternario 5ta Generación', 'Principio activo desinfectante de amplio espectro', 5, 2, 1, 22.50, 0.00, 15.00, 32.00, 0.00, 'Insumo', 'Activo'),
(18, 'INS-006', 'Esencia Aromática de Lavanda', 'Fragancia concentrada para ambientadores y limpiadores', 5, 2, 4, 19.50, 0.00, 8.00, 6.50, 0.00, 'Insumo', 'Activo'),
(19, 'INS-007', 'Galonera HDPE 3.8L con Tapa', 'Envase industrial de polietileno de alta densidad', 8, 6, 5, 2.40, 0.00, 60.00, 140.00, 0.00, 'Insumo', 'Activo'),
(20, 'INS-008', 'Bidón HDPE 20L Reforzado', 'Bidón apilable con tapa precinto de seguridad', 8, 6, 5, 9.80, 0.00, 25.00, 48.00, 0.00, 'Insumo', 'Activo'),
(21, 'INS-009', 'Soda Cáustica en Escamas 99%', 'Hidróxido de sodio para desengrasantes alcalinos', 5, 5, 3, 5.40, 0.00, 25.00, 75.00, 0.00, 'Insumo', 'Activo'),
(22, 'INS-010', 'Colorante Verde Pino Hidrosoluble', 'Pigmento industrial concentrado', 5, 5, 4, 35.00, 0.00, 2.00, 4.25, 0.00, 'Insumo', 'Activo')
ON DUPLICATE KEY UPDATE
    nombre = VALUES(nombre),
    descripcion = VALUES(descripcion);

INSERT IGNORE INTO Cliente (id_cliente, tipo_documento, documento, nombre, telefono, correo, direccion, estado) VALUES
(1, 'DNI', '45678912', 'María Torres Quispe', '998877665', 'maria.torres@correo.pe', 'Av. Universitaria 890, Los Olivos', 'Activo'),
(2, 'RUC', '20548796321', 'Servicios Generales San Martín S.A.C.', '014567890', 'compras@sanmartin.pe', 'Jr. Las Magnolias 215, San Borja', 'Activo'),
(3, 'RUC', '20601239874', 'Clínica Médica Santa Rosa E.I.R.L.', '013456123', 'logistica@clinicasantarosa.pe', 'Av. Brasil 1540, Jesús María', 'Activo'),
(4, 'DNI', '72345689', 'Luis Alberto Vega Salazar', '987112233', 'lvega@gmail.com', 'Calle Las Orquídeas 310, Surquillo', 'Activo'),
(5, 'RUC', '20554433221', 'Restaurante El Puerto Marino S.A.C.', '012233445', 'administracion@puertomarino.pe', 'Av. La Marina 2340, San Miguel', 'Activo'),
(6, 'RUC', '20498877665', 'Colegio Particular San Agustín', '014455667', 'mantenimiento@sanagustin.edu.pe', 'Av. Javier Prado Este 980, La Victoria', 'Activo'),
(7, 'DNI', '41223344', 'Carmen Rosa Huamán Flores', '955667788', 'carmen.huaman@hotmail.com', 'Mz. C Lt. 8, San Juan de Lurigancho', 'Activo'),
(8, 'RUC', '20511998877', 'Lavandería Express Lima S.R.L.', '016677889', 'compras@lavanderiaexpress.pe', 'Jr. Callao 540, Cercado de Lima', 'Inactivo');

INSERT IGNORE INTO Receta (id_receta, id_producto_terminado, id_insumo, cantidad_unitaria) VALUES
(1, 2, 7, 0.5000),
(2, 2, 9, 1.0000),
(3, 1, 8, 0.0500),
(4, 1, 9, 1.0000),
(5, 1, 17, 0.0800),
(6, 3, 16, 0.4500),
(7, 3, 19, 1.0000),
(8, 4, 16, 0.3500),
(9, 4, 19, 1.0000),
(10, 5, 21, 0.8000),
(11, 5, 20, 1.0000),
(12, 10, 18, 0.0400);

INSERT IGNORE INTO Ingreso_Mercancia (id_ingreso, id_prov, id_usuario, num_ingreso, fecha, num_comprobante_prov, costo_total) VALUES
(1, 1, 3, 1, DATE_SUB(NOW(), INTERVAL 10 DAY), 'F001-000452', 648.00),
(2, 2, 3, 2, DATE_SUB(NOW(), INTERVAL 7 DAY), 'F002-001120', 297.50),
(3, 3, 6, 3, DATE_SUB(NOW(), INTERVAL 4 DAY), 'G001-000891', 1308.60),
(4, 5, 3, 4, DATE_SUB(NOW(), INTERVAL 2 DAY), 'F001-000789', 806.40);

INSERT IGNORE INTO Detalle_Ingreso (id_detalle_ingreso, id_ingreso, id_prod, cantidad, costo_unitario, subtotal) VALUES
(1, 1, 7, 180.00, 2.10, 378.00),
(2, 1, 17, 12.00, 22.50, 270.00),
(3, 2, 9, 350.00, 0.85, 297.50),
(4, 3, 16, 125.50, 7.20, 903.60),
(5, 3, 21, 75.00, 5.40, 405.00),
(6, 4, 19, 140.00, 2.40, 336.00),
(7, 4, 20, 48.00, 9.80, 470.40);

INSERT IGNORE INTO Venta (id_venta, id_cliente, id_usuario, fecha, num_comprobante, tipo_comprobante, total, adelanto, saldo, metodo_pago, estado) VALUES
(1, 1, 2, DATE_SUB(NOW(), INTERVAL 5 DAY), 'B001-000001', 'Boleta', 24.00, 24.00, 0.00, 'Efectivo', 'Completada'),
(2, 2, 2, DATE_SUB(NOW(), INTERVAL 3 DAY), 'F001-000001', 'Factura', 181.00, 181.00, 0.00, 'Transferencia', 'Completada'),
(3, 3, 5, DATE_SUB(NOW(), INTERVAL 2 DAY), 'RES-000001', 'Ticket Interno', 126.00, 60.00, 66.00, 'Yape', 'Reservada'),
(4, 4, 2, DATE_SUB(NOW(), INTERVAL 1 DAY), 'B001-000002', 'Boleta', 44.00, 44.00, 0.00, 'Plin', 'Completada'),
(5, 5, 5, NOW(), 'F001-000002', 'Factura', 156.00, 156.00, 0.00, 'Transferencia', 'Completada');

INSERT IGNORE INTO Detalle_Venta (id_detalle_venta, id_venta, id_prod, cantidad, precio_unitario, subtotal) VALUES
(1, 1, 2, 4, 6.00, 24.00),
(2, 2, 1, 10, 8.50, 85.00),
(3, 2, 11, 3, 32.00, 96.00),
(4, 3, 3, 2, 24.00, 48.00),
(5, 3, 5, 1, 78.00, 78.00),
(6, 4, 4, 1, 21.50, 21.50),
(7, 4, 6, 3, 7.50, 22.50),
(8, 5, 5, 2, 78.00, 156.00);

INSERT IGNORE INTO Reclamo (id_reclamo, id_venta, id_prod, id_usuario, fecha, cantidad, motivo, tipo_resolucion, estado) VALUES
(1, 2, 1, 2, DATE_SUB(NOW(), INTERVAL 2 DAY), 1, 'Una botella llegó con la tapa ligeramente floja', 'Cambio de producto', 'Atendido'),
(2, 4, 4, 5, DATE_SUB(NOW(), INTERVAL 12 HOUR), 1, 'Cliente solicita cambio de aroma en jabón líquido', 'Cambio de producto', 'Pendiente');

INSERT IGNORE INTO Produccion (id_produccion, id_producto, id_usuario, cantidad_producida, fecha) VALUES
(1, 1, 3, 50, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(2, 2, 6, 30, DATE_SUB(NOW(), INTERVAL 4 DAY));

INSERT IGNORE INTO Produccion_Detalle (id_produccion_detalle, id_produccion, id_insumo, cantidad_consumida) VALUES
(1, 1, 8, 2.50),
(2, 1, 9, 50.00),
(3, 1, 17, 4.00),
(4, 2, 7, 15.00),
(5, 2, 9, 30.00);

INSERT IGNORE INTO Merma (id_merma, id_prod, id_usuario, fecha, cantidad, motivo, costo_estimado) VALUES
(1, 9, 3, DATE_SUB(NOW(), INTERVAL 5 DAY), 8.00, 'Daño en manipulación', 6.80),
(2, 2, 6, DATE_SUB(NOW(), INTERVAL 1 DAY), 2.00, 'Derrame / Envase roto', 5.60);

INSERT IGNORE INTO Movimiento_Inventario (id_movimiento, id_prod, id_usuario, fecha, tipo_movimiento, referencia_origen, cantidad, stock_resultante, estado) VALUES
(1, 1, 3, DATE_SUB(NOW(), INTERVAL 6 DAY), 'Producción', 'PROD-00001', 50.00, 52.00, 'Activo'),
(2, 7, 3, DATE_SUB(NOW(), INTERVAL 10 DAY), 'Ingreso', 'F001-000452', 180.00, 180.00, 'Activo'),
(3, 2, 2, DATE_SUB(NOW(), INTERVAL 5 DAY), 'Venta', 'B001-000001', 4.00, 6.00, 'Activo'),
(4, 9, 3, DATE_SUB(NOW(), INTERVAL 5 DAY), 'Merma', 'MERMA-0001', 8.00, 350.00, 'Activo'),
(5, 16, 6, DATE_SUB(NOW(), INTERVAL 4 DAY), 'Ingreso', 'G001-000891', 125.50, 125.50, 'Activo'),
(6, 5, 5, NOW(), 'Venta', 'F001-000003', 2.00, 11.00, 'Activo');
