<?php
declare(strict_types=1);

/**
 * Clase base de todos los modelos.
 *
 * Centraliza el acceso a PDO para que los modelos hijos se concentren
 * únicamente en sus consultas y reglas de negocio.
 */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
}
