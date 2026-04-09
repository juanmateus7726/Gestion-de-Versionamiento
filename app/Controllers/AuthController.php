<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class AuthController extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function login()
    {
        $correo = $this->request->getPost('correo');
        $password = $this->request->getPost('contrasena');

        $model = new UsuarioModel();
        $usuario = $model->where('correo', $correo)
        ->where('contrasena', $password)
        ->first();

        if ($usuario) {
            session()->set([
                'id_usuario' => $usuario['id_usuario'],
                'nombre' => $usuario['nombre'],
                'rol' => $usuario['rol'],
                'logueado' => true
            ]);
            return redirect()->to('/dashboard');
        }
        return redirect()->back()->with('error', 'Credenciales incorrectas');
    }
    
        public function logout()
        {
            session()->destroy();
            return redirect()->to('/login');
        }
    }