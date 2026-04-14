<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">
            <i class="bi bi-folder2 me-2 icon-blue"></i>
            Mis Repositorios
        </h4>
        <p class="text-muted small mb-0">Gestiona tus repositorios de código</p>
    </div>
    <a href="<?= base_url('/repositorios/crear') ?>" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nuevo Repositorio
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4 alert-git-success">
        <i class="bi bi-check-circle-fill"></i>
        <span><?= esc(session()->getFlashdata('success')) ?></span>
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4 alert-git-error">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span><?= esc(session()->getFlashdata('error')) ?></span>
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($repositorios)): ?>

    <div class="card card-custom text-center p-5">
        <i class="bi bi-folder2-open mb-3 fs-1 icon-muted"></i>
        <h6 class="text-muted mb-2">No tienes repositorios todavía</h6>
        <p class="text-muted small mb-3">Crea tu primer repositorio para comenzar.</p>
        <a href="<?= base_url('/repositorios/crear') ?>"
           class="btn btn-success btn-sm mx-auto" style="width:fit-content">
            <i class="bi bi-plus-lg me-1"></i> Crear mi primer repositorio
        </a>
    </div>

<?php else: ?>

    <div class="row g-3">
        <?php foreach ($repositorios as $repo): ?>
            <div class="col-md-6">
                <div class="card card-custom p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1 me-2">
                            <h6 class="mb-1">
                                <a href="<?= base_url('/repositorios/detalle/' . $repo['id_repositorio']) ?>"
                                   class="text-decoration-none fw-semibold link-accent">
                                    <i class="bi bi-folder me-1"></i>
                                    <?= esc($repo['nombre']) ?>
                                </a>
                                <span class="badge ms-2 <?= $repo['visibilidad'] === 'public' ? 'badge-public' : 'badge-private' ?>">
                                    <?= $repo['visibilidad'] === 'public' ? 'Público' : 'Privado' ?>
                                </span>
                            </h6>
                            <p class="text-muted small mb-1">
                                <?= !empty($repo['descripcion']) ? esc($repo['descripcion']) : '<em>Sin descripción</em>' ?>
                            </p>
                            <small class="text-muted">
                                <i class="bi bi-calendar3 me-1"></i><?= $repo['fecha_creacion'] ?>
                            </small>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <a href="<?= base_url('/repositorios/detalle/' . $repo['id_repositorio']) ?>"
                               class="btn btn-sm btn-outline-info" title="Ver repositorio">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= base_url('/pull-requests/' . $repo['id_repositorio']) ?>"
                               class="btn btn-sm btn-outline-warning" title="Pull Requests">
                                <i class="bi bi-git"></i>
                            </a>
                            <a href="<?= base_url('/repositorios/eliminar/' . $repo['id_repositorio']) ?>"
                               class="btn btn-sm btn-outline-danger" title="Eliminar"
                               onclick="return confirm('¿Eliminar «<?= esc($repo['nombre']) ?>»? No se puede deshacer.')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>
