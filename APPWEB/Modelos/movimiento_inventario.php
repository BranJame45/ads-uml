<?php

require_once __DIR__ . '/conexion.php';

class movimiento_inventario extends conexion
{
    private int $id_movimiento = 0;
    private int $id_prod = 0;
    private int $id_usuario = 0;
    private string $fecha = '';
    private string $tipo_movimiento = '';
    private string $referencia_origen = '';
    private float $cantidad = 0.0;
    private float $stock_resultante = 0.0;
    private string $motivo_anulacion = '';
    private string $estado = '';

    public function obtenerMovimientos(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT m.id_movimiento, m.fecha, m.tipo_movimiento, m.referencia_origen,
                           p.nombre AS item, m.cantidad, m.stock_resultante, m.estado
                    FROM Movimiento_Inventario m
                    INNER JOIN Producto p ON m.id_prod = p.id_prod
                    ORDER BY m.fecha DESC, m.id_movimiento DESC';
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerMovimientosFiltrados(
        string $tipo,
        string $item,
        string $fechaInicio,
        string $fechaFin
    ): array {
        try {
            $pdo = $this->conectarBD();
            $condiciones = ['1 = 1'];
            $params = [];

            if ($tipo !== '' && $tipo !== 'Todos') {
                $condiciones[] = 'm.tipo_movimiento = ?';
                $params[] = $tipo;
            }
            if ($item !== '') {
                $condiciones[] = 'p.nombre LIKE ?';
                $params[] = '%' . $item . '%';
            }
            if ($fechaInicio !== '' && $fechaFin !== '') {
                $condiciones[] = 'DATE(m.fecha) BETWEEN ? AND ?';
                $params[] = $fechaInicio;
                $params[] = $fechaFin;
            } elseif ($fechaInicio !== '') {
                $condiciones[] = 'DATE(m.fecha) >= ?';
                $params[] = $fechaInicio;
            } elseif ($fechaFin !== '') {
                $condiciones[] = 'DATE(m.fecha) <= ?';
                $params[] = $fechaFin;
            }

            $sql = 'SELECT m.id_movimiento, m.fecha, m.tipo_movimiento, m.referencia_origen,
                           p.nombre AS item, m.cantidad, m.stock_resultante, m.estado
                    FROM Movimiento_Inventario m
                    INNER JOIN Producto p ON m.id_prod = p.id_prod
                    WHERE ' . implode(' AND ', $condiciones) . '
                    ORDER BY m.fecha DESC, m.id_movimiento DESC';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerDetalleMovimiento(int $id_movimiento): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT m.*, p.nombre AS item, p.stock_fisico, u.nombre_completo AS usuario
                    FROM Movimiento_Inventario m
                    INNER JOIN Producto p ON m.id_prod = p.id_prod
                    INNER JOIN Usuario u ON m.id_usuario = u.id_usu
                    WHERE m.id_movimiento = ?
                    LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_movimiento]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerKardexItem(int $id_prod): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT fecha, tipo_movimiento, referencia_origen, cantidad, stock_resultante, estado
                    FROM Movimiento_Inventario
                    WHERE id_prod = ?
                    ORDER BY fecha DESC, id_movimiento DESC';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prod]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerDatosAnulacion(int $id_movimiento): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT m.id_movimiento, m.id_prod, p.nombre AS item, m.fecha, m.tipo_movimiento,
                           m.referencia_origen, m.cantidad, m.estado
                    FROM Movimiento_Inventario m
                    INNER JOIN Producto p ON m.id_prod = p.id_prod
                    WHERE m.id_movimiento = ? AND m.estado IN ('Activo', 'Vigente')
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_movimiento]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function anularMovimiento(int $id_movimiento, int $id_usuario, string $motivo_anulacion): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "UPDATE Movimiento_Inventario
                    SET estado = 'Anulado',
                        motivo_anulacion = CONCAT(?, ' (Anulado por usuario ID ', ?, ' el ', NOW(), ')')
                    WHERE id_movimiento = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$motivo_anulacion, $id_usuario, $id_movimiento]);
        } finally {
            $this->desconectarBD();
        }
    }
}
