<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController extends BaseController
{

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


    public function registro()
    {
        if (session()->get('logueado')) {
            return redirect()->to(base_url('/dashboard'));
        }
        return view('auth/registro');
    }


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
            'rol'            => 'desarrollador',
            'estado'         => 1,
            'fecha_registro' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('/login'))
                         ->with('success', '¡Cuenta creada! Ya puedes iniciar sesión.');
    }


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

        $model->update($id, ['rol' => 'desarrollador']);

        return redirect()->to(base_url('/usuarios'))
                         ->with('success', "'{$usuario['nombre']}' ya no es administrador.");
    }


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

    public function hacerRevisor(int $id)
{
    $redir = $this->verificarAdmin();
    if ($redir) return $redir;

    $model   = new UsuarioModel();
    $usuario = $model->find($id);

    if (!$usuario) {
        return redirect()->to(base_url('/usuarios'))
                         ->with('error', 'Usuario no encontrado.');
    }

    if ($usuario['rol'] === 'revisor') {
        return redirect()->to(base_url('/usuarios'))
                         ->with('error', 'Ese usuario ya es revisor.');
    }

    $model->update($id, ['rol' => 'revisor']);

    return redirect()->to(base_url('/usuarios'))
                     ->with('success', "'{$usuario['nombre']}' ahora es revisor.");
}

public function hacerVisitante(int $id)
{
    $redir = $this->verificarAdmin();
    if ($redir) return $redir;

    if ($id === (int) session()->get('id_usuario')) {
        return redirect()->to(base_url('/usuarios'))
                         ->with('error', 'No puedes cambiar tu propio rol.');
    }

    $model   = new UsuarioModel();
    $usuario = $model->find($id);

    if (!$usuario) {
        return redirect()->to(base_url('/usuarios'))
                         ->with('error', 'Usuario no encontrado.');
    }

    $model->update($id, ['rol' => 'visitante']);

    return redirect()->to(base_url('/usuarios'))
                     ->with('success', "'{$usuario['nombre']}' ahora es visitante.");
}

}
