<?php

namespace App\Controllers;

use App\Models\ColaboradorModel;
use App\Models\RepositorioModel;
use App\Models\UsuarioModel;

class ColaboradorController extends BaseController
{
    private function verificarSesion()
    {
        if (!session()->get('logueado')) {
            return redirect()->to(base_url('/login'));
        }
        return null;
    }

    public function index(int $id_repositorio)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        // Solo el dueño del repositorio puede gestionar colaboradores
        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'))
                                ->with('error', 'No tienes permiso para gestionar este repositorio.');
        }

        $colaboradorModel = new ColaboradorModel();
        $colaboradores    = $colaboradorModel->obtenerPorRepositorio($id_repositorio);

        // Todos los usuarios disponibles para invitar (excepto el dueño)
        $usuarioModel = new UsuarioModel();
        $usuarios     = $usuarioModel->where('id_usuario !=', session()->get('id_usuario'))
                                        ->where('estado', 1)
                                        ->findAll();

        $datos = [
            'title'         => 'Colaboradores — ' . esc($repositorio['nombre']),
            'repositorio'   => $repositorio,
            'colaboradores' => $colaboradores,
            'usuarios'      => $usuarios,
        ];
        $datos['content'] = view('colaboradores/index', $datos);
        return view('layouts/main', $datos);
    }


    public function agregar()
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $id_repositorio = (int) $this->request->getPost('id_repositorio');
        $id_usuario     = (int) $this->request->getPost('id_usuario');
        $permisos       = $this->request->getPost('permisos');

        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($id_repositorio);

        // Solo el dueño puede agregar colaboradores
        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'));
        }

        $url_volver = base_url('/colaboradores/' . $id_repositorio);

        // Validar que el permiso sea válido
        $permisosValidos = ['colaborador', 'revisor', 'visitante'];
        if (!in_array($permisos, $permisosValidos)) {
            return redirect()->to($url_volver)
                                ->with('error', 'Permiso no válido.');
        }

        // Validar que no se agregue a sí mismo
        if ($id_usuario === (int) session()->get('id_usuario')) {
            return redirect()->to($url_volver)
                                ->with('error', 'No puedes agregarte a ti mismo como colaborador.');
        }

        // Verificar que el usuario existe
        $usuarioModel = new UsuarioModel();
        $usuario      = $usuarioModel->find($id_usuario);

        if (!$usuario) {
            return redirect()->to($url_volver)
                                ->with('error', 'Usuario no encontrado.');
        }

        // Verificar que no sea ya colaborador
        $colaboradorModel = new ColaboradorModel();
        if ($colaboradorModel->esColaborador($id_usuario, $id_repositorio)) {
            return redirect()->to($url_volver)
                                ->with('error', "'{$usuario['nombre']}' ya es colaborador de este repositorio.");
        }

        $colaboradorModel->insert([
            'id_usuario'     => $id_usuario,
            'id_repositorio' => $id_repositorio,
            'permisos'       => $permisos,
            'fecha_ingreso'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to($url_volver)
                            ->with('success', "'{$usuario['nombre']}' agregado como {$permisos}.");
    }


    public function eliminar(int $id_colaborador)
    {
        $redir = $this->verificarSesion();
        if ($redir) return $redir;

        $colaboradorModel = new ColaboradorModel();
        $colaborador      = $colaboradorModel->find($id_colaborador);

        if (!$colaborador) {
            return redirect()->to(base_url('/repositorios'))
                                ->with('error', 'Colaborador no encontrado.');
        }

        // Solo el dueño del repositorio puede remover colaboradores
        $repoModel   = new RepositorioModel();
        $repositorio = $repoModel->find($colaborador['id_repositorio']);

        if (!$repositorio || $repositorio['id_usuario'] != session()->get('id_usuario')) {
            return redirect()->to(base_url('/repositorios'));
        }

        $colaboradorModel->delete($id_colaborador);

        return redirect()->to(base_url('/colaboradores/' . $colaborador['id_repositorio']))
                            ->with('success', 'Colaborador removido correctamente.');
    }
}
