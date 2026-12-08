<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Empleado.php';

/**
 * Controlador del CRUD de empleados.
 *
 * Todas las acciones requieren una sesión autenticada. La protección se
 * aplica en el constructor para no repetirla en cada método.
 */
class EmpleadoController extends Controller
{
    public function __construct()
    {
        if (!isset($_SESSION['usuario_id'])) {
            $this->setFlash('warning', 'Debes iniciar sesión para acceder al módulo de empleados.');
            $this->redirect('c=auth&a=login');
        }
    }

    /**
     * Listado y búsqueda por cédula, nombre o apellido.
     */
    public function index(): void
    {
        $parametroTermino = $_GET['q'] ?? '';
        $termino = is_string($parametroTermino) ? trim($parametroTermino) : '';

        try {
            $modelo    = new Empleado();
            $empleados = $termino !== '' ? $modelo->buscar($termino) : $modelo->listar();
        } catch (Throwable $e) {
            error_log('Error al listar empleados: ' . $e->getMessage());
            $empleados = [];
            $this->setFlash('danger', 'No se pudo cargar el listado de empleados.');
        }

        $this->view('empleados/index', [
            'titulo'    => 'Listado de empleados',
            'empleados' => $empleados,
            'termino'   => $termino,
            'csrf'      => $this->csrfToken(),
        ]);
    }

    /**
     * Muestra el formulario para un empleado nuevo.
     */
    public function crear(): void
    {
        $this->view('empleados/crear', [
            'titulo'   => 'Nuevo empleado',
            'empleado' => $this->empleadoVacio(),
            'csrf'     => $this->csrfToken(),
        ]);
    }

    /**
     * Valida y guarda un empleado nuevo.
     */
    public function guardar(): void
    {
        if (!$this->esPost()) {
            $this->setFlash('warning', 'La creación de empleados requiere el método POST.');
            $this->redirect('c=empleados&a=crear');
        }

        if (!$this->validarCsrf()) {
            $this->setFlash('danger', 'El token de seguridad no es válido. Vuelve a intentarlo.');
            $this->redirect('c=empleados&a=crear');
        }

        $datos   = $this->datosFormulario();
        $errores = $this->validarEmpleado($datos);

        if ($errores !== []) {
            $this->setFlash('danger', implode(' ', $errores));
            $this->redirect('c=empleados&a=crear');
        }

        try {
            $modelo = new Empleado();
            $modelo->crear($datos);

            $this->setFlash('success', 'Empleado registrado correctamente.');
            $this->redirect('c=empleados&a=index');
        } catch (DomainException $e) {
            $this->setFlash('danger', $e->getMessage());
            $this->redirect('c=empleados&a=crear');
        } catch (Throwable $e) {
            error_log('Error al crear empleado: ' . $e->getMessage());
            $this->setFlash('danger', 'Ocurrió un error al guardar el empleado.');
            $this->redirect('c=empleados&a=crear');
        }
    }

    /**
     * Muestra el formulario de edición de un empleado existente.
     */
    public function editar(): void
    {
        $id = $this->idDesdeGet();

        if ($id === null) {
            $this->notFound('El identificador del empleado no es válido.');
        }

        try {
            $modelo   = new Empleado();
            $empleado = $modelo->obtenerPorId($id);
        } catch (Throwable $e) {
            error_log('Error al obtener empleado: ' . $e->getMessage());
            $this->setFlash('danger', 'No se pudo cargar el empleado solicitado.');
            $this->redirect('c=empleados&a=index');
        }

        if ($empleado === null) {
            $this->notFound('El empleado solicitado no existe.');
        }

        $this->view('empleados/editar', [
            'titulo'   => 'Editar empleado',
            'empleado' => $empleado,
            'csrf'     => $this->csrfToken(),
        ]);
    }

    /**
     * Valida y actualiza un empleado existente.
     */
    public function actualizar(): void
    {
        if (!$this->esPost()) {
            $this->setFlash('warning', 'La actualización requiere el método POST.');
            $this->redirect('c=empleados&a=index');
        }

        if (!$this->validarCsrf()) {
            $this->setFlash('danger', 'El token de seguridad no es válido. Vuelve a intentarlo.');
            $this->redirect('c=empleados&a=index');
        }

        $id = $this->idDesdePost();

        if ($id === null) {
            $this->notFound('El identificador del empleado no es válido.');
        }

        $datos   = $this->datosFormulario();
        $errores = $this->validarEmpleado($datos);

        if ($errores !== []) {
            $this->setFlash('danger', implode(' ', $errores));
            $this->redirect('c=empleados&a=editar&id=' . $id);
        }

        try {
            $modelo = new Empleado();

            if ($modelo->obtenerPorId($id) === null) {
                $this->notFound('El empleado que intentas actualizar no existe.');
            }

            $modelo->actualizar($id, $datos);

            $this->setFlash('success', 'Empleado actualizado correctamente.');
            $this->redirect('c=empleados&a=index');
        } catch (DomainException $e) {
            $this->setFlash('danger', $e->getMessage());
            $this->redirect('c=empleados&a=editar&id=' . $id);
        } catch (Throwable $e) {
            error_log('Error al actualizar empleado: ' . $e->getMessage());
            $this->setFlash('danger', 'Ocurrió un error al actualizar el empleado.');
            $this->redirect('c=empleados&a=editar&id=' . $id);
        }
    }

