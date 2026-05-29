<?php
// app/models/ReporteModel.php

class ReporteModel extends Model {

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

    public function kpisFiltrados(string $fechaInicio, string $fechaFin): array {
        return $this->queryOne(
            "SELECT COUNT(*) AS total,
                    SUM(estado='pendiente')   AS pendiente,
                    SUM(estado='en_revision') AS en_revision,
                    SUM(estado='resuelta')    AS resuelta,
                    SUM(estado='rechazada')   AS rechazada,
                    ROUND(AVG(DATEDIFF(r.fecha_respuesta, s.fecha_creacion)),1) AS dias_promedio
             FROM   solicitudes s
             LEFT JOIN respuestas_solicitud r ON s.id_solicitud = r.id_solicitud
             WHERE  s.fecha_creacion BETWEEN ? AND ?",
            [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59']
        );
    }

    public function porTipo(): array {
        return $this->query("SELECT * FROM v_reporte_por_tipo LIMIT 13");
    }

    public function porTipoFiltrado(string $fechaInicio, string $fechaFin): array {
        return $this->query(
            "SELECT t.nombre_tipo, COUNT(*) AS total
             FROM solicitudes s
             JOIN tipos_solicitud t ON s.id_tipo = t.id_tipo
             WHERE s.fecha_creacion BETWEEN ? AND ?
             GROUP BY t.id_tipo, t.nombre_tipo
             ORDER BY total DESC LIMIT 13",
            [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59']
        );
    }

    public function porJornada(): array {
        return $this->query("SELECT * FROM v_reporte_por_jornada");
    }

    public function porJornadaFiltrada(string $fechaInicio, string $fechaFin): array {
        return $this->query(
            "SELECT j.nombre AS jornada, COUNT(*) AS total
             FROM solicitudes s
             JOIN estudiantes e ON s.id_estudiante = e.id_estudiante
             JOIN jornadas j ON e.id_jornada = j.id_jornada
             WHERE s.fecha_creacion BETWEEN ? AND ?
             GROUP BY j.id_jornada, j.nombre
             ORDER BY total DESC",
            [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59']
        );
    }

    public function porSede(): array {
        return $this->query("SELECT * FROM v_reporte_por_sede");
    }

    public function porSedeFiltrada(string $fechaInicio, string $fechaFin): array {
        return $this->query(
            "SELECT se.nombre AS sede, COUNT(*) AS total
             FROM solicitudes s
             JOIN estudiantes e ON s.id_estudiante = e.id_estudiante
             JOIN sedes se ON e.id_sede = se.id_sede
             WHERE s.fecha_creacion BETWEEN ? AND ?
             GROUP BY se.id_sede, se.nombre
             ORDER BY total DESC",
            [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59']
        );
    }

    public function tendencia(): array {
        return $this->query("SELECT * FROM v_tendencia_mensual");
    }

    public function exportarCSV(string $fechaInicio, string $fechaFin, string $estado): array {
        $where  = "fecha_creacion BETWEEN ? AND ?";
        $params = [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59'];
        if ($estado) { $where .= " AND estado = ?"; $params[] = $estado; }

        return $this->query(
            "SELECT * FROM v_solicitudes WHERE $where ORDER BY fecha_creacion DESC",
            $params
        );
    }
}
