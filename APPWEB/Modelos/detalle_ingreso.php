<?php

require_once __DIR__ . '/conexion.php';

class detalle_ingreso extends conexion
{
    private int $id_detalle_ingreso = 0;
    private int $id_ingreso = 0;
    private int $id_prod = 0;
    private float $cantidad = 0.0;
    private float $costo_unitario = 0.0;
    private float $subtotal = 0.0;

    public function obtenerDetalleIngreso(int $id_ingreso): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT d.id_detalle_ingreso, p.nombre AS item, d.cantidad, d.costo_unitario, d.subtotal,
                           pr.razon_social, i.num_comprobante_prov, i.fecha, i.costo_total, i.num_ingreso
                    FROM Detalle_Ingreso d
                    INNER JOIN Producto p ON d.id_prod = p.id_prod
                    INNER JOIN Ingreso_Mercancia i ON d.id_ingreso = i.id_ingreso
                    INNER JOIN Proveedor pr ON i.id_prov = pr.id_prov
                    WHERE d.id_ingreso = ?';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_ingreso]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarDetalleIngreso(
        int $id_ingreso,
        int $id_prod,
        float $cantidad,
        float $costo_unitario,
        float $subtotal
    ): bool {
        try {
            $pdo = $this->conectarBD();
            $sql = 'INSERT INTO Detalle_Ingreso (id_ingreso, id_prod, cantidad, costo_unitario, subtotal)
                    VALUES (?, ?, ?, ?, ?)';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id_ingreso, $id_prod, $cantidad, $costo_unitario, $subtotal]);
        } finally {
            $this->desconectarBD();
        }
    }
}
