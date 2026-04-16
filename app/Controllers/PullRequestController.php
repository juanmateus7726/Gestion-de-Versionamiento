<?php

namespace App\Controllers;

use App\Models\PullRequestModel;
use App\Models\RamaModel;
use App\Models\RepositorioModel;
use App\Models\CommitModel;
use App\Models\RevisionModel;
use App\Models\ActividadModel;

class PullRequestController extends BaseController
{
    private function verificarSesion()
    {
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('/login'));
        }
        return null;
    }


    public function todos()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $prModel      = new PullRequestModel();
        $pull_requests = $prModel->obtenerTodosDelUsuario((int) session()->get('id_usuario'));

        $datos = [
            'title'         => 'Pull Requests — Git',
            'pull_requests' => $pull_requests,
        ];
        $datos['content'] = view('pull_requests/todos', $datos);
        return view('layouts/main', $datos);
    }


    public function index(int $id_repositorio)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        $id_usuario = (int) session()->get('id_usuario');
        $esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

        $colaboradorModel = new \App\Models\ColaboradorModel();
        $rolEnRepo        = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $id_repositorio) : null;

        if (!$repositorio || (!$esDueno && !$rolEnRepo)) {
            return redirect()->to(base_url('/repositorios'))
                                ->with('error', 'Repositorio no encontrado.');
        }

        $prModel     = new PullRequestModel();
        $pull_requests = $prModel->obtenerConDetalles($id_repositorio);

        $datos = [
            'title'         => 'Pull Requests — ' . esc($repositorio['nombre']),
            'repositorio'   => $repositorio,
            'pull_requests' => $pull_requests,
        ];
        $datos['content'] = view('pull_requests/index', $datos);
        return view('layouts/main', $datos);
    }


    public function crear()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $id_rama_origen  = (int) $this->request->getGet('id_rama_origen');
        $id_repositorio  = (int) $this->request->getGet('id_repositorio');

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        $id_usuario = (int) session()->get('id_usuario');
$esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

$colaboradorModel = new \App\Models\ColaboradorModel();
$rolEnRepo        = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $repositorio['id_repositorio']) : null;

