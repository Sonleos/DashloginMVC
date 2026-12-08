<?php
$mensaje = isset($mensaje) && is_string($mensaje) && $mensaje !== ''
    ? $mensaje
    : 'La página o el registro que buscas no existe.';
$logueado = isset($_SESSION['usuario_id']);
?>
<div class="row justify-content-center py-5">
    <div class="col-12 col-md-8 col-lg-6 text-center">
        <div class="display-1 fw-bold text-primary mb-2">404</div>
        <h1 class="h3 mb-3">Página no encontrada</h1>
        <p class="text-muted mb-4">
            <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <?php if ($logueado): ?>
            <a href="index.php?c=empleados&amp;a=index" class="btn btn-primary">
                Volver al listado de empleados
            </a>
        <?php else: ?>
            <a href="index.php?c=auth&amp;a=login" class="btn btn-primary">
                Ir al inicio de sesión
            </a>
        <?php endif; ?>
    </div>
</div>
