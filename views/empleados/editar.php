<?php
$accionFormulario = 'index.php?c=empleados&a=actualizar';
$textoBoton       = 'Actualizar empleado';
$empleado         = is_array($empleado) ? $empleado : [];
?>
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
            <div>
                <h1 class="h3 mb-1">Editar empleado</h1>
                <p class="text-muted mb-0">Actualiza la información del registro.</p>
            </div>

            <a href="index.php?c=empleados&amp;a=index" class="btn btn-outline-secondary">
                Volver al listado
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <?php require __DIR__ . '/_formulario.php'; ?>
            </div>
        </div>
    </div>
</div>
