<?php

class ReportController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $this->requireReportAccess();

        $model = new ReportModel();
        $filters = $model->normalizeFilters($_GET);
        $table = $model->detailTable($filters);

        $this->view('reports/views/index', [
            'title' => 'Laporan',
            'reportTypes' => ReportModel::REPORT_TYPES,
            'filters' => $filters,
            'statusOptions' => $model->statusOptions($filters['type']),
            'unitKerjaOptions' => $model->unitKerjaOptions(),
            'unitMahasiswaOptions' => $model->unitMahasiswaOptions(),
            'summary' => $model->summary($filters),
            'breakdowns' => $model->breakdowns($filters),
            'table' => $table,
        ]);
    }

    public function export(): void
    {
        Auth::requireLogin();
        $this->requireReportAccess();

        $model = new ReportModel();
        $filters = $model->normalizeFilters($_GET);
        $payload = $model->csvPayload($filters);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $payload['filename'] . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, $payload['headers']);
        foreach ($payload['rows'] as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    }

    public static function canAccessReports(): bool
    {
        return Auth::can('reports.view');
    }

    private function requireReportAccess(): void
    {
        if (self::canAccessReports()) {
            return;
        }

        http_response_code(403);
        require APP_PATH . '/views/errors/403.php';
        exit;
    }
}
