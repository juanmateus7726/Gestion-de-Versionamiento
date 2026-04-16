<?php

/*
|==========================================================================
| ARCHIVO: app/Config/Routes.php
|==========================================================================
| ¿QUÉ HACE ESTE ARCHIVO?
| Define TODAS las URLs (rutas) del sistema.
| Le dice a CodeIgniter: "cuando el usuario visite /esta-url,
| ejecuta este Controlador y este método".
|
| ESTRUCTURA DE UNA RUTA:
|   $routes->get('/url',  'Controlador::metodo');  → para mostrar páginas
|   $routes->post('/url', 'Controlador::metodo');  → para procesar formularios
|
| PARÁMETROS EN URL:
|   (:num) → captura un número en la URL
|   Ejemplo: /repositorios/detalle/(:num)
|     /repositorios/detalle/5 → llama a RepositorioController::detalle(5)
|==========================================================================
*/

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */


// ==========================================================================
// MÓDULO: AUTENTICACIÓN
// Controller: app/Controllers/AuthController.php
// ==========================================================================

// GET /  → redirige al login (página de inicio)
$routes->get('/', 'AuthController::index');

// GET /login → muestra el formulario de inicio de sesión
//              Vista: app/Views/auth/login.php
$routes->get('/login', 'AuthController::index');

// POST /login → procesa los datos del formulario (correo + contraseña)
//               El formulario de login apunta aquí con method="POST"
$routes->post('/login', 'AuthController::login');

// GET /logout → cierra la sesión y regresa al login
$routes->get('/logout', 'AuthController::logout');

// GET /registro → muestra el formulario de registro
$routes->get('/registro', 'UsuarioController::registro');

// POST /registro → guarda el nuevo usuario con hash bcrypt
$routes->post('/registro', 'UsuarioController::registrar');


// ==========================================================================
// MÓDULO: GESTIÓN DE USUARIOS (solo admin)
// Controller: app/Controllers/UsuarioController.php
// ==========================================================================

// GET /usuarios → lista todos los usuarios (admin)
$routes->get('/usuarios', 'UsuarioController::index');

// GET /usuarios/hacer-admin/{id} → asigna rol admin
$routes->get('/usuarios/hacer-admin/(:num)', 'UsuarioController::hacerAdmin/$1');

// GET /usuarios/quitar-admin/{id} → quita rol admin
$routes->get('/usuarios/quitar-admin/(:num)', 'UsuarioController::quitarAdmin/$1');

// GET /usuarios/deshabilitar/{id} → deshabilita el usuario (activo = 0)
$routes->get('/usuarios/deshabilitar/(:num)', 'UsuarioController::deshabilitar/$1');

// GET /usuarios/habilitar/{id} → reactiva el usuario (activo = 1)
$routes->get('/usuarios/habilitar/(:num)', 'UsuarioController::habilitar/$1');


// ==========================================================================
// MÓDULO: DASHBOARD
// Controller: app/Controllers/DashboardController.php
// ==========================================================================

// GET /dashboard → panel principal del sistema (requiere sesión activa)
$routes->get('/dashboard', 'DashboardController::index');


// ==========================================================================
// MÓDULO: REPOSITORIOS
// Controller: app/Controllers/RepositorioController.php
// ==========================================================================

// GET /publico → repositorios públicos sin necesidad de login (visitante)
$routes->get('/publico', 'RepositorioController::publico');

// GET /repositorios → lista todos los repositorios del usuario logueado
$routes->get('/repositorios', 'RepositorioController::index');

// GET /repositorios/crear → muestra el formulario para crear un nuevo repo
$routes->get('/repositorios/crear', 'RepositorioController::crear');

// POST /repositorios/guardar → guarda el nuevo repo + crea rama main automáticamente
$routes->post('/repositorios/guardar', 'RepositorioController::guardar');

// GET /repositorios/detalle/{id} → muestra el detalle de UN repositorio con sus ramas
// (:num) → captura el número del ID en la URL
// Ejemplo: /repositorios/detalle/3 → llama a detalle(3)
$routes->get('/repositorios/detalle/(:num)', 'RepositorioController::detalle/$1');

