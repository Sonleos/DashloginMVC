<div class="row justify-content-center mt-3 mt-md-5">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h1 class="h3 fw-bold mb-2">Iniciar sesión</h1>
                    <p class="text-muted mb-0">Sistema de gestión de empleados</p>
                </div>

                <form action="index.php?c=auth&amp;a=autenticar" method="post">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars((string) ($csrf ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Usuario</label>
                        <input
                            type="text"
                            class="form-control"
                            id="nombre"
                            name="nombre"
                            maxlength="50"
                            autocomplete="username"
                            autofocus
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Ingresar
                    </button>
                </form>

                <div class="alert alert-info mt-4 mb-0 small" role="note">
                    Credenciales iniciales: <strong>admin</strong> / <strong>123456</strong>.
                    Se crean automáticamente si la tabla de usuarios está vacía.
                </div>
            </div>
        </div>
    </div>
</div>
