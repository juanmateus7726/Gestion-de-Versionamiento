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
        <li class="breadcrumb-item active">Nueva Rama</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card card-custom p-4">
            <h5 class="mb-4">
                <i class="bi bi-diagram-2 me-2 icon-green"></i>
                Nueva Rama
            </h5>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 mb-3 alert-git-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/ramas/guardar') ?>" method="POST">
                <?= csrf_field() ?>

                <input type="hidden" name="id_repositorio" value="<?= $repositorio['id_repositorio'] ?>">

                <div class="mb-3">
                    <label class="form-label text-muted small">Repositorio</label>
                    <div class="info-box text-muted">
                        <i class="bi bi-folder-fill me-2 icon-folder"></i>
                        <?= esc($repositorio['nombre']) ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nombre" class="form-label">
                        Nombre de la rama <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="nombre"
                           name="nombre"
                           class="form-control"
                           value="<?= old('nombre') ?>"
                           placeholder="feature/nombre-funcion"
                           autocomplete="off"
                           required>
                    <div class="form-text text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Sin espacios. Ejemplos: <code>feature/login</code>, <code>fix/bug-formulario</code>, <code>hotfix/error-bd</code>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-lg me-1"></i> Crear Rama
                    </button>
                    <a href="<?= base_url('/repositorios/detalle/' . $repositorio['id_repositorio']) ?>"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>
