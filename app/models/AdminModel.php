<?php
// app/models/AdminModel.php

class AdminModel extends Model {

    public function getAll(): array {
        return $this->query(
            "SELECT id_admin, nombre, correo, usuario, rol, activo, created_at
             FROM   administradores
             ORDER  BY rol DESC, nombre ASC"
        );
    }

    public function getById(int $id): array|false {
        return $this->queryOne(
            "SELECT id_admin, nombre, correo, usuario, rol, activo
             FROM   administradores WHERE id_admin = ?",
            [$id]
        );
    }

    public function agregar(array $d): bool {
        try {
            $this->execute(
                "INSERT INTO administradores (nombre, correo, usuario, password, rol)
                 VALUES (?, ?, ?, ?, ?)",
                [
                    $d['nombre'], $d['correo'], $d['usuario'],
                    password_hash($d['password'], PASSWORD_BCRYPT),
                    $d['rol']
                ]
            );
            return true;
        } catch (PDOException $e) {
            return false; // usuario o correo duplicado
        }
    }

    public function editar(int $id, array $d): void {
        // Si viene nueva contraseña, actualizarla; si no, dejarla igual
        if (!empty($d['password'])) {
            $this->execute(
                "UPDATE administradores
                 SET    nombre=?, correo=?, usuario=?, rol=?, activo=?, password=?
                 WHERE  id_admin=?",
                [
                    $d['nombre'], $d['correo'], $d['usuario'],
                    $d['rol'], $d['activo'],
                    password_hash($d['password'], PASSWORD_BCRYPT),
                    $id
                ]
            );
        } else {
            $this->execute(
                "UPDATE administradores
                 SET    nombre=?, correo=?, usuario=?, rol=?, activo=?
                 WHERE  id_admin=?",
                [$d['nombre'], $d['correo'], $d['usuario'], $d['rol'], $d['activo'], $id]
            );
        }
    }

    public function eliminar(int $id, int $idActual): bool {
        // No se puede eliminar a sí mismo
        if ($id === $idActual) return false;
        $this->execute("UPDATE administradores SET activo=0 WHERE id_admin=?", [$id]);
        return true;
    }

    public function totalActivos(): int {
        return (int)$this->scalar("SELECT COUNT(*) FROM administradores WHERE activo=1");
    }
}
