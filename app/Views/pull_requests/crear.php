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
        <li class="breadcrumb-item active">Nuevo Pull Request</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card card-custom p-4">
            <h5 class="mb-4">
                <i class="bi bi-git me-2 icon-orange"></i>
                Nuevo Pull Request
            </h5>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 mb-3 alert-git-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                    <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/pull-requests/guardar') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id_repositorio" value="<?= $repositorio['id_repositorio'] ?>">

                <!-- Rama origen → destino -->
                <div class="row g-3 mb-4">
                    <div class="col-md-5">
                        <label for="id_rama_origen" class="form-label">
                            Rama origen <span class="text-danger">*</span>
                            <small class="text-muted">(feature)</small>
                        </label>
                        <select id="id_rama_origen" name="id_rama_origen" class="form-select" required>
                            <option value="">Selecciona...</option>
                            <?php foreach ($ramas as $rama): ?>
                                <?php if (!$rama['es_principal']): ?>
                                    <option value="<?= $rama['id_rama'] ?>"
                                        <?= (old('id_rama_origen', $id_rama_origen) == $rama['id_rama']) ? 'selected' : '' ?>>
                                        <?= esc($rama['nombre']) ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end justify-content-center pb-2">
                        <i class="bi bi-arrow-right fs-4 text-muted"></i>
                    </div>

                    <div class="col-md-5">
                        <label for="id_rama_destino" class="form-label">
                            Rama destino <span class="text-danger">*</span>
                            <small class="text-muted">(main)</small>
                        </label>
                        <select id="id_rama_destino" name="id_rama_destino" class="form-select" required>
                            <option value="">Selecciona...</option>
                            <?php foreach ($ramas as $rama): ?>
                                <option value="<?= $rama['id_rama'] ?>"
                                    <?= $rama['es_principal'] ? 'selected' : '' ?>>
                                    <?= esc($rama['nombre']) ?>
                                    <?= $rama['es_principal'] ? '(principal)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="titulo" class="form-label">
                        Título <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="titulo"
                           name="titulo"
                           class="form-control"
                           value="<?= old('titulo') ?>"
                           placeholder="Resumen breve del cambio"
                           required>
                </div>

                <div class="mb-4">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea id="descripcion"
                              name="descripcion"
                              class="form-control"
                              rows="3"
                              placeholder="Describe qué cambios incluye este PR y por qué..."><?= old('descripcion') ?></textarea>
                </div>

                <!-- Aviso sobre detección de conflictos -->
                <div class="info-box mb-4 small text-muted">
                    <i class="bi bi-info-circle me-2 icon-blue"></i>
                    El sistema detectará automáticamente si hay posibles conflictos entre las ramas al crear el PR.
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-git me-1"></i> Abrir Pull Request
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
