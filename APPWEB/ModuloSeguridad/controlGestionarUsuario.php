<?php

require_once __DIR__ . '/../shared/ViewMensajeSistema.php';
require_once __DIR__ . '/../Modelos/usuario.php';
require_once __DIR__ . '/../Modelos/usuario_rol.php';
require_once __DIR__ . '/formGestionarUsuario.php';
require_once __DIR__ . '/formAgregarUsuario.php';
require_once __DIR__ . '/formEditarUsuario.php';

class controlGestionarUsuario
{
    public function mostrarListado(): void
    {
        $modeloUsuario = new usuario();
        $listadoUsuarios = $modeloUsuario->obtenerUsuarios();

        $vista = new formGestionarUsuario();
        $vista->formGestionarUsuarioShow($listadoUsuarios);
    }

    public function buscarUsuarios(string $textoBusqueda): void
    {
        $modeloUsuario = new usuario();
        $listadoUsuarios = $modeloUsuario->obtenerUsuariosFiltrados($textoBusqueda);

        $vista = new formGestionarUsuario();
        $vista->formGestionarUsuarioShow($listadoUsuarios, $textoBusqueda);
    }

    public function mostrarFormularioAgregar(): void
    {
        $vista = new formAgregarUsuario();
        $vista->formAgregarUsuarioShow();
    }

    public function agregarUsuario(
        string $documento,
        string $nombre_completo,
        string $username,
        string $password,
        array $roles
    ): void {
        $modeloUsuario = new usuario();
        $existeDocumento = $modeloUsuario->verificarDocumentoDuplicado($documento);

        if ($existeDocumento > 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'Ya existe un usuario registrado con ese DNI',
                'indexGestionarUsuario.php'
            );
            return;
        }

        if ($modeloUsuario->verificarUsernameDuplicado($username) > 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El nombre de usuario ya está en uso',
                'indexGestionarUsuario.php'
            );
            return;
        }

        $passwordHash = $this->encriptarPassword($password);
        $id_usu = $modeloUsuario->registrarUsuario($documento, $nombre_completo, $username, $passwordHash);

        $modeloRoles = new usuario_rol();
        $modeloRoles->registrarRolesUsuario($id_usu, $roles);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Usuario registrado correctamente',
            'indexGestionarUsuario.php'
        );
    }

    public function mostrarFormularioEditar(int $id_usu): void
    {
        $modeloUsuario = new usuario();
        $datosUsuario = $modeloUsuario->obtenerDatosUsuario($id_usu);

        if ($datosUsuario === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El usuario solicitado no existe',
                'indexGestionarUsuario.php'
            );
            return;
        }

        $vista = new formEditarUsuario();
        $vista->formEditarUsuarioShow($datosUsuario);
    }

    public function editarUsuario(
        int $id_usu,
        string $nombre_completo,
        string $username,
        string $password,
        array $roles
    ): void {
        $modeloUsuario = new usuario();
        if ($modeloUsuario->verificarUsernameDuplicado($username, $id_usu) > 0) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El nombre de usuario ya está en uso',
                'indexGestionarUsuario.php'
            );
            return;
        }
        $modeloUsuario->actualizarUsuario($id_usu, $nombre_completo, $username);

        if (trim($password) !== '') {
            $passwordHash = $this->encriptarPassword($password);
            $modeloUsuario->actualizarPassword($id_usu, $passwordHash);
        }

        $modeloRoles = new usuario_rol();
        $modeloRoles->actualizarRolesUsuario($id_usu, $roles);

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            'Datos del usuario actualizados correctamente',
            'indexGestionarUsuario.php'
        );
    }

    public function cambiarEstadoUsuario(int $id_usu): void
    {
        $modeloUsuario = new usuario();
        $estadoActual = $modeloUsuario->obtenerEstadoUsuario($id_usu);

        if ($estadoActual === null) {
            (new ViewMensajeSistema())->viewMensajeSistemaShow(
                'Error',
                'El usuario solicitado no existe',
                'indexGestionarUsuario.php'
            );
            return;
        }

        $nuevoEstado = ($estadoActual === 'Activo') ? 'Inactivo' : 'Activo';
        $modeloUsuario->cambiarEstadoUsuario($id_usu, $nuevoEstado);

        $mensaje = ($nuevoEstado === 'Inactivo')
            ? 'Usuario deshabilitado correctamente'
            : 'Usuario habilitado correctamente';

        (new ViewMensajeSistema())->viewMensajeSistemaShow(
            'Éxito',
            $mensaje,
            'indexGestionarUsuario.php'
        );
    }

    public function cancelarOperacion(): void
    {
        $this->mostrarListado();
    }

    public function encriptarPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}
