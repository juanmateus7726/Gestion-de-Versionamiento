<?php

namespace App\Controllers;

use App\Models\RepositorioModel;
use App\Models\RamaModel;
use App\Models\ColaboradorModel;
use App\Models\ActividadModel;

class RepositorioController extends BaseController
{

    private function verificarSesion()
    {
        // session()->get('logueado') → devuelve true si hay sesión, NULL si no
        // El ! (negación) → "si NO está logueado"
        // IMPORTANTE: UNA SOLA ! → si fuera !! (doble) estaría al revés
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('/login'));
        }
        // Si hay sesión activa, devuelve null (sin redirección)
        return null;
    }


    public function publico()
    {
        $repoModel    = new RepositorioModel();
        $repositorios = $repoModel->where('visibilidad', 'public')
                                  ->orderBy('fecha_creacion', 'DESC')
                                  ->findAll();

        $datos = [
            'title'        => 'Repositorios Públicos — Git',
            'repositorios' => $repositorios,
        ];
        return view('repositorios/publico', $datos);
    }

    public function index()
    {
        // 1. Verificamos que haya sesión activa
        $redir = $this->verificarSesion();
        if ($redir) return $redir; // si hay redirección, la ejecutamos

        // 2. Creamos el model para consultar la BD
        $model = new RepositorioModel();

        // 3. Consultamos los repositorios del usuario logueado
        //    session()->get('id_usuario') → el ID que guardamos en la sesión al hacer login
        //    where('id_usuario', ...) → solo trae los repos de ESTE usuario
        //    findAll() → ejecuta el SELECT y devuelve un arreglo con todos los resultados
        $repositorios = $model->obtenerTodosAccesibles((int) session()->get('id_usuario'));

        // 4. Pasamos los datos a la vista
        //    'title' → para el <title> del HTML (en el layout)
        //    'repositorios' → arreglo con todos los repositorios del usuario
        $datos = [
            'title'        => 'Mis Repositorios — Git',
            'repositorios' => $repositorios,
        ];
        $datos['content'] = view('repositorios/index', $datos);
        return view('layouts/main', $datos);
    }


    public function crear()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $datos = ['title' => 'Nuevo Repositorio — Git'];
        $datos['content'] = view('repositorios/crear', $datos);
        return view('layouts/main', $datos);
    }


    public function guardar()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        // ----------------------------------------------------------------
        // PASO 1: Validar el nombre del repositorio
        // ----------------------------------------------------------------
        $nombre = trim($this->request->getPost('nombre'));

        if (empty($nombre)) {
            // Si el nombre está vacío, regresamos al formulario con error
            // ->with('error', '...') → guarda un flashdata (mensaje temporal)
            // ->withInput() → mantiene los datos que ya escribió el usuario
            return redirect()->to(base_url('/repositorios/crear'))
                             ->withInput()
                             ->with('error', 'El nombre del repositorio es obligatorio.');
        }

        // ----------------------------------------------------------------
        // PASO 2: Guardar el repositorio en la BD
        // ----------------------------------------------------------------
        $repoModel = new RepositorioModel();

        // insert() → ejecuta INSERT INTO repositorios (...) VALUES (...)
        // Devuelve el ID auto-incremental del registro recién insertado
        $id_repositorio = $repoModel->insert([
            'id_usuario'    => session()->get('id_usuario'), // quién lo creó
            'nombre'        => $nombre,
            'descripcion'   => $this->request->getPost('descripcion'),
            'visibilidad'   => $this->request->getPost('visibilidad'), // 'public' o 'private'
            'fecha_creacion' => date('Y-m-d H:i:s'), // fecha y hora actual
        ]);

        // ----------------------------------------------------------------
        // PASO 3: Crear la rama 'main' automáticamente
        // ----------------------------------------------------------------
        // Según el flujo del sistema, al crear un repositorio se genera
        // la rama principal 'main' de forma automática.
        // Esto simula el comportamiento de GitHub/Bitbucket.
        $ramaModel = new RamaModel();

        $ramaModel->insert([
            'id_repositorio' => $id_repositorio, // FK: a qué repositorio pertenece
            'nombre'         => 'main',           // nombre de la rama principal
            'es_principal'   => 1,                // 1 = true (es la rama main)
            'fecha_creacion' => date('Y-m-d H:i:s'),
        ]);

        // ----------------------------------------------------------------
        // PASO 4: Redirigir al detalle del repositorio
        // ----------------------------------------------------------------
        // ->with('success', '...') → flashdata de éxito para mostrar en la vista
        $actividadModel = new ActividadModel();
        $actividadModel->registrar(
            'Creó el repositorio "' . $nombre . '"',
            'repositorio',
            $id_repositorio
        );

        return redirect()->to(base_url('/repositorios/detalle/' . $id_repositorio))
                         ->with('success', 'Repositorio creado. La rama main fue generada automáticamente.');
    }


    public function detalle(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $repoModel = new RepositorioModel();
        $ramaModel = new RamaModel();

        // find($id) → SELECT * FROM repositorios WHERE id_repositorio = $id
        // Devuelve un arreglo con los datos del repo, o NULL si no existe
        $repositorio = $repoModel->find($id);

        // Seguridad: si el repositorio no existe, redirigir
        if (!$repositorio) {
            return redirect()->to(base_url('/repositorios'))
                             ->with('error', 'El repositorio no existe.');
        }

        // Seguridad: verificar que este repositorio le pertenece al usuario logueado
        $id_usuario = (int) session()->get('id_usuario');
        $esDueno    = $repositorio['id_usuario'] == $id_usuario;

        $colaboradorModel = new ColaboradorModel();
        $rolEnRepo        = $colaboradorModel->obtenerRolEnRepo($id_usuario, $id);

        if (!$esDueno && !$rolEnRepo) {
            return redirect()->to(base_url('/repositorios'))
                            ->with('error', 'No tienes permiso para ver ese repositorio.');
        }

        // Buscar todas las ramas de este repositorio
        // where('id_repositorio', $id) → WHERE id_repositorio = $id
        // orderBy('es_principal', 'DESC') → la rama main aparece primero
        $ramas = $ramaModel
            ->where('id_repositorio', $id)
            ->orderBy('es_principal', 'DESC')
            ->orderBy('fecha_creacion', 'ASC')
            ->findAll();

        $datos = [
            'title'       => esc($repositorio['nombre']) . ' — Git',
            'repositorio' => $repositorio,
            'ramas'       => $ramas,
            'es_dueno'    => $esDueno,
            'rol_en_repo' => $esDueno ? 'dueño' : $rolEnRepo,
        ];
        $datos['content'] = view('repositorios/detalle', $datos);
        return view('layouts/main', $datos);
    }


    public function editar(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id);

        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'))
                             ->with('error', 'No tienes permiso para editar ese repositorio.');
        }

        $datos = [
            'title'       => 'Editar Repositorio — Git',
            'repositorio' => $repositorio,
        ];
        $datos['content'] = view('repositorios/editar', $datos);
        return view('layouts/main', $datos);
    }

    public function actualizar(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id);

        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'));
        }

        $nombre = trim($this->request->getPost('nombre'));
        if (empty($nombre)) {
            return redirect()->to(base_url('/repositorios/editar/' . $id))
                             ->withInput()
                             ->with('error', 'El nombre del repositorio es obligatorio.');
        }

        $repoModel->update($id, [
            'nombre'      => $nombre,
            'descripcion' => $this->request->getPost('descripcion'),
            'visibilidad' => $this->request->getPost('visibilidad'),
        ]);

        $actividadModel = new ActividadModel();
        $actividadModel->registrar(
            'Editó el repositorio "' . $nombre . '"',
            'repositorio',
            $id
        );

        return redirect()->to(base_url('/repositorios/detalle/' . $id))
                         ->with('success', 'Repositorio actualizado correctamente.');
    }

    public function eliminar(int $id)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $repoModel = new RepositorioModel();
        $repositorio = $repoModel->find($id);

        // Verificar que existe y que pertenece al usuario
        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'));
        }

        // delete($id) → DELETE FROM repositorios WHERE id_repositorio = $id
        $actividadModel = new ActividadModel();
        $actividadModel->registrar(
            'Eliminó el repositorio "' . $repositorio['nombre'] . '"',
            'repositorio',
            $id
        );

        $repoModel->delete($id);

        return redirect()->to(base_url('/repositorios'))
                         ->with('success', 'Repositorio eliminado correctamente.');
    }
}
