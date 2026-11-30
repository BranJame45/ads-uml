<?php

require_once __DIR__ . '/conexion.php';

class produccion extends conexion
{
    private int $id_produccion = 0;
    private int $id_producto = 0;
    private int $id_usuario = 0;
    private int $cantidad_producida = 0;
    private string $fecha = '';

    public function registrarProduccion(int $id_producto, int $cantidad_producida, int $id_usuario): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'INSERT INTO Produccion (id_producto, cantidad_producida, fecha, id_usuario)
                    VALUES (?, ?, NOW(), ?)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_producto, $cantidad_producida, $id_usuario]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }
}
