<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?= base_url('/repositorios') ?>">Repositorios</a>
        </li>
        <li class="breadcrumb-item active">Nuevo Repositorio</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-md-6">

        <h4 class="mb-4">
            <i class="bi bi-folder-plus me-2 icon-blue"></i>
            Nuevo Repositorio
        </h4>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert d-flex align-items-center gap-2 mb-4 alert-git-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <div class="card card-custom p-4">
            <form action="<?= base_url('/repositorios/guardar') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nombre" class="form-label fw-semibold">
                        Nombre <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="nombre" name="nombre"
                           class="form-control"
                           placeholder="mi-proyecto"
                           required
                           value="<?= old('nombre') ?>">
                    <small class="text-muted">Sin espacios. Usa letras, números y guiones.</small>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label fw-semibold">
                        Descripción <span class="text-muted small fw-normal">(opcional)</span>
                    </label>
                    <textarea id="descripcion" name="descripcion"
                              class="form-control"
                              rows="3"
                              placeholder="¿Para qué es este repositorio?"><?= old('descripcion') ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Visibilidad</label>
                    <div class="d-flex gap-4 mt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                   name="visibilidad" value="public"
                                   id="vis_public" checked>
                            <label class="form-check-label" for="vis_public">
                                <i class="bi bi-globe2 me-1 text-info"></i>
                                <strong>Público</strong>
                                <small class="text-muted d-block">Cualquiera puede verlo</small>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                   name="visibilidad" value="private"
                                   id="vis_private">
                            <label class="form-check-label" for="vis_private">
                                <i class="bi bi-lock me-1 text-warning"></i>
                                <strong>Privado</strong>
                                <small class="text-muted d-block">Solo tú puedes verlo</small>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="alert small mb-4 alert-git-info">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Al crear el repositorio, la rama <strong>main</strong> se generará
                    automáticamente. Esta es la rama principal del proyecto.
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i> Crear Repositorio
                    </button>
                    <a href="<?= base_url('/repositorios') ?>" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>
