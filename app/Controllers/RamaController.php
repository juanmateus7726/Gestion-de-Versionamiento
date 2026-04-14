<?php

/*
|==========================================================================
| ARCHIVO: app/Controllers/RamaController.php
|==========================================================================
| Controla la creación manual de ramas dentro de un repositorio.
|
| FLUJO:
|   Detalle del repositorio → clic en "+ Nueva Rama"
|         ↓
|   GET /ramas/crear/{id_repositorio} → crear() → muestra formulario
|         ↓
|   Escribe el nombre de la rama y envía
|         ↓
|   POST /ramas/guardar → guardar() → valida y guarda en BD
|                                   → registra actividad
|                                   → redirige al detalle del repositorio
|
| CONEXIÓN CON OTROS ARCHIVOS:
|   ← Routes.php
|   ← RepositorioModel.php  (verifica que el repo sea del usuario)
|   ← RamaModel.php         (guarda la nueva rama)
|   → ramas/crear.php       (vista del formulario)
|==========================================================================
*/

namespace App\Controllers;

use App\Models\RamaModel;
use App\Models\RepositorioModel;

class RamaController extends BaseController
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
    | crear($id_repositorio) — Mostrar formulario de nueva rama
    |==========================================================================
    | GET /ramas/crear/{id_repositorio}
    |==========================================================================
    */
    public function crear(int $id_repositorio)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        // Verificar que el repositorio existe y le pertenece al usuario
        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'))
                             ->with('error', 'Repositorio no encontrado.');
        }

        $datos = [
            'title'       => 'Nueva Rama — Git',
            'repositorio' => $repositorio,
        ];
        $datos['content'] = view('ramas/crear', $datos);
        return view('layouts/main', $datos);
    }

    /*
    |==========================================================================
    | guardar() — Procesar el formulario de nueva rama
    |==========================================================================
    | POST /ramas/guardar
    |
    | VALIDACIONES:
    |   - Nombre no puede estar vacío
    |   - Nombre no puede contener espacios (convención Git)
    |   - No puede existir ya una rama con ese nombre en el mismo repositorio
    |==========================================================================
    */
    public function guardar()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $id_repositorio = (int) $this->request->getPost('id_repositorio');
        $nombre         = trim($this->request->getPost('nombre'));

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        // Verificar que el repositorio existe y le pertenece al usuario
        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'));
        }

        $url_crear = base_url('/ramas/crear/' . $id_repositorio);

        // Validar que el nombre no esté vacío
        if (empty($nombre)) {
            return redirect()->to($url_crear)
                             ->withInput()
                             ->with('error', 'El nombre de la rama es obligatorio.');
        }

        // Validar que no tenga espacios (convención Git)
        if (str_contains($nombre, ' ')) {
            return redirect()->to($url_crear)
                             ->withInput()
                             ->with('error', 'El nombre no puede contener espacios. Usa guiones: feature/mi-funcion');
        }

        // Validar que no exista ya esa rama en este repositorio
        $ramaModel = new RamaModel();
        $existe = $ramaModel->where('id_repositorio', $id_repositorio)
                            ->where('nombre', $nombre)
                            ->first();

        if ($existe) {
            return redirect()->to($url_crear)
                             ->withInput()
                             ->with('error', "Ya existe una rama llamada '{$nombre}' en este repositorio.");
        }

        // Guardar la nueva rama
        $ramaModel->insert([
            'id_repositorio' => $id_repositorio,
            'nombre'         => $nombre,
            'es_principal'   => 0, // las ramas manuales NO son la rama principal
            'fecha_creacion' => date('Y-m-d H:i:s'),
        ]);


        return redirect()->to(base_url('/repositorios/detalle/' . $id_repositorio))
                         ->with('success', "Rama '{$nombre}' creada correctamente.");
    }
}
