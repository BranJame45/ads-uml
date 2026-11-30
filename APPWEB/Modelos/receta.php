<?php

require_once __DIR__ . '/conexion.php';

class receta extends conexion
{
    private int $id_receta = 0;
    private int $id_producto_terminado = 0;
    private int $id_insumo = 0;
    private float $cantidad_unitaria = 0.0;

    public function obtenerRecetaProducto(int $id_producto): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT r.id_insumo, p.nombre, p.stock_fisico, r.cantidad_unitaria
                    FROM Receta r
                    INNER JOIN Producto p ON r.id_insumo = p.id_prod
                    WHERE r.id_producto_terminado = ? AND p.estado = 'Activo'
                    ORDER BY p.nombre ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_producto]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }
}
