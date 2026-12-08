<?php
declare(strict_types=1);

/**
 * Front Router de la aplicación.
 *
 * Traduce los parámetros públicos c (controlador) y a (acción) a una
 * clase y un método concretos. Solo expone acciones declaradas en el
 * controlador, nunca los métodos auxiliares heredados de Controller.
 */
class Router
{
    /**
     * Mapa explícito para mantener URLs limpias y nombres de clase claros.
     *
     * Ejemplo: c=empleados se traduce a EmpleadoController.
     *
     * @var array<string, string>
     */
    private array $controladores = [
        'auth'      => 'AuthController',
        'empleados' => 'EmpleadoController',
    ];

    public function run(): void
    {
        // Los parámetros deben ser texto; un array malicioso no genera avisos.
        $parametroControlador = $_GET['c'] ?? 'auth';
        $parametroAccion      = $_GET['a'] ?? 'login';

        $controlador = is_string($parametroControlador)
            ? strtolower(trim($parametroControlador))
            : '';
        $accion = is_string($parametroAccion)
            ? strtolower(trim($parametroAccion))
            : '';

        if (!isset($this->controladores[$controlador])
            || !preg_match('/^[a-z][a-z0-9_]*$/', $accion)
        ) {
            $this->notFound('La ruta solicitada no existe.');
        }

        $clase  = $this->controladores[$controlador];
        $archivo = __DIR__ . '/../controllers/' . $clase . '.php';

        if (!is_file($archivo)) {
            $this->notFound('El controlador solicitado no está disponible.');
        }

        require_once $archivo;

        if (!class_exists($clase, false) || !method_exists($clase, $accion)) {
            $this->notFound('La acción solicitada no existe.');
        }

        $metodo = new ReflectionMethod($clase, $accion);

        // Solo se permiten acciones públicas declaradas en el controlador
        // concreto. Así no se pueden invocar helpers como view o redirect.
        if (!$metodo->isPublic()
            || $metodo->isStatic()
            || $metodo->getDeclaringClass()->getName() !== $clase
            || str_starts_with($accion, '__')
        ) {
            $this->notFound('La acción solicitada no está permitida.');
        }

        $instancia = new $clase();
        $instancia->{$accion}();
    }

    /**
     * Respuesta 404 centralizada para rutas inválidas.
     */
    private function notFound(string $mensaje): never
    {
        http_response_code(404);

        $titulo = 'Página no encontrada';

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/errors/404.php';
        require __DIR__ . '/../views/layouts/footer.php';

        exit;
    }
}
