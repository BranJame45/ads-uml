<?php

require_once __DIR__ . '/conexion.php';

class unidad_medida extends conexion
{
    private int $id_unidad = 0;
    private string $nombre = '';
    private string $abreviatura = '';
    private string $estado = '';

    public function obtenerUnidadesActivas(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_unidad, nombre, abreviatura FROM Unidad_Medida WHERE estado = 'Activo' ORDER BY nombre";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }
}
