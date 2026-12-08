# Sistema de Gestión de Empleados — MVC en PHP nativo

Proyecto académico de arquitectura **MVC pura** construido con PHP nativo, PDO y Bootstrap 5. No utiliza frameworks, Composer, autoloaders ni namespaces: todas las dependencias internas se cargan con `require_once` explícitos para que el código sea fácil de leer, explicar y defender.

## Funcionalidades

- Inicio de sesión con contraseñas almacenadas mediante `password_hash()`.
- Creación automática del usuario inicial `admin` / `123456` si la tabla `usuarios` está vacía.
- Protección de todas las rutas privadas mediante sesión.
- Listado de empleados.
- Búsqueda por cédula, nombre o apellido.
- Alta, edición y eliminación de empleados.
- Validación de datos en el servidor.
- Mensajes flash mediante el patrón Post-Redirect-Get.
- Protección CSRF en todos los formularios POST.
- Control de cédulas duplicadas.
- Página 404 amigable para rutas o registros inexistentes.
- Interfaz responsive con Bootstrap 5.3.3 servido localmente, sin depender de Internet.

## Requisitos

- PHP 8.1 o superior con extensiones `pdo_mysql` y `mbstring`.
- MySQL 8.x o MariaDB.
- Apache, Nginx o el servidor integrado de PHP.
- Laragon, XAMPP, WAMP o equivalente para desarrollo local.

## Estructura del proyecto

```text
mvc_logintest/
├── index.php                      Front controller / punto de entrada
├── database.sql                   Base de datos y datos de ejemplo
├── README.md
├── assets/
│   └── vendor/
│       └── bootstrap/             Bootstrap 5.3.3 local (CSS, JS y licencia)
├── core/
│   ├── Database.php               Conexión PDO singleton
│   ├── Model.php                  Clase base de modelos
│   ├── Controller.php             Clase base de controladores
│   └── Router.php                 Enrutador frontal
├── controllers/
│   ├── AuthController.php         Login, autenticación y logout
│   └── EmpleadoController.php     CRUD protegido de empleados
├── models/
│   ├── Usuario.php                Consulta de usuarios y admin inicial
│   └── Empleado.php               Acceso a datos de empleados
└── views/
    ├── layouts/
    │   ├── header.php             Inicio del HTML, navbar y flash
    │   └── footer.php             Cierre del HTML y Bootstrap JS
    ├── auth/
    │   └── login.php
    ├── empleados/
    │   ├── index.php              Listado y búsqueda
    │   ├── crear.php
    │   ├── editar.php
    │   └── _formulario.php        Campos compartidos por alta y edición
    └── errors/
        └── 404.php
```

## Instalación

1. Copia el proyecto dentro del directorio público del servidor:

   ```text
   C:\laragon\www\mvc_logintest
   ```

2. Inicia Apache y MySQL desde Laragon.

3. Importa `database.sql` desde phpMyAdmin o por consola:

   ```bash
   mysql -u root < database.sql
   ```

   En PowerShell también puedes usar:

   ```powershell
   Get-Content .\database.sql -Raw | & "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" -u root --default-character-set=utf8mb4
   ```

4. Verifica las credenciales de conexión en `core/Database.php`:

   ```php
   private const HOST = 'localhost';
   private const DBNAME = 'empresa_mvc';
   private const USER = 'root';
   private const PASS = '';
   private const CHARSET = 'utf8mb4';
   ```

5. Abre la aplicación:

   ```text
   http://localhost/mvc_logintest/
   ```

6. Inicia sesión con:

   ```text
   Usuario:  admin
   Contraseña: 123456
   ```

   El administrador se crea en el primer intento de login si `usuarios` está vacía. La contraseña se guarda hasheada; no existe una contraseña escrita en texto plano dentro de la base de datos.

## Rutas principales

Todas las URLs dependen únicamente de `index.php`; no se necesita `.htaccess` ni reescritura de URLs.

| Operación | URL | Método |
|---|---|---|
| Login | `index.php?c=auth&a=login` | GET |
| Autenticar | `index.php?c=auth&a=autenticar` | POST |
| Logout | `index.php?c=auth&a=logout` | POST |
| Listar / buscar | `index.php?c=empleados&a=index` | GET |
| Formulario nuevo | `index.php?c=empleados&a=crear` | GET |
| Guardar | `index.php?c=empleados&a=guardar` | POST |
| Formulario editar | `index.php?c=empleados&a=editar&id=N` | GET |
| Actualizar | `index.php?c=empleados&a=actualizar` | POST |
| Eliminar | `index.php?c=empleados&a=eliminar` | POST |

La ruta por defecto es `c=auth&a=login`.

## Diagrama de flujo de una petición

