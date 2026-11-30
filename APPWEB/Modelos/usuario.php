<?php

require_once __DIR__ . '/conexion.php';

class usuario extends conexion
{
    private int $id_usu = 0;
    private string $documento = '';
    private string $nombre_completo = '';
    private string $username = '';
    private string $password = '';
    private string $pregunta_secreta = '';
    private string $respuesta_secreta = '';
    private string $estado = '';

    public function obtenerUsuarioPorUsername(string $username): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT id_usu, nombre_completo, username, password, pregunta_secreta, estado FROM Usuario WHERE username = ? LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username]);
            $fila = $stmt->fetch();
            return $fila !== false ? $fila : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerUsuarios(): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT u.id_usu, u.documento, u.nombre_completo, u.username, u.estado,
                           COALESCE(GROUP_CONCAT(r.nombre_rol ORDER BY r.id_rol SEPARATOR ', '), '') AS roles
                    FROM Usuario u
                    LEFT JOIN Usuario_Rol ur ON u.id_usu = ur.id_usu
                    LEFT JOIN Rol r ON ur.id_rol = r.id_rol
                    GROUP BY u.id_usu, u.documento, u.nombre_completo, u.username, u.estado
                    ORDER BY u.id_usu DESC";
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerUsuariosFiltrados(string $textoBusqueda): array
    {
        try {
            $pdo = $this->conectarBD();
            $like = '%' . $textoBusqueda . '%';
            $sql = "SELECT u.id_usu, u.documento, u.nombre_completo, u.username, u.estado,
                           COALESCE(GROUP_CONCAT(r.nombre_rol ORDER BY r.id_rol SEPARATOR ', '), '') AS roles
                    FROM Usuario u
                    LEFT JOIN Usuario_Rol ur ON u.id_usu = ur.id_usu
                    LEFT JOIN Rol r ON ur.id_rol = r.id_rol
                    WHERE u.id_usu IN (
                        SELECT u2.id_usu
                        FROM Usuario u2
                        LEFT JOIN Usuario_Rol ur2 ON u2.id_usu = ur2.id_usu
                        LEFT JOIN Rol r2 ON ur2.id_rol = r2.id_rol
                        WHERE u2.documento = ? OR u2.nombre_completo LIKE ? OR r2.nombre_rol LIKE ?
                    )
                    GROUP BY u.id_usu, u.documento, u.nombre_completo, u.username, u.estado
                    ORDER BY u.id_usu DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$textoBusqueda, $like, $like]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarDocumentoDuplicado(string $documento): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT id_usu FROM Usuario WHERE documento = ? LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$documento]);
            $id = $stmt->fetchColumn();
            return $id !== false ? (int)$id : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarUsernameDuplicado(string $username, int $idExcluir = 0): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT id_usu FROM Usuario WHERE username = ? AND id_usu <> ? LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username, $idExcluir]);
            $id = $stmt->fetchColumn();
            return $id !== false ? (int)$id : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarUsuario(string $documento, string $nombre_completo, string $username, string $passwordHash): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "INSERT INTO Usuario (documento, nombre_completo, username, password, estado) VALUES (?, ?, ?, ?, 'Activo')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$documento, $nombre_completo, $username, $passwordHash]);
            return (int)$pdo->lastInsertId();
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerDatosUsuario(int $id_usu): ?array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT u.id_usu, u.documento, u.nombre_completo, u.username, u.estado,
                           COALESCE(GROUP_CONCAT(ur.id_rol), '') AS roles_ids
                    FROM Usuario u
                    LEFT JOIN Usuario_Rol ur ON u.id_usu = ur.id_usu
                    WHERE u.id_usu = ?
                    GROUP BY u.id_usu, u.documento, u.nombre_completo, u.username, u.estado
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_usu]);
            $fila = $stmt->fetch();
            if ($fila === false) {
                return null;
            }
            $fila['roles'] = $fila['roles_ids'] !== '' ? array_map('intval', explode(',', $fila['roles_ids'])) : [];
            return $fila;
        } finally {
            $this->desconectarBD();
        }
    }

    public function actualizarUsuario(int $id_usu, string $nombre_completo, string $username): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Usuario SET nombre_completo = ?, username = ? WHERE id_usu = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$nombre_completo, $username, $id_usu]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function verificarRespuestaSecreta(int $id_usu, string $respuesta_secreta): int
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT id_usu FROM Usuario WHERE id_usu = ? AND LOWER(TRIM(respuesta_secreta)) = LOWER(TRIM(?)) LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_usu, $respuesta_secreta]);
            $id = $stmt->fetchColumn();
            return $id !== false ? (int)$id : 0;
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerPasswordActual(int $id_usu): ?string
    {
        try {
            $pdo = $this->conectarBD();
            $sql = "SELECT password FROM Usuario WHERE id_usu = ? AND estado = 'Activo' LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_usu]);
            $password = $stmt->fetchColumn();
            return $password !== false ? (string)$password : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function actualizarPassword(int $id_usu, string $passwordHash): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Usuario SET password = ? WHERE id_usu = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$passwordHash, $id_usu]);
        } finally {
            $this->desconectarBD();
        }
    }

    public function obtenerEstadoUsuario(int $id_usu): ?string
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT estado FROM Usuario WHERE id_usu = ? LIMIT 1';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_usu]);
            $estado = $stmt->fetchColumn();
            return $estado !== false ? (string)$estado : null;
        } finally {
            $this->desconectarBD();
        }
    }

    public function cambiarEstadoUsuario(int $id_usu, string $nuevoEstado): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'UPDATE Usuario SET estado = ? WHERE id_usu = ?';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$nuevoEstado, $id_usu]);
        } finally {
            $this->desconectarBD();
        }
    }
}
