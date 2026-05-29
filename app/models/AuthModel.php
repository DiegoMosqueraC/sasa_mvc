<?php
// app/models/AuthModel.php

class AuthModel extends Model {

    public function findAdmin(string $usuario): array|false {
        return $this->queryOne(
            "SELECT * FROM administradores WHERE usuario = ? AND activo = 1 LIMIT 1",
            [$usuario]
        );
    }

    public function findEstudiante(string $documento): array|false {
        return $this->queryOne(
            "SELECT e.*, p.nombre AS programa, s.nombre AS sede, j.nombre AS jornada
             FROM   estudiantes e
             JOIN   programas p ON e.id_programa = p.id_programa
             JOIN   sedes     s ON e.id_sede     = s.id_sede
             JOIN   jornadas  j ON e.id_jornada  = j.id_jornada
             WHERE  e.documento = ? AND e.activo = 1 LIMIT 1",
            [$documento]
        );
    }
}