if (!$repositorio || (!$esDueno && $rolEnRepo !== 'colaborador')) {
    return redirect()->to(base_url('/repositorios'))
                        ->with('error', 'No tienes permiso para crear Pull Requests aquí.');
}



        // Obtener todas las ramas del repositorio para los selects
        $ramaModel = new RamaModel();
        $ramas     = $ramaModel->where('id_repositorio', $id_repositorio)
                                ->orderBy('es_principal', 'DESC')
                                ->findAll();

        $datos = [
            'title'          => 'Nuevo Pull Request — Git',
            'repositorio'    => $repositorio,
            'ramas'          => $ramas,
            'id_rama_origen' => $id_rama_origen,
        ];
        $datos['content'] = view('pull_requests/crear', $datos);
        return view('layouts/main', $datos);
    }


    public function guardar()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $id_repositorio  = (int) $this->request->getPost('id_repositorio');
        $id_rama_origen  = (int) $this->request->getPost('id_rama_origen');
        $id_rama_destino = (int) $this->request->getPost('id_rama_destino');
        $titulo          = trim($this->request->getPost('titulo'));
        $descripcion     = trim($this->request->getPost('descripcion'));

        $url_crear = base_url('/pull-requests/crear?id_rama_origen=' . $id_rama_origen . '&id_repositorio=' . $id_repositorio);

        // Validar título
        if (empty($titulo)) {
            return redirect()->to($url_crear)
                                ->withInput()
                                ->with('error', 'El título del Pull Request es obligatorio.');
        }

        // Validar que origen y destino sean diferentes
        if ($id_rama_origen === $id_rama_destino) {
            return redirect()->to($url_crear)
                                ->withInput()
                                ->with('error', 'La rama de origen y destino no pueden ser la misma.');
        }

        // Verificar que no exista ya un PR abierto con el mismo origen→destino
        $prModel = new PullRequestModel();
        $pr_existente = $prModel->where('id_repositorio', $id_repositorio)
                                ->where('id_rama_origen', $id_rama_origen)
                                ->where('id_rama_destino', $id_rama_destino)
                                ->whereIn('estado', ['abierto', 'aprobado', 'conflicto'])
                                ->first();

        if ($pr_existente) {
            return redirect()->to($url_crear)
                                ->withInput()
                                ->with('error', 'Ya existe un Pull Request abierto entre estas dos ramas.');
        }

        // Detectar conflictos (RF-09): si ambas ramas tienen commits → estado 'conflicto'
        $hayConflicto = $prModel->detectarConflicto($id_rama_origen, $id_rama_destino);
        $estado       = $hayConflicto ? 'conflicto' : 'abierto';

        // Guardar el PR
        $prModel->insert([
            'id_repositorio'  => $id_repositorio,
            'id_usuario'      => session()->get('id_usuario'),
            'id_rama_origen'  => $id_rama_origen,
            'id_rama_destino' => $id_rama_destino,
            'titulo'          => $titulo,
            'descripcion'     => $descripcion,
            'estado'          => $estado,
            'fecha_creacion'  => date('Y-m-d H:i:s'),
        ]);

        $id_pr  = $prModel->getInsertID();
        $tipo   = $hayConflicto ? 'warning' : 'success';
        $mensaje = $hayConflicto
            ? 'Pull Request creado. Se detectaron posibles conflictos entre las ramas.'
            : 'Pull Request creado correctamente.';

        $actividadModel = new ActividadModel();
        $actividadModel->registrar(
            'Abrió el Pull Request "' . $titulo . '"',
            'pull_request',
            $id_pr
        );

        return redirect()->to(base_url('/pull-requests/detalle/' . $id_pr))
                            ->with($tipo, $mensaje);
    }

    public function detalle(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $prModel     = new PullRequestModel();
        $pr          = $prModel->obtenerUnoConDetalles($id);

        if (!$pr) {
            return redirect()->to(base_url('/repositorios'))
                                ->with('error', 'Pull Request no encontrado.');
        }

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($pr['id_repositorio']);

        $id_usuario = (int) session()->get('id_usuario');
        $esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

        $colaboradorModel = new \App\Models\ColaboradorModel();
        $rolEnRepo        = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $pr['id_repositorio']) : null;

        if (!$repositorio || (!$esDueno && !$rolEnRepo)) {
            return redirect()->to(base_url('/repositorios'));
        }

        // Traer los commits de la rama origen para mostrar en el detalle
        $commitModel    = new CommitModel();
        $commits_origen = $commitModel->obtenerPorRama($pr['id_rama_origen']);
        $revisionModel  = new \App\Models\RevisionModel();
        $revisiones     = $revisionModel->obtenerPorPR($id);

        $datos = [
            'title'          => 'PR: ' . esc($pr['titulo']),
            'pr'             => $pr,
            'repositorio'    => $repositorio,
            'commits_origen' => $commits_origen,
            'revisiones'     => $revisiones,
        ];
        $datos['content'] = view('pull_requests/detalle', $datos);
        return view('layouts/main', $datos);
    }


    public function aprobar(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $prModel = new PullRequestModel();
        $pr      = $prModel->find($id);
        $repoModel   = new RepositorioModel();
$repositorio = $repoModel->find($pr['id_repositorio']);

$id_usuario = (int) session()->get('id_usuario');
$esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

$colaboradorModel = new \App\Models\ColaboradorModel();
$rolEnRepo        = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $pr['id_repositorio']) : null;

