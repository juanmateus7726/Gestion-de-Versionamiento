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
            <a href="<?= base_url('/commits/' . $rama['id_rama']) ?>">
                <?= esc($rama['nombre']) ?>
            </a>
        </li>
        <li class="breadcrumb-item active">Nuevo Commit</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card card-custom p-4">
            <h5 class="mb-1">
                <i class="bi bi-cloud-upload me-2 icon-yellow"></i>
                Nuevo Commit
            </h5>
            <p class="text-muted small mb-4">
                Rama:
                <span class="badge bg-secondary">
                    <i class="bi bi-diagram-2 me-1"></i><?= esc($rama['nombre']) ?>
                </span>
                <?php if ($rama['es_principal']): ?>
                    <span class="badge bg-success ms-1">principal</span>
                <?php endif; ?>
            </p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 mb-3 alert-git-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/commits/guardar') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id_rama" value="<?= $rama['id_rama'] ?>">

                <div class="mb-4">
                    <label for="mensaje" class="form-label">
                        Mensaje del commit <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="mensaje"
                           name="mensaje"
                           class="form-control"
                           value="<?= old('mensaje') ?>"
                           placeholder="Descripción breve del cambio realizado"
                           autocomplete="off"
                           required>
                    <div class="form-text text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Describe qué cambio realizaste. Ej: <em>"Agrega validación de formulario de login"</em>
                    </div>
                </div>

                <!-- Vista previa del commit -->
                <div class="info-box mb-4">
                    <div class="small text-muted mb-2">Vista previa del commit:</div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar avatar-sm avatar-blue">
                            <?= strtoupper(substr(session()->get('nombre'), 0, 1)) ?>
                        </div>
                        <div>
                            <div class="small fw-semibold text-body-primary">
                                <?= esc(session()->get('nombre')) ?>
                            </div>
                            <div class="text-muted" style="font-size:0.75rem">
                                <i class="bi bi-clock me-1"></i>ahora
                                &nbsp;·&nbsp;
                                <span class="hash-code">SHA-1 generado al guardar</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning text-dark fw-semibold">
                        <i class="bi bi-cloud-upload me-1"></i> Registrar Commit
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