```text
┌──────────────┐
│   Navegador  │
└──────┬───────┘
       │ GET o POST index.php?c=...&a=...
       ▼
┌──────────────────────────────────────────────┐
│ index.php                                    │
│ 1. Configura e inicia la sesión              │
│ 2. Carga core/Database.php                   │
│ 3. Carga core/Model.php                      │
│ 4. Carga core/Controller.php                 │
│ 5. Carga core/Router.php                     │
└──────┬───────────────────────────────────────┘
       │
       ▼
┌──────────────────────────────────────────────┐
│ Router                                       │
│ c=auth      → AuthController                 │
│ c=empleados → EmpleadoController             │
│ Valida clase, método público y acción        │
└──────┬───────────────────────────────────────┘
       │
       ▼
┌──────────────────────────────────────────────┐
│ Controlador                                  │
│ - Comprueba sesión (rutas privadas)          │
│ - Valida POST y token CSRF                   │
│ - Recoge y valida datos                      │
└──────┬───────────────────────────────────────┘
       │
       ▼
┌──────────────────────────────────────────────┐
│ Modelo                                       │
│ - Hereda la conexión PDO de Model            │
│ - Ejecuta consultas preparadas               │
│ - Traduce errores de negocio                 │
└──────┬───────────────────────────────────────┘
       │
       ▼
┌──────────────────────────────────────────────┐
│ PDO → MySQL (empresa_mvc)                    │
└──────┬───────────────────────────────────────┘
       │ Datos / resultado
       ▼
┌──────────────────────────────────────────────┐
│ Controller::view()                           │
│ header.php + vista solicitada + footer.php   │
└──────┬───────────────────────────────────────┘
       │ HTML con salidas escapadas
       ▼
┌──────────────┐
│   Navegador  │
└──────────────┘
```

## Ciclo de vida de la petición

1. El navegador solicita `index.php` con los parámetros `c` y `a`.
2. `index.php` configura una sesión segura y la inicia.
3. Se cargan las cuatro clases de `core/` con `require_once`.
4. `Router` normaliza los parámetros: por defecto usa `auth` y `login`.
5. El Router comprueba que el controlador esté permitido, que el archivo exista y que la acción sea un método público declarado en ese controlador.
6. Se instancia el controlador. `EmpleadoController` verifica `$_SESSION['usuario_id']` en su constructor.
7. La acción valida método HTTP, CSRF y datos del formulario.
8. El controlador crea el modelo necesario. El modelo hereda `$this->db` desde `Model`.
9. El modelo ejecuta sentencias preparadas contra MySQL.
10. El controlador decide entre redirigir (POST) o renderizar una vista (GET).
11. `Controller::view()` carga `header.php`, la vista y `footer.php`.
12. El navegador recibe HTML con todas las variables escapadas.

## Herencia y reutilización en `core/`

```text
Database (Singleton)
   └── getConnection(): PDO
           │
           ▼
Model (abstract)
   └── protected PDO $db
           ├── Usuario extends Model
           └── Empleado extends Model

Controller (abstract)
   ├── view()
   ├── redirect()
   ├── setFlash()
   ├── csrfToken() / validarCsrf()
   ├── esPost()
   └── notFound()
           ├── AuthController extends Controller
           └── EmpleadoController extends Controller

Router
   └── resuelve controlador + acción y ejecuta la petición
```

- **`Database`** implementa Singleton: constructor privado, instancia estática y un único PDO reutilizado.
- **`Model`** obtiene la conexión PDO en su constructor. Los modelos hijos no repiten esa lógica.
- **`Controller`** centraliza vistas, redirecciones, flash, CSRF, validación de método y respuesta 404.
- **Router** no ejecuta métodos heredados como `view()` o `redirect()`: usa reflexión para aceptar solo acciones públicas declaradas por el controlador concreto.

## Patrón Post-Redirect-Get (PRG)

Las operaciones que modifican datos no responden directamente con HTML. Su flujo es:

```text
Formulario POST
      │
      ▼
Controlador valida CSRF y datos
      │
      ▼
Modelo guarda en MySQL
      │
      ▼
setFlash('success', '...')
      │
      ▼
Redirección HTTP 303 a index.php?...
      │
      ▼
Nueva petición GET
      │
      ▼
header.php muestra y elimina el flash
      │
      ▼
El usuario ve el resultado
```

Ventajas:

- Refrescar la página no reenvía el formulario.
- Se evita el doble registro al pulsar F5.
- Los mensajes de éxito o error sobreviven exactamente a una redirección.
- La URL final queda limpia y puede compartirse.

## Seguridad implementada

### SQL Injection

