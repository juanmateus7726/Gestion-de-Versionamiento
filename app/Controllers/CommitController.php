<?php

/*
|==========================================================================
| ARCHIVO: app/Controllers/CommitController.php
|==========================================================================
| Controla el registro y listado de commits (RF-04).
|
| FLUJO:
|   Detalle del repositorio → clic en "Commit" de una rama
|         ↓
|   GET /commits/crear/{id_rama} → crear() → muestra formulario
|         ↓
|   Escribe el mensaje y envía
|         ↓
|   POST /commits/guardar → guardar() → genera hash SHA-1
|                                     → guarda en BD
|                                     → registra actividad
|                                     → redirige al historial
|         ↓
|   GET /commits/{id_rama} → index() → lista todos los commits de la rama
|
| CONEXIÓN CON OTROS ARCHIVOS:
|   ← Routes.php
|   ← CommitModel.php      (INSERT y SELECT en tabla commits)
|   ← RamaModel.php        (verifica que la rama existe)
|   ← RepositorioModel.php (verifica que el repo es del usuario)
|   → commits/crear.php    (formulario)
|   → commits/index.php    (historial de commits)
|==========================================================================
*/

namespace App\Controllers;

use App\Models\CommitModel;
use App\Models\RamaModel;
use App\Models\RepositorioModel;

class CommitController extends BaseController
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
    | crear($id_rama) — Mostrar formulario de nuevo commit
    |==========================================================================
    | GET /commits/crear/{id_rama}
    |==========================================================================
    */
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

        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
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

    /*
    |==========================================================================
    | guardar() — Procesar formulario del commit
    |==========================================================================
    | POST /commits/guardar
    |
    | ¿QUÉ HACE?
    |   1. Valida el mensaje
    |   2. Genera un hash SHA-1 único (simulando Git)
    |   3. Guarda el commit en la BD
    |   4. Registra la actividad
    |   5. Redirige al historial de commits de la rama
    |==========================================================================
    */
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


        return redirect()->to(base_url('/commits/' . $id_rama))
                         ->with('success', "Commit registrado con hash: " . substr($hash, 0, 7));
    }

    /*
    |==========================================================================
    | index($id_rama) — Historial de commits de una rama
    |==========================================================================
    | GET /commits/{id_rama}
    |==========================================================================
    */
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

        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'));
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
