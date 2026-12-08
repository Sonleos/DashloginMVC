<form action="<?= htmlspecialchars((string) $accionFormulario, ENT_QUOTES, 'UTF-8') ?>" method="post">
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars((string) ($csrf ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    >

    <?php if ((string) ($empleado['id'] ?? '') !== ''): ?>
        <input
            type="hidden"
            name="id"
            value="<?= htmlspecialchars((string) $empleado['id'], ENT_QUOTES, 'UTF-8') ?>"
        >
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label for="cedula" class="form-label">Cédula</label>
            <input
                type="text"
                class="form-control"
                id="cedula"
                name="cedula"
                maxlength="20"
                value="<?= htmlspecialchars((string) ($empleado['cedula'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>

        <div class="col-12 col-md-6">
            <label for="correo" class="form-label">Correo electrónico</label>
            <input
                type="email"
                class="form-control"
                id="correo"
                name="correo"
                maxlength="120"
                value="<?= htmlspecialchars((string) ($empleado['correo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>

        <div class="col-12 col-md-6">
            <label for="nombre" class="form-label">Nombre</label>
            <input
                type="text"
                class="form-control"
                id="nombre"
                name="nombre"
                maxlength="80"
                value="<?= htmlspecialchars((string) ($empleado['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>

        <div class="col-12 col-md-6">
            <label for="apellido" class="form-label">Apellido</label>
            <input
                type="text"
                class="form-control"
                id="apellido"
                name="apellido"
                maxlength="80"
                value="<?= htmlspecialchars((string) ($empleado['apellido'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>

        <div class="col-12 col-md-6">
            <label for="cargo" class="form-label">Cargo</label>
            <input
                type="text"
                class="form-control"
                id="cargo"
                name="cargo"
                maxlength="80"
                value="<?= htmlspecialchars((string) ($empleado['cargo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>

        <div class="col-12 col-md-3">
            <label for="salario" class="form-label">Salario</label>
            <input
                type="number"
                class="form-control"
                id="salario"
                name="salario"
                min="0"
                step="0.01"
                value="<?= htmlspecialchars((string) ($empleado['salario'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>

        <div class="col-12 col-md-3">
            <label for="fecha_ingreso" class="form-label">Fecha de ingreso</label>
            <input
                type="date"
                class="form-control"
                id="fecha_ingreso"
                name="fecha_ingreso"
                value="<?= htmlspecialchars((string) ($empleado['fecha_ingreso'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
        <a href="index.php?c=empleados&amp;a=index" class="btn btn-secondary">
            Cancelar
        </a>
        <button type="submit" class="btn btn-primary">
            <?= htmlspecialchars((string) $textoBoton, ENT_QUOTES, 'UTF-8') ?>
        </button>
    </div>
</form>