- Todas las consultas usan `PDO::prepare()` y parámetros nombrados.
- Se configura `PDO::ATTR_EMULATE_PREPARES => false` para usar preparaciones reales del servidor.
- `PDO::ERRMODE_EXCEPTION` permite detectar y tratar fallos sin silenciarlos.

### XSS

- Todas las salidas dinámicas usan:

  ```php
  htmlspecialchars($valor, ENT_QUOTES, 'UTF-8')
  ```

- Se escapan títulos, nombres, cédulas, correos, cargos, mensajes flash, valores de formularios y nombres de usuario.

### Contraseñas

- Se almacenan con `password_hash()` y `PASSWORD_DEFAULT`.
- Se verifican con `password_verify()`.
- Nunca se guarda ni se compara la contraseña en texto plano.
- El mensaje de error de login es genérico para no revelar si un usuario existe.

### Sesiones

- `session.use_strict_mode` y `session.use_only_cookies` activados.
- Cookie con `HttpOnly` y `SameSite=Lax`; `Secure` se activa automáticamente bajo HTTPS.
- Tras autenticar se ejecuta `session_regenerate_id(true)` para prevenir fijación de sesión.
- El logout vacía `$_SESSION`, elimina la cookie y destruye la sesión.
- El módulo de empleados se protege desde el constructor del controlador.

### CSRF

- Cada sesión posee un token aleatorio de 32 bytes.
- Todos los formularios POST incluyen `csrf_token`.
- El servidor compara con `hash_equals()`.
- Crear, actualizar, eliminar y cerrar sesión rechazan peticiones sin token válido.

### Validación y errores

- Los campos obligatorios se validan en el servidor antes de llamar al modelo.
- Se validan formato de correo, salario no negativo, fecha real y longitudes máximas.
- La cédula duplicada se captura desde `PDOException` SQLSTATE `23000` y se convierte en un mensaje entendible.
- Las rutas inválidas y los registros inexistentes responden con HTTP 404.

### Buenas prácticas adicionales

- El borrado se realiza por POST, no por enlace GET.
- La confirmación de borrado se solicita en el navegador.
- Se usa un único punto de entrada.
- No se muestran mensajes internos de PDO al usuario; se registran con `error_log()`.

## Modelo de datos

### `usuarios`

| Campo | Tipo | Restricción |
|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT |
| `nombre` | VARCHAR(50) | UNIQUE, NOT NULL |
| `password_hash` | VARCHAR(255) | NOT NULL |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

### `empleados`

| Campo | Tipo | Restricción |
|---|---|---|
| `id` | INT UNSIGNED | PK, AUTO_INCREMENT |
| `cedula` | VARCHAR(20) | UNIQUE, NOT NULL |
| `nombre` | VARCHAR(80) | NOT NULL |
| `apellido` | VARCHAR(80) | NOT NULL |
| `correo` | VARCHAR(120) | NOT NULL |
| `cargo` | VARCHAR(80) | NOT NULL |
| `salario` | DECIMAL(12,2) | NOT NULL |
| `fecha_ingreso` | DATE | NOT NULL |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

## Pruebas recomendadas

1. Abrir `http://localhost/mvc_logintest/` sin sesión: debe aparecer el login.
2. Acceder directamente a `index.php?c=empleados&a=index`: debe redirigir al login.
3. Entrar con `admin` / `123456`: debe mostrar el listado y el nombre del usuario.
4. Buscar por cédula, por nombre y por apellido.
5. Crear un empleado con datos válidos.
6. Intentar crear uno con cédula repetida: debe mostrarse un flash de error.
7. Enviar el formulario vacío: deben aparecer errores de validación.
8. Editar un empleado y comprobar los cambios.
9. Eliminar un empleado aceptando la confirmación.
10. Visitar `index.php?c=noexiste&a=index`: debe responder 404.
11. Visitar `index.php?c=empleados&a=editar&id=999999`: debe responder 404.
12. Introducir `<script>alert(1)</script>` en un nombre: debe mostrarse como texto, no ejecutarse.
13. Cerrar sesión y comprobar que el módulo vuelve a estar protegido.
14. Refrescar después de guardar: el navegador no debe reenviar el POST.

## Guía de estudio para la defensa oral

### 1. ¿Por qué existe `index.php` como único punto de entrada?

Porque centraliza el arranque de la sesión, la carga de clases y el enrutamiento. Evita repetir inicialización en cada archivo y ofrece un lugar único para aplicar configuración y seguridad.

### 2. ¿Cómo decide el Router qué código ejecutar?

Lee `c` y `a`, normaliza los valores y los busca en un mapa explícito de controladores permitidos. Después comprueba que el archivo, la clase y el método existan. Finalmente usa reflexión para impedir métodos estáticos, privados, mágicos o heredados.

