<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Model.php';

/**
 * Modelo de empleados.
 */
class Empleado extends Model
{
    /**
     * Devuelve todos los empleados ordenados por apellido y nombre.
     */
    public function listar(): array
    {
        $sql = 'SELECT id, cedula, nombre, apellido, correo, cargo, salario, fecha_ingreso
                FROM empleados
                ORDER BY apellido ASC, nombre ASC';

        try {
            return $this->db->query($sql)->fetchAll();
        } catch (PDOException $e) {
            throw new RuntimeException('No se pudo obtener el listado de empleados.', 0, $e);
        }
    }

    /**
     * Busca empleados por cédula, nombre o apellido.
     */
    public function buscar(string $termino): array
    {
        $sql = 'SELECT id, cedula, nombre, apellido, correo, cargo, salario, fecha_ingreso
                FROM empleados
                WHERE cedula LIKE :termino_cedula
                   OR nombre LIKE :termino_nombre
                   OR apellido LIKE :termino_apellido
                ORDER BY apellido ASC, nombre ASC';

        try {
            // cada marcador debe ser distinto,
            $busqueda = '%' . $termino . '%';

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':termino_cedula'   => $busqueda,
                ':termino_nombre'   => $busqueda,
                ':termino_apellido' => $busqueda,
            ]);

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new RuntimeException('No se pudo realizar la búsqueda.', 0, $e);
        }
    }

    /**
     * Obtiene un empleado por su identificador.
     */
    public function obtenerPorId(int $id): ?array
    {
        $sql = 'SELECT id, cedula, nombre, apellido, correo, cargo, salario, fecha_ingreso
                FROM empleados
                WHERE id = :id
                LIMIT 1';

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $empleado = $stmt->fetch();

            return $empleado !== false ? $empleado : null;
        } catch (PDOException $e) {
            throw new RuntimeException('No se pudo obtener el empleado.', 0, $e);
        }
    }

    /**
     * Inserta un empleado y devuelve el ID generado.
     *
     * @throws DomainException cuando la cédula ya existe.
     */
    public function crear(array $datos): int
    {
        $sql = 'INSERT INTO empleados
                    (cedula, nombre, apellido, correo, cargo, salario, fecha_ingreso)
                VALUES
                    (:cedula, :nombre, :apellido, :correo, :cargo, :salario, :fecha_ingreso)';

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($this->parametros($datos));

            return (int) $this->db->lastInsertId();
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                throw new DomainException('La cédula ya está registrada. Debe ser única.');
            }

            throw new RuntimeException('No se pudo crear el empleado.', 0, $e);
        }
    }

    /**
     * Actualiza todos los datos editables de un empleado.
     *
     * @throws DomainException cuando la cédula ya pertenece a otro registro.
     */
    public function actualizar(int $id, array $datos): bool
    {
        $sql = 'UPDATE empleados
                SET cedula = :cedula,
                    nombre = :nombre,
                    apellido = :apellido,
                    correo = :correo,
                    cargo = :cargo,
                    salario = :salario,
                    fecha_ingreso = :fecha_ingreso
                WHERE id = :id';

        try {
            $parametros = $this->parametros($datos);
            $parametros[':id'] = $id;

            $stmt = $this->db->prepare($sql);

            return $stmt->execute($parametros);
        } catch (PDOException $e) {
            if ((string) $e->getCode() === '23000') {
                throw new DomainException('La cédula ya está registrada por otro empleado.');
            }

            throw new RuntimeException('No se pudo actualizar el empleado.', 0, $e);
        }
    }

    /**
     * Elimina un empleado por su ID.
     */
    public function eliminar(int $id): bool
    {
        $sql = 'DELETE FROM empleados WHERE id = :id';

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            throw new RuntimeException('No se pudo eliminar el empleado.', 0, $e);
        }
    }

    /**
     * Normaliza los parámetros compartidos por crear() y actualizar().
     *
     * @return array<string, string|int>
     */
    private function parametros(array $datos): array
    {
        return [
            ':cedula'        => $datos['cedula'],
            ':nombre'        => $datos['nombre'],
            ':apellido'      => $datos['apellido'],
            ':correo'        => $datos['correo'],
            ':cargo'         => $datos['cargo'],
            ':salario'       => $datos['salario'],
            ':fecha_ingreso' => $datos['fecha_ingreso'],
        ];
    }
}