if (!$esDueno && $rolEnRepo !== 'revisor') {
    return redirect()->back()
                        ->with('error', 'Solo el dueño o un revisor pueden aprobar/rechazar Pull Requests.');
}


        if (!$pr || !in_array($pr['estado'], ['abierto', 'conflicto'])) {
            return redirect()->back()->with('error', 'Este Pull Request no puede ser aprobado.');
        }

        $prModel->update($id, ['estado' => 'aprobado']);

        $revisionModel = new RevisionModel();
        $revisionModel->insert([
            'id_pull_request' => $id,
            'id_usuario'      => session()->get('id_usuario'),
            'decision'        => 'aprobado',
            'comentario'      => null,
            'fecha'           => date('Y-m-d H:i:s'),
        ]);

        $actividadModel = new ActividadModel();
        $actividadModel->registrar('Aprobó el Pull Request #' . $id, 'pull_request', $id);

        return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                            ->with('success', 'Pull Request aprobado. Ahora puede ser fusionado.');

    }


    public function rechazar(int $id)
{
    $redir = $this->verificarSesion();
    if ($redir) return $redir;

    $prModel = new PullRequestModel();
    $pr      = $prModel->find($id);

    $repoModel   = new RepositorioModel();
    $repositorio = $repoModel->find($pr['id_repositorio']);

    $id_usuario = (int) session()->get('id_usuario');
    $esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

    $colaboradorModel = new \App\Models\ColaboradorModel();
    $rolEnRepo        = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $pr['id_repositorio']) : null;

    if (!$esDueno && $rolEnRepo !== 'revisor') {
        return redirect()->back()
                            ->with('error', 'Solo el dueño o un revisor pueden aprobar/rechazar Pull Requests.');
    }

    if (!$pr || !in_array($pr['estado'], ['abierto', 'aprobado', 'conflicto'])) {
        return redirect()->back()->with('error', 'Este Pull Request no puede ser rechazado.');
    }

    $prModel->update($id, ['estado' => 'rechazado']);

    $revisionModel = new RevisionModel();
    $revisionModel->insert([
        'id_pull_request' => $id,
        'id_usuario'      => session()->get('id_usuario'),
        'decision'        => 'rechazado',
        'comentario'      => null,
        'fecha'           => date('Y-m-d H:i:s'),
    ]);

    $actividadModel = new ActividadModel();
    $actividadModel->registrar('Rechazó el Pull Request #' . $id, 'pull_request', $id);

    return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                        ->with('success', 'Pull Request rechazado.');
}



    public function fusionar(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $prModel = new PullRequestModel();
        $pr      = $prModel->find($id);

        if (!$pr) {
            return redirect()->back()->with('error', 'Pull Request no encontrado.');
        }

        // Verificar que esté aprobado
        if ($pr['estado'] !== 'aprobado') {
            return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                                ->with('error', 'El Pull Request debe estar aprobado antes de fusionar.');
        }

        // Obtener nombres de ramas para el mensaje del merge commit
        $ramaModel  = new RamaModel();
        $ramaOrigen = $ramaModel->find($pr['id_rama_origen']);

        // Simular el merge: crear un commit en la rama DESTINO (main)
        // que representa la integración de los cambios
        $commitModel = new CommitModel();
        $mensajeMerge = "Merge branch '" . ($ramaOrigen['nombre'] ?? 'feature') . "' into main";
        $commitModel->insert([
            'id_rama'        => $pr['id_rama_destino'],
            'id_usuario'     => session()->get('id_usuario'),
            'mensaje'        => $mensajeMerge,
            'hash_unico'     => CommitModel::generarHash($mensajeMerge, (int) session()->get('id_usuario')),
            'fecha_creacion' => date('Y-m-d H:i:s'),
        ]);

        // Marcar el PR como fusionado
        $prModel->update($id, ['estado' => 'fusionado']);

        $actividadModel = new ActividadModel();
        $actividadModel->registrar('Fusionó el Pull Request #' . $id, 'pull_request', $id);

        return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                            ->with('success', 'Pull Request fusionado correctamente. Los cambios fueron integrados a main.');
    }


    public function resolver(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $prModel = new PullRequestModel();
        $pr      = $prModel->find($id);

        if (!$pr || $pr['estado'] !== 'conflicto') {
            return redirect()->back()->with('error', 'Este Pull Request no tiene conflictos activos.');
        }

        // Marcar conflicto como resuelto: el estado vuelve a 'abierto'
        $prModel->update($id, ['estado' => 'abierto']);

        return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                            ->with('success', 'Conflicto resuelto. Ahora puedes aprobar y fusionar el Pull Request.');
    }


    public function comentar(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $prModel = new PullRequestModel();
        $pr      = $prModel->find($id);

        if (!$pr) {
            return redirect()->to(base_url('/repositorios'))
                                ->with('error', 'Pull Request no encontrado.');
        }

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($pr['id_repositorio']);

        $id_usuario = (int) session()->get('id_usuario');
        $esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

        $colaboradorModel = new \App\Models\ColaboradorModel();
        $rolEnRepo        = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $pr['id_repositorio']) : null;

        if (!$esDueno && !in_array($rolEnRepo, ['revisor', 'colaborador'])) {
            return redirect()->back()
                                ->with('error', 'No tienes permiso para comentar en este Pull Request.');
        }

        $comentario = trim($this->request->getPost('comentario'));

        if (empty($comentario)) {
            return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                                ->with('error', 'El comentario no puede estar vacío.');
        }

        $revisionModel = new RevisionModel();
        $revisionModel->insert([
            'id_pull_request' => $id,
            'id_usuario'      => $id_usuario,
            'decision'        => 'comentario',
            'comentario'      => $comentario,
            'fecha'           => date('Y-m-d H:i:s'),
        ]);

        $actividadModel = new ActividadModel();
        $actividadModel->registrar('Comentó en el Pull Request #' . $id, 'pull_request', $id);

        return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                            ->with('success', 'Comentario agregado correctamente.');
    }
}
