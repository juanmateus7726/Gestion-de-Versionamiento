<?php
$badgeClass = match($pr['estado']) {
    'abierto'   => 'badge-pr-abierto',
    'aprobado'  => 'badge-pr-aprobado',
    'rechazado' => 'badge-pr-rechazado',
    'fusionado' => 'badge-pr-fusionado',
    'conflicto' => 'badge-pr-conflicto',
    default     => 'badge-pr-abierto',
};
$badgeIcon = match($pr['estado']) {
    'abierto'   => 'circle',
    'aprobado'  => 'check-circle',
    'rechazado' => 'x-circle',
    'fusionado' => 'intersect',
    'conflicto' => 'exclamation-triangle',
    default     => 'circle',
};
?>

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
        <li class="breadcrumb-item">
            <a href="<?= base_url('/pull-requests/' . $repositorio['id_repositorio']) ?>">Pull Requests</a>
        </li>
        <li class="breadcrumb-item active"><?= esc($pr['titulo']) ?></li>
    </ol>
</nav>

<!-- Cabecera del PR -->
<div class="d-flex align-items-start justify-content-between mb-4 gap-3">
    <div>
        <h4 class="mb-2">
            <?= esc($pr['titulo']) ?>
        </h4>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge px-3 py-2 <?= $badgeClass ?>">
                <i class="bi bi-<?= $badgeIcon ?> me-1"></i>
                <?= ucfirst($pr['estado']) ?>
            </span>
            <?php if ($pr['estado'] === 'conflicto'): ?>
                <span class="badge px-3 py-2 badge-pr-conflicto">
                    <i class="bi bi-exclamation-triangle me-1"></i> Conflicto detectado
                </span>
            <?php endif; ?>
            <small class="text-muted">
                <i class="bi bi-person me-1"></i><?= esc($pr['nombre_autor']) ?>
                &nbsp;·&nbsp;
                <i class="bi bi-calendar3 me-1"></i><?= $pr['fecha_creacion'] ?>
            </small>
        </div>
    </div>
</div>

