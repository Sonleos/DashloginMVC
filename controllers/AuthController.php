<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Usuario.php';

/**
 * Controlador de autenticación.
 */
class AuthController extends Controller
{
    /**
     * Muestra el formulario de acceso.
     */
    public function login(): void
    {
        if (isset($_SESSION['usuario_id'])) {
            $this->redirect('c=empleados&a=index');
        }

        $this->view('auth/login', [
            'titulo' => 'Iniciar sesión',
            'csrf'   => $this->csrfToken(),
        ]);
    }

    /**
     * Procesa las credenciales enviadas por POST.
     */
    public function autenticar(): void
    {
        if (!$this->esPost()) {
            $this->setFlash('warning', 'Debes enviar el formulario de acceso.');
            $this->redirect('c=auth&a=login');
        }

        if (!$this->validarCsrf()) {
            $this->setFlash('danger', 'La sesión expiró o el formulario no es válido. Inténtalo de nuevo.');
            $this->redirect('c=auth&a=login');
        }

        $nombreEnviado   = $_POST['nombre'] ?? '';
        $passwordEnviado = $_POST['password'] ?? '';

        $nombre   = is_string($nombreEnviado) ? trim($nombreEnviado) : '';
        $password = is_string($passwordEnviado) ? $passwordEnviado : '';

        if ($nombre === '' || $password === '') {
            $this->setFlash('danger', 'El usuario y la contraseña son obligatorios.');
            $this->redirect('c=auth&a=login');
        }

        try {
            $modelo  = new Usuario();
            $usuario = $modelo->buscarPorNombre($nombre);
        } catch (Throwable $e) {
            error_log('Error de autenticación: ' . $e->getMessage());
            $this->setFlash(
                'danger',
                'No se pudo conectar con la base de datos. Inicia MySQL en Laragon y verifica que exista la base empresa_mvc.'
            );
            $this->redirect('c=auth&a=login');
        }

        // Mensaje genérico: no revela si el usuario existe o no.
        if ($usuario === null || !password_verify($password, (string) $usuario['password_hash'])) {
            $this->setFlash('danger', 'Usuario o contraseña incorrectos.');
            $this->redirect('c=auth&a=login');
        }

        // Previene fijación de sesión y renueva también el token CSRF.
        session_regenerate_id(true);
        $_SESSION['csrf_token']     = bin2hex(random_bytes(32));
        $_SESSION['usuario_id']     = (int) $usuario['id'];
        $_SESSION['usuario_nombre'] = (string) $usuario['nombre'];

        $this->setFlash('success', 'Bienvenido, ' . $usuario['nombre'] . '.');
        $this->redirect('c=empleados&a=index');
    }

    /**
     * Cierra la sesión actual.
     */
    public function logout(): void
    {
        if (!$this->esPost()) {
            $this->redirect('c=empleados&a=index');
        }

        if (!$this->validarCsrf()) {
            $this->setFlash('danger', 'No se pudo cerrar la sesión porque el token de seguridad no es válido.');
            $this->redirect('c=empleados&a=index');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $parametros = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametros['path'],
                $parametros['domain'],
                (bool) $parametros['secure'],
                (bool) $parametros['httponly']
            );
        }

        session_destroy();

        $this->redirect('c=auth&a=login');
    }
}
