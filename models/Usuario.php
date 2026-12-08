<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Model.php';

/**
 * Modelo de usuarios del sistema.
 */
class Usuario extends Model
{
    /**
     * Busca un usuario por su nombre.
     */
    public function buscarPorNombre(string $nombre): ?array
    {
        $this->crearAdministradorSiNoExiste();

        $sql = 'SELECT id, nombre, password_hash
                FROM usuarios
                WHERE nombre = :nombre
                LIMIT 1';

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':nombre' => $nombre]);
            $usuario = $stmt->fetch();

            return $usuario !== false ? $usuario : null;
        } catch (PDOException $e) {
            throw new RuntimeException('No se pudo consultar el usuario.', 0, $e);
        }
    }

    /**
     * Crea el usuario admin / 123456 únicamente si la tabla está vacía.
     */
    private function crearAdministradorSiNoExiste(): void
    {
        try {
            $total = (int) $this->db->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();

            if ($total > 0) {
                return;
            }

            $hash = password_hash('123456', PASSWORD_DEFAULT);

            $sql = 'INSERT INTO usuarios (nombre, password_hash)
                    VALUES (:nombre, :password_hash)';

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':nombre'        => 'admin',
                ':password_hash' => $hash,
            ]);
        } catch (PDOException $e) {
            // 23000 = violación de restricción única. Otra petición ya creó
            // el administrador entre la comprobación y el INSERT.
            if ((string) $e->getCode() !== '23000') {
                throw new RuntimeException('No se pudo inicializar el usuario administrador.', 0, $e);
            }
        }
    }
}
