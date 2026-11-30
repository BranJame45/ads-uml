<?php

require_once __DIR__ . '/conexion.php';

class merma extends conexion
{
    private int $id_merma = 0;
    private int $id_prod = 0;
    private int $id_usuario = 0;
    private string $fecha = '';
    private float $cantidad = 0.0;
    private string $motivo = '';
    private float $costo_estimado = 0.0;

    public function registrarMerma(
        int $id_prod,
        int $id_usuario,
        float $cantidad,
        string $motivo,
        float $costo_estimado
    ): int {
        try {
            $pdo = $this->conectarBD();
            $sql = 'INSERT INTO Merma (id_prod, cantidad, motivo, costo_estimado, fecha, id_usuario)
                    VALUES (?, ?, ?, ?, NOW(), ?)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prod, $cantidad, $motivo, $costo_estimado, $id_usuario]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }
}