### 3. ¿Por qué se usa un mapa de controladores?

Porque las URLs son amigables (`c=empleados`) y las clases siguen la convención singular (`EmpleadoController`). El mapa hace explícita la relación y evita construir nombres de archivo arbitrarios desde la URL.

### 4. ¿Qué ventaja aporta el patrón Singleton en `Database`?

Se crea una sola conexión PDO por petición. Todos los modelos comparten la misma instancia, se reduce el consumo de recursos y la configuración de conexión está en un único lugar.

### 5. ¿Dónde se ve la herencia real?

- `Usuario` y `Empleado` heredan de `Model` y reciben `$this->db`.
- `AuthController` y `EmpleadoController` heredan de `Controller` y reciben `view()`, `redirect()`, `setFlash()`, CSRF y 404.
- `Database` implementa el patrón Singleton.

### 6. ¿Qué es el patrón PRG y por qué se aplica?

Post-Redirect-Get: después de un POST exitoso se responde con una redirección 303 y el navegador hace un GET. Así se evita reenviar datos al refrescar y se pueden mostrar mensajes flash una sola vez.

### 7. ¿Cómo se evita la inyección SQL?

Las consultas usan `PDO::prepare()` con parámetros. Los datos nunca se concatenan directamente en el SQL y las preparaciones emuladas están desactivadas.

### 8. ¿Cómo se previene XSS?

Cada salida dinámica pasa por `htmlspecialchars($valor, ENT_QUOTES, 'UTF-8')`, incluyendo valores de formularios, tablas, navbar y mensajes flash.

### 9. ¿Por qué no se usa MD5 o SHA-1 para contraseñas?

Porque son funciones rápidas y vulnerables a ataques de fuerza bruta. `password_hash()` usa un algoritmo adaptativo con salt, y `password_verify()` compara de forma segura.

### 10. ¿Qué problema resuelve `session_regenerate_id(true)`?

La fijación de sesión: un atacante no puede imponer un ID de sesión conocido antes del login. Al autenticar se genera un ID nuevo y se destruye el anterior.

### 11. ¿Por qué el borrado es POST y no un enlace?

Porque un enlace GET puede ser precargado, indexado o activado por terceros. El POST, junto con CSRF y confirmación, reduce el riesgo de borrados accidentales o ataques CSRF.

### 12. ¿Cómo se crea el usuario inicial?

`Usuario::buscarPorNombre()` comprueba si la tabla está vacía. Si lo está, inserta `admin` con `password_hash('123456')`. La clave única de `nombre` evita duplicados si hay peticiones simultáneas.

### 13. ¿Cómo se maneja una cédula repetida?

La base de datos tiene una restricción `UNIQUE`. El modelo captura `PDOException`, verifica SQLSTATE `23000` y lanza `DomainException` con un mensaje claro. El controlador lo convierte en un flash y redirige.

### 14. ¿Cómo se añadiría un nuevo módulo?

1. Crear el modelo en `models/`.
2. Crear el controlador en `controllers/` extendiendo `Controller`.
3. Añadir la entrada al mapa del Router.
4. Crear sus vistas.
5. Aplicar validaciones, CSRF y escape de salidas.

## Solución de problemas

### Aparece «No se pudo conectar con la base de datos»

La causa más frecuente es que **MySQL está detenido**, incluso si Apache está funcionando. Laragon puede iniciar Apache y MySQL de forma independiente.

1. Abre Laragon y pulsa **Start All** o inicia el servicio **MySQL**.
2. Comprueba que el puerto `3306` esté escuchando:

   ```powershell
   Test-NetConnection localhost -Port 3306
   ```

3. Verifica que la base exista e importa el script si es necesario:

   ```bash
   mysql -u root < database.sql
   ```

4. Confirma que la versión PHP activa tenga habilitada la extensión `pdo_mysql`. En Laragon puedes revisarla con **Menú → PHP → Extensiones** o mediante un archivo temporal con `phpinfo()`.

Si Apache funciona pero MySQL no, la aplicación no puede autenticar ni crear el usuario administrador. El detalle técnico del error se registra en el log de PHP/Apache, pero no se muestra al usuario.

## Limitaciones y notas de producción

- Las credenciales de MySQL están fijadas para el entorno local solicitado (`root`, sin contraseña). En producción deben externalizarse y usar un usuario con permisos mínimos.
- Bootstrap 5.3.3 está incluido en `assets/vendor/bootstrap/`; no se necesita conexión a Internet para los estilos ni para el JavaScript.
- El proyecto no incluye recuperación de contraseñas, roles ni auditoría porque no forman parte del alcance académico.
- Para producción se recomienda HTTPS, registro de eventos, límites de intentos de login y un servidor web configurado para no exponer archivos internos.
