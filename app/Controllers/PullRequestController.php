<?php

/*
|==========================================================================
| ARCHIVO: app/Controllers/PullRequestController.php
|==========================================================================
| Controla el flujo completo de Pull Requests (RF-06, RF-09, RF-10).
|
| FLUJO:
|   Detalle del repositorio → clic en "Pull Request" en una rama feature
|         ↓
|   GET /pull-requests/crear → crear() → formulario
|         ↓
|   POST /pull-requests/guardar → guardar() → crea el PR
|                                           → detecta conflictos (RF-09)
|         ↓
|   GET /pull-requests/{id_repositorio} → index() → lista PRs del repositorio
|         ↓
|   GET /pull-requests/detalle/{id} → detalle() → ver PR completo
|         ↓
|   GET /pull-requests/aprobar/{id}  → aprobar()  → cambia estado a 'aprobado'
|   GET /pull-requests/rechazar/{id} → rechazar() → cambia estado a 'rechazado'
|   GET /pull-requests/fusionar/{id} → fusionar() → verifica conflictos y fusiona
|   GET /pull-requests/resolver/{id} → resolver() → marca conflicto como resuelto (RF-10)
|==========================================================================
*/

namespace App\Controllers;

use App\Models\PullRequestModel;
use App\Models\RamaModel;
use App\Models\RepositorioModel;
use App\Models\CommitModel;

class PullRequestController extends BaseController
{
    private function verificarSesion()
    {
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('/login'));
        }
        return null;
    }

    /*
    |==========================================================================
    | todos() — Listar todos los PRs del usuario (vista global)
    |==========================================================================
    | GET /pull-requests
    |==========================================================================
    */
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

    /*
    |==========================================================================
    | index($id_repositorio) — Listar los PRs de un repositorio
    |==========================================================================
    | GET /pull-requests/{id_repositorio}
    |==========================================================================
    */
    public function index(int $id_repositorio)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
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

    /*
    |==========================================================================
    | crear() — Formulario de nuevo Pull Request
    |==========================================================================
    | GET /pull-requests/crear?id_rama_origen=X&id_repositorio=Y
    |==========================================================================
    */
    public function crear()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $id_rama_origen  = (int) $this->request->getGet('id_rama_origen');
        $id_repositorio  = (int) $this->request->getGet('id_repositorio');

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'))
                             ->with('error', 'Repositorio no encontrado.');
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

    /*
    |==========================================================================
    | guardar() — Crear el Pull Request
    |==========================================================================
    | POST /pull-requests/guardar
    |
    | ¿QUÉ HACE?
    |   1. Valida los datos del formulario
    |   2. Verifica que origen != destino
    |   3. Detecta conflictos (RF-09): si AMBAS ramas tienen commits
    |   4. Guarda el PR con el estado correspondiente
    |   5. Registra la actividad
    |==========================================================================
    */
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

        return redirect()->to(base_url('/pull-requests/detalle/' . $id_pr))
                         ->with($tipo, $mensaje);
    }

    /*
    |==========================================================================
    | detalle($id) — Ver un Pull Request
    |==========================================================================
    | GET /pull-requests/detalle/{id}
    |==========================================================================
    */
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

        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'));
        }

        // Traer los commits de la rama origen para mostrar en el detalle
        $commitModel    = new CommitModel();
        $commits_origen = $commitModel->obtenerPorRama($pr['id_rama_origen']);

        $datos = [
            'title'          => 'PR: ' . esc($pr['titulo']),
            'pr'             => $pr,
            'repositorio'    => $repositorio,
            'commits_origen' => $commits_origen,
        ];
        $datos['content'] = view('pull_requests/detalle', $datos);
        return view('layouts/main', $datos);
    }

    /*
    |==========================================================================
    | aprobar($id) — Aprobar un Pull Request
    |==========================================================================
    | GET /pull-requests/aprobar/{id}
    |==========================================================================
    */
    public function aprobar(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $prModel = new PullRequestModel();
        $pr      = $prModel->find($id);

        if (!$pr || !in_array($pr['estado'], ['abierto', 'conflicto'])) {
            return redirect()->back()->with('error', 'Este Pull Request no puede ser aprobado.');
        }

        $prModel->update($id, ['estado' => 'aprobado']);

        return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                         ->with('success', 'Pull Request aprobado. Ahora puede ser fusionado.');
    }

    /*
    |==========================================================================
    | rechazar($id) — Rechazar un Pull Request
    |==========================================================================
    | GET /pull-requests/rechazar/{id}
    |==========================================================================
    */
    public function rechazar(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $prModel = new PullRequestModel();
        $pr      = $prModel->find($id);

        if (!$pr || !in_array($pr['estado'], ['abierto', 'aprobado', 'conflicto'])) {
            return redirect()->back()->with('error', 'Este Pull Request no puede ser rechazado.');
        }

        $prModel->update($id, ['estado' => 'rechazado']);

        return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                         ->with('success', 'Pull Request rechazado.');
    }

    /*
    |==========================================================================
    | fusionar($id) — Fusionar un Pull Request
    |==========================================================================
    | GET /pull-requests/fusionar/{id}
    |
    | LÓGICA:
    |   - Solo se puede fusionar si el estado es 'aprobado'
    |   - Si tiene conflicto activo, debe resolverse primero (RF-10)
    |   - Al fusionar: cambia estado a 'fusionado'
    |==========================================================================
    */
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

        $prModel->update($id, ['estado' => 'fusionado']);

        return redirect()->to(base_url('/pull-requests/detalle/' . $id))
                         ->with('success', 'Pull Request fusionado correctamente. Las ramas han sido integradas.');
    }

    /*
    |==========================================================================
    | resolver($id) — Resolver conflicto manualmente (RF-10)
    |==========================================================================
    | GET /pull-requests/resolver/{id}
    |
    | Marca el conflicto como resuelto manualmente.
    | Después de esto el PR puede ser aprobado y fusionado.
    |==========================================================================
    */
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
}
