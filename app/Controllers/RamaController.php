<?php



namespace App\Controllers;

use App\Models\RamaModel;
use App\Models\RepositorioModel;
use App\Models\ActividadModel;

class RamaController extends BaseController
{
    private function verificarSesion()
    {
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('/login'));
        }
        return null;
    }


    public function crear(int $id_repositorio)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        // Verificar que el repositorio existe y le pertenece al usuario
        $id_usuario = (int) session()->get('id_usuario');
$esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

$colaboradorModel = new \App\Models\ColaboradorModel();
$rolEnRepo        = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $repositorio['id_repositorio']) : null;

if (!$repositorio || (!$esDueno && $rolEnRepo !== 'colaborador')) {
    return redirect()->to(base_url('/repositorios'))
                     ->with('error', 'No tienes permiso para crear ramas aquí.');
}


        $datos = [
            'title'       => 'Nueva Rama — Git',
            'repositorio' => $repositorio,
        ];
        $datos['content'] = view('ramas/crear', $datos);
        return view('layouts/main', $datos);
    }


    public function guardar()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $id_repositorio = (int) $this->request->getPost('id_repositorio');
        $nombre         = trim($this->request->getPost('nombre'));

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        // Verificar que el repositorio existe y le pertenece al usuario
        $id_usuario = (int) session()->get('id_usuario');
$esDueno    = $repositorio && $repositorio['id_usuario'] == $id_usuario;

$colaboradorModel = new \App\Models\ColaboradorModel();
$rolEnRepo        = $repositorio ? $colaboradorModel->obtenerRolEnRepo($id_usuario, $id_repositorio) : null;

if (!$repositorio || (!$esDueno && $rolEnRepo !== 'colaborador')) {
    return redirect()->to(base_url('/repositorios'))
                     ->with('error', 'No tienes permiso para crear ramas aquí.');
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
            'es_principal'   => 0,
            'fecha_creacion' => date('Y-m-d H:i:s'),
        ]);

        $actividadModel = new ActividadModel();
        $actividadModel->registrar(
            'Creó la rama "' . $nombre . '" en "' . $repositorio['nombre'] . '"',
            'rama',
            $id_repositorio
        );

        return redirect()->to(base_url('/repositorios/detalle/' . $id_repositorio))
                         ->with('success', "Rama '{$nombre}' creada correctamente.");
    }
}
