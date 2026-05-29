<?php
// app/models/EstudianteModel.php

class EstudianteModel extends Model {

    public function getAll(array $filtros = []): array {
        $where  = ['e.activo = 1'];
        $params = [];

        if (!empty($filtros['q'])) {
            $where[]  = "(e.documento LIKE ? OR CONCAT(e.nombres,' ',e.apellidos) LIKE ? OR p.nombre LIKE ?)";
            $like     = '%' . $filtros['q'] . '%';
            $params   = array_merge($params, [$like, $like, $like]);
        }
        if (!empty($filtros['sede'])) {
            $where[]  = 'e.id_sede = ?';
            $params[] = (int)$filtros['sede'];
        }

        return $this->query(
            "SELECT e.id_estudiante, e.documento, e.tipo_documento,
                    e.nombres, e.apellidos, e.correo, e.telefono, e.semestre, e.activo,
                    p.nombre AS programa, p.id_programa,
                    s.nombre AS sede, s.id_sede,
                    j.nombre AS jornada, j.id_jornada,
                    (SELECT COUNT(*) FROM solicitudes
                     WHERE id_estudiante=e.id_estudiante
                     AND   estado IN ('pendiente','en_revision')) AS sols_abiertas
             FROM   estudiantes e
             JOIN   programas p ON e.id_programa = p.id_programa
             JOIN   sedes     s ON e.id_sede     = s.id_sede
             JOIN   jornadas  j ON e.id_jornada  = j.id_jornada
             WHERE  " . implode(' AND ', $where) . "
             ORDER  BY e.nombres, e.apellidos",
            $params
        );
    }

    public function getById(int $id): array|false {
        return $this->queryOne(
            "SELECT e.*, p.nombre AS programa, s.nombre AS sede, j.nombre AS jornada
             FROM   estudiantes e
             JOIN   programas p ON e.id_programa = p.id_programa
             JOIN   sedes     s ON e.id_sede     = s.id_sede
             JOIN   jornadas  j ON e.id_jornada  = j.id_jornada
             WHERE  e.id_estudiante = ?",
            [$id]
        );
    }

    public function agregar(array $d): bool {
        try {
            $this->execute(
                "INSERT INTO estudiantes
                 (documento,tipo_documento,nombres,apellidos,correo,telefono,
                  id_programa,id_sede,id_jornada,semestre,password)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                [
                    $d['documento'], $d['tipo_documento'], $d['nombres'], $d['apellidos'],
                    $d['correo'], $d['telefono'], $d['id_programa'], $d['id_sede'],
                    $d['id_jornada'], $d['semestre'],
                    password_hash($d['password'], PASSWORD_BCRYPT)
                ]
            );
            return true;
        } catch (PDOException $e) {
            return false; // documento o correo duplicado
        }
    }

    public function editar(int $id, array $d): void {
        $this->execute(
            "UPDATE estudiantes
             SET    nombres=?,apellidos=?,correo=?,telefono=?,
                    id_programa=?,id_sede=?,id_jornada=?,semestre=?,activo=?
             WHERE  id_estudiante=?",
            [
                $d['nombres'], $d['apellidos'], $d['correo'], $d['telefono'],
                $d['id_programa'], $d['id_sede'], $d['id_jornada'], $d['semestre'],
                $d['activo'], $id
            ]
        );
    }

    public function eliminar(int $id): void {
        $this->execute("UPDATE estudiantes SET activo=0 WHERE id_estudiante=?", [$id]);
    }

    public function totalActivos(): int {
        return (int)$this->scalar("SELECT COUNT(*) FROM estudiantes WHERE activo=1");
    }

    public function getProgramas(): array {
        return $this->query("SELECT id_programa, nombre, id_sede FROM programas ORDER BY nombre");
    }

    public function getSedes(): array {
        return $this->query("SELECT * FROM sedes");
    }

    public function getJornadas(): array {
        return $this->query("SELECT * FROM jornadas");
    }
}
