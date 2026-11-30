<?php

require_once __DIR__ . '/conexion.php';

class usuario_rol extends conexion
{
    private int $id_usu = 0;
    private int $id_rol = 0;

    public function obtenerRolesUsuario(int $id_usu): array
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'SELECT r.id_rol, r.nombre_rol FROM Usuario_Rol ur INNER JOIN Rol r ON ur.id_rol = r.id_rol WHERE ur.id_usu = ?';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_usu]);
            return $stmt->fetchAll();
        } finally {
            $this->desconectarBD();
        }
    }

    public function registrarRolesUsuario(int $id_usu, array $roles): bool
    {
        try {
            $pdo = $this->conectarBD();
            $sql = 'INSERT INTO Usuario_Rol (id_usu, id_rol) VALUES (?, ?)';
            $stmt = $pdo->prepare($sql);
            foreach ($roles as $idRol) {
                $stmt->execute([$id_usu, (int)$idRol]);
            }
            return true;
        } finally {
            $this->desconectarBD();
        }
    }

    public function actualizarRolesUsuario(int $id_usu, array $roles): bool
    {
        try {
            $pdo = $this->conectarBD();
            $del = $pdo->prepare('DELETE FROM Usuario_Rol WHERE id_usu = ?');
            $del->execute([$id_usu]);

            $ins = $pdo->prepare('INSERT INTO Usuario_Rol (id_usu, id_rol) VALUES (?, ?)');
            foreach ($roles as $idRol) {
                $ins->execute([$id_usu, (int)$idRol]);
            }
            return true;
        } finally {
            $this->desconectarBD();
        }
    }
}
