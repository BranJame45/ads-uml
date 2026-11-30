<?php

require_once __DIR__ . '/conexion.php';

class ingreso_mercancia extends conexion
{
    private int $id_ingreso = 0;
    private int $id_prov = 0;
    private int $id_usuario = 0;
    private string $fecha = '';
    private int $num_ingreso = 0;
    private string $num_comprobante_prov = '';
    private float $costo_total = 0.0;
    private string $estado = '';

    public function obtenerHistorialIngresos(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT i.id_ingreso, i.num_ingreso, i.fecha, p.razon_social, i.num_comprobante_prov, i.costo_total
                    FROM Ingreso_Mercancia i
                    INNER JOIN Proveedor p ON i.id_prov = p.id_prov
                    ORDER BY i.fecha DESC';
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerCorrelativoIngreso(): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT COALESCE(MAX(num_ingreso), 0) + 1 FROM Ingreso_Mercancia';
            $stmt = $pdo->query($sql);
            return (int)$stmt->fetchColumn();
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarIngreso(
        int $id_prov,
        int $id_usuario,
        int $num_ingreso,
        string $num_comprobante_prov,
        float $costo_total
    ): int {
        try {
            $pdo = $this->conectarBD();
            $sql = "INSERT INTO Ingreso_Mercancia (id_prov, id_usuario, fecha, num_ingreso, num_comprobante_prov, costo_total, estado)
                    VALUES (?, ?, NOW(), ?, ?, ?, 'Registrado')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prov, $id_usuario, $num_ingreso, $num_comprobante_prov, $costo_total]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }
}
