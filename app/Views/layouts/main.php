<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Git' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('/css/app.css') ?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark navbar-custom px-4 py-2">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url('/dashboard') ?>">
        <i class="bi bi-git fs-5"></i>
        <span>Git</span>
    </a>
    <div class="d-flex align-items-center gap-3">
        <span class="text-muted small">
            <i class="bi bi-person-circle me-1"></i>
            <?= esc(session()->get('nombre')) ?>
        </span>
        <span class="badge bg-secondary text-capitalize">
            <?= esc(session()->get('rol')) ?>
        </span>
        <a href="<?= base_url('/logout') ?>" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-box-arrow-right me-1"></i> Salir
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row g-0">

        <div class="col-md-2 sidebar p-3">
            <ul class="nav flex-column gap-1 mt-1">
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 <?= str_contains(current_url(), '/dashboard') ? 'active' : '' ?>"
                       href="<?= base_url('/dashboard') ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 <?= str_contains(current_url(), '/repositorios') ? 'active' : '' ?>"
                       href="<?= base_url('/repositorios') ?>">
                        <i class="bi bi-folder2 me-2"></i> Repositorios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 <?= str_contains(current_url(), '/pull-requests') ? 'active' : '' ?>"
                       href="<?= base_url('/pull-requests') ?>">
                        <i class="bi bi-git me-2"></i> Pull Requests
                    </a>
                </li>
                <?php if (session()->get('rol') === 'admin'): ?>
                <li class="nav-item mt-2 sidebar-divider">
                    <a class="nav-link px-3 py-2 <?= str_contains(current_url(), '/usuarios') ? 'active' : '' ?>"
                       href="<?= base_url('/usuarios') ?>">
                        <i class="bi bi-people me-2"></i> Usuarios
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="col-md-10 p-4">
            <?= $content ?? '' ?>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
