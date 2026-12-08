<?php
$titulo = isset($titulo) && is_string($titulo) && $titulo !== ''
    ? $titulo
    : 'Sistema de Empleados';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$usuarioLogueado = isset($_SESSION['usuario_id']);
$nombreUsuario   = (string) ($_SESSION['usuario_nombre'] ?? '');
$csrfToken       = (string) ($_SESSION['csrf_token'] ?? '');

$tiposFlashValidos = ['success', 'danger', 'warning', 'info'];
$tipoFlash = 'info';
$mensajeFlash = '';

if (is_array($flash) && isset($flash['tipo'], $flash['mensaje'])) {
    $tipoFlash = in_array((string) $flash['tipo'], $tiposFlashValidos, true)
        ? (string) $flash['tipo']
        : 'info';
    $mensajeFlash = (string) $flash['mensaje'];
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>

    <link
        href="assets/vendor/bootstrap/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="bg-light">

<?php if ($usuarioLogueado): ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="index.php?c=empleados&amp;a=index">
                Empresa MVC
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarPrincipal"
                aria-controls="navbarPrincipal"
                aria-expanded="false"
                aria-label="Mostrar menú"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPrincipal">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?c=empleados&amp;a=index">Empleados</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?c=empleados&amp;a=crear">Nuevo empleado</a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                    <span class="navbar-text text-white">
                        Sesión: <strong><?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></strong>
                    </span>

                    <form action="index.php?c=auth&amp;a=logout" method="post" class="m-0">
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                        >
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
<?php endif; ?>

<main class="container py-4">

<?php if ($mensajeFlash !== ''): ?>
    <div class="alert alert-<?= htmlspecialchars($tipoFlash, ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($mensajeFlash, ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>
