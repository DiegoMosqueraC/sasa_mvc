<?php
require_once CORE . '/Controller.php';
require_once APP  . '/models/ReporteModel.php';

class ReporteController extends Controller {
    private ReporteModel $model;

    public function __construct() {
        requireAdmin();
        $this->model = new ReporteModel();
    }

    public function index(): void {
        // Filtro de fechas para el resumen
        $filtroFechaInicio = $_GET['resumen_inicio'] ?? date('Y-01-01');
        $filtroFechaFin    = $_GET['resumen_fin']    ?? date('Y-m-d');
        $filtrandoFechas   = isset($_GET['resumen_inicio']) || isset($_GET['resumen_fin']);

        if ($filtrandoFechas) {
            $kpis      = $this->model->kpisFiltrados($filtroFechaInicio, $filtroFechaFin);
            $byTipo    = $this->model->porTipoFiltrado($filtroFechaInicio, $filtroFechaFin);
            $byJornada = $this->model->porJornadaFiltrada($filtroFechaInicio, $filtroFechaFin);
            $bySede    = $this->model->porSedeFiltrada($filtroFechaInicio, $filtroFechaFin);
        } else {
            $kpis      = $this->model->kpis();
            $byTipo    = $this->model->porTipo();
            $byJornada = $this->model->porJornada();
            $bySede    = $this->model->porSede();
        }
        $tendencia = $this->model->tendencia();

        $total    = max(1, (int)$kpis['total']);
        $tasaRes  = round((int)$kpis['resuelta'] / $total * 100);
        $maxTipo  = max(1, $byTipo ? max(array_column($byTipo, 'total')) : 1);
        $maxMes   = max(1, $tendencia ? max(array_column($tendencia, 'total')) : 1);
        $totalJ   = max(1, array_sum(array_column($byJornada, 'total')));
        $totalS   = max(1, array_sum(array_column($bySede,    'total')));

        $this->render('admin/reportes',
            compact('kpis','byTipo','byJornada','bySede','tendencia',
                    'total','tasaRes','maxTipo','maxMes','totalJ','totalS',
                    'filtroFechaInicio','filtroFechaFin','filtrandoFechas'),
            'admin'
        );
    }

    public function exportarCSV(): void {
        $fechaInicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fechaFin    = $_GET['fecha_fin']    ?? date('Y-m-d');
        $estado      = $_GET['estado_exp']   ?? '';
        $data        = $this->model->exportarCSV($fechaInicio, $fechaFin, $estado);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="reporte_sasa_'.date('Ymd').'.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($out, ['N° Solicitud','Documento','Estudiante','Programa','Sede','Jornada',
                       'Semestre','Tipo','Estado','Descripción','Fecha Creación','Fecha Respuesta',
                       'Administrador','Observación']);
        foreach ($data as $r) {
            fputcsv($out, [
                $r['id_solicitud'], $r['documento'], $r['nombre_estudiante'],
                $r['programa'], $r['sede'], $r['jornada'], $r['semestre'],
                $r['tipo_solicitud'], $r['estado'], $r['descripcion'],
                $r['fecha_creacion'], $r['fecha_respuesta'] ?? '',
                $r['admin_respuesta'] ?? '', $r['observacion'] ?? ''
            ]);
        }
        fclose($out);
        exit;
    }
}
