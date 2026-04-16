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
        <li class="breadcrumb-item active">Colaboradores</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0"><i class="bi bi-people me-2"></i> Colaboradores — <?= esc($repositorio['nombre']) ?></h5>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">


    <div class="col-md-5">
        <div class="card card-custom p-4">
            <h6 class="mb-3"><i class="bi bi-person-plus me-2"></i> Invitar colaborador</h6>
            <form action="<?= base_url('/colaboradores/agregar') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id_repositorio" value="<?= $repositorio['id_repositorio'] ?>">

                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <select name="id_usuario" class="form-select" required>
                        <option value="">— Selecciona un usuario —</option>
                        <?php foreach ($usuarios as $u): ?>
                            <option value="<?= $u['id_usuario'] ?>"><?= esc($u['nombre']) ?> (<?= esc($u['correo']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rol en el repositorio</label>
                    <select name="permisos" class="form-select" required>
                        <option value="">— Selecciona un rol —</option>
                        <option value="colaborador">Colaborador — puede hacer commits y crear ramas</option>
                        <option value="revisor">Revisor — puede aprobar/rechazar Pull Requests</option>
                        <option value="visitante">Visitante — solo puede ver</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-person-check me-1"></i> Agregar
                </button>
            </form>
        </div>
    </div>


    <div class="col-md-7">
        <div class="card card-custom">
            <div class="p-3 border-bottom border-secondary">
                <h6 class="mb-0">Colaboradores actuales (<?= count($colaboradores) ?>)</h6>
            </div>
            <?php if (empty($colaboradores)): ?>
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-people fs-3 mb-2 d-block"></i>
                    Aún no hay colaboradores en este repositorio.
                </div>
            <?php else: ?>
                <?php foreach ($colaboradores as $i => $col): ?>
                    <div class="p-3 d-flex justify-content-between align-items-center <?= $i < count($colaboradores) - 1 ? 'border-bottom border-secondary' : '' ?>">
                        <div>
                            <span class="fw-semibold"><?= esc($col['nombre']) ?></span>
                            <small class="text-muted d-block"><?= esc($col['correo']) ?></small>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge 
                                <?= $col['permisos'] === 'colaborador' ? 'bg-info' : ($col['permisos'] === 'revisor' ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                                <?= esc($col['permisos']) ?>
                            </span>
                            <a href="<?= base_url('/colaboradores/eliminar/' . $col['id_colaborador']) ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('¿Remover a <?= esc($col['nombre']) ?> del repositorio?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>
