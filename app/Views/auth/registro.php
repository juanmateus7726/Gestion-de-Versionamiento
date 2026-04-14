<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta — Git</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('/css/app.css') ?>" rel="stylesheet">
</head>

<body>
<div class="d-flex justify-content-center align-items-center auth-wrapper">
    <div class="auth-card p-4">

        <div class="auth-header">
            <i class="bi bi-git icon-git-logo"></i>
            <h5 class="mt-2 mb-0 fw-semibold">Git</h5>
            <small class="text-muted">Crear nueva cuenta</small>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="d-flex align-items-center gap-2 mb-4 p-3 alert-git-error">
                <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/registro') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="nombre" class="form-label fw-semibold small">Nombre completo</label>
                <input type="text"
                       id="nombre"
                       name="nombre"
                       class="form-control"
                       placeholder="Tu nombre"
                       value="<?= old('nombre') ?>"
                       required
                       autocomplete="name">
            </div>

            <div class="mb-3">
                <label for="correo" class="form-label fw-semibold small">Correo electrónico</label>
                <input type="email"
                       id="correo"
                       name="correo"
                       class="form-control"
                       placeholder="usuario@correo.com"
                       value="<?= old('correo') ?>"
                       required
                       autocomplete="email">
            </div>

            <div class="mb-3">
                <label for="contrasena" class="form-label fw-semibold small">Contraseña</label>
                <div class="input-group">
                    <input type="password"
                           id="contrasena"
                           name="contrasena"
                           class="form-control input-password"
                           placeholder="Mínimo 6 caracteres"
                           required
                           autocomplete="new-password">
                    <button type="button" class="btn btn-toggle-password"
                            onclick="togglePass('contrasena','icono1')" title="Mostrar/ocultar">
                        <i class="bi bi-eye" id="icono1"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label for="confirmar" class="form-label fw-semibold small">Confirmar contraseña</label>
                <div class="input-group">
                    <input type="password"
                           id="confirmar"
                           name="confirmar"
                           class="form-control input-password"
                           placeholder="Repite la contraseña"
                           required
                           autocomplete="new-password">
                    <button type="button" class="btn btn-toggle-password"
                            onclick="togglePass('confirmar','icono2')" title="Mostrar/ocultar">
                        <i class="bi bi-eye" id="icono2"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-register w-100">
                <i class="bi bi-person-plus me-2"></i> Crear cuenta
            </button>
        </form>

        <div class="text-center mt-4 pt-3 auth-footer">
            <small class="text-muted">
                ¿Ya tienes cuenta?
                <a href="<?= base_url('/login') ?>" class="link-accent">
                    Inicia sesión
                </a>
            </small>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass(campoId, iconoId) {
    const campo = document.getElementById(campoId);
    const icono = document.getElementById(iconoId);
    if (campo.type === 'password') {
        campo.type = 'text';
        icono.className = 'bi bi-eye-slash';
    } else {
        campo.type = 'password';
        icono.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
