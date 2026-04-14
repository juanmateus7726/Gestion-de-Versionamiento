<?php

/*
|==========================================================================
| ARCHIVO: app/Controllers/RepositorioController.php
|==========================================================================
| ¿QUÉ HACE ESTE CONTROLLER?
| Controla todas las acciones del módulo de Repositorios:
|   - Listar los repositorios del usuario logueado
|   - Mostrar el formulario de crear
|   - Guardar un repositorio nuevo (+ crear rama main automáticamente)
|   - Ver el detalle de un repositorio (con sus ramas)
|
| FLUJO DEL MÓDULO:
|
|   Usuario en Dashboard → clic en "Repositorios"
|         ↓
|   GET /repositorios → index() → lista todos sus repositorios
|         ↓
|   Clic en "+ Nuevo Repositorio"
|         ↓
|   GET /repositorios/crear → crear() → muestra el formulario
|         ↓
|   Llena el form y envía
|         ↓
|   POST /repositorios/guardar → guardar() → guarda en BD
|                                           → crea rama main automáticamente
|                                           → redirige al detalle
|         ↓
|   GET /repositorios/detalle/{id} → detalle() → muestra ramas del repo
|
| CONEXIÓN CON OTROS ARCHIVOS:
|   ← Routes.php           (define qué URL ejecuta cada método)
|   ← RepositorioModel.php (consulta la tabla 'repositorios' en la BD)
|   ← RamaModel.php        (consulta la tabla 'ramas' en la BD)
|   → repositorios/index.php   (vista: lista de repositorios)
|   → repositorios/crear.php   (vista: formulario nuevo repositorio)
|   → repositorios/detalle.php (vista: detalle con ramas)
|==========================================================================
*/

namespace App\Controllers;

use App\Models\RepositorioModel;
use App\Models\RamaModel;

class RepositorioController extends BaseController
{
    /*
    |==========================================================================
    | verificarSesion() — MÉTODO PRIVADO DE SEGURIDAD
    |==========================================================================
    | ¿QUÉ HACE?
    | Verifica si el usuario tiene una sesión activa.
    | Si NO está logueado, lo redirige al login.
    | Se llama al inicio de CADA método público para proteger las páginas.
    |
    | ¿POR QUÉ ES PRIVATE?
    | Porque es un método interno, no debería ser accesible desde una URL.
    |
    | RETORNA:
    |   - redirect() hacia /login si NO hay sesión
    |   - null si SÍ hay sesión (todo bien, puede continuar)
    |==========================================================================
    */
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

    /*
    |==========================================================================
    | MÉTODO: index()
    |==========================================================================
    | ¿CUÁNDO SE EJECUTA?
    |   GET /repositorios
    |
    | ¿QUÉ HACE?
    |   Busca en la BD todos los repositorios del usuario logueado
    |   y los pasa a la vista para mostrarlos en pantalla.
    |
    | CONSULTA SQL QUE SE GENERA:
    |   SELECT * FROM repositorios WHERE id_usuario = {id del usuario}
    |==========================================================================
    */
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
        $repositorios = $model
            ->where('id_usuario', session()->get('id_usuario'))
            ->orderBy('fecha_creacion', 'DESC') // los más recientes primero
            ->findAll();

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

    /*
    |==========================================================================
    | MÉTODO: crear()
    |==========================================================================
    | ¿CUÁNDO SE EJECUTA?
    |   GET /repositorios/crear
    |
    | ¿QUÉ HACE?
    |   Solo muestra el formulario para crear un repositorio.
    |   No procesa nada todavía (eso lo hace guardar()).
    |==========================================================================
    */
    public function crear()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $datos = ['title' => 'Nuevo Repositorio — Git'];
        $datos['content'] = view('repositorios/crear', $datos);
        return view('layouts/main', $datos);
    }

    /*
    |==========================================================================
    | MÉTODO: guardar()
    |==========================================================================
    | ¿CUÁNDO SE EJECUTA?
    |   POST /repositorios/guardar (cuando el usuario envía el formulario)
    |
    | ¿QUÉ HACE?
    |   1. Recoge los datos del formulario
    |   2. Valida que el nombre no esté vacío
    |   3. Guarda el repositorio en la tabla 'repositorios'
    |   4. Crea automáticamente la rama 'main' en la tabla 'ramas'
    |   5. Redirige al detalle del repositorio recién creado
    |
    | DATOS DEL FORMULARIO (app/Views/repositorios/crear.php):
    |   nombre      → nombre del repositorio
    |   descripcion → descripción opcional
    |   visibilidad → 'public' o 'private'
    |==========================================================================
    */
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
        return redirect()->to(base_url('/repositorios/detalle/' . $id_repositorio))
                         ->with('success', 'Repositorio creado. La rama main fue generada automáticamente.');
    }

    /*
    |==========================================================================
    | MÉTODO: detalle($id)
    |==========================================================================
    | ¿CUÁNDO SE EJECUTA?
    |   GET /repositorios/detalle/{id}
    |   Ejemplo: /repositorios/detalle/3 → muestra el repositorio con id=3
    |
    | ¿QUÉ HACE?
    |   1. Busca el repositorio en la BD por su ID
    |   2. Busca todas las ramas que pertenecen a ese repositorio
    |   3. Pasa todo a la vista para mostrarlo
    |
    | PARÁMETRO:
    |   $id → viene de la URL, capturado por Routes.php con (:num)
    |==========================================================================
    */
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
        if ($repositorio['id_usuario'] != session()->get('id_usuario')) {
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
        ];
        $datos['content'] = view('repositorios/detalle', $datos);
        return view('layouts/main', $datos);
    }

    /*
    |==========================================================================
    | MÉTODO: eliminar($id)
    |==========================================================================
    | ¿CUÁNDO SE EJECUTA?
    |   GET /repositorios/eliminar/{id}
    |
    | ¿QUÉ HACE?
    |   Elimina el repositorio de la BD (después de verificar que sea del usuario)
    |==========================================================================
    */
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
        $repoModel->delete($id);

        return redirect()->to(base_url('/repositorios'))
                         ->with('success', 'Repositorio eliminado correctamente.');
    }
}
