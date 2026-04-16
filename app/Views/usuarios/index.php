<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="mb-1">
            <i class="bi bi-people me-2 icon-blue"></i>
            Gestión de Usuarios
        </h4>
        <p class="text-muted mb-0">
            <?= count($usuarios) ?> usuario<?= count($usuarios) !== 1 ? 's' : '' ?> registrado<?= count($usuarios) !== 1 ? 's' : '' ?>
        </p>
    </div>
</div>

<!-- Alertas -->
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

<div class="card card-custom">
    <!-- Cabecera de la tabla -->
    <div class="p-3 border-bottom border-secondary d-flex gap-3 section-header"
         style="background:#1c2128; border-radius:8px 8px 0 0; font-size:.8rem; color:#8b949e; text-transform:uppercase;">
        <div style="width:40px"></div>
        <div class="flex-grow-1">Usuario</div>
        <div style="width:120px">Rol</div>
        <div style="width:160px">Registrado</div>
        <div style="width:180px">Acciones</div>
    </div>

    <?php foreach ($usuarios as $i => $u): ?>
        <?php $esMiCuenta = $u['id_usuario'] == session()->get('id_usuario'); ?>
        <div class="p-3 d-flex align-items-center gap-3 <?= $i < count($usuarios) - 1 ? 'border-bottom border-secondary' : '' ?>">

            <!-- Avatar -->
            <div class="avatar avatar-lg <?= $u['rol'] === 'admin' ? 'avatar-admin' : 'avatar-blue' ?>">
                <?= strtoupper(substr((string) $u['nombre'], 0, 1)) ?>
            </div>

            <!-- Nombre y correo -->
            <div class="flex-grow-1 min-width-0">
                <div class="fw-semibold <?= $u['estado'] ? 'text-body-primary' : 'text-muted' ?>">
                    <?= (string) esc($u['nombre']) ?>
                    <?php if ($esMiCuenta): ?>
                        <span class="badge bg-secondary ms-1" style="font-size:.65rem">Tú</span>
                    <?php endif; ?>
                    <?php if (!$u['estado']): ?>
                        <span class="badge ms-1 alert-git-error" style="font-size:.65rem; padding:2px 6px">
                            Deshabilitado
                        </span>
                    <?php endif; ?>
                </div>
                <div class="text-muted small"><?= esc($u['correo']) ?></div>
            </div>

            <!-- Rol -->
            <div style="width:120px">
                <?php
$rolBadge = match($u['rol']) {
    'admin'        => ['class' => 'badge-pr-conflicto',              'icon' => 'shield-check',  'label' => 'Admin'],
    'desarrollador'=> ['class' => 'bg-primary',                      'icon' => 'code-slash',    'label' => 'Desarrollador'],
    'revisor'      => ['class' => 'bg-warning text-dark',            'icon' => 'eye',           'label' => 'Revisor'],
    'visitante'    => ['class' => 'bg-secondary',                    'icon' => 'binoculars',    'label' => 'Visitante'],
    default        => ['class' => 'bg-secondary',                    'icon' => 'person',        'label' => $u['rol']],
};
?>
<span class="badge px-2 py-1 <?= $rolBadge['class'] ?>">
    <i class="bi bi-<?= $rolBadge['icon'] ?> me-1"></i><?= $rolBadge['label'] ?>
</span>

            </div>

            <!-- Fecha -->
            <div style="width:160px" class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i><?= $u['fecha_registro'] ?>
            </div>

            <!-- Acciones -->
            <div style="width:180px" class="d-flex gap-2">
                <?php if (!$esMiCuenta): ?>
                    <?php if ($u['rol'] !== 'admin'): ?>
    <a href="<?= base_url('/usuarios/hacer-admin/' . $u['id_usuario']) ?>"
       class="btn btn-sm btn-outline-warning"
       title="Hacer admin"
       onclick="return confirm('¿Promover a administrador a <?= esc($u['nombre']) ?>?')">
        <i class="bi bi-shield-plus"></i>
    </a>
<?php else: ?>
    <a href="<?= base_url('/usuarios/quitar-admin/' . $u['id_usuario']) ?>"
       class="btn btn-sm btn-outline-secondary"
       title="Quitar admin"
       onclick="return confirm('¿Quitar rol de admin a <?= esc($u['nombre']) ?>?')">
        <i class="bi bi-shield-minus"></i>
    </a>
<?php endif; ?>

<?php if (!in_array($u['rol'], ['admin', 'revisor'])): ?>
    <a href="<?= base_url('/usuarios/hacer-revisor/' . $u['id_usuario']) ?>"
       class="btn btn-sm btn-outline-info"
       title="Hacer revisor"
       onclick="return confirm('¿Hacer revisor a <?= esc($u['nombre']) ?>?')">
        <i class="bi bi-eye"></i>
    </a>
<?php endif; ?>

<?php if ($u['rol'] !== 'visitante'  && $u['rol'] !== 'admin'): ?>
    <a href="<?= base_url('/usuarios/hacer-visitante/' . $u['id_usuario']) ?>"
       class="btn btn-sm btn-outline-secondary"
       title="Hacer visitante"
       onclick="return confirm('¿Cambiar a visitante a <?= esc($u['nombre']) ?>?')">
        <i class="bi bi-binoculars"></i>
    </a>
<?php endif; ?>


                    <?php if ($u['estado']): ?>
                        <a href="<?= base_url('/usuarios/deshabilitar/' . $u['id_usuario']) ?>"
                           class="btn btn-sm btn-outline-danger"
                           title="Deshabilitar usuario"
                           onclick="return confirm('¿Deshabilitar a <?= esc($u['nombre']) ?>? No podrá iniciar sesión.')">
                            <i class="bi bi-person-slash"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('/usuarios/habilitar/' . $u['id_usuario']) ?>"
                           class="btn btn-sm btn-outline-success"
                           title="Habilitar usuario"
                           onclick="return confirm('¿Habilitar nuevamente a <?= esc($u['nombre']) ?>?')">
                            <i class="bi bi-person-check"></i>
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="text-muted small">—</span>
                <?php endif; ?>
            </div>

        </div>
    <?php endforeach; ?>
</div>
