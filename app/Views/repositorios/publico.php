<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Repositorios Públicos — Git' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('/css/app.css') ?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-black px-4 py-2">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url('/publico') ?>">
        <i class="bi bi-git fs-5"></i>
        <span>Git</span>
    </a>
    <div class="d-flex gap-2">
        <a href="<?= base_url('/login') ?>" class="btn btn-sm btn-outline-light">
            <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar sesión
        </a>
        <a href="<?= base_url('/registro') ?>" class="btn btn-sm btn-success">
            Registrarse
        </a>
    </div>
</nav>

<div class="container mt-4">

    <div class="mb-4">
        <h4><i class="bi bi-globe2 me-2 text-info"></i> Repositorios Públicos</h4>
        <p class="text-muted">Explora los repositorios disponibles. <a href="<?= base_url('/login') ?>">Inicia sesión</a> para crear o colaborar.</p>
    </div>

    <?php if (empty($repositorios)): ?>
        <div class="card bg-secondary text-center p-5">
            <i class="bi bi-folder2-open fs-1 text-muted mb-3"></i>
            <p class="text-muted mb-0">No hay repositorios públicos todavía.</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($repositorios as $repo): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-custom p-3 h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-folder-fill text-info"></i>
                            <span class="fw-semibold"><?= esc($repo['nombre']) ?></span>
                            <span class="badge bg-success ms-auto" style="font-size:.65rem">
                                <i class="bi bi-globe2 me-1"></i>Público
                            </span>
                        </div>
                        <p class="text-muted small mb-3">
                            <?= !empty($repo['descripcion']) ? esc($repo['descripcion']) : '<em>Sin descripción</em>' ?>
                        </p>
                        <small class="text-muted mt-auto">
                            <i class="bi bi-calendar3 me-1"></i><?= $repo['fecha_creacion'] ?>
                        </small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
