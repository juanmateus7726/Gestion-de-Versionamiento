<?php

/*
|==========================================================================
| ARCHIVO: app/Controllers/UsuarioController.php
|==========================================================================
| Gestión completa de usuarios (RF-01).
|
| MÉTODOS PÚBLICOS:
|   registro()   → GET  /registro      → muestra el formulario de registro
|   registrar()  → POST /registro      → guarda el nuevo usuario con hash bcrypt
|   index()      → GET  /usuarios      → lista todos los usuarios (ADMIN)
|   hacerAdmin() → GET  /usuarios/hacer-admin/{id} → asigna rol admin (ADMIN)
|   eliminar()   → GET  /usuarios/eliminar/{id}     → elimina usuario (ADMIN)
|
| REGLAS DE SEGURIDAD:
|   - registro/registrar: accesible sin sesión (desde la pantalla de login)
|   - index/hacerAdmin/eliminar: requieren sesión + rol 'admin'
|   - Un admin NO puede eliminarse a sí mismo
|   - Las contraseñas se almacenan con password_hash() bcrypt (RNF-01)
|==========================================================================
*/

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController extends BaseController
{
    /*
    |----------------------------------------------------------------------
    | verificarAdmin() — Seguridad: solo admins pasan
    |----------------------------------------------------------------------
    */
    private function verificarAdmin()
    {
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('/login'));
        }
        if (session()->get('rol') !== 'admin') {
            return redirect()->to(base_url('/dashboard'))
                             ->with('error', 'Acceso denegado. Solo los administradores pueden hacer eso.');
        }
        return null;
    }

    /*
    |==========================================================================
    | registro() — Mostrar formulario de registro
    |==========================================================================
    | GET /registro
    | Accesible sin sesión. Si ya está logueado lo manda al dashboard.
    |==========================================================================
    */
    public function registro()
    {
        if (session()->get('logueado')) {
            return redirect()->to(base_url('/dashboard'));
        }
        return view('auth/registro');
    }

    /*
    |==========================================================================
    | registrar() — Procesar el formulario de registro
    |==========================================================================
    | POST /registro
    |
    | VALIDACIONES:
    |   - Nombre no vacío
    |   - Correo válido y no registrado previamente
    |   - Contraseña mínimo 6 caracteres
    |   - Confirmación de contraseña coincide
    |
    | SEGURIDAD:
    |   - password_hash($contrasena, PASSWORD_BCRYPT) → hash bcrypt (RNF-01)
    |   - El rol siempre se asigna como 'usuario' (nunca admin por registro)
    |==========================================================================
    */
    public function registrar()
    {
        if (session()->get('logueado')) {
            return redirect()->to(base_url('/dashboard'));
        }

        $nombre    = trim($this->request->getPost('nombre'));
        $correo    = trim($this->request->getPost('correo'));
        $contrasena    = $this->request->getPost('contrasena');
        $confirmar = $this->request->getPost('confirmar');

        // Validar nombre
        if (empty($nombre)) {
            return redirect()->to(base_url('/registro'))
                             ->withInput()
                             ->with('error', 'El nombre es obligatorio.');
        }

        // Validar correo
        if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to(base_url('/registro'))
                             ->withInput()
                             ->with('error', 'Ingresa un correo electrónico válido.');
        }

        // Validar longitud de contraseña
        if (\strlen($contrasena) < 6) {
            return redirect()->to(base_url('/registro'))
                             ->withInput()
                             ->with('error', 'La contraseña debe tener al menos 6 caracteres.');
        }

        // Validar que las contraseñas coincidan
        if ($contrasena !== $confirmar) {
            return redirect()->to(base_url('/registro'))
                             ->withInput()
                             ->with('error', 'Las contraseñas no coinciden.');
        }

        // Verificar que el correo no esté registrado
        $model   = new UsuarioModel();
        $existente = $model->where('correo', $correo)->first();

        if ($existente) {
            return redirect()->to(base_url('/registro'))
                             ->withInput()
                             ->with('error', 'Ese correo ya está registrado. Intenta iniciar sesión.');
        }

        // Guardar con hash bcrypt (RNF-01)
        $model->insert([
            'nombre'         => $nombre,
            'correo'         => $correo,
            'contrasena'     => password_hash($contrasena, PASSWORD_BCRYPT),
            'rol'            => 'usuario',
            'estado'         => 1,
            'fecha_registro' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('/login'))
                         ->with('success', '¡Cuenta creada! Ya puedes iniciar sesión.');
    }

    /*
    |==========================================================================
    | index() — Listar todos los usuarios (ADMIN)
    |==========================================================================
    | GET /usuarios
    |==========================================================================
    */
    public function index()
    {
        $redir = $this->verificarAdmin();
        if ($redir) return $redir;

        $model   = new UsuarioModel();
        $usuarios = $model->orderBy('fecha_registro', 'DESC')->findAll();

        $datos = [
            'title'    => 'Gestión de Usuarios — Git',
            'usuarios' => $usuarios,
        ];
        $datos['content'] = view('usuarios/index', $datos);
        return view('layouts/main', $datos);
    }

    /*
    |==========================================================================
    | hacerAdmin($id) — Promover usuario a administrador (ADMIN)
    |==========================================================================
    | GET /usuarios/hacer-admin/{id}
    |==========================================================================
    */
    public function hacerAdmin(int $id)
    {
        $redir = $this->verificarAdmin();
        if ($redir) return $redir;

        $model   = new UsuarioModel();
        $usuario = $model->find($id);

        if (!$usuario) {
            return redirect()->to(base_url('/usuarios'))
                             ->with('error', 'Usuario no encontrado.');
        }

        if ($usuario['rol'] === 'admin') {
            return redirect()->to(base_url('/usuarios'))
                             ->with('error', 'Ese usuario ya es administrador.');
        }

        $model->update($id, ['rol' => 'admin']);

        return redirect()->to(base_url('/usuarios'))
                         ->with('success', "'{$usuario['nombre']}' ahora es administrador.");
    }

    /*
    |==========================================================================
    | quitarAdmin($id) — Quitar rol de admin (ADMIN)
    |==========================================================================
    | GET /usuarios/quitar-admin/{id}
    |==========================================================================
    */
    public function quitarAdmin(int $id)
    {
        $redir = $this->verificarAdmin();
        if ($redir) return $redir;

        // Un admin no puede quitarse su propio rol
        if ($id === (int) session()->get('id_usuario')) {
            return redirect()->to(base_url('/usuarios'))
                             ->with('error', 'No puedes quitarte el rol de administrador a ti mismo.');
        }

        $model   = new UsuarioModel();
        $usuario = $model->find($id);

        if (!$usuario) {
            return redirect()->to(base_url('/usuarios'))
                             ->with('error', 'Usuario no encontrado.');
        }

        $model->update($id, ['rol' => 'usuario']);

        return redirect()->to(base_url('/usuarios'))
                         ->with('success', "'{$usuario['nombre']}' ya no es administrador.");
    }

    /*
    |==========================================================================
    | deshabilitar($id) — Deshabilitar usuario (ADMIN)
    |==========================================================================
    | GET /usuarios/deshabilitar/{id}
    |
    | Pone activo = 0. El usuario no podrá iniciar sesión.
    | REGLA: un admin no puede deshabilitarse a sí mismo.
    |==========================================================================
    */
    public function deshabilitar(int $id)
    {
        $redir = $this->verificarAdmin();
        if ($redir) return $redir;

        if ($id === (int) session()->get('id_usuario')) {
            return redirect()->to(base_url('/usuarios'))
                             ->with('error', 'No puedes deshabilitar tu propia cuenta.');
        }

        $model   = new UsuarioModel();
        $usuario = $model->find($id);

        if (!$usuario) {
            return redirect()->to(base_url('/usuarios'))
                             ->with('error', 'Usuario no encontrado.');
        }

        if (!$usuario['estado']) {
            return redirect()->to(base_url('/usuarios'))
                             ->with('error', "'{$usuario['nombre']}' ya está deshabilitado.");
        }

        $model->update($id, ['estado' => 0]);

        return redirect()->to(base_url('/usuarios'))
                         ->with('success', "Usuario '{$usuario['nombre']}' deshabilitado. No podrá iniciar sesión.");
    }

    /*
    |==========================================================================
    | habilitar($id) — Reactivar usuario (ADMIN)
    |==========================================================================
    | GET /usuarios/habilitar/{id}
    |==========================================================================
    */
    public function habilitar(int $id)
    {
        $redir = $this->verificarAdmin();
        if ($redir) return $redir;

        $model   = new UsuarioModel();
        $usuario = $model->find($id);

        if (!$usuario) {
            return redirect()->to(base_url('/usuarios'))
                             ->with('error', 'Usuario no encontrado.');
        }

        if ($usuario['estado']) {
            return redirect()->to(base_url('/usuarios'))
                             ->with('error', "'{$usuario['nombre']}' ya está activo.");
        }

        $model->update($id, ['estado' => 1]);

        return redirect()->to(base_url('/usuarios'))
                         ->with('success', "Usuario '{$usuario['nombre']}' habilitado correctamente.");
    }
}
