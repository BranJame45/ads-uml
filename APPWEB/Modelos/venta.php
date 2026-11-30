<?php

require_once __DIR__ . '/conexion.php';

class venta extends conexion
{
    private int $id_venta = 0;
    private int $id_cliente = 0;
    private int $id_usuario = 0;
    private string $fecha = '';
    private string $num_comprobante = '';
    private string $tipo_comprobante = '';
    private float $total = 0.0;
    private float $adelanto = 0.0;
    private float $saldo = 0.0;
    private string $metodo_pago = '';
    private string $estado = '';

    public function contarVentasCliente(int $id_cliente): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT COUNT(*) FROM Venta WHERE id_cliente = ?';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente]);
            return (int)$stmt->fetchColumn();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerHistorialCliente(int $id_cliente): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT id_venta, fecha, num_comprobante, tipo_comprobante, total, estado
                    FROM Venta
                    WHERE id_cliente = ?
                    ORDER BY fecha DESC';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerReservasPendientes(int $id_cliente): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_venta, fecha, num_comprobante, tipo_comprobante, total, adelanto, saldo
                    FROM Venta
                    WHERE id_cliente = ? AND estado = 'Reservada'
                    ORDER BY fecha DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarPago(int $id_venta, string $metodo_pago, float $monto): bool
    {
        if ($id_venta <= 0) {
            return true;
        }
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Venta SET metodo_pago = ?, adelanto = adelanto + ? WHERE id_venta = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$metodo_pago, $monto, $id_venta]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function actualizarVentaCompletada(int $id_venta, string $num_comprobante = '', string $tipo_comprobante = ''): bool
    {
        try {
            $pdo = $this->conectarBD();
            if ($num_comprobante !== '' && $tipo_comprobante !== '') {
                $sql = "UPDATE Venta SET estado = 'Completada', saldo = 0, num_comprobante = ?, tipo_comprobante = ? WHERE id_venta = ?";
                $stmt = $pdo->prepare($sql);
                return $stmt->execute([$num_comprobante, $tipo_comprobante, $id_venta]);
            }
            $sql = "UPDATE Venta SET estado = 'Completada', saldo = 0 WHERE id_venta = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id_venta]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerCorrelativoComprobante(string $tipo_comprobante): string
    {
        try {
            $pdo = $this->conectarBD();
            $prefijo = $tipo_comprobante === 'Factura' ? 'F001-' : 'B001-';
            $sql = 'SELECT COUNT(*) + 1 FROM Venta WHERE tipo_comprobante = ?';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$tipo_comprobante]);
            $correlativo = (int)$stmt->fetchColumn();
            return $prefijo . str_pad((string)$correlativo, 6, '0', STR_PAD_LEFT);
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarVenta(
        int $id_cliente,
        int $id_usuario,
        string $num_comprobante,
        string $tipo_comprobante,
        float $total,
        float $adelanto,
        float $saldo,
        string $metodo_pago,
        string $estado
    ): int {
        try {
            $pdo = $this->conectarBD();
            if ($id_cliente <= 0) {
                $stmtPub = $pdo->prepare("SELECT id_cliente FROM Cliente WHERE documento = '00000000' LIMIT 1");
                $stmtPub->execute();
                $idPub = $stmtPub->fetchColumn();
                if ($idPub !== false) {
                    $id_cliente = (int)$idPub;
                } else {
                    $insPub = $pdo->prepare("INSERT INTO Cliente (tipo_documento, documento, nombre, estado) VALUES ('DNI', '00000000', 'Público General', 'Activo')");
                    $insPub->execute();
                    $id_cliente = (int)$pdo->lastInsertId();
                }
            }
            $sql = 'INSERT INTO Venta (id_cliente, id_usuario, fecha, num_comprobante, tipo_comprobante, total, adelanto, saldo, metodo_pago, estado)
                    VALUES (?, ?, NOW(), ?, ?, ?, ?, ?, ?, ?)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $id_cliente,
                $id_usuario,
                $num_comprobante,
                $tipo_comprobante,
                $total,
                $adelanto,
                $saldo,
                $metodo_pago,
                $estado,
            ]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerVentaPorComprobante(string $num_comprobante): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT v.id_venta, v.fecha, v.num_comprobante, v.total, COALESCE(c.nombre, 'Público General') AS cliente
                    FROM Venta v
                    LEFT JOIN Cliente c ON v.id_cliente = c.id_cliente
                    WHERE v.num_comprobante = ? AND v.estado = 'Completada'
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$num_comprobante]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerDatosComprobante(int $id_venta): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT v.id_venta, v.fecha, v.num_comprobante, v.tipo_comprobante, v.total, v.metodo_pago, v.estado,
                           c.nombre AS cliente_nombre, c.tipo_documento, c.documento
                    FROM Venta v
                    INNER JOIN Cliente c ON v.id_cliente = c.id_cliente
                    WHERE v.id_venta = ?
                    LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_venta]);
            $venta = $stmt->fetch();
            if ($venta === false) {
                return null;
            }
            $stmtDet = $pdo->prepare('SELECT dv.id_prod, p.nombre, dv.cantidad, dv.precio_unitario, dv.subtotal
                                      FROM Detalle_Venta dv
                                      INNER JOIN Producto p ON dv.id_prod = p.id_prod
                                      WHERE dv.id_venta = ?');
            $stmtDet->execute([$id_venta]);
            $venta['items'] = $stmtDet->fetchAll();
            return $venta;
        } finally {
            $this->desconectarBD();
        }
    }
}
