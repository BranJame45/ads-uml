<?php

require_once __DIR__ . '/conexion.php';

class produccion_detalle extends conexion
{
    private int $id_produccion_detalle = 0;
    private int $id_produccion = 0;
    private int $id_insumo = 0;
    private float $cantidad_consumida = 0.0;

    public function registrarProduccionDetalle(int $id_produccion, int $id_insumo, float $cantidad_consumida): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'INSERT INTO Produccion_Detalle (id_produccion, id_insumo, cantidad_consumida)
                    VALUES (?, ?, ?)';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id_produccion, $id_insumo, $cantidad_consumida]);
        } finally {
            $this->desconectarBD();
        }
    }
}
