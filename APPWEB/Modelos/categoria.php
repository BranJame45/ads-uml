<?php

require_once __DIR__ . '/conexion.php';

class categoria extends conexion
{
    private int $id_categoria = 0;
    private string $nombre = '';
    private string $estado = '';

    public function obtenerCategoriasActivas(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_categoria, nombre FROM Categoria WHERE estado = 'Activo' ORDER BY nombre";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }
}
