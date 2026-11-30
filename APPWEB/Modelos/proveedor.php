<?php

require_once __DIR__ . '/conexion.php';

class proveedor extends conexion
{
    private int $id_prov = 0;
    private string $razon_social = '';
    private string $ruc = '';
    private string $telefono = '';
    private string $correo = '';
    private string $direccion = '';
    private string $estado = '';

    public function obtenerProveedoresActivos(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prov, razon_social, ruc, telefono, correo, direccion
                    FROM Proveedor
                    WHERE estado = 'Activo'
                    ORDER BY razon_social ASC";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerProveedoresFiltrados(string $textoBusqueda): array
    {
        try {
            $pdo = $this->conectarBD();
            $like = '%' . $textoBusqueda . '%';
            $sql = "SELECT id_prov, razon_social, ruc, telefono, correo, direccion
                    FROM Proveedor
                    WHERE estado = 'Activo' AND (razon_social LIKE ? OR ruc = ?)
                    ORDER BY razon_social ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$like, $textoBusqueda]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarRucDuplicado(string $ruc): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT id_prov FROM Proveedor WHERE ruc = ? LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$ruc]);
            $id = $stmt->fetchColumn();
            return $id !== false ? (int)$id : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarProveedor(
        string $razon_social,
        string $ruc,
        string $telefono,
        string $correo,
        string $direccion
    ): int {
        try {
            $pdo = $this->conectarBD();
            $sql = "INSERT INTO Proveedor (razon_social, ruc, telefono, correo, direccion, estado)
                    VALUES (?, ?, ?, ?, ?, 'Activo')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$razon_social, $ruc, $telefono, $correo, $direccion]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerDatosProveedor(int $id_prov): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT id_prov, razon_social, ruc, telefono, correo, direccion
                    FROM Proveedor
                    WHERE id_prov = ?
                    LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prov]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function actualizarProveedor(
        int $id_prov,
        string $razon_social,
        string $telefono,
        string $correo,
        string $direccion
    ): bool {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Proveedor SET razon_social = ?, telefono = ?, correo = ?, direccion = ? WHERE id_prov = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$razon_social, $telefono, $correo, $direccion, $id_prov]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarExistenciaActiva(int $id_prov): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_prov FROM Proveedor WHERE id_prov = ? AND estado = 'Activo' LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_prov]);
            $id = $stmt->fetchColumn();
            return $id !== false ? (int)$id : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function desactivarProveedor(int $id_prov): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "UPDATE Proveedor SET estado = 'Inactivo' WHERE id_prov = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id_prov]);
        } finally {
            $this->desconectarBD();
        }
    }
}