    /**
     * Elimina un empleado mediante POST.
     */
    public function eliminar(): void
    {
        if (!$this->esPost()) {
            $this->setFlash('warning', 'La eliminación requiere el método POST.');
            $this->redirect('c=empleados&a=index');
        }

        if (!$this->validarCsrf()) {
            $this->setFlash('danger', 'El token de seguridad no es válido. No se eliminó el empleado.');
            $this->redirect('c=empleados&a=index');
        }

        $id = $this->idDesdePost();

        if ($id === null) {
            $this->setFlash('danger', 'El identificador del empleado no es válido.');
            $this->redirect('c=empleados&a=index');
        }

        try {
            $modelo = new Empleado();
            $eliminado = $modelo->eliminar($id);

            if ($eliminado) {
                $this->setFlash('success', 'Empleado eliminado correctamente.');
            } else {
                $this->setFlash('warning', 'El empleado ya no existe o no pudo eliminarse.');
            }

            $this->redirect('c=empleados&a=index');
        } catch (Throwable $e) {
            error_log('Error al eliminar empleado: ' . $e->getMessage());
            $this->setFlash('danger', 'Ocurrió un error al eliminar el empleado.');
            $this->redirect('c=empleados&a=index');
        }
    }

    /**
     * Estructura inicial para el formulario de creación.
     *
     * @return array<string, string>
     */
    private function empleadoVacio(): array
    {
        return [
            'id'            => '',
            'cedula'        => '',
            'nombre'        => '',
            'apellido'      => '',
            'correo'        => '',
            'cargo'         => '',
            'salario'       => '',
            'fecha_ingreso' => '',
        ];
    }

    /**
     * Recoge y normaliza los campos enviados por el formulario.
     *
     * @return array<string, string>
     */
    private function datosFormulario(): array
    {
        return [
            'cedula'        => $this->textoPost('cedula'),
            'nombre'        => $this->textoPost('nombre'),
            'apellido'      => $this->textoPost('apellido'),
            'correo'        => $this->textoPost('correo'),
            'cargo'         => $this->textoPost('cargo'),
            'salario'       => $this->textoPost('salario'),
            'fecha_ingreso' => $this->textoPost('fecha_ingreso'),
        ];
    }

    /**
     * Lee un campo POST como texto. Si llega un array, lo trata como vacío.
     */
    private function textoPost(string $campo): string
    {
        $valor = $_POST[$campo] ?? '';

        return is_string($valor) ? trim($valor) : '';
    }

    /**
     * Valida todos los campos obligatorios y sus formatos.
     *
     * @return list<string> Lista de errores encontrados.
     */
    private function validarEmpleado(array $datos): array
    {
        $errores = [];

        $obligatorios = [
            'cedula'        => 'La cédula',
            'nombre'        => 'El nombre',
            'apellido'      => 'El apellido',
            'correo'        => 'El correo',
            'cargo'         => 'El cargo',
            'salario'       => 'El salario',
            'fecha_ingreso' => 'La fecha de ingreso',
        ];

        foreach ($obligatorios as $campo => $etiqueta) {
            if ($datos[$campo] === '') {
                $errores[] = $etiqueta . ' es obligatorio.';
            }
        }

        $maximos = [
            'cedula'   => 20,
            'nombre'   => 80,
            'apellido' => 80,
            'correo'   => 120,
            'cargo'    => 80,
        ];

        foreach ($maximos as $campo => $maximo) {
            if ($datos[$campo] !== '' && $this->longitud($datos[$campo]) > $maximo) {
                $errores[] = 'El campo ' . $campo . ' supera los ' . $maximo . ' caracteres permitidos.';
            }
        }

        if ($datos['correo'] !== '' && !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo electrónico no tiene un formato válido.';
        }

        if ($datos['salario'] !== '') {
            $salario = filter_var($datos['salario'], FILTER_VALIDATE_FLOAT);

            if ($salario === false
                || !is_finite($salario)
                || $salario < 0
                || $salario > 9999999999.99
            ) {
                $errores[] = 'El salario debe ser un número válido entre 0 y 9.999.999.999,99.';
            }
        }

        if ($datos['fecha_ingreso'] !== '') {
            $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $datos['fecha_ingreso']);

            if ($fecha === false || $fecha->format('Y-m-d') !== $datos['fecha_ingreso']) {
                $errores[] = 'La fecha de ingreso no es válida. Usa el formato AAAA-MM-DD.';
            }
        }

        return $errores;
    }

    /**
     * Cuenta caracteres admitiendo acentos y otros caracteres UTF-8.
     */
    private function longitud(string $texto): int
    {
        return function_exists('mb_strlen') ? mb_strlen($texto, 'UTF-8') : strlen($texto);
    }

    /**
     * Obtiene y valida un ID entero desde la URL.
     */
    private function idDesdeGet(): ?int
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $id === false ? null : (int) $id;
    }

    /**
     * Obtiene y valida un ID entero desde el formulario POST.
     */
    private function idDesdePost(): ?int
    {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $id === false ? null : (int) $id;
    }
}
