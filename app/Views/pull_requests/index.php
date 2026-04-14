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
        <li class="breadcrumb-item active">Pull Requests</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="mb-1">
            <i class="bi bi-git me-2 icon-orange"></i>
            Pull Requests
        </h4>
        <p class="text-muted mb-0">
            Repositorio: <strong class="text-body-primary"><?= esc($repositorio['nombre']) ?></strong>
        </p>
    </div>
    <a href="<?= base_url('/repositorios/detalle/' . $repositorio['id_repositorio']) ?>"
       class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Volver al repositorio
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4 alert-git-success">
        <i class="bi bi-check-circle-fill"></i>
        <span><?= esc(session()->getFlashdata('success')) ?></span>
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Contadores por estado -->
<div class="row g-2 mb-4">
    <?php
    $estados = [
        'abierto'   => ['class' => 'badge-pr-abierto',   'icon' => 'circle',               'label' => 'Abiertos'],
        'aprobado'  => ['class' => 'badge-pr-aprobado',  'icon' => 'check-circle',         'label' => 'Aprobados'],
        'conflicto' => ['class' => 'badge-pr-conflicto', 'icon' => 'exclamation-triangle', 'label' => 'Conflictos'],
        'rechazado' => ['class' => 'badge-pr-rechazado', 'icon' => 'x-circle',             'label' => 'Rechazados'],
        'fusionado' => ['class' => 'badge-pr-fusionado', 'icon' => 'intersect',            'label' => 'Fusionados'],
    ];
    $contadores = [];
    foreach ($pull_requests as $pr) {
        $contadores[$pr['estado']] = ($contadores[$pr['estado']] ?? 0) + 1;
    }
    ?>
    <?php foreach ($estados as $key => $info): ?>
        <div class="col-auto">
            <span class="badge px-3 py-2 <?= $info['class'] ?>">
                <i class="bi bi-<?= $info['icon'] ?> me-1"></i>
                <?= $info['label'] ?>: <strong><?= $contadores[$key] ?? 0 ?></strong>
            </span>
        </div>
    <?php endforeach; ?>
</div>

<?php if (empty($pull_requests)): ?>
    <div class="card card-custom text-center p-5">
        <i class="bi bi-git mb-3 fs-1 icon-muted"></i>
        <p class="text-muted mb-0">
            No hay Pull Requests todavía.<br>
            <small>Crea una rama feature, agrega commits y abre un Pull Request desde el repositorio.</small>
        </p>
    </div>
<?php else: ?>
    <div class="card card-custom">
        <?php foreach ($pull_requests as $i => $pr): ?>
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
            <div class="p-3 <?= $i < count($pull_requests) - 1 ? 'border-bottom border-secondary' : '' ?>">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge px-2 py-1 <?= $badgeClass ?>" style="font-size:0.7rem">
                                <i class="bi bi-<?= $badgeIcon ?> me-1"></i><?= ucfirst($pr['estado']) ?>
                            </span>
                            <?php if ($pr['estado'] === 'conflicto'): ?>
                                <span class="badge badge-pr-conflicto" style="font-size:0.7rem">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Conflicto
                                </span>
                            <?php endif; ?>
                        </div>

                        <a href="<?= base_url('/pull-requests/detalle/' . $pr['id_pull_request']) ?>"
                           class="fw-semibold link-accent">
                            <?= esc($pr['titulo']) ?>
                        </a>

                        <div class="mt-1 small text-muted">
                            <i class="bi bi-diagram-2 me-1"></i>
                            <span class="text-success-git"><?= esc($pr['rama_origen']) ?></span>
                            <i class="bi bi-arrow-right mx-1"></i>
                            <span class="text-accent"><?= esc($pr['rama_destino']) ?></span>
                            &nbsp;·&nbsp;
                            <i class="bi bi-person me-1"></i><?= esc($pr['nombre_autor']) ?>
                            &nbsp;·&nbsp;
                            <i class="bi bi-calendar3 me-1"></i><?= $pr['fecha_creacion'] ?>
                        </div>
                    </div>

                    <a href="<?= base_url('/pull-requests/detalle/' . $pr['id_pull_request']) ?>"
                       class="btn btn-sm btn-outline-secondary flex-shrink-0">
                        Ver <i class="bi bi-chevron-right ms-1"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
