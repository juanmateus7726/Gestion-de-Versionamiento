<?php

/*
|==========================================================================
| ARCHIVO: app/Controllers/DashboardController.php
|==========================================================================
| ¿QUÉ HACE?
| Controla el panel de control principal del sistema.
| Solo usuarios con sesión activa pueden verlo.
|
| CONEXIÓN CON OTROS ARCHIVOS:
|   ← Routes.php            (define que GET /dashboard ejecuta index())
|   → layouts/main.php      (layout base con navbar y sidebar)
|   → dashboard/index.php   (vista del panel de control)
|==========================================================================
*/

namespace App\Controllers;

use App\Models\RepositorioModel;
use App\Models\CommitModel;
use App\Models\PullRequestModel;

class DashboardController extends BaseController
{
    /*
    |==========================================================================
    | index() — Mostrar el panel de control
    |==========================================================================
    | ¿CUÁNDO SE EJECUTA? GET /dashboard (después del login exitoso)
    |
    | ¿QUÉ HACE?
    |   1. Verifica que haya sesión activa (seguridad)
    |   2. Lee la información del usuario desde la sesión
    |   3. Carga la vista del panel con esa información
    |==========================================================================
    */
    public function index()
    {
        // Verificación de seguridad: si no hay sesión, al login
        // session()->get('logueado') → true si hay sesión, NULL si no
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('/login'));
        }

        $id_usuario = session()->get('id_usuario');

        // Contar repositorios del usuario
        $repoModel    = new RepositorioModel();
        $total_repos  = $repoModel->where('id_usuario', $id_usuario)->countAllResults();

        // Contar commits del usuario
        $commitModel    = new CommitModel();
        $total_commits  = $commitModel->where('id_usuario', $id_usuario)->countAllResults();

        // Contar pull requests del usuario
        $prModel    = new PullRequestModel();
        $total_prs  = $prModel->where('id_usuario', $id_usuario)->countAllResults();

        $datos = [
            'title'         => 'Dashboard — Git',
            'nombre'        => session()->get('nombre'),
            'correo'        => session()->get('correo'),
            'rol'           => session()->get('rol'),
            'total_repos'   => $total_repos,
            'total_commits' => $total_commits,
            'total_prs'     => $total_prs,
        ];

        $datos['content'] = view('dashboard/index', $datos);
        return view('layouts/main', $datos);
    }
}
