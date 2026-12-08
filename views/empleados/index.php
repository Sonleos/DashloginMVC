<?php
$cantidad = is_array($empleados) ? count($empleados) : 0;
$termino  = (string) ($termino ?? '');
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Empleados</h1>
        <p class="text-muted mb-0">
            <?= $cantidad ?> registro<?= $cantidad === 1 ? '' : 's' ?> encontrado<?= $cantidad === 1 ? '' : 's' ?>
        </p>
    </div>

    <a href="index.php?c=empleados&amp;a=crear" class="btn btn-success">
        Nuevo empleado
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="index.php" method="get" class="row g-2 align-items-end">
            <input type="hidden" name="c" value="empleados">
            <input type="hidden" name="a" value="index">

            <div class="col-12 col-md">
                <label for="q" class="form-label">Buscar</label>
                <input
                    type="search"
                    class="form-control"
                    id="q"
                    name="q"
                    value="<?= htmlspecialchars($termino, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Cédula, nombre o apellido"
                >
            </div>

            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">Buscar</button>

                <?php if ($termino !== ''): ?>
                    <a href="index.php?c=empleados&amp;a=index" class="btn btn-outline-secondary">
                        Limpiar
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php if ($termino !== ''): ?>
    <p class="text-muted">
        Resultados para:
        <strong><?= htmlspecialchars($termino, ENT_QUOTES, 'UTF-8') ?></strong>
    </p>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Cédula</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido</th>
                    <th scope="col">Correo</th>
                    <th scope="col">Cargo</th>
                    <th scope="col" class="text-end text-nowrap">Salario</th>
                    <th scope="col" class="text-nowrap">Ingreso</th>
                    <th scope="col" class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($cantidad === 0): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            No se encontraron empleados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($empleados as $empleado): ?>
                        <?php
                        $fecha = DateTimeImmutable::createFromFormat(
                            '!Y-m-d',
                            (string) $empleado['fecha_ingreso']
                        );
                        $fechaVisible = $fecha !== false
                            ? $fecha->format('d/m/Y')
                            : (string) $empleado['fecha_ingreso'];
                        ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $empleado['cedula'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $empleado['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $empleado['apellido'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <a href="mailto:<?= htmlspecialchars((string) $empleado['correo'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars((string) $empleado['correo'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars((string) $empleado['cargo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-end text-nowrap">
                                $ <?= htmlspecialchars(number_format((float) $empleado['salario'], 2, ',', '.'), ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td class="text-nowrap"><?= htmlspecialchars($fechaVisible, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-end text-nowrap">
                                <a
                                    href="index.php?c=empleados&amp;a=editar&amp;id=<?= (int) $empleado['id'] ?>"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Editar
                                </a>

                                <form
                                    action="index.php?c=empleados&amp;a=eliminar"
                                    method="post"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Eliminar este empleado? Esta acción no se puede deshacer.');"
                                >
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars((string) ($csrf ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                    <input type="hidden" name="id" value="<?= (int) $empleado['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