<!-- Alertas de estado -->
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
<?php if (session()->getFlashdata('warning')): ?>
    <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4 alert-git-warning">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><?= esc(session()->getFlashdata('warning')) ?></span>
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">

    <!-- Columna principal -->
    <div class="col-md-8">

        <!-- Descripción -->
        <?php if (!empty($pr['descripcion'])): ?>
            <div class="card card-custom p-3 mb-4">
                <h6 class="mb-2 text-muted small text-uppercase section-header">
                    <i class="bi bi-text-left me-1"></i> Descripción
                </h6>
                <p class="mb-0 text-body-primary"><?= nl2br(esc($pr['descripcion'])) ?></p>
            </div>
        <?php endif; ?>

        <!-- Commits de la rama origen -->
        <div class="card card-custom p-3">
            <h6 class="mb-3 text-muted small text-uppercase section-header">
                <i class="bi bi-git me-1"></i>
                Commits en <span class="text-success-git"><?= esc($pr['rama_origen']) ?></span>
                (<?= count($commits_origen) ?>)
            </h6>

            <?php if (empty($commits_origen)): ?>
                <p class="text-muted small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Esta rama no tiene commits registrados.
                </p>
            <?php else: ?>
                <?php foreach ($commits_origen as $i => $commit): ?>
                    <div class="d-flex align-items-start gap-3 <?= $i < count($commits_origen) - 1 ? 'mb-3 pb-3 border-bottom border-secondary' : '' ?>">
                        <div class="avatar avatar-sm avatar-blue">
                            <?= strtoupper(substr((string) $commit['nombre_autor'], 0, 1)) ?>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-body-primary"><?= esc($commit['mensaje']) ?></div>
                            <small class="text-muted">
                                <?= esc($commit['nombre_autor']) ?> · <?= $commit['fecha_creacion'] ?>
                            </small>
                        </div>
                        <span class="hash-code flex-shrink-0">
                            <?= substr($commit['hash_unico'], 0, 7) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <!-- Actividad del PR: revisiones y comentarios (RF-06) -->
            <div class="card card-custom p-3 mt-4">
                <h6 class="mb-3 text-muted small text-uppercase section-header">
                    <i class="bi bi-journal-check me-1"></i> Actividad del PR
                </h6>

                <?php if (empty($revisiones)): ?>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-info-circle me-1"></i> Aún no hay revisiones ni comentarios.
                    </p>
                <?php else: ?>
                    <?php foreach ($revisiones as $i => $rev): ?>
                        <?php
                        $avatarClass = match($rev['decision']) {
                            'aprobado'   => 'avatar-blue',
                            'rechazado'  => 'avatar-admin',
                            default      => 'bg-secondary',
                        };
                        ?>
                        <div class="d-flex align-items-start gap-3 <?= $i < count($revisiones) - 1 ? 'mb-3 pb-3 border-bottom border-secondary' : 'mb-3' ?>">
                            <div class="avatar avatar-sm <?= $avatarClass ?>">
                                <?= strtoupper(substr((string) $rev['nombre_revisor'], 0, 1)) ?>
                            </div>
                            <div class="flex-grow-1">
                                <div>
                                    <strong><?= esc($rev['nombre_revisor']) ?></strong>
                                    <?php if ($rev['decision'] === 'aprobado'): ?>
                                        <span class="badge badge-pr-aprobado ms-2">aprobó</span>
                                    <?php elseif ($rev['decision'] === 'rechazado'): ?>
                                        <span class="badge badge-pr-rechazado ms-2">rechazó</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary ms-2">comentó</span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($rev['comentario'])): ?>
                                    <div class="mt-1 p-2 rounded small" style="background:#21262d; border:1px solid #30363d;">
                                        <?= nl2br(esc($rev['comentario'])) ?>
                                    </div>
                                <?php endif; ?>
                                <small class="text-muted"><?= $rev['fecha'] ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if ($pr['estado'] !== 'fusionado' && $pr['estado'] !== 'rechazado'): ?>
                    <div class="pt-3 border-top border-secondary">
                        <form action="<?= base_url('/pull-requests/comentar/' . $pr['id_pull_request']) ?>" method="POST">
                            <?= csrf_field() ?>
                            <label class="form-label small fw-semibold text-muted">Dejar un comentario</label>
                            <textarea name="comentario" class="form-control mb-2" rows="2"
                                      placeholder="Escribe un comentario..."></textarea>
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-chat-text me-1"></i> Comentar
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Columna lateral: acciones e info -->
    <div class="col-md-4">

        <!-- Info de ramas -->
        <div class="card card-custom p-3 mb-3">
            <h6 class="mb-3 text-muted small text-uppercase section-header">
                <i class="bi bi-diagram-2 me-1"></i> Ramas
            </h6>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-secondary">
                    <i class="bi bi-diagram-2 me-1"></i><?= esc($pr['rama_origen']) ?>
                </span>
                <i class="bi bi-arrow-right text-muted"></i>
                <span class="badge badge-pr-abierto">
                    <i class="bi bi-diagram-2 me-1"></i><?= esc($pr['rama_destino']) ?>
                </span>
            </div>
        </div>

        <!-- Alerta de conflicto (RF-09 / RF-10) -->
        <?php if ($pr['estado'] === 'conflicto'): ?>
            <div class="conflict-box p-3 mb-3">
                <h6 class="mb-2 icon-yellow">
                    <i class="bi bi-exclamation-triangle me-1"></i> Conflicto detectado
                </h6>
                <p class="small mb-3 text-body-primary">
                    Ambas ramas tienen commits. Revisa los cambios manualmente
                    y marca el conflicto como resuelto antes de proceder.
                </p>
                <a href="<?= base_url('/pull-requests/resolver/' . $pr['id_pull_request']) ?>"
                   class="btn btn-warning btn-sm w-100 text-dark fw-semibold"
                   onclick="return confirm('¿Confirmas que revisaste y resolviste los conflictos?')">
                    <i class="bi bi-check2-square me-1"></i> Marcar como resuelto
                </a>
            </div>
        <?php endif; ?>

        <!-- Acciones del PR -->
        <?php if ($pr['estado'] !== 'fusionado' && $pr['estado'] !== 'rechazado'): ?>
            <div class="card card-custom p-3">
                <h6 class="mb-3 text-muted small text-uppercase section-header">
                    <i class="bi bi-gear me-1"></i> Acciones
                </h6>

                <?php if (in_array($pr['estado'], ['abierto', 'conflicto'])): ?>
                    <?php if ($pr['estado'] !== 'conflicto'): ?>
                        <a href="<?= base_url('/pull-requests/aprobar/' . $pr['id_pull_request']) ?>"
                           class="btn btn-success w-100 mb-2"
                           onclick="return confirm('¿Aprobar este Pull Request?')">
                            <i class="bi bi-check-circle me-1"></i> Aprobar
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('/pull-requests/rechazar/' . $pr['id_pull_request']) ?>"
                       class="btn btn-outline-danger w-100"
                       onclick="return confirm('¿Rechazar este Pull Request?')">
                        <i class="bi bi-x-circle me-1"></i> Rechazar
                    </a>
                <?php endif; ?>

                <?php if ($pr['estado'] === 'aprobado'): ?>
                    <a href="<?= base_url('/pull-requests/fusionar/' . $pr['id_pull_request']) ?>"
                       class="btn btn-primary w-100 mb-2"
                       onclick="return confirm('¿Fusionar las ramas? Esta acción no se puede deshacer.')">
                        <i class="bi bi-intersect me-1"></i> Fusionar (Merge)
                    </a>
                    <a href="<?= base_url('/pull-requests/rechazar/' . $pr['id_pull_request']) ?>"
                       class="btn btn-outline-danger w-100"
                       onclick="return confirm('¿Rechazar este Pull Request?')">
                        <i class="bi bi-x-circle me-1"></i> Rechazar
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="card card-custom p-3 text-center">
                <?php if ($pr['estado'] === 'fusionado'): ?>
                    <i class="bi bi-intersect mb-2 fs-4 icon-purple"></i>
                    <div class="text-muted">Este PR fue fusionado.</div>
                <?php else: ?>
                    <i class="bi bi-x-circle mb-2 fs-4 text-danger"></i>
                    <div class="text-muted">Este PR fue rechazado.</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</div>
