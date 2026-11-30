<?php

require_once __DIR__ . '/conexion.php';

class detalle_venta extends conexion
{
    private int $id_detalle_venta = 0;
    private int $id_venta = 0;
    private int $id_prod = 0;
    private int $cantidad = 0;
    private float $precio_unitario = 0.0;
    private float $subtotal = 0.0;

    public function obtenerDetalleReserva(int $id_venta): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT dv.id_prod, p.nombre, dv.cantidad, dv.precio_unitario, dv.subtotal
                    FROM Detalle_Venta dv
                    INNER JOIN Producto p ON dv.id_prod = p.id_prod
                    WHERE dv.id_venta = ?';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_venta]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerDetalleVenta(int $id_venta): array
    {
        return $this->obtenerDetalleReserva($id_venta);
    }

    public function registrarDetalleVenta(
        int $id_venta,
        int $id_prod,
        int $cantidad,
        float $precio_unitario,
        float $subtotal
    ): bool {
        try {
            $pdo = $this->conectarBD();
            $sql = 'INSERT INTO Detalle_Venta (id_venta, id_prod, cantidad, precio_unitario, subtotal)
                    VALUES (?, ?, ?, ?, ?)';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id_venta, $id_prod, $cantidad, $precio_unitario, $subtotal]);
        } finally {
            $this->desconectarBD();
        }
    }
}
