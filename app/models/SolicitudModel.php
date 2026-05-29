<?php
// app/models/SolicitudModel.php

class SolicitudModel extends Model {

    // ── Lectura ─────────────────────────────────────────────

    public function getAll(array $filtros = []): array {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filtros['q'])) {
            $where[]  = "(e.documento LIKE ? OR CONCAT(e.nombres,' ',e.apellidos) LIKE ? OR t.nombre_tipo LIKE ?)";
            $like     = '%' . $filtros['q'] . '%';
            $params   = array_merge($params, [$like, $like, $like]);
        }
        if (!empty($filtros['estado'])) {
            $where[]  = "s.estado = ?";
            $params[] = $filtros['estado'];
        }
        if (!empty($filtros['sede'])) {
            $where[]  = "se.id_sede = ?";
            $params[] = (int)$filtros['sede'];
        }

        return $this->query(
            "SELECT s.id_solicitud, s.estado, s.fecha_creacion,
                    s.descripcion, s.archivo_adjunto,
                    e.documento, CONCAT(e.nombres,' ',e.apellidos) AS nombre_est,
                    p.nombre AS programa, se.nombre AS sede, j.nombre AS jornada,
                    t.nombre_tipo,
                    r.observacion AS resp_obs, r.fecha_respuesta,
                    a.nombre AS admin_nombre,
                    CASE WHEN s.estado IN ('pendiente','en_revision')
                         THEN DATEDIFF(NOW(), s.fecha_creacion)
                         ELSE NULL END AS dias_sin_responder
             FROM   solicitudes s
             JOIN   estudiantes     e  ON s.id_estudiante = e.id_estudiante
             JOIN   programas       p  ON e.id_programa   = p.id_programa
             JOIN   sedes           se ON e.id_sede        = se.id_sede
             JOIN   jornadas        j  ON e.id_jornada     = j.id_jornada
             JOIN   tipos_solicitud t  ON s.id_tipo        = t.id_tipo
             LEFT JOIN respuestas_solicitud r ON s.id_solicitud = r.id_solicitud
             LEFT JOIN administradores a ON r.id_admin = a.id_admin
             WHERE  " . implode(' AND ', $where) . "
             ORDER  BY s.fecha_creacion DESC",
            $params
        );
    }

    public function getByEstudiante(int $idEst, array $filtros = []): array {
        $where  = ['s.id_estudiante = ?'];
        $params = [$idEst];

        if (!empty($filtros['q'])) {
            $where[]  = "t.nombre_tipo LIKE ?";
            $params[] = '%' . $filtros['q'] . '%';
        }
        if (!empty($filtros['estado'])) {
            $where[]  = "s.estado = ?";
            $params[] = $filtros['estado'];
        }

        return $this->query(
            "SELECT s.id_solicitud, s.estado, s.descripcion, s.archivo_adjunto,
                    s.fecha_creacion, t.nombre_tipo,
                    r.observacion, r.fecha_respuesta
             FROM   solicitudes s
             JOIN   tipos_solicitud t ON s.id_tipo = t.id_tipo
             LEFT JOIN respuestas_solicitud r ON s.id_solicitud = r.id_solicitud
             WHERE  " . implode(' AND ', $where) . "
             ORDER  BY s.fecha_creacion DESC",
            $params
        );
    }

    public function getById(int $id): array|false {
        return $this->queryOne(
            "SELECT s.*, CONCAT(e.nombres,' ',e.apellidos) AS nombre_est,
                    e.documento, e.correo, e.id_estudiante,
                    p.nombre AS programa, se.nombre AS sede, j.nombre AS jornada,
                    t.nombre_tipo,
                    r.observacion AS resp_obs, r.fecha_respuesta,
                    a.nombre AS admin_nombre
             FROM   solicitudes s
             JOIN   estudiantes     e  ON s.id_estudiante = e.id_estudiante
             JOIN   programas       p  ON e.id_programa   = p.id_programa
             JOIN   sedes           se ON e.id_sede        = se.id_sede
             JOIN   jornadas        j  ON e.id_jornada     = j.id_jornada
             JOIN   tipos_solicitud t  ON s.id_tipo        = t.id_tipo
             LEFT JOIN respuestas_solicitud r ON s.id_solicitud = r.id_solicitud
             LEFT JOIN administradores a ON r.id_admin = a.id_admin
             WHERE  s.id_solicitud = ?",
            [$id]
        );
    }

    public function getTipos(): array {
        return $this->query("SELECT * FROM tipos_solicitud ORDER BY id_tipo");
    }

    public function kpis(): array {
        return $this->queryOne(
            "SELECT COUNT(*) AS total,
                    SUM(estado='pendiente')   AS pendiente,
                    SUM(estado='en_revision') AS en_revision,
                    SUM(estado='resuelta')    AS resuelta,
                    SUM(estado='rechazada')   AS rechazada,
                    ROUND(AVG(DATEDIFF(r.fecha_respuesta, s.fecha_creacion)),1) AS dias_promedio
             FROM   solicitudes s
             LEFT JOIN respuestas_solicitud r ON s.id_solicitud = r.id_solicitud"
        );
    }

    public function kpisPorEstudiante(int $idEst): array {
        return $this->queryOne(
            "SELECT COUNT(*) AS total,
                    SUM(estado='pendiente')   AS pendiente,
                    SUM(estado='en_revision') AS en_revision,
                    SUM(estado='resuelta')    AS resuelta,
                    SUM(estado='rechazada')   AS rechazada
             FROM   solicitudes WHERE id_estudiante = ?",
            [$idEst]
        );
    }

    public function recientes(int $limit = 8): array {
        return $this->query(
            "SELECT s.id_solicitud, s.estado, s.fecha_creacion,
                    CONCAT(e.nombres,' ',e.apellidos) AS nombre_est, e.documento,
                    t.nombre_tipo
             FROM   solicitudes s
             JOIN   estudiantes e     ON s.id_estudiante = e.id_estudiante
             JOIN   tipos_solicitud t ON s.id_tipo = t.id_tipo
             ORDER  BY s.fecha_creacion DESC LIMIT $limit"
        );
    }

    // ── Escritura ────────────────────────────────────────────

    public function crear(int $idEst, int $idTipo, string $desc, ?string $archivo): int {
        $this->execute(
            "INSERT INTO solicitudes (id_estudiante, id_tipo, descripcion, estado, archivo_adjunto)
             VALUES (?, ?, ?, 'pendiente', ?)",
            [$idEst, $idTipo, $desc, $archivo]
        );
        return (int)$this->lastId();
    }

    /**
     * Editar solicitud — solo si está en estado editable (pendiente / en_revision)
     */
    public function editar(int $idSol, int $idEst, int $idTipo, string $desc, ?string $archivo): bool {
        // Verificar que la solicitud pertenece al estudiante y es editable
        $sol = $this->queryOne(
            "SELECT id_solicitud, estado, archivo_adjunto
             FROM   solicitudes
             WHERE  id_solicitud = ? AND id_estudiante = ?",
            [$idSol, $idEst]
        );

        if (!$sol || !solicitudEditable($sol['estado'])) return false;

        // Si no se sube nuevo archivo, conservar el anterior
        $archivoFinal = $archivo ?? $sol['archivo_adjunto'];

        $this->execute(
            "UPDATE solicitudes
             SET    id_tipo = ?, descripcion = ?, archivo_adjunto = ?
             WHERE  id_solicitud = ? AND id_estudiante = ?",
            [$idTipo, $desc, $archivoFinal, $idSol, $idEst]
        );
        return true;
    }

    public function responder(int $idSol, string $estado, string $obs, int $idAdmin): void {
        // Actualizar estado en solicitudes
        $this->execute(
            "UPDATE solicitudes SET estado = ? WHERE id_solicitud = ?",
            [$estado, $idSol]
        );

        // Insertar o actualizar respuesta
        $existe = $this->scalar(
            "SELECT COUNT(*) FROM respuestas_solicitud WHERE id_solicitud = ?",
            [$idSol]
        );
        if ($existe) {
            $this->execute(
                "UPDATE respuestas_solicitud
                 SET    observacion=?, estado_final=?, id_admin=?, fecha_respuesta=NOW()
                 WHERE  id_solicitud=?",
                [$obs, in_array($estado, ['resuelta','rechazada']) ? $estado : 'resuelta', $idAdmin, $idSol]
            );
        } else {
            $this->execute(
                "INSERT INTO respuestas_solicitud (id_solicitud,id_admin,observacion,estado_final)
                 VALUES (?,?,?,?)",
                [$idSol, $idAdmin, $obs, in_array($estado, ['resuelta','rechazada']) ? $estado : 'resuelta']
            );
        }
    }
}
