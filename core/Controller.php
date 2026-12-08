<?php
declare(strict_types=1);

/**
 * Clase base de todos los controladores.
 */
abstract class Controller
{
    /**
     * Carga el layout, la vista solicitada y el pie de página.
     */
    protected function view(string $vista, array $datos = []): void
    {
        if (!preg_match('/^[a-zA-Z0-9_\/-]+$/', $vista)) {
            throw new RuntimeException('Nombre de vista no válido.');
        }

        $archivoVista = __DIR__ . '/../views/' . $vista . '.php';

        if (!is_file($archivoVista)) {
            throw new RuntimeException('La vista solicitada no existe: ' . $vista);
        }

        // EXTR_SKIP evita sobrescribir las variables internas del método.
        extract($datos, EXTR_SKIP);

        $titulo = isset($titulo) && is_string($titulo) && $titulo !== ''
            ? $titulo
            : 'Sistema de Empleados';

        require __DIR__ . '/../views/layouts/header.php';
        require $archivoVista;
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Redirige a una ruta interna construida sobre index.php.
     *
     * Se usa 303 para aplicar correctamente el patrón Post-Redirect-Get.
     */
    protected function redirect(string $ruta): never
    {
        $ruta = ltrim($ruta, '?');

        if (preg_match('/[\r\n]/', $ruta)) {
            throw new RuntimeException('Ruta de redirección no válida.');
        }

        header('Location: index.php?' . $ruta, true, 303);
        exit;
    }

    /**
     * Alerta temporal que se mostrará después de una redirección.
     */
    protected function setFlash(string $tipo, string $mensaje): void
    {
        $_SESSION['flash'] = [
            'tipo'    => $tipo,
            'mensaje' => $mensaje,
        ];
    }

    /**
     * Devuelve el token CSRF de la sesión, creándolo si todavía no existe.
     */
    protected function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Comprueba el token enviado por un formulario POST.
     */
    protected function validarCsrf(): bool
    {
        $enviado = $_POST['csrf_token'] ?? '';

        return is_string($enviado)
            && isset($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $enviado);
    }

    /**
     * Indica si la petición actual utiliza el método POST.
     */
    protected function esPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /**
     * Renderiza la página 404 y detiene la ejecución.
     */
    protected function notFound(string $mensaje = 'La página o el registro solicitado no existe.'): never
    {
        http_response_code(404);

        $this->view('errors/404', [
            'titulo'  => 'Página no encontrada',
            'mensaje' => $mensaje,
        ]);

        exit;
    }
}
