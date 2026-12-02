<?php

require_once __DIR__ . '/conexion.php';

class producto extends conexion
{
    private int $id_prod = 0;
    private string $codigo = '';
    private string $nombre = '';
    private string $descripcion = '';
    private int $id_categoria = 0;
    private int $id_unidad = 0;
    private int $id_prov = 0;
    private float $costo_unitario = 0.0;
    private float $precio_venta = 0.0;
    private float $stock_minimo = 0.0;
    private float $stock_fisico = 0.0;
    private float $stock_separado = 0.0;
    private string $tipo = '';
    private string $estado = '';

    public function obtenerProductosActivos(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT p.id_prod, p.nombre, c.nombre AS categoria, u.nombre AS unidad, u.abreviatura,
                           p.precio_venta, p.stock_fisico, p.stock_minimo,
                           CASE WHEN p.stock_fisico <= p.stock_minimo THEN 'Crítico' ELSE 'Normal' END AS estado_stock
                    FROM Producto p
                    INNER JOIN Categoria c ON p.id_categoria = c.id_categoria
                    INNER JOIN Unidad_Medida u ON p.id_unidad = u.id_unidad
                    WHERE p.tipo = 'Terminado' AND p.estado = 'Activo'
                    ORDER BY p.nombre";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerProductosFiltrados(string $textoBusqueda): array
    {
        try {
            $pdo = $this->conectarBD();
            $like = '%' . $textoBusqueda . '%';
            $sql = "SELECT p.id_prod, p.nombre, c.nombre AS categoria, u.nombre AS unidad, u.abreviatura,
                           p.precio_venta, p.stock_fisico, p.stock_minimo,
                           CASE WHEN p.stock_fisico <= p.stock_minimo THEN 'Crítico' ELSE 'Normal' END AS estado_stock
                    FROM Producto p
                    INNER JOIN Categoria c ON p.id_categoria = c.id_categoria
                    INNER JOIN Unidad_Medida u ON p.id_unidad = u.id_unidad
                    WHERE p.tipo = 'Terminado' AND p.estado = 'Activo'
                      AND (p.nombre LIKE ? OR c.nombre LIKE ?)
                    ORDER BY p.nombre";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$like, $like]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarNombreDuplicado(string $nombre): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prod FROM Producto WHERE nombre = ? AND tipo = 'Terminado' LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre]);
            return $stmt->fetch() !== false ? 1 : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarProducto(
        string $nombre,
        string $descripcion,
        int $id_categoria,
        int $id_unidad,
        float $precio_venta,
        float $stock_minimo
    ): int {
        try {
            $pdo = $this->conectarBD();
            $sql = "INSERT INTO Producto (nombre, descripcion, id_categoria, id_unidad, precio_venta, stock_minimo, stock_fisico, tipo, estado)
                    VALUES (?, ?, ?, ?, ?, ?, 0, 'Terminado', 'Activo')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $descripcion, $id_categoria, $id_unidad, $precio_venta, $stock_minimo]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerDatosProducto(int $id_prod): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prod, nombre, descripcion, id_categoria, id_unidad, precio_venta, stock_minimo, stock_fisico
                    FROM Producto
                    WHERE id_prod = ? AND tipo = 'Terminado'
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prod]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarNombreEnOtroProducto(string $nombre, int $id_prod): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prod FROM Producto WHERE nombre = ? AND tipo = 'Terminado' AND id_prod != ? LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $id_prod]);
            return $stmt->fetch() !== false ? 1 : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function actualizarProducto(
        int $id_prod,
        string $nombre,
        string $descripcion,
        int $id_categoria,
        int $id_unidad,
        float $precio_venta,
        float $stock_minimo
    ): bool {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Producto
                    SET nombre = ?, descripcion = ?, id_categoria = ?, id_unidad = ?, precio_venta = ?, stock_minimo = ?
                    WHERE id_prod = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$nombre, $descripcion, $id_categoria, $id_unidad, $precio_venta, $stock_minimo, $id_prod]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarExistenciaActiva(int $id_prod): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prod FROM Producto WHERE id_prod = ? AND tipo = 'Terminado' AND estado = 'Activo' LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prod]);
            return $stmt->fetch() !== false ? 1 : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerProductosDisponibles(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT p.id_prod, p.codigo, p.nombre, c.nombre AS categoria, p.precio_venta, p.stock_fisico
                    FROM Producto p
                    INNER JOIN Categoria c ON p.id_categoria = c.id_categoria
                    WHERE p.tipo = 'Terminado' AND p.estado = 'Activo' AND p.stock_fisico > 0
                    ORDER BY p.nombre";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerProductosCatalogoFiltrados(string $textoBusqueda): array
    {
        try {
            $pdo = $this->conectarBD();
            $like = '%' . $textoBusqueda . '%';
            $sql = "SELECT p.id_prod, p.codigo, p.nombre, c.nombre AS categoria, p.precio_venta, p.stock_fisico
                    FROM Producto p
                    INNER JOIN Categoria c ON p.id_categoria = c.id_categoria
                    WHERE p.tipo = 'Terminado' AND p.estado = 'Activo'
                      AND (p.nombre LIKE ? OR p.codigo = ? OR c.nombre LIKE ?)
                    ORDER BY p.nombre";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$like, $textoBusqueda, $like]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarStockProducto(int $id_prod, int $cantidad): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT stock_fisico FROM Producto WHERE id_prod = ? AND estado = 'Activo' LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prod]);
            $stock = $stmt->fetchColumn();
            if ($stock === false || $cantidad <= 0 || (float)$stock < $cantidad) {
                return 0;
            }
            return 1;
        } finally {
            $this->desconectarBD();
        }
    }

    public function liberarYDescontarStock(int $id_prod, int $cantidad): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Producto SET stock_separado = GREATEST(stock_separado - ?, 0), stock_fisico = stock_fisico - ? WHERE id_prod = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$cantidad, $cantidad, $id_prod]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function separarStockProducto(int $id_prod, int $cantidad): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Producto SET stock_separado = stock_separado + ? WHERE id_prod = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$cantidad, $id_prod]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function descontarStockFisico(int $id_prod, float $cantidad): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Producto SET stock_fisico = stock_fisico - ? WHERE id_prod = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$cantidad, $id_prod]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function sumarStockFisico(int $id_prod, float $cantidad): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Producto SET stock_fisico = stock_fisico + ? WHERE id_prod = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$cantidad, $id_prod]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerInsumosActivos(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT p.id_prod, p.nombre, c.nombre AS categoria, u.nombre AS unidad, u.abreviatura,
                           p.costo_unitario, p.stock_fisico, p.stock_minimo,
                           CASE WHEN p.stock_fisico <= p.stock_minimo THEN 'Crítico' ELSE 'Normal' END AS estado_stock
                    FROM Producto p
                    INNER JOIN Categoria c ON p.id_categoria = c.id_categoria
                    INNER JOIN Unidad_Medida u ON p.id_unidad = u.id_unidad
                    WHERE p.tipo = 'Insumo' AND p.estado = 'Activo'
                    ORDER BY p.nombre";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerInsumosFiltrados(string $textoBusqueda): array
    {
        try {
            $pdo = $this->conectarBD();
            $like = '%' . $textoBusqueda . '%';
            $sql = "SELECT p.id_prod, p.nombre, c.nombre AS categoria, u.nombre AS unidad, u.abreviatura,
                           p.costo_unitario, p.stock_fisico, p.stock_minimo,
                           CASE WHEN p.stock_fisico <= p.stock_minimo THEN 'Crítico' ELSE 'Normal' END AS estado_stock
                    FROM Producto p
                    INNER JOIN Categoria c ON p.id_categoria = c.id_categoria
                    INNER JOIN Unidad_Medida u ON p.id_unidad = u.id_unidad
                    WHERE p.tipo = 'Insumo' AND p.estado = 'Activo'
                      AND (p.nombre LIKE ? OR c.nombre LIKE ?)
                    ORDER BY p.nombre";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$like, $like]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarNombreInsumoDuplicado(string $nombre): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prod FROM Producto WHERE nombre = ? AND tipo = 'Insumo' LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre]);
            return $stmt->fetch() !== false ? 1 : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarInsumo(
        string $nombre,
        string $descripcion,
        int $id_categoria,
        int $id_unidad,
        int $id_prov,
        float $costo_unitario,
        float $stock_minimo
    ): int {
        try {
            $pdo = $this->conectarBD();
            $sql = "INSERT INTO Producto (nombre, descripcion, id_categoria, id_unidad, id_prov, costo_unitario, stock_minimo, stock_fisico, tipo, estado)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 0, 'Insumo', 'Activo')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $descripcion, $id_categoria, $id_unidad, $id_prov, $costo_unitario, $stock_minimo]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerDatosInsumo(int $id_prod): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prod, nombre, descripcion, id_categoria, id_unidad, id_prov, costo_unitario, stock_minimo, stock_fisico
                    FROM Producto
                    WHERE id_prod = ? AND tipo = 'Insumo'
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prod]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarNombreEnOtroInsumo(string $nombre, int $id_prod): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prod FROM Producto WHERE nombre = ? AND tipo = 'Insumo' AND id_prod != ? LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $id_prod]);
            return $stmt->fetch() !== false ? 1 : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function actualizarInsumo(
        int $id_prod,
        string $nombre,
        string $descripcion,
        int $id_categoria,
        int $id_unidad,
        int $id_prov,
        float $costo_unitario,
        float $stock_minimo
    ): bool {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Producto
                    SET nombre = ?, descripcion = ?, id_categoria = ?, id_unidad = ?, id_prov = ?, costo_unitario = ?, stock_minimo = ?
                    WHERE id_prod = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$nombre, $descripcion, $id_categoria, $id_unidad, $id_prov, $costo_unitario, $stock_minimo, $id_prod]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarExistenciaInsumoActiva(int $id_prod): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prod FROM Producto WHERE id_prod = ? AND tipo = 'Insumo' AND estado = 'Activo' LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prod]);
            return $stmt->fetch() !== false ? 1 : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function desactivarInsumo(int $id_prod): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "UPDATE Producto SET estado = 'Inactivo' WHERE id_prod = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id_prod]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerItemsActivos(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prod, nombre, tipo, costo_unitario
                    FROM Producto
                    WHERE estado = 'Activo'
                    ORDER BY nombre ASC";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function buscarProductoTerminado(string $textoBusqueda): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $like = '%' . $textoBusqueda . '%';
            $sql = "SELECT id_prod, nombre, codigo, stock_fisico
                    FROM Producto
                    WHERE tipo = 'Terminado' AND estado = 'Activo'
                      AND (nombre LIKE ? OR codigo = ?)
                    ORDER BY id_prod ASC
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$like, $textoBusqueda]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarStockInsumos(array $recetaCalculada): bool
    {
        if (empty($recetaCalculada)) {
            return false;
        }
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT stock_fisico FROM Producto WHERE id_prod = ? AND tipo = 'Insumo' AND estado = 'Activo' LIMIT 1";
            $stmt = $pdo->prepare($sql);
            foreach ($recetaCalculada as $item) {
                $stmt->execute([(int)$item['id_insumo']]);
                $stock = $stmt->fetchColumn();
                if ($stock === false || (float)$stock < (float)$item['cantidad_requerida']) {
                    return false;
                }
            }
            return true;
        } finally {
            $this->desconectarBD();
        }
    }

    public function buscarItemPorTipo(string $tipo, string $textoBusqueda): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $like = '%' . $textoBusqueda . '%';
            $sql = "SELECT id_prod, nombre, codigo, stock_fisico, costo_unitario, tipo
                    FROM Producto
                    WHERE tipo = ? AND estado = 'Activo'
                      AND (nombre LIKE ? OR codigo = ?)
                    ORDER BY id_prod ASC
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$tipo, $like, $textoBusqueda]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerStockYCosto(int $id_prod): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT stock_fisico, costo_unitario
                    FROM Producto
                    WHERE id_prod = ? AND estado = 'Activo'
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prod]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function desactivarProducto(int $id_prod): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "UPDATE Producto SET estado = 'Inactivo' WHERE id_prod = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id_prod]);
        } finally {
            $this->desconectarBD();
        }
    }
}
