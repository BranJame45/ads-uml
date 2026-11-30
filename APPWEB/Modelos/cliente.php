<?php

require_once __DIR__ . '/conexion.php';

class cliente extends conexion
{
    private int $id_cliente = 0;
    private string $tipo_documento = '';
    private string $documento = '';
    private string $nombre = '';
    private string $telefono = '';
    private string $correo = '';
    private string $direccion = '';
    private string $estado = '';

    public function obtenerClientesActivos(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_cliente, tipo_documento, documento, nombre, telefono, correo, direccion
                    FROM Cliente
                    WHERE estado = 'Activo'
                    ORDER BY nombre ASC";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerClientesFiltrados(string $textoBusqueda): array
    {
        try {
            $pdo = $this->conectarBD();
            $like = '%' . $textoBusqueda . '%';
            $sql = "SELECT id_cliente, tipo_documento, documento, nombre, telefono, correo, direccion
                    FROM Cliente
                    WHERE estado = 'Activo' AND (documento LIKE ? OR nombre LIKE ?)
                    ORDER BY nombre ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$like, $like]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarDocumentoDuplicado(string $documento): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT id_cliente FROM Cliente WHERE documento = ? LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$documento]);
            $id = $stmt->fetchColumn();
            return $id !== false ? (int)$id : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarCliente(
        string $tipo_documento,
        string $documento,
        string $nombre,
        string $telefono,
        string $correo,
        string $direccion
    ): int {
        try {
            $pdo = $this->conectarBD();
            $sql = "INSERT INTO Cliente (tipo_documento, documento, nombre, telefono, correo, direccion, estado)
                    VALUES (?, ?, ?, ?, ?, ?, 'Activo')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$tipo_documento, $documento, $nombre, $telefono, $correo, $direccion]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerDatosCliente(int $id_cliente): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_cliente, tipo_documento, documento, nombre, telefono, correo, direccion
                    FROM Cliente
                    WHERE id_cliente = ? AND estado = 'Activo'
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function actualizarCliente(
        int $id_cliente,
        string $nombre,
        string $telefono,
        string $correo,
        string $direccion
    ): bool {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Cliente SET nombre = ?, telefono = ?, correo = ?, direccion = ? WHERE id_cliente = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$nombre, $telefono, $correo, $direccion, $id_cliente]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarExistenciaActiva(int $id_cliente): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT id_cliente FROM Cliente WHERE id_cliente = ? AND estado = 'Activo' LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente]);
            $id = $stmt->fetchColumn();
            return $id !== false ? (int)$id : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function buscarClientePorDocONombre(string $textoBusqueda): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $like = '%' . $textoBusqueda . '%';
            $sql = "SELECT id_cliente, tipo_documento, documento, nombre, telefono, correo, direccion
                    FROM Cliente
                    WHERE estado = 'Activo' AND (documento = ? OR nombre LIKE ?)
                    ORDER BY id_cliente ASC
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$textoBusqueda, $like]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function desactivarCliente(int $id_cliente): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "UPDATE Cliente SET estado = 'Inactivo' WHERE id_cliente = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id_cliente]);
        } finally {
            $this->desconectarBD();
        }
    }
}
