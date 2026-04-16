<?php


namespace App\Controllers;

use App\Models\RepositorioModel;
use App\Models\CommitModel;
use App\Models\PullRequestModel;
use App\Models\ActividadModel;

class DashboardController extends BaseController
{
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

        $actividadModel   = new ActividadModel();
        $actividad_reciente = $actividadModel->obtenerPorUsuario($id_usuario, 8);

        $datos = [
            'title'              => 'Dashboard — Git',
            'nombre'             => session()->get('nombre'),
            'correo'             => session()->get('correo'),
            'rol'                => session()->get('rol'),
            'total_repos'        => $total_repos,
            'total_commits'      => $total_commits,
            'total_prs'          => $total_prs,
            'actividad_reciente' => $actividad_reciente,
        ];

        $datos['content'] = view('dashboard/index', $datos);
        return view('layouts/main', $datos);
    }
}
