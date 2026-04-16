<?php


namespace App\Controllers;

use App\Models\CommitModel;
use App\Models\RamaModel;
use App\Models\RepositorioModel;
use App\Models\ActividadModel;

class CommitController extends BaseController
{
    private function verificarSesion()
    {
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('/login'));
        }
        return null;
    }

    public function crear(int $id_rama)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $ramaModel = new RamaModel();
        $rama      = $ramaModel->find($id_rama);

        if (!$rama) {
            return redirect()->to(base_url('/repositorios'))
                                ->with('error', 'Rama no encontrada.');
        }

        // Verificar que el repositorio de esta rama le pertenece al usuario
        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($rama['id_repositorio']);

        $id_usuario = (int) session()->get('id_usuario');
$esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

$colaboradorModel = new \App\Models\ColaboradorModel();
$rolEnRepo = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $rama['id_repositorio']) : null;


if (!$repositorio || (!$esDueno && $rolEnRepo !== 'colaborador')) {
    return redirect()->to(base_url('/repositorios'))
                        ->with('error', 'No tienes permiso para hacer commits en esta rama.');
}


        $datos = [
            'title'       => 'Nuevo Commit — Git',
            'rama'        => $rama,
            'repositorio' => $repositorio,
        ];
        $datos['content'] = view('commits/crear', $datos);
        return view('layouts/main', $datos);
    }


    public function guardar()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $id_rama = (int) $this->request->getPost('id_rama');
        $mensaje = trim($this->request->getPost('mensaje'));

        $ramaModel = new RamaModel();
        $rama      = $ramaModel->find($id_rama);

        if (!$rama) {
            return redirect()->to(base_url('/repositorios'));
        }

        // Validar mensaje
        if (empty($mensaje)) {
            return redirect()->to(base_url('/commits/crear/' . $id_rama))
                                ->withInput()
                                ->with('error', 'El mensaje del commit es obligatorio.');
        }

        if (\strlen($mensaje) < 5) {
            return redirect()->to(base_url('/commits/crear/' . $id_rama))
                                ->withInput()
                                ->with('error', 'El mensaje debe tener al menos 5 caracteres.');
        }

        // Generar hash SHA-1 único (simulando git commit)
        $hash = CommitModel::generarHash($mensaje, session()->get('id_usuario'));

        // Guardar el commit
        $commitModel = new CommitModel();
        $commitModel->insert([
            'id_rama'        => $id_rama,
            'id_usuario'     => session()->get('id_usuario'),
            'mensaje'        => $mensaje,
            'hash_unico'     => $hash,
            'fecha_creacion' => date('Y-m-d H:i:s'),
        ]);

        $actividadModel = new ActividadModel();
        $actividadModel->registrar(
            'Registró commit "' . substr($mensaje, 0, 50) . '" en rama "' . $rama['nombre'] . '"',
            'commit',
            $commitModel->getInsertID()
        );

        return redirect()->to(base_url('/commits/' . $id_rama))
                            ->with('success', "Commit registrado con hash: " . substr($hash, 0, 7));
    }

    public function index(int $id_rama)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $ramaModel = new RamaModel();
        $rama      = $ramaModel->find($id_rama);

        if (!$rama) {
            return redirect()->to(base_url('/repositorios'))
                                ->with('error', 'Rama no encontrada.');
        }

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($rama['id_repositorio']);

        $id_usuario = (int) session()->get('id_usuario');
        $esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

        $colaboradorModel = new \App\Models\ColaboradorModel();
        $rolEnRepo        = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $rama['id_repositorio']) : null;

        if (!$repositorio || (!$esDueno && !$rolEnRepo)) {
            return redirect()->to(base_url('/repositorios'))
                                ->with('error', 'No tienes permiso para ver esta rama.');
        }

        $commitModel = new CommitModel();
        $commits     = $commitModel->obtenerPorRama($id_rama);

        $datos = [
            'title'       => 'Commits — ' . esc($rama['nombre']),
            'rama'        => $rama,
            'repositorio' => $repositorio,
            'commits'     => $commits,
        ];
        $datos['content'] = view('commits/index', $datos);
        return view('layouts/main', $datos);
    }
}
