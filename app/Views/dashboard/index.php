<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="mb-1">
            <i class="bi bi-speedometer2 me-2 icon-blue"></i>
            Panel de Control
        </h4>
        <p class="text-muted mb-0">
            Bienvenido, <strong class="text-body-primary"><?= esc($nombre) ?></strong>
        </p>
    </div>
    <span class="badge fs-6 <?= $rol === 'admin' ? 'bg-warning text-dark' : 'bg-secondary' ?>">
        <i class="bi bi-<?= $rol === 'admin' ? 'shield-check' : 'person' ?> me-1"></i>
        <?= ucfirst(esc($rol)) ?>
    </span>
</div>

<!-- Perfil del usuario -->
<div class="card card-custom p-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="avatar avatar-xl avatar-blue">
            <?= strtoupper(substr(esc($nombre), 0, 1)) ?>
        </div>
        <div>
            <div class="fw-semibold"><?= esc($nombre) ?></div>
            <div class="text-muted small"><?= esc($correo) ?></div>
            <span class="badge mt-1 <?= $rol === 'admin' ? 'bg-warning text-dark' : 'bg-secondary' ?>">
                <?= ucfirst(esc($rol)) ?>
            </span>
        </div>
    </div>
</div>

<!-- Estadísticas -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon stat-icon-blue">
                <i class="bi bi-folder2 fs-5 icon-blue"></i>
            </div>
            <div>
                <div class="fw-bold fs-4 lh-1"><?= $total_repos ?></div>
                <div class="text-muted small">Repositorios</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon stat-icon-yellow">
                <i class="bi bi-cloud-upload fs-5 icon-yellow"></i>
            </div>
            <div>
                <div class="fw-bold fs-4 lh-1"><?= $total_commits ?></div>
                <div class="text-muted small">Commits</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon stat-icon-orange">
                <i class="bi bi-git fs-5 icon-orange"></i>
            </div>
            <div>
                <div class="fw-bold fs-4 lh-1"><?= $total_prs ?></div>
                <div class="text-muted small">Pull Requests</div>
            </div>
        </div>
    </div>
</div>

<!-- Módulos del sistema -->
<h6 class="text-muted mb-3 small text-uppercase section-header">
    Módulos del sistema
</h6>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card card-custom p-4 text-center h-100">
            <i class="bi bi-folder2 mb-3 fs-1 icon-blue"></i>
            <h6 class="fw-bold mb-2">Repositorios</h6>
            <p class="text-muted small mb-3">
                Crea repositorios con nombre, descripción y visibilidad.
                Al crearlo se genera la rama <code>main</code> automáticamente.
            </p>
            <a href="<?= base_url('/repositorios') ?>" class="btn btn-outline-info btn-sm mt-auto">
                Ver repositorios <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 text-center h-100">
            <i class="bi bi-cloud-upload mb-3 fs-1 icon-yellow"></i>
            <h6 class="fw-bold mb-2">Commits</h6>
            <p class="text-muted small mb-3">
                Registra commits con mensaje en cualquier rama.
                Cada commit genera un hash <code>SHA-1</code> único automáticamente.
            </p>
            <a href="<?= base_url('/repositorios') ?>" class="btn btn-outline-warning btn-sm mt-auto">
                Ir a repositorios <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4 text-center h-100">
            <i class="bi bi-git mb-3 fs-1 icon-orange"></i>
            <h6 class="fw-bold mb-2">Pull Requests</h6>
            <p class="text-muted small mb-3">
                Abre PRs de <code>feature → main</code>. El revisor aprueba
                o rechaza. Detecta conflictos automáticamente antes de fusionar.
            </p>
            <a href="<?= base_url('/pull-requests') ?>" class="btn btn-outline-danger btn-sm mt-auto">
                Gestionar PRs <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

</div>

<!-- Actividad reciente (RF-07) -->
<?php if (!empty($actividad_reciente)): ?>
<div class="mb-4">
    <h6 class="text-muted mb-3 small text-uppercase section-header">
        <i class="bi bi-clock-history me-1"></i> Actividad reciente
    </h6>
    <div class="card card-custom">
        <?php foreach ($actividad_reciente as $i => $act): ?>
            <div class="p-3 d-flex align-items-center gap-3 <?= $i < count($actividad_reciente) - 1 ? 'border-bottom border-secondary' : '' ?>">
                <div class="avatar avatar-sm avatar-blue">
                    <?php
                    $iconos = [
                        'repositorio'  => 'folder2',
                        'rama'         => 'diagram-2',
                        'commit'       => 'cloud-upload',
                        'pull_request' => 'git',
                    ];
                    $icono = $iconos[$act['modulo']] ?? 'activity';
                    ?>
                    <i class="bi bi-<?= $icono ?>"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-body-primary small"><?= esc($act['accion']) ?></div>
                    <small class="text-muted"><?= $act['fecha'] ?></small>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Flujo del sistema -->
<div class="row g-4">
    <div class="col-md-12">
        <div class="card card-custom p-3">
            <h6 class="mb-3">
                <i class="bi bi-signpost-split me-2 icon-blue"></i>
                Flujo del sistema
            </h6>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge px-2 py-1" style="background:#238636">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </span>
                <i class="bi bi-arrow-right text-muted small"></i>
                <span class="badge bg-secondary px-2 py-1">Dashboard</span>
                <i class="bi bi-arrow-right text-muted small"></i>
                <span class="badge px-2 py-1" style="background:#1f6feb">
                    <i class="bi bi-folder-plus me-1"></i> Repo
                </span>
                <i class="bi bi-arrow-right text-muted small"></i>
                <span class="badge bg-secondary px-2 py-1">
                    <i class="bi bi-diagram-2 me-1"></i> main (auto)
                </span>
                <i class="bi bi-arrow-right text-muted small"></i>
                <span class="badge bg-secondary px-2 py-1">
                    <i class="bi bi-diagram-2 me-1"></i> feature
                </span>
                <i class="bi bi-arrow-right text-muted small"></i>
                <span class="badge px-2 py-1" style="background:#9e6a03; color:#fff">
                    <i class="bi bi-cloud-upload me-1"></i> Commits
                </span>
                <i class="bi bi-arrow-right text-muted small"></i>
                <span class="badge px-2 py-1" style="background:#f85149">
                    <i class="bi bi-git me-1"></i> PR
                </span>
                <i class="bi bi-arrow-right text-muted small"></i>
                <span class="badge px-2 py-1" style="background:#238636">
                    <i class="bi bi-intersect me-1"></i> Merge
                </span>
            </div>
        </div>
    </div>

</div>