// GET /repositorios/editar/{id} → muestra formulario de edición
$routes->get('/repositorios/editar/(:num)',       'RepositorioController::editar/$1');
// POST /repositorios/actualizar/{id} → guarda los cambios del repositorio
$routes->post('/repositorios/actualizar/(:num)', 'RepositorioController::actualizar/$1');
// GET /repositorios/eliminar/{id} → elimina un repositorio por su ID
$routes->get('/repositorios/eliminar/(:num)', 'RepositorioController::eliminar/$1');


// ==========================================================================
// MÓDULO: RAMAS
// Controller: app/Controllers/RamaController.php
// ==========================================================================

// GET /ramas/crear/{id_repositorio} → muestra formulario para nueva rama
$routes->get('/ramas/crear/(:num)', 'RamaController::crear/$1');

// POST /ramas/guardar → guarda la nueva rama en la BD
$routes->post('/ramas/guardar', 'RamaController::guardar');


// ==========================================================================
// MÓDULO: COMMITS
// Controller: app/Controllers/CommitController.php
// ==========================================================================

// GET /commits/{id_rama} → historial de commits de una rama
$routes->get('/commits/(:num)', 'CommitController::index/$1');

// GET /commits/crear/{id_rama} → formulario nuevo commit
$routes->get('/commits/crear/(:num)', 'CommitController::crear/$1');

// POST /commits/guardar → guarda el commit con hash SHA-1 generado
$routes->post('/commits/guardar', 'CommitController::guardar');


// ==========================================================================
// MÓDULO: PULL REQUESTS
// Controller: app/Controllers/PullRequestController.php
// ==========================================================================

// GET /pull-requests → lista TODOS los PRs del usuario (vista global)
$routes->get('/pull-requests', 'PullRequestController::todos');

// GET /pull-requests/{id_repositorio} → lista PRs del repositorio
$routes->get('/pull-requests/(:num)', 'PullRequestController::index/$1');

// GET /pull-requests/crear → formulario nuevo PR (recibe ?id_rama_origen=X&id_repositorio=Y)
$routes->get('/pull-requests/crear', 'PullRequestController::crear');

// POST /pull-requests/guardar → crea el PR y detecta conflictos
$routes->post('/pull-requests/guardar', 'PullRequestController::guardar');

// GET /pull-requests/detalle/{id} → detalle completo del PR
$routes->get('/pull-requests/detalle/(:num)', 'PullRequestController::detalle/$1');

// GET /pull-requests/aprobar/{id}  → aprueba el PR
$routes->get('/pull-requests/aprobar/(:num)', 'PullRequestController::aprobar/$1');

// GET /pull-requests/rechazar/{id} → rechaza el PR
$routes->get('/pull-requests/rechazar/(:num)', 'PullRequestController::rechazar/$1');

// GET /pull-requests/fusionar/{id} → fusiona las ramas
$routes->get('/pull-requests/fusionar/(:num)', 'PullRequestController::fusionar/$1');

// GET /pull-requests/resolver/{id} → resuelve conflicto manualmente (RF-10)
$routes->get('/pull-requests/resolver/(:num)', 'PullRequestController::resolver/$1');

// POST /pull-requests/comentar/{id} → deja un comentario en el PR (RF-06)
$routes->post('/pull-requests/comentar/(:num)', 'PullRequestController::comentar/$1');

$routes->get('/usuarios/hacer-revisor/(:num)', 'UsuarioController::hacerRevisor/$1');

$routes->get('/usuarios/hacer-visitante/(:num)', 'UsuarioController::hacerVisitante/$1');


// ==========================================================================
// MÓDULO: COLABORADORES
// Controller: app/Controllers/ColaboradorController.php
// ==========================================================================
$routes->get('/colaboradores/(:num)',          'ColaboradorController::index/$1');
$routes->post('/colaboradores/agregar',        'ColaboradorController::agregar');
$routes->get('/colaboradores/eliminar/(:num)', 'ColaboradorController::eliminar/$1');
