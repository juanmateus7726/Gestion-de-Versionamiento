<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= base_url('/repositorios') ?>">Repositorios</a>
        </li>
        <li class="breadcrumb-item active"><?= esc($repositorio['nombre']) ?></li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="mb-1">
            <i class="bi bi-folder-fill me-2 icon-folder"></i>
            <?= esc($repositorio['nombre']) ?>
            <span class="badge fs-6 ms-2 <?= $repositorio['visibilidad'] === 'public' ? 'badge-public' : 'badge-private' ?>">
                <i class="bi bi-<?= $repositorio['visibilidad'] === 'public' ? 'globe2' : 'lock' ?> me-1"></i>
                <?= $repositorio['visibilidad'] === 'public' ? 'Público' : 'Privado' ?>
            </span>
        </h4>
        <p class="text-muted mb-0">
            <?= !empty($repositorio['descripcion']) ? esc($repositorio['descripcion']) : '<em>Sin descripción</em>' ?>
        </p>
        <small class="text-muted">
            <i class="bi bi-calendar3 me-1"></i> Creado el <?= $repositorio['fecha_creacion'] ?>
        </small>
    </div>
    <div class="d-flex gap-2">
    <a href="<?= base_url('/pull-requests/' . $repositorio['id_repositorio']) ?>"
       class="btn btn-outline-warning btn-sm">
        <i class="bi bi-git me-1"></i> Pull Requests
    </a>
    <?php if (in_array($rol_en_repo, ['dueño', 'colaborador'])): ?>
        <a href="<?= base_url('/ramas/crear/' . $repositorio['id_repositorio']) ?>"
           class="btn btn-outline-info btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Nueva Rama
        </a>
    <?php endif; ?>
    <?php if ($rol_en_repo === 'dueño'): ?>
        <a href="<?= base_url('/repositorios/editar/' . $repositorio['id_repositorio']) ?>"
           class="btn btn-outline-light btn-sm">
            <i class="bi bi-pencil me-1"></i> Editar
        </a>
        <a href="<?= base_url('/colaboradores/' . $repositorio['id_repositorio']) ?>"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-people me-1"></i> Colaboradores
        </a>
    <?php endif; ?>
</div>

</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4 alert-git-success">
        <i class="bi bi-check-circle-fill"></i>
        <span><?= esc(session()->getFlashdata('success')) ?></span>
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h6 class="text-muted mb-3 small text-uppercase section-header">
    <i class="bi bi-diagram-2 me-1"></i>
    Ramas (<?= count($ramas) ?>)
</h6>

<?php if (empty($ramas)): ?>
    <div class="card card-custom text-center p-4">
        <p class="text-muted mb-0">Este repositorio no tiene ramas todavía.</p>
    </div>
<?php else: ?>
    <div class="card card-custom">
        <?php foreach ($ramas as $i => $rama): ?>
            <div class="p-3 <?= $i < count($ramas) - 1 ? 'border-bottom border-secondary' : '' ?>">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <i class="bi bi-diagram-2 text-info"></i>
                        <span class="fw-semibold"><?= esc($rama['nombre']) ?></span>
                        <?php if ($rama['es_principal']): ?>
                            <span class="badge bg-success">principal</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">feature</span>
                        <?php endif; ?>
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i><?= $rama['fecha_creacion'] ?>
                        </small>
                    </div>
                    <div class="d-flex gap-2">
    <?php if (in_array($rol_en_repo, ['dueño', 'colaborador'])): ?>
        <a href="<?= base_url('/commits/crear/' . $rama['id_rama']) ?>"
           class="btn btn-sm btn-outline-warning">
            <i class="bi bi-cloud-upload me-1"></i> Commit
        </a>
        <?php if (!$rama['es_principal']): ?>
            <a href="<?= base_url('/pull-requests/crear?id_rama_origen=' . $rama['id_rama'] . '&id_repositorio=' . $repositorio['id_repositorio']) ?>"
               class="btn btn-sm btn-outline-success">
                <i class="bi bi-git me-1"></i> Pull Request
            </a>
        <?php endif; ?>
    <?php endif; ?>
    <a href="<?= base_url('/commits/' . $rama['id_rama']) ?>"
       class="btn btn-sm btn-outline-light">
        <i class="bi bi-clock-history me-1"></i> Historial
    </a>
</div>

                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
