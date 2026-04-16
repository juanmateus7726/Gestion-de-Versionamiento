<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — Git</title>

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
            <small class="text-muted">Sistema de Gestión de Versionamiento</small>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="d-flex align-items-center gap-2 mb-4 p-3 alert-git-success">
                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                <span><?= esc(session()->getFlashdata('success')) ?></span>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="d-flex align-items-center gap-2 mb-4 p-3 alert-git-error">
                <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/login') ?>" method="POST">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="correo" class="form-label fw-semibold small">
                    Correo electrónico
                </label>
                <input
                    type="email"
                    id="correo"
                    name="correo"
                    class="form-control"
                    placeholder="usuario@correo.com"
                    required
                    autocomplete="email"
                    value="<?= old('correo') ?>"
                >
            </div>

            <div class="mb-4">
                <label for="contrasena" class="form-label fw-semibold small">
                    Contraseña
                </label>
                <div class="input-group">
                    <input
                        type="password"
                        id="contrasena"
                        name="contrasena"
                        class="form-control input-password"
                        placeholder="Tu contraseña"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button"
                            class="btn btn-toggle-password"
                            onclick="togglePassword()"
                            title="Mostrar/ocultar contraseña">
                        <i class="bi bi-eye" id="iconoPassword"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Ingresar al sistema
            </button>

        </form>

        <div class="text-center mt-4 pt-3 auth-footer">
            <small class="text-muted">
                ¿No tienes cuenta?
                <a href="<?= base_url('/registro') ?>" class="link-accent">
                    Crear cuenta nueva
                </a>
            </small>
            <div class="mt-2">
                <small class="text-muted">
                    <a href="<?= base_url('/publico') ?>" class="text-muted">
                        <i class="bi bi-globe2 me-1"></i> Ver repositorios públicos sin iniciar sesión
                    </a>
                </small>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePassword() {
    const campo = document.getElementById('contrasena');
    const icono = document.getElementById('iconoPassword');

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
