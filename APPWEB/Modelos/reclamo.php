<?php

require_once __DIR__ . '/conexion.php';

class reclamo extends conexion
{
    private int $id_reclamo = 0;
    private int $id_venta = 0;
    private int $id_prod = 0;
    private int $id_usuario = 0;
    private string $motivo = '';
    private int $cantidad = 0;
    private string $fecha = '';
    private string $tipo_resolucion = '';
    private float $monto_devuelto = 0.0;
    private string $estado = '';

    public function registrarReclamo(
        int $id_venta,
        int $id_prod,
        int $id_usuario,
        string $motivo,
        int $cantidad,
        string $tipo_resolucion,
        float $monto_devuelto
    ): int {
        try {
            $pdo = $this->conectarBD();
            $sql = "INSERT INTO Reclamo (id_venta, id_prod, id_usuario, motivo, cantidad, fecha, tipo_resolucion, monto_devuelto, estado)
                    VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, 'Atendido')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $id_venta,
                $id_prod,
                $id_usuario,
                $motivo,
                $cantidad,
                $tipo_resolucion,
                $monto_devuelto,
            ]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }
}
