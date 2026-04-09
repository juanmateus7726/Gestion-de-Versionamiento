<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — GitSena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<nav class="navbar navbar-dark bg-black px-4">
    <span class="navbar-brand">🔧 Git</span>
    <span>Hola, <?= session()->get('nombre') ?></span>
    <a href="/logout" class="btn btn-sm btn-danger">Cerrar sesión</a>
</nav>

<div class="container mt-4">
    <h5>Bienvenido al sistema de versionamiento</h5>
    <p class="text-muted">Selecciona una opción para comenzar</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-secondary text-white p-3 text-center">
                <h6>📁 Repositorios</h6>
                <a href="/repositorios" class="btn btn-sm btn-outline-light mt-2">Ver repositorios</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>