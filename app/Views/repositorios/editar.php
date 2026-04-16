<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_url('/repositorios') ?>">Repositorios</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('/repositorios/detalle/' . $repositorio['id_repositorio']) ?>"><?= esc($repositorio['nombre']) ?></a></li>
        <li class="breadcrumb-item active">Editar</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-md-6">

        <h4 class="mb-4">
            <i class="bi bi-pencil-square me-2 icon-blue"></i>
            Editar Repositorio
        </h4>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert d-flex align-items-center gap-2 mb-4 alert-git-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <div class="card card-custom p-4">
            <form action="<?= base_url('/repositorios/actualizar/' . $repositorio['id_repositorio']) ?>" method="POST">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nombre" class="form-label fw-semibold">
                        Nombre <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="nombre" name="nombre"
                           class="form-control"
                           required
                           value="<?= old('nombre', esc($repositorio['nombre'])) ?>">
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label fw-semibold">
                        Descripción <span class="text-muted small fw-normal">(opcional)</span>
                    </label>
                    <textarea id="descripcion" name="descripcion"
                              class="form-control" rows="3"><?= old('descripcion', esc($repositorio['descripcion'])) ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Visibilidad</label>
                    <div class="d-flex gap-4 mt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="visibilidad" value="public"
                                   id="vis_public" <?= $repositorio['visibilidad'] === 'public' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="vis_public">
                                <i class="bi bi-globe2 me-1 text-info"></i> <strong>Público</strong>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="visibilidad" value="private"
                                   id="vis_private" <?= $repositorio['visibilidad'] === 'private' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="vis_private">
                                <i class="bi bi-lock me-1 text-warning"></i> <strong>Privado</strong>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i> Guardar cambios
                    </button>
                    <a href="<?= base_url('/repositorios/detalle/' . $repositorio['id_repositorio']) ?>" class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>
