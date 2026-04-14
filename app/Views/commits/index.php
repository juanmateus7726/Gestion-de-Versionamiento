<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= base_url('/repositorios') ?>">Repositorios</a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?= base_url('/repositorios/detalle/' . $repositorio['id_repositorio']) ?>">
                <?= esc($repositorio['nombre']) ?>
            </a>
        </li>
        <li class="breadcrumb-item active"><?= esc($rama['nombre']) ?></li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="mb-1">
            <i class="bi bi-clock-history me-2 icon-yellow"></i>
            Historial de Commits
        </h4>
        <p class="text-muted mb-0">
            Rama:
            <span class="badge bg-secondary">
                <i class="bi bi-diagram-2 me-1"></i><?= esc($rama['nombre']) ?>
            </span>
            <?php if ($rama['es_principal']): ?>
                <span class="badge bg-success ms-1">principal</span>
            <?php endif; ?>
        </p>
    </div>
    <a href="<?= base_url('/commits/crear/' . $rama['id_rama']) ?>"
       class="btn btn-warning btn-sm text-dark fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> Nuevo Commit
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4 alert-git-success">
        <i class="bi bi-check-circle-fill"></i>
        <span><?= esc(session()->getFlashdata('success')) ?></span>
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h6 class="text-muted mb-3 small text-uppercase section-header">
    <i class="bi bi-git me-1"></i>
    <?= count($commits) ?> commit<?= count($commits) !== 1 ? 's' : '' ?>
</h6>

<?php if (empty($commits)): ?>
    <div class="card card-custom text-center p-5">
        <i class="bi bi-inbox mb-3 fs-1 icon-muted"></i>
        <p class="text-muted mb-3">Esta rama no tiene commits todavía.</p>
        <a href="<?= base_url('/commits/crear/' . $rama['id_rama']) ?>"
           class="btn btn-warning btn-sm text-dark fw-semibold mx-auto" style="width:fit-content">
            <i class="bi bi-plus-lg me-1"></i> Registrar primer commit
        </a>
    </div>
<?php else: ?>
    <div class="card card-custom">
        <?php foreach ($commits as $i => $commit): ?>
            <div class="p-3 <?= $i < count($commits) - 1 ? 'border-bottom border-secondary' : '' ?>">
                <div class="d-flex align-items-start gap-3">

                    <div class="avatar avatar-md avatar-blue" style="margin-top:2px">
                        <?= strtoupper(substr((string) $commit['nombre_autor'], 0, 1)) ?>
                    </div>

                    <div class="flex-grow-1 min-width-0">
                        <div class="fw-semibold mb-1 text-body-primary">
                            <?= esc($commit['mensaje']) ?>
                        </div>
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <small class="text-muted">
                                <i class="bi bi-person me-1"></i>
                                <?= esc($commit['nombre_autor']) ?>
                            </small>
                            <small class="text-muted">
                                <i class="bi bi-calendar3 me-1"></i>
                                <?= $commit['fecha_creacion'] ?>
                            </small>
                        </div>
                    </div>

                    <div class="flex-shrink-0">
                        <span class="hash-code" title="<?= esc($commit['hash_unico']) ?>">
                            <?= substr($commit['hash_unico'], 0, 7) ?>
                        </span>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="mt-3">
    <a href="<?= base_url('/repositorios/detalle/' . $repositorio['id_repositorio']) ?>"
       class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Volver al repositorio
    </a>
</div>
