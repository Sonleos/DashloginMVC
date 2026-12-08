<?php
declare(strict_types=1);

/**
 * Conexión PDO única para toda la aplicación.
 *
 * Patrón Singleton: el constructor es privado y la instancia se reutiliza
 * durante toda la petición. Así se evita abrir conexiones innecesarias.
 */
class Database
{
    private const HOST = 'localhost';
    private const DBNAME = 'empresa_mvc';
    private const USER = 'root';
    private const PASS = '';
    private const CHARSET = 'utf8mb4';

    private static ?Database $instancia = null;
    private PDO $conexion;

    private function __construct()
    {
        $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DBNAME . ';charset=' . self::CHARSET;

        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $this->conexion = new PDO($dsn, self::USER, self::PASS, $opciones);
    }

    /**
     * Devuelve siempre la misma instancia de Database.
     */
    public static function getInstance(): self
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }

        return self::$instancia;
    }

    /**
     * Expone la conexión PDO que utilizan los modelos.
     */
    public function getConnection(): PDO
    {
        return $this->conexion;
    }

    // Se impide clonar o deserializar el Singleton.
    private function __clone(): void
    {
    }

    public function __wakeup(): void
    {
        throw new RuntimeException('La conexión a la base de datos no puede deserializarse.');
    }
}
